<?php

declare(strict_types=1);

namespace Apick\Tests;

use Apick\ApickException;
use Apick\BinaryResult;
use Apick\Client;
use Apick\FilePart;
use Apick\Result;
use Apick\Services;
use Apick\TransportException;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    /** @var array<int,array<string,mixed>> */
    private array $seen = [];

    /** @param array<string,mixed> $response */
    private function client(array $response): Client
    {
        $this->seen = [];
        return new Client([
            'apiKey' => 'test-key-1234567890',
            'transport' => function (array $request) use ($response): array {
                $this->seen[] = $request;
                return $response;
            },
        ]);
    }

    private static function json(array $body, int $status = 200, array $headers = []): array
    {
        return ['status' => $status, 'headers' => $headers + ['content-type' => 'application/json; charset=utf-8'], 'body' => json_encode($body)];
    }

    public function testRequiresApiKey(): void
    {
        putenv('APICK_API_KEY');
        $this->expectException(\InvalidArgumentException::class);
        new Client();
    }

    public function testReadsKeyFromEnvironment(): void
    {
        putenv('APICK_API_KEY=env-key-abcdef');
        $client = new Client(['transport' => function (array $request): array {
            $this->seen[] = $request;
            return self::json(['data' => ['ok' => true], 'api' => ['success' => true, 'cost' => 3, 'ms' => 12]]);
        }]);
        putenv('APICK_API_KEY');
        $client->webScrape(['url' => 'https://example.com']);
        $this->assertSame('Bearer env-key-abcdef', $this->seen[0]['headers']['Authorization']);
    }

    public function testRejectsInsecureBaseUrl(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Client(['apiKey' => 'k', 'baseUrl' => 'http://apick.app']);
    }

    public function testJsonServiceSendsBearerAndJsonBody(): void
    {
        $client = $this->client(self::json(['data' => ['title' => '제목'], 'api' => ['success' => true, 'cost' => 30, 'ms' => 840]]));
        $result = $client->webScrape(['url' => 'https://example.com', 'formats' => ['markdown']], ['idempotencyKey' => 'job-1']);

        $this->assertInstanceOf(Result::class, $result);
        $this->assertSame('제목', $result->data['title']);
        $this->assertSame(30.0, $result->meta['cost']);
        $this->assertSame(840.0, $result->meta['durationMs']);

        $request = $this->seen[0];
        $this->assertSame('POST', $request['method']);
        $this->assertSame('https://apick.app/rest/web_scrape', $request['url']);
        $this->assertSame('Bearer test-key-1234567890', $request['headers']['Authorization']);
        $this->assertSame('application/json', $request['headers']['Content-Type']);
        $this->assertSame('job-1', $request['headers']['X-Idempotency-Key']);
        $this->assertSame(['url' => 'https://example.com', 'formats' => ['markdown']], json_decode($request['body'], true));
    }

    public function testEmptyJsonParamsAreAnObject(): void
    {
        $client = $this->client(self::json(['data' => []]));
        $client->webScrape();
        $this->assertSame('{}', $this->seen[0]['body']);
    }

    public function testMultipartServiceNestedFieldsAndFiles(): void
    {
        $client = $this->client(self::json(['data' => ['ok' => 1]]));
        $client->businessDetails(['biz_no' => '1234567890', 'extra' => ['a' => ['b' => 'c']], 'skip' => null, 'flag' => true, 'file' => new FilePart('PNGDATA', 'a"b.png', 'image/png')]);
        $request = $this->seen[0];
        $this->assertStringStartsWith('multipart/form-data; boundary=', $request['headers']['Content-Type']);
        $body = $request['body'];
        $this->assertStringContainsString("name=\"biz_no\"\r\n\r\n1234567890", $body);
        $this->assertStringContainsString("name=\"extra[a][b]\"\r\n\r\nc", $body);
        $this->assertStringContainsString("name=\"flag\"\r\n\r\ntrue", $body);
        $this->assertStringNotContainsString('name="skip"', $body);
        $this->assertStringContainsString('filename="a%22b.png"', $body);
        $this->assertStringContainsString("Content-Type: image/png\r\n\r\nPNGDATA", $body);
    }

    public function testExcelCellsCarryTypeMarkers(): void
    {
        $client = $this->client(['status' => 200, 'headers' => ['content-type' => 'application/octet-stream'], 'body' => 'XLSX']);
        $client->jsonToExcel(['data_list' => [[1, 'a', true]]]);
        $body = $this->seen[0]['body'];
        $this->assertStringContainsString('name="__apick_type[data_list]"', $body);
        $this->assertStringContainsString('name="__apick_type[data_list][0][0]"', $body);
        $this->assertStringContainsString("\r\n\r\nnumber", $body);
        $this->assertStringContainsString("\r\n\r\nboolean", $body);
    }

    public function testGetServiceUsesQueryString(): void
    {
        $client = $this->client(self::json(['data' => ['status' => 'completed']]));
        $client->getWebJob(['job_id' => 'abc 123']);
        $request = $this->seen[0];
        $this->assertSame('GET', $request['method']);
        $this->assertSame('https://apick.app/rest/web_jobs/status?job_id=abc%20123', $request['url']);
        $this->assertNull($request['body']);
    }

    public function testBinaryServiceReturnsFile(): void
    {
        $client = $this->client(['status' => 200, 'headers' => ['Content-Type' => 'image/png', 'Content-Disposition' => 'attachment; filename="masked-1.png"'], 'body' => "\x89PNG"]);
        $result = $client->maskResidentNumber(['file' => new FilePart('x', 'id.png', 'image/png')]);
        $this->assertInstanceOf(BinaryResult::class, $result);
        $this->assertSame("\x89PNG", $result->bytes);
        $this->assertSame('image/png', $result->contentType);
        $this->assertSame('masked-1.png', $result->filename);
    }

    public function testAuthErrorDoesNotLeakKey(): void
    {
        $client = $this->client(self::json(['result' => ['error' => 'bad key test-key-1234567890', 'error_code' => 'INVALID_KEY']], 401, ['retry-after' => '7']));
        try {
            $client->webScrape(['url' => 'https://example.com']);
            $this->fail('expected exception');
        } catch (ApickException $e) {
            $this->assertSame(401, $e->getStatus());
            $this->assertSame('APICK_AUTH_ERROR', $e->getApickCode());
            $this->assertSame('INVALID_KEY', $e->getServiceCode());
            $this->assertSame(7.0, $e->getRetryAfter());
        }
    }

    public function testBodyLevelFailureIsAnError(): void
    {
        $client = $this->client(self::json(['data' => ['error' => '조회 실패', 'code' => 'NOT_FOUND'], 'api' => ['success' => false]]));
        try {
            $client->webScrape(['url' => 'https://example.com']);
            $this->fail('expected exception');
        } catch (ApickException $e) {
            $this->assertSame('조회 실패', $e->getMessage());
            $this->assertSame('APICK_API_ERROR', $e->getApickCode());
            $this->assertSame('NOT_FOUND', $e->getServiceCode());
        }
    }

    public function testInvalidResponseAndTransportErrors(): void
    {
        $client = $this->client(['status' => 502, 'headers' => ['content-type' => 'text/html'], 'body' => '<html>']);
        try {
            $client->webScrape(['url' => 'https://example.com']);
            $this->fail('expected exception');
        } catch (ApickException $e) {
            $this->assertSame('APICK_INVALID_RESPONSE', $e->getApickCode());
        }

        $timeout = new Client(['apiKey' => 'secret-key-zzz', 'transport' => function (): array {
            throw new TransportException('slow', true);
        }]);
        try {
            $timeout->webScrape(['url' => 'https://example.com']);
            $this->fail('expected exception');
        } catch (ApickException $e) {
            $this->assertSame('APICK_TIMEOUT', $e->getApickCode());
        }

        $network = new Client(['apiKey' => 'secret-key-zzz', 'transport' => function (): array {
            throw new TransportException('connect failed for secret-key-zzz');
        }]);
        try {
            $network->webScrape(['url' => 'https://example.com']);
            $this->fail('expected exception');
        } catch (ApickException $e) {
            $this->assertSame('APICK_NETWORK_ERROR', $e->getApickCode());
            $this->assertStringNotContainsString('secret-key-zzz', $e->getMessage());
        }
    }

    public function testUnknownServiceAndTableSize(): void
    {
        $client = $this->client(self::json(['data' => []]));
        $this->expectException(\InvalidArgumentException::class);
        try {
            $this->assertGreaterThanOrEqual(200, count(Services::TABLE));
            $client->call('doesNotExist');
        } finally {
            $this->assertSame([], $this->seen);
        }
    }
}
