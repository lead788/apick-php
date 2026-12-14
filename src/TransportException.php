<?php

declare(strict_types=1);

namespace Apick;

/** 전송 계층에서 응답을 받지 못했을 때 던집니다. Client 가 ApickException 으로 바꿔 알립니다. */
final class TransportException extends \RuntimeException
{
    private bool $timeout;

    public function __construct(string $message, bool $timeout = false)
    {
        parent::__construct($message);
        $this->timeout = $timeout;
    }

    public function isTimeout(): bool
    {
        return $this->timeout;
    }
}
