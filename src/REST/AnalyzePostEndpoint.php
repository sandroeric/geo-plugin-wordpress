<?php

declare(strict_types=1);

namespace GEOPress\REST;

use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;
use GEOPress\Contracts\RestEndpointInterface;

class AnalyzePostEndpoint implements RestEndpointInterface {
    public function registerRoutes(): void {
        register_rest_route(RestApiRegistrar::NAMESPACE, '/analyze', [
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => [$this, 'handleRequest'],
            'permission_callback' => [$this, 'checkPermissions'],
        ]);
    }

    public function checkPermissions(): bool {
        return current_user_can('edit_posts');
    }

    public function handleRequest(WP_REST_Request $request): WP_REST_Response {
        $content = $request->get_param('content') ?? '';
        
        // TODO: Pass content to ScorePipeline once implemented in Phase 4
        
        return new WP_REST_Response([
            'success' => true,
            'data' => [
                'score' => 85,
                'suggestions' => ['Placeholder backend suggestion']
            ]
        ], 200);
    }
}
