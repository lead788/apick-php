<?php

declare(strict_types=1);

namespace Apick;

/** 파일 업로드 값. 매개변수 배열의 값으로 넣으면 멀티파트 파일로 전송됩니다. */
final class FilePart
{
    public string $bytes;
    public string $filename;
    public string $contentType;

    public function __construct(string $bytes, string $filename, string $contentType = 'application/octet-stream')
    {
        $this->bytes = $bytes;
        $this->filename = $filename;
        $this->contentType = $contentType;
    }

    public static function fromPath(string $path, ?string $filename = null, ?string $contentType = null): self
    {
        $bytes = @file_get_contents($path);
        if ($bytes === false) {
            throw new \InvalidArgumentException('Could not read ' . $path);
        }
        $name = $filename ?? basename($path);
        return new self($bytes, $name, $contentType ?? self::guess($name));
    }

    private static function guess(string $name): string
    {
        $map = [
            'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp',
            'bmp' => 'image/bmp', 'gif' => 'image/gif', 'pdf' => 'application/pdf',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'mp3' => 'audio/mpeg', 'wav' => 'audio/wav', 'mp4' => 'video/mp4',
        ];
        return $map[strtolower(pathinfo($name, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
    }
}
