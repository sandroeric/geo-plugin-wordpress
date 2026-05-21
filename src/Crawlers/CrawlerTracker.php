<?php

declare(strict_types=1);

namespace GEOPress\Crawlers;

class CrawlerTracker {
    public function register(): void {
        if (!GEOPRESS_ENABLE_CRAWLER_TRACKING) {
            return;
        }
        add_action('wp', [$this, 'logVisit']);
    }

    public function logVisit(): void {
        if (is_admin() || wp_doing_ajax() || wp_is_json_request()) {
            return; // Only log frontend page views
        }

        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $botName = $this->identifyBot($userAgent);

        if ($botName) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'geopress_crawler_logs';
            
            $wpdb->insert($table_name, [
                'bot_name' => $botName,
                'user_agent' => $userAgent,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                'url_accessed' => $_SERVER['REQUEST_URI'] ?? '',
            ]);
        }
    }

    private function identifyBot(string $userAgent): ?string {
        $bots = [
            'GPTBot' => 'GPTBot',
            'ClaudeBot' => 'ClaudeBot',
            'PerplexityBot' => 'PerplexityBot',
            'Google-Extended' => 'Google-Extended',
            'anthropic-ai' => 'ClaudeBot',
            'cohere-ai' => 'CohereBot',
        ];

        foreach ($bots as $pattern => $name) {
            if (stripos($userAgent, $pattern) !== false) {
                return $name;
            }
        }

        return null;
    }
}
