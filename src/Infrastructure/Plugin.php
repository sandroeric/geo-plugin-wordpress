<?php

declare(strict_types=1);

namespace GEOPress\Infrastructure;

class Plugin {
    private static ?Plugin $instance = null;

    private Container $container;

    private function __construct() {
        $this->container = new Container();
    }

    public static function getInstance(): Plugin {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function boot(): void {
        $this->setupDependencies();
        $this->registerHooks();
    }

    private function setupDependencies(): void {
        $this->container->set('EditorSidebar', new \GEOPress\Admin\EditorSidebar());
        
        $pipeline = new \GEOPress\Scoring\ScorePipeline();
        $pipeline->addAnalyzer(new \GEOPress\Analyzer\HeadingStructureAnalyzer());
        $this->container->set('ScorePipeline', $pipeline);
        
        $this->container->set('LLMClient', new \GEOPress\AI\MockClient());
        $this->container->set('AsyncJobRunner', new \GEOPress\Infrastructure\AsyncJobRunner());
        
        $this->container->set('AnalyzePostEndpoint', new \GEOPress\REST\AnalyzePostEndpoint());
        $this->container->set('GenerateSummaryEndpoint', new \GEOPress\REST\GenerateSummaryEndpoint());
        
        $this->container->set('RestApiRegistrar', new \GEOPress\REST\RestApiRegistrar([
            $this->container->get('AnalyzePostEndpoint'),
            $this->container->get('GenerateSummaryEndpoint')
        ]));
        
        $this->container->set('SchemaGenerator', new \GEOPress\Schema\SchemaGenerator());
        $this->container->set('LlmsTxtGenerator', new \GEOPress\Infrastructure\LlmsTxtGenerator());
        
        $this->container->set('CrawlerTracker', new \GEOPress\Crawlers\CrawlerTracker());
    }

    private function registerHooks(): void {
        add_action('init', [$this, 'init']);
        
        $sidebar = $this->container->get('EditorSidebar');
        if ($sidebar instanceof \GEOPress\Admin\EditorSidebar) {
            $sidebar->register();
        }
        
        $restRegistrar = $this->container->get('RestApiRegistrar');
        if ($restRegistrar instanceof \GEOPress\REST\RestApiRegistrar) {
            $restRegistrar->register();
        }
        
        $asyncRunner = $this->container->get('AsyncJobRunner');
        if ($asyncRunner instanceof \GEOPress\Infrastructure\AsyncJobRunner) {
            $asyncRunner->register();
        }
        
        $schemaGenerator = $this->container->get('SchemaGenerator');
        if ($schemaGenerator instanceof \GEOPress\Schema\SchemaGenerator) {
            $schemaGenerator->register();
        }
        
        $llmsTxtGenerator = $this->container->get('LlmsTxtGenerator');
        if ($llmsTxtGenerator instanceof \GEOPress\Infrastructure\LlmsTxtGenerator) {
            $llmsTxtGenerator->register();
        }
        
        $tracker = $this->container->get('CrawlerTracker');
        if ($tracker instanceof \GEOPress\Crawlers\CrawlerTracker) {
            $tracker->register();
        }
    }

    public function init(): void {
        // Initialization logic that needs to run on 'init' hook
    }

    public function getContainer(): Container {
        return $this->container;
    }
}
