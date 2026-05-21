<?php

declare(strict_types=1);

namespace GEOPress\Analyzer;

use GEOPress\Contracts\AnalyzerInterface;
use GEOPress\DTO\AnalysisResult;

class HeadingStructureAnalyzer implements AnalyzerInterface {
    public function analyze(string $content): AnalysisResult {
        $score = 100;
        $suggestions = [];
        
        // Simple regex to check for heading tags.
        // In a real WP app, we'd parse the blocks or use DOMDocument.
        $hasHeadings = preg_match('/<h[1-6][^>]*>/i', $content);
        $hasH2 = preg_match('/<h2[^>]*>/i', $content);
        
        if (!$hasHeadings) {
            $score -= 50;
            $suggestions[] = 'Add headings to structure your content better for AI parsers.';
        } elseif (!$hasH2) {
            $score -= 20;
            $suggestions[] = 'Use an H2 tag for your main sections instead of smaller headings.';
        }
        
        return new AnalysisResult(
            $score,
            20, // 20% weight in the pipeline
            $suggestions,
            $score === 100
        );
    }
}
