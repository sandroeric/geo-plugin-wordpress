<?php

declare(strict_types=1);

namespace GEOPress\REST;

use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;
use GEOPress\Contracts\RestEndpointInterface;

class GenerateSummaryEndpoint implements RestEndpointInterface {
    public function registerRoutes(): void {
        register_rest_route(RestApiRegistrar::NAMESPACE, '/generate-summary', [
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => [$this, 'handleRequest'],
            'permission_callback' => [$this, 'checkPermissions'],
        ]);
    }

    public function checkPermissions(): bool {
        return current_user_can('edit_posts');
    }

    public function handleRequest(WP_REST_Request $request): WP_REST_Response {
        $postId = $request->get_param('post_id');
        
        if (!$postId) {
            return new WP_REST_Response(['error' => 'Missing post_id'], 400);
        }
        
        // TODO: Enqueue async job to generate summary using LLMClient (Phase 5)
        
        return new WP_REST_Response([
            'success' => true,
            'message' => 'Job queued successfully.'
        ], 202);
    }
}
