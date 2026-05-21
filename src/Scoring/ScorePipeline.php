<?php

declare(strict_types=1);

namespace GEOPress\Scoring;

use GEOPress\Contracts\AnalyzerInterface;

class ScorePipeline {
    /** @var array<AnalyzerInterface> */
    private array $analyzers = [];

    public function __construct(array $analyzers = []) {
        $this->analyzers = $analyzers;
    }

    public function addAnalyzer(AnalyzerInterface $analyzer): void {
        $this->analyzers[] = $analyzer;
    }

    /**
     * @return array<string, mixed>
     */
    public function calculate(string $content): array {
        $totalScore = 0;
        $maxScore = 0;
        $suggestions = [];
        $breakdown = [];

        foreach ($this->analyzers as $analyzer) {
            $result = $analyzer->analyze($content);
            $weight = $result->weight;
            
            $score = $result->score;
            $totalScore += ($score * $weight);
            $maxScore += (100 * $weight);
            
            if (!empty($result->suggestions)) {
                $suggestions = array_merge($suggestions, $result->suggestions);
            }
            
            $breakdown[get_class($analyzer)] = $result->toArray();
        }

        $finalScore = $maxScore > 0 ? (int) round(($totalScore / $maxScore) * 100) : 0;

        return [
            'score' => $finalScore,
            'suggestions' => $suggestions,
            'breakdown' => $breakdown,
        ];
    }
}
