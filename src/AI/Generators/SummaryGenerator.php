<?php

declare(strict_types=1);

namespace GEOPress\AI\Generators;

use GEOPress\Contracts\LLMClientInterface;

class SummaryGenerator {
    private LLMClientInterface $llm;

    public function __construct(LLMClientInterface $llm) {
        $this->llm = $llm;
    }

    public function generate(string $content): string {
        $prompt = "Create a concise summary of the following content optimized for AI overviews and RAG systems:\n\n" . $content;
        
        return $this->llm->generate($prompt, ['temperature' => 0.3]);
    }
}
