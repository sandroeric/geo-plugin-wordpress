<?php

declare(strict_types=1);

namespace GEOPress\Schema;

class SchemaGenerator {
    public function register(): void {
        add_action('wp_head', [$this, 'outputSchema']);
    }

    public function outputSchema(): void {
        if (!is_single()) {
            return;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => get_the_title(),
            'description' => get_the_excerpt(),
            // AI specific schema enhancements would go here
            'about' => [], // Entities would populate this
        ];

        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>' . "\n";
    }
}
