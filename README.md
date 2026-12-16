# PassGEO — Free WordPress AI Search, `/llms.txt` & AI Crawler Manager

[![License: GPLv2+](https://img.shields.io/badge/License-GPLv2%2B-blue.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
[![WordPress 6.0+](https://img.shields.io/badge/WordPress-6.0%2B-21759b.svg)](https://wordpress.org)
[![Zero Bloat](https://img.shields.io/badge/Frontend%20JS-0%20KB-emerald.svg)](https://getpassgeo.com/wordpress-geo-plugin)

A lightweight, zero-bloat GPLv2+ WordPress plugin that fixes the 3 real technical AI Search (GEO) blockers for **ChatGPT Search**, **Perplexity**, **Claude**, and **Google AI Overviews** in 30 seconds—without editing PHP theme files or paying `$199/mo` SaaS fees.

## What This Free Plugin Fixes

| Feature | What It Does | Why It Matters |
| :--- | :--- | :--- |
| **Dual-Policy AI `robots.txt`** | Explicitly allows **AI Search Citation bots** (`OAI-SearchBot`, `ChatGPT-User`, `PerplexityBot`, `Perplexity-User`, `Claude-SearchBot`, `Google-Extended`) while optionally blocking **unpaid training scrapers** (`GPTBot`, `ClaudeBot`, `CCBot`, `Bytespider`) | Prevents accidental blocking of live ChatGPT & Perplexity referrals without exposing content to unpaid model training |
| **Spec-Compliant `/llms.txt` (`text/plain`)** | Auto-generates & serves `HTTP 200 text/plain; charset=utf-8` Markdown at `/llms.txt` from your published pages & recent posts (with optional custom Markdown override) | Eliminates WordPress theme HTML soft-404 traps and satisfies Chrome Agentic Browsing & coding-agent discovery |
| **Clean `Organization` + `WebSite` JSON-LD** | Outputs valid, `wp_json_encode`-escaped Schema.org JSON-LD in `<head>` with concise brand description & `sameAs` entity profile URLs | Gives search engines & LLMs clean machine-readable entity identity without conflicting with Yoast SEO or Rank Math |

## 30-Second Installation

1. Download the latest release ZIP from **[Releases](https://github.com/dontmessdesign-hue/passgeo-wordpress-plugin/releases)** (or zip the `passgeo-ai-search-llms-txt/` folder).
2. In WordPress Admin, go to **Plugins → Add New → Upload Plugin**, upload the ZIP, and click **Activate**.
3. Open **Settings → PassGEO AI Search** to verify your live `/llms.txt`, toggle AI crawler rules, and add your `sameAs` brand profiles.

## Companion Free & Open-Source Tools

- **Free 15-Second Live AI Search Scanner (no signup)**: [getpassgeo.com](https://getpassgeo.com) — checks 15 AI crawlers, `/llms.txt`, JSON-LD syntax, SSR HTML extractability, plus a 5-second live ChatGPT/Perplexity prompt check & embeddable SVG score badge.
- **Open-Source MCP Server (Cursor / Claude Code / Windsurf)**: [dontmessdesign-hue/passgeo-mcp](https://github.com/dontmessdesign-hue/passgeo-mcp) (`npx -y github:dontmessdesign-hue/passgeo-mcp`) — dual GEO + WCAG 2.2 launch pre-flight checks right inside your IDE.
- **Need multi-page `/llms-full.txt`, FAQPage/Product `@graph` JSON-LD, Cloudflare Edge Worker, or a white-label client PDF?** Optional one-time `$29` / `$49` Fix Kits at [getpassgeo.com/pricing](https://getpassgeo.com/pricing) (zero monthly subscriptions).

## License

GPLv2 or later — built by [PassGEO](https://getpassgeo.com).
