<?php

declare(strict_types=1);

namespace Apick;

/** 파일(이미지·PDF 등) 응답. bytes 는 원본 바이트 문자열입니다. */
final class BinaryResult
{
    public string $bytes;
    public string $contentType;
    public string $filename;
    /** @var array{cost:?float,durationMs:?float} */
    public array $meta;

    /** @param array{cost:?float,durationMs:?float} $meta */
    public function __construct(string $bytes, string $contentType, string $filename, array $meta)
    {
        $this->bytes = $bytes;
        $this->contentType = $contentType;
        $this->filename = $filename;
        $this->meta = $meta;
    }

    public function save(string $path): void
    {
        if (file_put_contents($path, $this->bytes) === false) {
            throw new \RuntimeException('Could not write ' . $path);
        }
    }
}
