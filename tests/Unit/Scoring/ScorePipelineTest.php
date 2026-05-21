<?php

declare(strict_types=1);

namespace GEOPress\Tests\Unit\Scoring;

use PHPUnit\Framework\TestCase;
use GEOPress\Scoring\ScorePipeline;
use GEOPress\Contracts\AnalyzerInterface;
use Mockery;

use GEOPress\DTO\AnalysisResult;

class ScorePipelineTest extends TestCase {
    protected function tearDown(): void {
        Mockery::close();
    }

    public function testPipelineCalculatesCorrectScore(): void {
        $mockAnalyzer1 = Mockery::mock(AnalyzerInterface::class);
        $mockAnalyzer1->shouldReceive('analyze')
            ->andReturn(new AnalysisResult(100, 10, [], true));

        $mockAnalyzer2 = Mockery::mock(AnalyzerInterface::class);
        $mockAnalyzer2->shouldReceive('analyze')
            ->andReturn(new AnalysisResult(50, 10, ['Fix this issue'], false));

        $pipeline = new ScorePipeline([$mockAnalyzer1, $mockAnalyzer2]);
        $result = $pipeline->calculate('Sample content');

        // (100*10 + 50*10) / 20 = 1500 / 20 = 75
        $this->assertEquals(75, $result['score']);
        $this->assertCount(1, $result['suggestions']);
        $this->assertEquals('Fix this issue', $result['suggestions'][0]);
    }
}
