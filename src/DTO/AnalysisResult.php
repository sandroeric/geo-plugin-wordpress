<?php

declare(strict_types=1);

namespace GEOPress\DTO;

class AnalysisResult extends BaseDTO {
    public int $score;
    public int $weight;
    public array $suggestions;
    public bool $passed;

    public function __construct(int $score, int $weight = 10, array $suggestions = [], bool $passed = true) {
        $this->score = $score;
        $this->weight = $weight;
        $this->suggestions = $suggestions;
        $this->passed = $passed;
    }

    public function toArray(): array {
        return [
            'score' => $this->score,
            'weight' => $this->weight,
            'suggestions' => $this->suggestions,
            'passed' => $this->passed,
        ];
    }
}
