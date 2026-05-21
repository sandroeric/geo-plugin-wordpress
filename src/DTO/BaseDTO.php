<?php

declare(strict_types=1);

namespace GEOPress\DTO;

abstract class BaseDTO {
    /**
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;
}
