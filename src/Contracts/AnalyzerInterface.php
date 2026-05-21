<?php

declare(strict_types=1);

namespace GEOPress\Contracts;

use GEOPress\DTO\AnalysisResult;

interface AnalyzerInterface {
    public function analyze(string $content): AnalysisResult;
}
