# apick-php — 에이픽 API PHP 클라이언트 / APICK API client for PHP

[![ci](https://github.com/lead788/apick-php/actions/workflows/ci.yml/badge.svg)](https://github.com/lead788/apick-php/actions/workflows/ci.yml)
[![license: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

사업자 정보 조회, 신분증 진위확인, OCR, 웹페이지→Markdown 변환, 택배 조회, 등기 발급 등 **에이픽 RESTful API 220여 개**를 인증키만 넣어 호출하는 PHP 클라이언트입니다. 외부 패키지 없이(`ext-json`만) 동작하고, `ext-curl`이 있으면 curl, 없으면 PHP 스트림으로 요청합니다.

A dependency-free PHP client for the **220+ APICK REST services** (Korean business lookup, ID verification, OCR, web page to Markdown, parcel tracking, registry documents and more). You only need an API key.

- 인증키 발급 / Get a key: <https://apick.app>
- 개발가이드 / API docs: <https://apick.app/dev_guide>
- 요구 사항 / Requires: PHP 8.0+

## 설치 / Install

```bash
composer require lead788/apick-api
```

Packagist 등록 전에는 저장소에서 바로 받을 수 있습니다. / Until it is listed on Packagist, install straight from GitHub:

```json
{
  "repositories": [{ "type": "vcs", "url": "https://github.com/lead788/apick-php" }],
  "require": { "lead788/apick-api": "^1.0" }
}
```

## 사용법 / Usage

```php
<?php
require 'vendor/autoload.php';

use Apick\Client;

$apick = new Client('발급받은_인증키');          // 또는 환경변수 APICK_API_KEY / or the APICK_API_KEY env var

// 서비스마다 같은 이름의 메서드가 있습니다. 매개변수는 REST 필드 이름 그대로 넣습니다.
$result = $apick->businessDetails(['biz_no' => '4398700761']);
echo json_encode($result->data, JSON_UNESCAPED_UNICODE), "\n";
echo '차감 포인트: ', $result->meta['cost'], "\n";   // cost, durationMs

// 웹페이지를 Markdown 으로 / Web page to Markdown
$page = $apick->webScrape(['url' => 'https://example.com']);

// 이름으로 호출할 수도 있습니다. / Call by name
$apick->call('trackParcelAuto', ['trackingNumber' => '123456789012']);
```

### 파일을 받는 서비스 / Services that return files

```php
$file = $apick->maskResidentNumber(['file' => Apick\FilePart::fromPath('id.jpg')]);
$file->save('masked.png');               // bytes, contentType, filename
```

### 멱등키 / Idempotency key

```php
// 접수형 서비스는 본문 필드 idempotency_key 를 받습니다. / job services take a body field
$apick->createRegistryRealestateJob(['pin' => '...', 'idempotency_key' => 'order-20261215-1']);
// 헤더 방식(X-Idempotency-Key)이 필요한 서비스 / header form
$apick->webScrape(['url' => 'https://example.com'], ['idempotencyKey' => 'order-20261215-2']);
```

같은 멱등키는 한 번만 차감됩니다. / The same key is charged once.

### 옵션 / Options

```php
new Client([
    'apiKey'  => '...',
    'timeout' => 60,        // 초. 생략하면 서비스별 기본값 / seconds; per-service default if omitted
    'baseUrl' => 'https://apick.app',   // HTTPS 만 허용 / HTTPS only
]);
```

## 오류 / Errors

실패하면 `Apick\ApickException`을 던집니다.

| `getApickCode()` | 의미 / Meaning |
|---|---|
| `APICK_AUTH_ERROR` | 인증키 오류(HTTP 401) / invalid key |
| `APICK_API_ERROR` | 서비스 오류. `getServiceCode()` 에 기계 판독 코드 / service error with machine code |
| `APICK_TIMEOUT` | 시간 초과 / timed out |
| `APICK_NETWORK_ERROR` | 연결 실패(메시지에서 인증키는 가려집니다) / connection failure (key is redacted) |
| `APICK_INVALID_RESPONSE` | JSON 이 아닌 응답 / non-JSON response |
| `APICK_PDF_PREPARING` | PDF 준비 중. `getJobId()` 로 잠시 뒤 다시 조회 / PDF not ready yet |

```php
try {
    $apick->businessDetails(['biz_no' => '0000000000']);
} catch (Apick\ApickException $e) {
    echo $e->getStatus(), ' ', $e->getApickCode(), ' ', $e->getServiceCode(), ' ', $e->getMessage();
    // getRetryAfter() 초, getMaintenance() 점검 시간(window, startAt, endAt)
}
```

## FAQ

**서비스 목록은 어디서 보나요? / Where is the service list?** `src/Services.php` 의 `Services::TABLE` 또는 [개발가이드](https://apick.app/dev_guide)에서 확인합니다.

**테스트는 과금되나요? / Are test calls billed?** 각 서비스의 `/rest/<서비스>/test` 경로는 고정 응답을 돌려주며 과금되지 않습니다. / Each service has a free `/test` path that returns a fixed sample.

**프록시·사용자 지정 HTTP 클라이언트? / Custom HTTP client?** `transport` 옵션에 callable 을 넘기면 됩니다(시험에서도 이렇게 씁니다). / Pass a callable as the `transport` option.

## 개발 / Development

```bash
composer install
vendor/bin/phpunit
```

서비스 표와 메서드는 자동 생성됩니다(`src/Services.php`, `src/Methods.php`). 직접 고치지 마세요.

## 보안 / Security

[SECURITY.md](SECURITY.md) 를 참고하세요. 인증키는 코드에 적지 말고 환경변수로 관리하세요.

## 라이선스 / License

MIT
