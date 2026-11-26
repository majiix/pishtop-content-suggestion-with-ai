# PishTop Content Suggestion with AI

## Overview
WordPress plugin (v1.8.0) providing semantic related post and WooCommerce product recommendations using local vector similarity (`pishtop_post_embeddings`) and optional LLM re-ranking.

## Tech Stack
- PHP 7.4+ / WordPress 6.0+ (WooCommerce 7.0+ HPOS & Blocks compatible)
- MySQL / `$wpdb` custom tables (`pishtop_post_embeddings`, `pishtop_logs`)
- jQuery admin settings UI (`assets/admin.js`, `assets/admin.css`)

## Architecture
- `pishtop-content-suggestion-with-ai.php`: Plugin bootstrap, autoloader (`PishTop\AI\*`), activation/deactivation hooks.
- `includes/class-pishtop-providers.php`: Registry of 26 AI engines (OpenRouter, OpenAI Direct, Google Gemini Direct, Jina AI, Voyage AI, Cohere, Groq, AvalAI, GapGPT, NVIDIA NIM, Mistral AI, Together AI, Fireworks AI, TwelveLabs, xAI, Alibaba DashScope, Cloudflare Workers AI, ArvanCloud AI, MetisAI, Liara AI, HeroAI, TalkBot, CupAI, Hooshang, Hormouz, Custom OpenAI-Compatible / Ollama) with capability filtering and URL validation.
- `includes/class-pishtop-api.php`: Multi-provider HTTP client (`openai_compat`, `gemini`, `cohere`, `twelvelabs`), per-provider credentials, quota enforcement, and hybrid dynamic + curated model discovery.
- `includes/class-pishtop-matching.php`: Cosine similarity scoring, mutex cache stampede protection, WooCommerce cart/order context handling, and LLM re-ranking orchestration.
- `includes/class-pishtop-cron.php`: Background batch embedding and ranking workers.
- `includes/class-pishtop-db.php`: Custom table schema and vector/log queries.
- `includes/class-pishtop-admin.php` & `views/admin-settings-view.php`: Settings API, AJAX handlers, per-provider credential panels, and model/provider selection UI.

## Verification Commands
```bash
find . -maxdepth 2 -name "*.php" -print0 | xargs -0 -n1 php -l
php tests/test-providers-api.php
```
