<?php

declare(strict_types=1);

namespace GEOPress\AI;

use GEOPress\Contracts\LLMClientInterface;

class MockClient implements LLMClientInterface {
    public function generate(string $prompt, array $options = []): string {
        // Simple deterministic responses based on prompt keywords
        if (stripos($prompt, 'summary') !== false) {
            return "This is a mocked AI summary generated for local testing without incurring token costs.";
        }
        
        if (stripos($prompt, 'faq') !== false) {
            return "Q: Is this a mock? A: Yes, this is a mock FAQ.";
        }
        
        if (stripos($prompt, 'entities') !== false) {
            return "WordPress, PHP, MockClient, AI";
        }
        
        return "This is a generic mocked response.";
    }
}
