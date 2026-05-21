<?php

declare(strict_types=1);

namespace GEOPress\Admin;

class EditorSidebar {
    public function register(): void {
        add_action('enqueue_block_editor_assets', [$this, 'enqueueAssets']);
    }

    public function enqueueAssets(): void {
        $manifestPathVite5 = GEOPRESS_PLUGIN_DIR . 'assets/dist/.vite/manifest.json';
        $manifestPathVite4 = GEOPRESS_PLUGIN_DIR . 'assets/dist/manifest.json';
        
        $manifestPath = file_exists($manifestPathVite5) ? $manifestPathVite5 : (file_exists($manifestPathVite4) ? $manifestPathVite4 : null);
        
        $scriptUrl = GEOPRESS_PLUGIN_URL . 'assets/dist/sidebar.js'; // fallback
        $cssUrls = [];
        
        if ($manifestPath) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $entry = 'assets/src/sidebar/index.jsx';
            
            if (isset($manifest[$entry])) {
                $scriptUrl = GEOPRESS_PLUGIN_URL . 'assets/dist/' . $manifest[$entry]['file'];
                
                if (!empty($manifest[$entry]['css'])) {
                    foreach ($manifest[$entry]['css'] as $cssFile) {
                        $cssUrls[] = GEOPRESS_PLUGIN_URL . 'assets/dist/' . $cssFile;
                    }
                }
            }
        }
        
        wp_enqueue_script(
            'geopress-sidebar',
            $scriptUrl,
            [
                'wp-element',
                'wp-components',
                'wp-plugins',
                'wp-edit-post',
                'wp-data'
            ],
            GEOPRESS_VERSION,
            true
        );
        
        foreach ($cssUrls as $index => $cssUrl) {
            wp_enqueue_style(
                'geopress-sidebar-style-' . $index,
                $cssUrl,
                ['wp-components'],
                GEOPRESS_VERSION
            );
        }
    }
}
