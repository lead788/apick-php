<?php

declare(strict_types=1);

namespace Apick;

/**
 * 기본 전송 계층. curl 확장이 있으면 curl, 없으면 PHP 스트림으로 보냅니다. 리다이렉트는 따라가지 않습니다.
 * 직접 만든 callable 을 Client 옵션 transport 로 넘겨 바꿀 수 있습니다.
 */
final class CurlTransport
{
    /**
     * @param array{method:string,url:string,headers:array<string,string>,body:?string,timeout:float} $request
     * @return array{status:int,headers:array<string,string>,body:string}
     */
    public function __invoke(array $request): array
    {
        return function_exists('curl_init') ? $this->viaCurl($request) : $this->viaStreams($request);
    }

    /** @param array<string,mixed> $request */
    private function viaCurl(array $request): array
    {
        $handle = curl_init($request['url']);
        if ($handle === false) {
            throw new TransportException('Could not start the HTTP request.');
        }
        $lines = [];
        foreach ($request['headers'] as $name => $value) {
            $lines[] = $name . ': ' . $value;
        }
        $headers = [];
        curl_setopt_array($handle, [
            CURLOPT_CUSTOMREQUEST => $request['method'],
            CURLOPT_HTTPHEADER => $lines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT_MS => (int) round($request['timeout'] * 1000),
            CURLOPT_HEADERFUNCTION => static function ($ch, string $line) use (&$headers): int {
                $pos = strpos($line, ':');
                if ($pos !== false) {
                    $headers[strtolower(trim(substr($line, 0, $pos)))] = trim(substr($line, $pos + 1));
                }
                return strlen($line);
            },
        ]);
        if ($request['body'] !== null) {
            curl_setopt($handle, CURLOPT_POSTFIELDS, $request['body']);
        }
        $body = curl_exec($handle);
        if ($body === false) {
            $errno = curl_errno($handle);
            $message = curl_error($handle);
            curl_close($handle);
            throw new TransportException($message, $errno === 28);
        }
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        curl_close($handle);
        return ['status' => $status, 'headers' => $headers, 'body' => (string) $body];
    }

    /** @param array<string,mixed> $request */
    private function viaStreams(array $request): array
    {
        $lines = [];
        foreach ($request['headers'] as $name => $value) {
            $lines[] = $name . ': ' . $value;
        }
        $context = stream_context_create(['http' => [
            'method' => $request['method'],
            'header' => implode("\r\n", $lines),
            'content' => $request['body'] ?? '',
            'timeout' => $request['timeout'],
            'ignore_errors' => true,
            'follow_location' => 0,
        ]]);
        $body = @file_get_contents($request['url'], false, $context);
        $responseHeaders = $http_response_header ?? [];
        if ($body === false || $responseHeaders === []) {
            $error = error_get_last();
            $message = is_array($error) ? (string) $error['message'] : 'Network error';
            throw new TransportException($message, stripos($message, 'timed out') !== false);
        }
        $status = 0;
        $headers = [];
        foreach ($responseHeaders as $line) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $line, $m) === 1) {
                $status = (int) $m[1];
                continue;
            }
            $pos = strpos($line, ':');
            if ($pos !== false) {
                $headers[strtolower(trim(substr($line, 0, $pos)))] = trim(substr($line, $pos + 1));
            }
        }
        return ['status' => $status, 'headers' => $headers, 'body' => $body];
    }
}
