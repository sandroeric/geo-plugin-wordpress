# GEOPress — AI Discoverability Toolkit for WordPress

> Optimize WordPress content for AI-powered search engines and generative platforms like ChatGPT, Gemini, Claude, Perplexity, and Google AI Overviews.

Traditional SEO was designed for search engine rankings. **GEO (Generative Engine Optimization)** is designed for AI-generated answers. GEOPress helps WordPress websites become easier for LLMs to understand, more likely to be cited in AI answers, and better structured for retrieval systems (RAG).

## 🚀 Features

- **AI Visibility Score**: A Lighthouse-style scoring system inside the Gutenberg editor focused on AI discoverability.
- **LLM Strategy Pattern**: Built-in support for switching between different AI providers (currently defaults to a deterministic `MockClient` for local dev).
- **Asynchronous AI Processing**: Uses WooCommerce Action Scheduler to process heavy AI tasks (like entity extraction and summaries) without blocking WordPress saves.
- **AI Crawler Analytics**: Custom database tracking for bots like `GPTBot`, `ClaudeBot`, and `PerplexityBot`.
- **Dynamic `llms.txt`**: Automatically exposes an `/llms.txt` endpoint to guide AI crawlers mapping your site.
- **JSON-LD Schema Automation**: Injects semantic structured data to clarify content for parsers.

## 📋 Requirements

- **PHP**: 8.2 or higher
- **WordPress**: 6.2 or higher
- **Node.js**: v18+ (for compiling the React sidebar)
- **Composer**: v2+

## 🛠 Installation

Because GEOPress is built as a modern, decoupled WordPress plugin, you need to install both the PHP and Javascript dependencies before activating it.

1. **Clone the repository** into your WordPress plugins folder:
   ```bash
   cd wp-content/plugins
   git clone git@github.com:your-repo/geopress.git
   cd geopress
   ```

2. **Install PHP dependencies** (this installs Action Scheduler and generates the PSR-4 autoloader):
   ```bash
   composer install
   ```
   *(If you are developing locally on an older PHP version, you may need to use `composer install --ignore-platform-reqs`)*

3. **Install JavaScript dependencies**:
   ```bash
   npm install
   ```

4. **Build the React Sidebar**:
   ```bash
   npm run build
   ```
   This will compile the Vite application into `assets/dist/` and generate the manifest.

5. **Activate the Plugin** in the WordPress Admin dashboard.

## 🧑‍💻 Development

### Frontend (React / Vite)
To work on the Gutenberg sidebar, use the Vite dev server:
```bash
npm run dev
```

### Backend (PHP)
The PHP architecture strictly relies on **Dependency Injection**, **DTOs (Data Transfer Objects)**, and **Interfaces**. 
All services are wired together in `src/Infrastructure/Plugin.php` using the custom `Container`.

### Feature Flags
During development, you can toggle features using the constants defined at the top of `geopress.php`:
```php
define('GEOPRESS_ENABLE_AI', false); // Turn on real AI API calls
define('GEOPRESS_ENABLE_CRAWLER_TRACKING', false); // Turn on the DB crawler tracker
define('GEOPRESS_ENABLE_LLMS_TXT', true); // Enable the /llms.txt endpoint
```

### Running Tests
The plugin uses PHPUnit and Mockery to test the scoring pipeline without hitting real APIs.
```bash
composer test
```
To run static analysis:
```bash
composer phpstan
```

## 🏗 Architecture Overview

- `src/Admin/EditorSidebar.php`: Enqueues the React frontend by reading the Vite `manifest.json`.
- `src/Scoring/ScorePipeline.php`: The engine that aggregates scores from individual modular analyzers.
- `src/DTO/AnalysisResult.php`: Enforces strict return types across the scoring engine.
- `src/Contracts/`: Holds all Interfaces (e.g., `LLMClientInterface`, `AnalyzerInterface`, `RestEndpointInterface`).
- `src/REST/`: Contains the strictly-typed WP REST API endpoints for communicating with the React sidebar.
- `src/AI/`: Contains the LLM Generators and the `MockClient`.
