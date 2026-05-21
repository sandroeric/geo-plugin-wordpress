<?php

declare(strict_types=1);

namespace GEOPress\Contracts;

interface RestEndpointInterface {
    public function registerRoutes(): void;
}
