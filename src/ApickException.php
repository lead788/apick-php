<?php

declare(strict_types=1);

namespace Apick;

/**
 * API 호출 실패. getApickCode() 는 APICK_AUTH_ERROR, APICK_API_ERROR, APICK_TIMEOUT,
 * APICK_NETWORK_ERROR, APICK_INVALID_RESPONSE, APICK_PDF_PREPARING 중 하나입니다.
 */
final class ApickException extends \RuntimeException
{
    private int $status;
    private string $apickCode;
    private ?string $serviceCode;
    /** @var array<string,?string>|null */
    private ?array $maintenance;
    private ?float $retryAfter;
    private ?string $jobId;

    /** @param array<string,?string>|null $maintenance */
    public function __construct(
        string $message,
        int $status = 0,
        string $apickCode = 'APICK_API_ERROR',
        ?string $serviceCode = null,
        ?array $maintenance = null,
        ?float $retryAfter = null,
        ?string $jobId = null
    ) {
        parent::__construct($message);
        $this->status = $status;
        $this->apickCode = $apickCode;
        $this->serviceCode = $serviceCode;
        $this->maintenance = $maintenance;
        $this->retryAfter = $retryAfter;
        $this->jobId = $jobId;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getApickCode(): string
    {
        return $this->apickCode;
    }

    public function getServiceCode(): ?string
    {
        return $this->serviceCode;
    }

    /** @return array<string,?string>|null window, startAt, endAt */
    public function getMaintenance(): ?array
    {
        return $this->maintenance;
    }

    public function getRetryAfter(): ?float
    {
        return $this->retryAfter;
    }

    public function getJobId(): ?string
    {
        return $this->jobId;
    }
}
