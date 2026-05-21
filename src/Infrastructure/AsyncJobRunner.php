<?php

declare(strict_types=1);

namespace GEOPress\Infrastructure;

class AsyncJobRunner {
    public const HOOK_PREFIX = 'geopress_async_';

    public function register(): void {
        add_action(self::HOOK_PREFIX . 'generate_summary', [$this, 'handleGenerateSummary']);
    }

    public function scheduleSummaryGeneration(int $postId): void {
        if (function_exists('as_enqueue_async_action')) {
            as_enqueue_async_action(self::HOOK_PREFIX . 'generate_summary', ['post_id' => $postId]);
        }
    }

    public function handleGenerateSummary(int $postId): void {
        // Real implementation would fetch the post content, pass to an AI Generator, and save to post meta.
        error_log("GEOPress Async: Mock summary generated for Post ID $postId.");
    }
}
