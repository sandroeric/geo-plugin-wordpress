<?php

declare(strict_types=1);

namespace GEOPress\AI;

use GEOPress\Contracts\LLMClientInterface;

class EntityExtractor {
    private LLMClientInterface $llm;

    public function __construct(LLMClientInterface $llm) {
        $this->llm = $llm;
    }

    public function extract(string $content): array {
        $prompt = "Identify the core entities (People, Organizations, Locations, Concepts) in this text. Return a comma-separated list:\n\n" . $content;
        
        $response = $this->llm->generate($prompt, ['temperature' => 0.2]);
        
        $entities = array_map('trim', explode(',', $response));
        return array_filter($entities);
    }
}
