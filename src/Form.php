<?php

declare(strict_types=1);

namespace Apick;

/**
 * 매개변수를 쿼리 문자열이나 멀티파트 본문으로 바꿉니다. 중첩 값은 name[key][key] 형식으로 펼칩니다.
 */
final class Form
{
    private const FORBIDDEN = ['__proto__', 'prototype', 'constructor'];

    /** @param array<string,mixed> $params */
    public static function query(array $params): string
    {
        $pairs = [];
        foreach (self::flatten($params, false) as [$name, $value]) {
            if ($value instanceof FilePart) {
                throw new \InvalidArgumentException('Files cannot be sent in a query string.');
            }
            $pairs[] = rawurlencode($name) . '=' . rawurlencode((string) $value);
        }
        return implode('&', $pairs);
    }

    /**
     * @param array<string,mixed> $params
     * @return array{0:string,1:string} Content-Type 과 본문
     */
    public static function multipart(array $params, string $endpoint): array
    {
        $boundary = '----apick' . bin2hex(random_bytes(12));
        $body = '';
        foreach (self::flatten($params, $endpoint === '/rest/json_to_excel') as [$name, $value]) {
            $body .= '--' . $boundary . "\r\n";
            if ($value instanceof FilePart) {
                $body .= 'Content-Disposition: form-data; name="' . self::escape($name) . '"; filename="' . self::escape($value->filename) . "\"\r\n";
                $body .= 'Content-Type: ' . $value->contentType . "\r\n\r\n" . $value->bytes . "\r\n";
            } else {
                $body .= 'Content-Disposition: form-data; name="' . self::escape($name) . "\"\r\n\r\n" . $value . "\r\n";
            }
        }
        $body .= '--' . $boundary . "--\r\n";
        return ['multipart/form-data; boundary=' . $boundary, $body];
    }

    private static function escape(string $text): string
    {
        return str_replace(['"', "\r", "\n"], ['%22', '%0D', '%0A'], $text);
    }

    /**
     * @param array<string,mixed> $params
     * @return list<array{0:string,1:string|FilePart}>
     */
    private static function flatten(array $params, bool $typed): array
    {
        $out = [];
        foreach ($params as $key => $value) {
            self::visit($value, [(string) $key], $typed, $out);
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @param list<string> $path
     * @param list<array{0:string,1:string|FilePart}> $out
     */
    private static function visit($value, array $path, bool $typed, array &$out): void
    {
        if (count($path) > 12) {
            throw new \InvalidArgumentException('Invalid form field path.');
        }
        foreach ($path as $key) {
            if (in_array($key, self::FORBIDDEN, true) || preg_match('/[\[\]]/', $key) === 1) {
                throw new \InvalidArgumentException('Invalid form field path.');
            }
        }
        $brackets = '';
        foreach ($path as $key) {
            $brackets .= '[' . $key . ']';
        }
        $name = $path[0] . substr($brackets, strlen($path[0]) + 2);
        $cell = $typed && $path[0] === 'data_list';

        if ($value === null && !$cell) {
            return;
        }
        if ($value instanceof FilePart) {
            $out[] = [$name, $value];
            return;
        }
        if (is_object($value)) {
            throw new \InvalidArgumentException('Unsupported value type for field ' . $name . '.');
        }
        if (is_array($value) && count($value) > 0) {
            if ($cell) {
                $out[] = ['__apick_type' . $brackets, self::isList($value) ? 'array' : 'object'];
            }
            foreach ($value as $k => $v) {
                self::visit($v, array_merge($path, [(string) $k]), $typed, $out);
            }
            return;
        }
        if ($cell && !is_string($value)) {
            if ($value === null) {
                $type = 'null';
            } elseif (is_array($value)) {
                $type = 'array';
            } elseif (is_bool($value)) {
                $type = 'boolean';
            } else {
                $type = 'number';
            }
            $out[] = ['__apick_type' . $brackets, $type];
        }
        if (!$cell && is_array($value)) {
            return;
        }
        if ($value === null || is_array($value)) {
            $text = '';
        } elseif (is_bool($value)) {
            $text = $value ? 'true' : 'false';
        } else {
            $text = (string) $value;
        }
        $out[] = [$name, $text];
    }

    /** @param array<mixed> $array */
    private static function isList(array $array): bool
    {
        return $array === [] || array_keys($array) === range(0, count($array) - 1);
    }
}
