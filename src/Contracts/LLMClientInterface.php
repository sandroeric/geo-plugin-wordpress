<?php

declare(strict_types=1);

namespace GEOPress\Contracts;

interface LLMClientInterface {
    /**
     * Generate a response from an LLM based on a prompt.
     * 
     * @param string $prompt
     * @param array<string, mixed> $options Optional settings (temperature, etc.)
     * @return string The generated text
     */
    public function generate(string $prompt, array $options = []): string;
}
