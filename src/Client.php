<?php

declare(strict_types=1);

namespace Apick;

/**
 * 에이픽 RESTful API 클라이언트. 인증키는 https://apick.app 에서 발급받습니다.
 * APICK RESTful API client. Get an API key at https://apick.app.
 */
final class Client
{
    use Methods;

    public const VERSION = '1.0.0';
    public const DEFAULT_BASE_URL = 'https://apick.app';

    private string $apiKey;
    private string $baseUrl;
    private ?float $timeout;
    /** @var callable */
    private $transport;

    /**
     * @param string|array<string,mixed>|null $apiKeyOrOptions 인증키 문자열 또는 옵션 배열
     *        옵션: apiKey, baseUrl, timeout(초), transport(callable)
     */
    public function __construct($apiKeyOrOptions = null)
    {
        $options = is_string($apiKeyOrOptions) ? ['apiKey' => $apiKeyOrOptions] : (is_array($apiKeyOrOptions) ? $apiKeyOrOptions : []);
        $key = $options['apiKey'] ?? getenv('APICK_API_KEY');
        if (!is_string($key) || trim($key) === '') {
            throw new \InvalidArgumentException('apiKey is required. Pass it to the constructor or set APICK_API_KEY.');
        }
        $this->apiKey = trim($key);

        $base = $options['baseUrl'] ?? self::DEFAULT_BASE_URL;
        $parts = is_string($base) ? parse_url($base) : false;
        if ($parts === false || ($parts['scheme'] ?? '') !== 'https' || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            throw new \InvalidArgumentException('baseUrl must be an HTTPS URL without embedded credentials.');
        }
        $this->baseUrl = rtrim((string) $base, '/');

        $timeout = $options['timeout'] ?? null;
        if ($timeout !== null && (!is_numeric($timeout) || (float) $timeout <= 0)) {
            throw new \InvalidArgumentException('timeout must be a positive number of seconds.');
        }
        $this->timeout = $timeout === null ? null : (float) $timeout;
        $this->transport = $options['transport'] ?? new CurlTransport();
    }

    /**
     * 서비스 이름으로 호출합니다. 매개변수는 REST 필드 이름 그대로 넣습니다.
     * Call a service by name. Parameters use the REST field names.
     *
     * @param array<string,mixed> $params
     * @param array<string,mixed> $options idempotencyKey
     * @return Result|BinaryResult
     */
    public function call(string $service, array $params = [], array $options = [])
    {
        if (!isset(Services::TABLE[$service])) {
            throw new \InvalidArgumentException('Unknown APICK service: ' . $service);
        }
        $def = Services::TABLE[$service];
        $isBinary = $def['output'] === 'binary';
        $url = $this->baseUrl . $def['endpoint'];
        $headers = [
            'Accept' => $isBinary ? '*/*' : 'application/json',
            'Authorization' => 'Bearer ' . $this->apiKey,
            'User-Agent' => 'apick-php/' . self::VERSION,
        ];
        if (isset($options['idempotencyKey'])) {
            $idem = $options['idempotencyKey'];
            if (!is_string($idem) || $idem === '' || strlen($idem) > 128) {
                throw new \InvalidArgumentException('idempotencyKey must be a string of 1 to 128 characters.');
            }
            $headers['X-Idempotency-Key'] = $idem;
        }

        $body = null;
        if ($def['method'] === 'GET') {
            $query = Form::query($params);
            if ($query !== '') {
                $url .= '?' . $query;
            }
        } elseif ($def['json']) {
            $headers['Content-Type'] = 'application/json';
            $body = $params === [] ? '{}' : json_encode($params, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        } else {
            [$contentType, $body] = Form::multipart($params, $def['endpoint']);
            $headers['Content-Type'] = $contentType;
        }

        $timeout = $this->timeout ?? ($def['timeoutMs'] / 1000);
        try {
            $response = ($this->transport)([
                'method' => $def['method'],
                'url' => $url,
                'headers' => $headers,
                'body' => $body,
                'timeout' => $timeout,
            ]);
        } catch (TransportException $e) {
            throw new ApickException(
                $e->isTimeout()
                    ? 'APICK request timed out after ' . (int) round($timeout * 1000) . ' ms.'
                    : $this->redact($e->getMessage() !== '' ? $e->getMessage() : 'APICK network request failed.'),
                0,
                $e->isTimeout() ? 'APICK_TIMEOUT' : 'APICK_NETWORK_ERROR'
            );
        }

        return $this->handle($def, $isBinary, $response);
    }

    /**
     * @param array<string,mixed> $def
     * @param array{status:int,headers:array<string,string>,body:string} $response
     * @return Result|BinaryResult
     */
    private function handle(array $def, bool $isBinary, array $response)
    {
        $status = (int) $response['status'];
        $headers = array_change_key_case($response['headers'], CASE_LOWER);
        $ok = $status >= 200 && $status < 300;
        $contentType = strtolower((string) ($headers['content-type'] ?? ''));
        $isJson = str_contains($contentType, 'application/json') || str_contains($contentType, '+json');

        if ($isBinary && !$isJson && $ok) {
            $type = trim(explode(';', $contentType)[0]);
            return new BinaryResult(
                (string) $response['body'],
                $type !== '' ? $type : 'application/octet-stream',
                self::parseFilename($headers['content-disposition'] ?? null, $def['filename'] ?? null) ?? 'result.bin',
                self::meta(null, $headers)
            );
        }

        $raw = (string) $response['body'];
        $body = null;
        if ($raw !== '') {
            try {
                $body = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new ApickException('APICK returned an unexpected response (HTTP ' . $status . ').', $status, 'APICK_INVALID_RESPONSE');
            }
        }
        $data = is_array($body) && isset($body['data']) && is_array($body['data']) ? $body['data'] : null;
        $resultNode = is_array($body) && isset($body['result']) && is_array($body['result']) ? $body['result'] : null;
        $api = is_array($body) && isset($body['api']) && is_array($body['api']) ? $body['api'] : null;
        $bodyFailed = ($data !== null && !empty($data['error']))
            || ($resultNode !== null && !empty($resultNode['error']))
            || ($api !== null && ($api['success'] ?? null) === false);

        if ($isBinary && $ok && !$bodyFailed && $data !== null && ($data['pdf'] ?? null) === 'preparing') {
            throw new ApickException(
                'APICK has accepted the job but the PDF is not ready yet.',
                $status,
                'APICK_PDF_PREPARING',
                'REGISTRY_PDF_PREPARING',
                null,
                null,
                isset($data['job_id']) && is_string($data['job_id']) ? $data['job_id'] : null
            );
        }
        if (!$ok || $bodyFailed || $isBinary) {
            $retry = isset($headers['retry-after']) && is_numeric($headers['retry-after']) && (float) $headers['retry-after'] > 0 ? (float) $headers['retry-after'] : null;
            throw new ApickException(
                self::errorMessage($body, 'APICK request failed.'),
                $status,
                $status === 401 ? 'APICK_AUTH_ERROR' : 'APICK_API_ERROR',
                self::serviceCode($body),
                self::maintenance($body),
                $retry
            );
        }

        return new Result(
            is_array($body) && array_key_exists('data', $body) ? $body['data'] : $body,
            self::meta($api, $headers)
        );
    }

    /** @param array<string,string> $headers */
    private static function meta(?array $api, array $headers): array
    {
        $num = static function ($value): ?float {
            return is_numeric($value) ? (float) $value : null;
        };
        return [
            'cost' => $num($api['cost'] ?? ($headers['cost'] ?? null)),
            'durationMs' => $num($api['ms'] ?? ($headers['ms'] ?? null)),
        ];
    }

    /** @param mixed $body */
    private static function errorMessage($body, string $fallback): string
    {
        if (!is_array($body)) {
            return $fallback;
        }
        $candidates = [
            $body['data']['error'] ?? null,
            $body['result']['error'] ?? null,
            $body['error'] ?? null,
            $body['message'] ?? null,
            $body['msg'] ?? null,
        ];
        foreach ($candidates as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                return trim($candidate);
            }
        }
        return $fallback;
    }

    /** @param mixed $body */
    private static function serviceCode($body): ?string
    {
        if (!is_array($body)) {
            return null;
        }
        $data = $body['data'] ?? null;
        if (is_array($data)) {
            $code = $data['code'] ?? ($data['error_code'] ?? null);
            if (is_string($code) && $code !== '') {
                return $code;
            }
        }
        $result = $body['result']['error_code'] ?? null;
        return is_string($result) && $result !== '' ? $result : null;
    }

    /** @param mixed $body @return array<string,?string>|null */
    private static function maintenance($body): ?array
    {
        $data = is_array($body) ? ($body['data'] ?? null) : null;
        if (!is_array($data) || !isset($data['maintenance_window']) || !is_string($data['maintenance_window']) || $data['maintenance_window'] === '') {
            return null;
        }
        return [
            'window' => $data['maintenance_window'],
            'startAt' => isset($data['maintenance_start']) && is_string($data['maintenance_start']) ? $data['maintenance_start'] : null,
            'endAt' => isset($data['maintenance_end']) && is_string($data['maintenance_end']) ? $data['maintenance_end'] : null,
        ];
    }

    private static function parseFilename(?string $header, ?string $fallback): ?string
    {
        if ($header === null) {
            return $fallback;
        }
        if (preg_match("/filename\\*=UTF-8''([^;]+)/i", $header, $m) === 1) {
            return str_replace(['\\', '/'], '_', rawurldecode($m[1]));
        }
        if (preg_match('/filename="?([^";]+)"?/i', $header, $m) === 1) {
            return str_replace(['\\', '/'], '_', trim($m[1]));
        }
        return $fallback;
    }

    private function redact(string $text): string
    {
        $text = str_replace($this->apiKey, '***', $text);
        return (string) preg_replace('/(Authorization\s*:\s*Bearer\s*)\S+/i', '$1***', $text);
    }
}
