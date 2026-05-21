<?php

declare(strict_types=1);

namespace GEOPress\REST;

use GEOPress\Contracts\RestEndpointInterface;

class RestApiRegistrar {
    public const NAMESPACE = 'geopress/v1';

    /** @var array<RestEndpointInterface> */
    private array $endpoints;

    public function __construct(array $endpoints = []) {
        $this->endpoints = $endpoints;
    }

    public function register(): void {
        add_action('rest_api_init', [$this, 'registerRoutes']);
    }

    public function registerRoutes(): void {
        foreach ($this->endpoints as $endpoint) {
            $endpoint->registerRoutes();
        }
    }
}
