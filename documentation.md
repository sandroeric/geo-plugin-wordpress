````md
# GEOPress — AI Discoverability Toolkit for WordPress

> Optimize WordPress content for AI-powered search engines and generative platforms like ChatGPT, Gemini, Claude, Perplexity, and Google AI Overviews.

---

# Vision

Traditional SEO was designed for search engine rankings.

GEO (Generative Engine Optimization) is designed for AI-generated answers.

GEOPress helps WordPress websites become:
- Easier for LLMs to understand
- More likely to be cited in AI answers
- Better structured for retrieval systems (RAG)
- More discoverable in AI-driven experiences

---

# Core Features

## AI Visibility Score

A Lighthouse-style scoring system focused on AI discoverability.

### Score Categories
- Semantic Clarity
- Heading Structure
- FAQ Presence
- Entity Coverage
- AI Readability
- Citation Optimization
- Schema Markup
- Chunking Quality

Example:

```txt
AI Visibility Score: 82/100

✅ Strong heading structure
✅ FAQ schema detected
⚠ Low entity density
⚠ Intro paragraph too long
````

---

## Entity Detection

Automatically detect important entities inside content.

Examples:

* Companies
* Products
* Technologies
* Locations
* People

Example:

```txt
Detected Entities:
- WordPress
- WooCommerce
- Stripe
- Docker
```

---

## AI Summary Generator

Generate concise AI-friendly summaries optimized for:

* LLM citations
* AI snippets
* Retrieval systems
* AI Overviews

Example:

```txt
This article explains how to configure WooCommerce subscriptions with Stripe and optimize checkout performance.
```

---

## FAQ Generator

Generate AI-friendly FAQs using LLM providers.

Features:

* Suggested questions
* Short-form answers
* Automatic FAQ schema
* Semantic question generation

---

## Schema Automation

Automatic schema generation for:

* FAQ
* Article
* Product
* Organization
* HowTo

---

## llms.txt Generator

Automatically generate:

```txt
/llms.txt
```

With:

* Important pages
* Documentation
* Policies
* AI-priority content

Future support:

* `llms-full.txt`

---

## AI Crawler Analytics

Track visits from:

* GPTBot
* ClaudeBot
* PerplexityBot
* Google-Extended

Example:

```txt
AI Crawlers This Week

GPTBot: 124
Perplexity: 83
ClaudeBot: 44
```

---

# Advanced GEO Features

## Citation Optimization

Analyze whether content is easy for LLMs to cite.

Checks:

* Direct answer quality
* Intro clarity
* Conciseness
* Semantic density
* Paragraph structure

Example:

```txt
⚠ This introduction is too long.
Suggestion:
Add a concise summary before the main section.
```

---

## RAG Chunk Validation

Validate content chunking quality for retrieval systems.

Example:

```txt
⚠ This paragraph contains 420 words and may be fragmented poorly by RAG systems.
```

---

# Architecture Goals

This project is designed to demonstrate:

* Modern WordPress architecture
* Scalable plugin design
* AI integration patterns
* Senior-level engineering practices

---

# Technical Architecture

## Backend

### Modern PHP

* PHP 8.2+
* Strict types
* Readonly properties
* DTOs
* Enums
* PSR-4 autoloading

---

## Scoring Pipeline

The GEO score system uses a modular pipeline architecture.

Example:

```php
$pipeline = new ScorePipeline([
    new HeadingStructureAnalyzer(),
    new EntityDensityAnalyzer(),
    new SchemaPresenceAnalyzer(),
]);

$result = $pipeline->calculate($content);
```

Each analyzer is isolated and testable.

---

## Dependency Injection

The plugin uses dependency injection and service containers to:

* Isolate responsibilities
* Improve testability
* Reduce coupling

---

## LLM Provider Strategy Pattern

Multiple AI providers are supported through a shared interface.

Example:

```php
interface LLMClientInterface
{
    public function generate(string $prompt): string;
}
```

Implementations:

* OpenAIClient
* GeminiClient
* ClaudeClient
* MockClient

---

## Async Processing

Heavy AI operations are processed asynchronously using Action Scheduler.

Why:

* Prevent slow admin experience
* Avoid save_post blocking
* Improve reliability
* Reduce timeout risks

Examples:

* Entity extraction
* AI summaries
* FAQ generation

---

## Caching Layer

Expensive analyses are cached using:

* Transients API
* Object Cache
* Redis-compatible strategies

---

## Database Design

AI crawler analytics use custom indexed tables.

Example:

```txt
wp_ai_crawler_logs
```

Goals:

* Scalability
* Efficient querying
* High-volume bot ingestion

---

# Frontend Architecture

## Gutenberg Sidebar

Real-time GEO analysis while writing.

Example:

```txt
AI Score: 74

Suggestions:
- Add FAQ section
- Reduce paragraph length
- Add summary block
```

---

## Hybrid Analysis Model

### Local Analysis (Instant)

Runs directly in React:

* Heading validation
* Text size
* Lists
* Structure checks

### Server-side AI Analysis

Runs on-demand:

* Entity extraction
* Summaries
* Semantic scoring
* AI recommendations

---

## React + WordPress Data Store

Frontend stack:

* React
* @wordpress/data
* REST API
* Tailwind CSS

---

# Proposed Folder Structure

```txt
src/
  AI/
  Analyzer/
  Scoring/
  Schema/
  Crawlers/
  REST/
  Admin/
  Infrastructure/
  DTO/
  Contracts/
```

---

# Testing Strategy

Testing is a core goal of the project.

## Planned Coverage

* Unit tests
* Integration tests
* Scoring pipeline tests
* Mocked LLM provider tests

Tools:

* PHPUnit
* WP_Mock
* Brain Monkey

---

# Dev Experience

## Planned Tooling

* Docker
* Composer
* PHPCS
* PHPStan
* GitHub Actions
* ESLint
* Prettier

---

# Positioning

Not:

> "Another SEO plugin"

But:

> "AI Discoverability Infrastructure for WordPress"

---

# Long-Term Vision

Potential future directions:

* WordPress.org release
* SaaS dashboard
* Team collaboration
* AI visibility monitoring
* AI search ranking analytics
* Multi-site support
* Enterprise telemetry

---

# Goals of This Project

This project aims to demonstrate:

* Product thinking
* AI-native architecture
* Modern WordPress engineering
* Performance-aware design
* Scalable plugin architecture
* Senior/staff-level software practices

```
```
