<?php

declare(strict_types=1);

namespace GEOPress\Infrastructure;

class Container {
    /** @var array<string, object> */
    private array $services = [];

    public function set(string $id, object $service): void {
        $this->services[$id] = $service;
    }

    public function get(string $id): ?object {
        return $this->services[$id] ?? null;
    }

    public function has(string $id): bool {
        return isset($this->services[$id]);
    }
}
