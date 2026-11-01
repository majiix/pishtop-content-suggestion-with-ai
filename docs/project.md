# PishTop Content Suggestion with AI - Project Documentation

## Overview
WordPress plugin for AI-powered related post recommendations using OpenRouter.ai for text embeddings and LLM ranking. Maintains local vector storage in custom database tables, with pre-filtering in SQL and similarity search + LLM re-ranking.

## Tech Stack
* PHP 7.4+
* WordPress 6.9+
* WooCommerce 7.0+ / 11.1.0+
* OpenRouter.ai API (Embeddings & LLM re-ranking)
* MySQL (Custom tables for local embedding vectors and diagnostic logs)

## Dependencies
* None (Native WordPress HTTP APIs like `wp_remote_post()` are used for OpenRouter communication).

## Architecture
* **Bootstrap**: [pishtop-content-suggestion-with-ai.php](pishtop-content-suggestion-with-ai.php) (Main plugin entrypoint).
* **Database Setup**: Custom tables `wp_pishtop_post_embeddings` (stores model, language, serialized vector binary array) and `wp_pishtop_logs` (diagnostic logs). Runs on plugin activation.
* **Matching Engine**: 
  1. Pre-filter candidates by language (WPML/Polylang), post type, taxonomy, and recent date.
  2. Compute Cosine Similarity in PHP.
  3. Send top similarity matches to OpenRouter LLM for final re-ranking.
* **Caching**: Cache recommendations using WordPress transient/postmeta with mutex lock (`transients` with scoped post IDs) for stampede protection.
* **Admin Settings Page**: Native Settings API for API key, model selection, limits, quotas, template repeater, and log diagnostics.

## Current Features
* Custom tables installation & management
* Cost-control budgets counters with automatic midnight timezone resets
* Custom template HTML layout repeaters
* Capped diagnostic logs paginator
* Mutex lock transients (`pishtop_lock_{post_id}`) preventing stampedes
* Single-event background indexes queues
* Asynchronous dynamic OpenRouter models loading with CSS skeleton effects
* In-app Help & Documentation center covering features and configurations
* High-fidelity, slate-light professional dashboard theme with custom toggles, circular SVG charts, and shadow lifts
* Collapsible template repeater layouts with instant shortcode copy buttons
* Asynchronous AJAX form saves with bottom-right floating toast notifications styled dynamically with high-visibility status-based pastel background colors, matching borders, text, and close controls
* Configurable post types selection for indexing and recommendations
* Expose transient mutex lock TTL duration, database log row capacities, API request timeouts, LLM re-ranking temperatures, and log page sizes as editable admin settings
* Expose HTTP header request title details, background queue indexing delays, log capacity cleanup ratios, maintenance cron schedules, fallback image URL paths, and post thumbnail sizes as custom admin settings
* Dynamic prompt resetting feature allowing administrators to revert custom prompts to default JSON format instantly
* Periodic cron worker scheduling and background processing of vector embeddings and recommendations caching
* Staged cron worker execution enforcing fallback matching until vector database indexing is fully complete
* Inline fallback cron runner executing background tasks on page loads if scheduled cron executions are overdue
* Configurable ranking source fields choosing Title, Excerpt, and/or Content as prompt context for LLM re-ranking
* Extensibility filters `pishtop_ai_post_text` for raw match text and `pishtop_ai_recommendations_transient_key` for recommendation cache keys
* Dynamic WooCommerce session resolution overriding generic titles for Cart, Checkout, and Thank You pages with actual cart/order items
* Dynamic user-isolated transient keys utilizing cart hashes and order IDs preventing cross-user cache leakage on WooCommerce pages
* Frontend suggestions lazy loading utilizing Intersection Observer to trigger requests only when viewport visibility threshold is met
* Dynamic count cache optimization fetching larger recommendation pools once and slicing dynamically to prevent redundant API hits for smaller count requests
* Hybrid AI + Fallback recommendation engine filling count requests exceeding configured Max AI count settings with native fallback items, ensuring AI items stay on top with independent sorting
* WooCommerce out-of-stock catalog visibility exclusion filtering dynamically in SQL candidates and fallback queries
* Active Recommendations dashboard stats card displaying the count of posts with cached transient recommendations
* Robust native fallback matching using recent posts of the configured Target Post Type Filter
* Cache-miss background ranking checks ensuring pre-cached recommendations are served directly from transients even under active cron workers
* Mandatory templates validation in JavaScript: enforces non-empty Wrapper HTML and Item HTML, and verifies Wrapper HTML contains `{{items}}` prior to form submission
* Conditional metadata placeholders: supports single or fallback placeholders like `{{meta:custom_key | {{title}} }}` evaluating recursively from outside-in
* Embedding-only matching mode: optionally bypasses OpenRouter LLM re-ranking entirely to save cost and increase performance
* Configurable similarity threshold: allows filtering out match candidates below a certain similarity percentage (0-100%) in the embedding-only phase
* Configurable caching toggle: allows bypassing the transient cache to perform real-time recommendation calculations on every page load.
* WooCommerce 11.1.0 feature compatibility declarations for High-Performance Order Storage (HPOS / `custom_order_tables`) and Cart & Checkout Blocks (`cart_checkout_blocks`) via `before_woocommerce_init`
* Enhanced WooCommerce endpoint resolution supporting both `is_wc_endpoint_url( 'order-received' )` and `get_query_var( 'order-received' )` across classic and block checkout templates
* Variation-aware cart transient cache keys incorporating product and variation IDs to prevent recommendation cache collisions
* Live WooCommerce product catalog visibility checks preventing private, draft, or hidden items from rendering in frontend suggestion markup
* Decoupled model architecture: separates configured models from active in-use models (`active_embedding_model` and `active_ranking_model`), ensuring saving plugin settings never resets or wipes existing embeddings or recommendation transients
* Manual model reset and background indexing controls: dedicated admin actions ("Reset & Re-index Embeddings" and "Reset & Re-rank Recommendations") that update the active model, purge outdated data, and schedule background WP-Cron workers on demand
* Dynamic pending model change banners: visual notices in the admin dashboard alerting administrators when a new model has been selected, with one-click reset buttons

## Verification Commands
* Settings save and model decouple verification:
  `php -f scratch/test_settings_and_models.php`
* Standalone similarity and syntax check:
  `php -f ../test-standalone.php`
* PHP syntax lint check:
  `python -c "import subprocess, glob; [subprocess.run(['php', '-l', f], check=True) for f in glob.glob('**/*.php', recursive=True)]"`
