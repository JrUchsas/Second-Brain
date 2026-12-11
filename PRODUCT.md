# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Knowledge workers, developers, and students capturing rough notes, study material, meeting takeaways, and project ideas, then returning to organize, search, and connect related concepts over time.

## Product Purpose

Turn unstructured raw thoughts into a structured, searchable, and interconnected personal knowledge base. Users paste or write unpolished notes and receive an automatically synthesized title, executive summary, actionable key takeaways, normalized tags, notebook categorization, and automatic links to related notes.

## Positioning

Unlike blank-page note apps that leave organization entirely to manual folders, SecondBrain.ai runs an automatic enrichment pipeline (`AnalyzeNote`) on capture—combining OpenAI (`gpt-4o-mini`) with a typo-correcting local multi-domain NLP fallback—so every note immediately gains structure, tags, and bidirectional graph connections.

## Operating Context

- **Capture & Enrichment**: Authenticated web workspace (`notes.create` -> queued `AnalyzeNote` job -> live status polling on `notes.index` and `notes.show`).
- **Reading & Refinement**: Markdown-rendered note reader (`notes.show`), note editor with manual tag editing and AI re-analysis (`notes.edit`), pinning, and `.md` export.
- **Organization & Discovery**: User-owned notebooks (`Notebook`), clickable `#tag` filtering, full-text search via Laravel Scout, and a 2D interactive knowledge graph (`graph` / `graph.data`).
- **Public Entry**: Marketing welcome page (`/`) and Laravel Breeze authentication flow (`/login`, `/register`, `/profile`).

## Capabilities and Constraints

- **Technical Stack**: Laravel 12, PHP 8.2, Blade templates, Alpine.js 3, Tailwind CSS (Vite), Vis.js Network for the 2D knowledge graph, and Laravel Breeze auth.
- **Core Workflow**: Raw thought capture, asynchronous AI summarization/tagging/takeaways, notebook filtering, full-text + tag search, bidirectional auto-linking (`note_links`), and interactive graph exploration.
- **Undecided**: Whether light and dark theme switching remains user-toggleable or committed to a single polarity is open for the visual-world phase.

## Brand Commitments

- **Name**: `SecondBrain.ai`
- **Preserved Architecture**: Laravel Blade + Alpine.js + Vis.js stack and all existing Laravel capabilities.

## Evidence on Hand

- Working Laravel 12 application with verified routes, controllers, policies, Markdown rendering, and 41 passing Pest feature tests.
- No customer testimonials, external case studies, usage metrics, or pricing tiers exist in the repository; marketing surfaces must not fabricate them.

## Product Principles

- **Capture without friction first**: Getting a raw thought saved must take seconds; structure and enrichment happen asynchronously.
- **Keep human prose intact**: Original note content remains editable and cleanly separated from AI-generated summaries and takeaways.
- **Surface connections automatically**: Tags and bidirectional links exist to help users rediscover relationships across notes, not just file them away.
- **Honest capability claims**: Only describe features and AI behavior actually implemented in the codebase.
