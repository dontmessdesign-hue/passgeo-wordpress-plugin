=== PassGEO — AI Search, llms.txt & AI Crawler Manager ===
Contributors: passgeo
Tags: llms-txt, ai-seo, geo, robots-txt, schema
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Auto-generate a clean /llms.txt, configure dual-policy AI crawler rules in robots.txt, and output Organization JSON-LD for ChatGPT Search, Perplexity & Claude.

== Description ==

**PassGEO — AI Search, llms.txt & AI Crawler Manager** makes your WordPress site technically readable to modern AI answer engines (**ChatGPT Search**, **Perplexity**, **Claude**, and **Google AI Overviews**) in under 60 seconds—with zero bloat and zero theme edits.

### What This Free Plugin Does

1. **Automatic Spec-Compliant `/llms.txt` (`text/plain`)**
   - Serves a genuine `HTTP 200 text/plain; charset=utf-8` `/llms.txt` index conforming to the `llmstxt.org` specification.
   - Automatically builds your `/llms.txt` from your WordPress site title, tagline, published pages, and recent posts—or paste your own custom Markdown override.
   - Prevents common WordPress/SPA HTML soft-404 traps where `/llms.txt` accidentally renders a theme HTML page.

2. **Dual-Policy AI Crawler Rules in `robots.txt`**
   - Separates **AI Search Citation & Retrieval bots** (`OAI-SearchBot`, `ChatGPT-User`, `PerplexityBot`, `Perplexity-User`, `Claude-SearchBot`, `Claude-User`, `Google-Extended`, `Applebot-Extended`) from **unpaid foundation model training scrapers** (`GPTBot`, `ClaudeBot`, `CCBot`, `Bytespider`).
   - Appends clean rules via WordPress's native `robots_txt` filter without breaking Yoast SEO, Rank Math, or your XML sitemap.

3. **Clean `Organization` + `WebSite` Schema.org JSON-LD**
   - Outputs valid, properly escaped `Organization` and `WebSite` JSON-LD with your concise brand description and `sameAs` entity profile links (LinkedIn, GitHub, X, etc.).

4. **Lightweight & Zero External Tracking**
   - Runs 100% locally inside WordPress with zero frontend JavaScript, zero external API calls on page loads, and clean uninstall cleanup.

== Installation ==

1. Upload the `passgeo-ai-search-llms-txt` folder to `/wp-content/plugins/` (or install via **Plugins -> Add New -> Upload Plugin**).
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Visit **Settings -> PassGEO AI Search** to review your live `/llms.txt`, toggle AI crawler rules, and add your `sameAs` brand profiles.

== Changelog ==

= 1.0.0 =
* Initial release: automatic & customizable `/llms.txt` endpoint, dual-policy AI `robots.txt` rules, and `Organization` + `WebSite` JSON-LD with `sameAs` links.
