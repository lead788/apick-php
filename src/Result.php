<?php

declare(strict_types=1);

namespace Apick;

/** JSON 성공 응답. data 는 응답의 data 항목, meta 는 cost(포인트)와 durationMs 입니다. */
final class Result
{
    /** @var mixed */
    public $data;
    /** @var array{cost:?float,durationMs:?float} */
    public array $meta;

    /**
     * @param mixed $data
     * @param array{cost:?float,durationMs:?float} $meta
     */
    public function __construct($data, array $meta)
    {
        $this->data = $data;
        $this->meta = $meta;
    }
}
