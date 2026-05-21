<?php

declare(strict_types=1);

namespace GEOPress\AI\Generators;

use GEOPress\Contracts\LLMClientInterface;

class FAQGenerator {
    private LLMClientInterface $llm;

    public function __construct(LLMClientInterface $llm) {
        $this->llm = $llm;
    }

    public function generate(string $content): array {
        $prompt = "Extract 3 key Frequently Asked Questions (FAQ) from this text and provide short, direct answers. Format as JSON array of objects with 'question' and 'answer' keys:\n\n" . $content;
        
        $response = $this->llm->generate($prompt, ['temperature' => 0.5]);
        
        // In a real app we'd need robust JSON parsing here, since LLMs can wrap in markdown.
        return [
            ['question' => 'Is this a mock FAQ?', 'answer' => 'Yes, parsing to array is skipped for mock.']
        ];
    }
}
