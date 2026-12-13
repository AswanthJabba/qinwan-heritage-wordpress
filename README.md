# Qinwan Signature Heritage Residences — WordPress Website

Bespoke, mobile-first WordPress theme built from the official **Qinwan Digital Brochure** (44 slides) for **Qinwan Signature Heritage Residences** in Madinah, Saudi Arabia.

## Live Preview & Admin Credentials
- **Deployment Hub**: https://aswanthjabba.github.io/qinwan-heritage-wordpress/
- **Live WordPress Website (Playground)**: https://playground.wordpress.net/?blueprint-url=https://aswanthjabba.github.io/qinwan-heritage-wordpress/blueprint.json
- **Live WordPress Admin**: https://playground.wordpress.net/?blueprint-url=https://aswanthjabba.github.io/qinwan-heritage-wordpress/blueprint-admin.json
- **Username**: `admin`
- **Password**: `admin`

## Architecture & Brochure Alignment
- **Palette**: Deep Charcoal-Olive (`#33372F`), Warm Bronze-Gold (`#9A6B3C`), Champagne Gold (`#D9C3A0`), Ivory Linen (`#FBF9F5` / `#F6F2EA` / `#EFEAE4`)
- **Typography**: `Cormorant Garamond`, `Jost`, and `Amiri` (Arabic Hadith & Quranic verses)
- **Visual Identity**: Madinah one-radius arch framing (`border-radius: 999px 999px 0 0`), interconnected date-leaf geometric watermark, generous whitespace, and authentic brochure photography (including people photography from the brochure)
- **Auto-Provisioning Theme (`inc/setup.php`)**: Activating `qinwan` automatically provisions all 8 pages (`Home`, `Madinah`, `Qinwan`, `Serenity`, `Units`, `Location`, `Ownership`, `Contact Us`), sets `Home` as the static front page, assigns the 10-item Primary Navigation Menu, registers `qinwan_inquiry` CPT for reservation requests, and flushes clean `/%postname%/` permalinks.

## SEO & AI Discovery Optimization
- Custom **SEO & AI Meta Box** per page in `wp-admin`
- Rich **JSON-LD `@graph`** (`Organization`, `ApartmentComplex` / `Residence`, `Accommodation`, `WebPage`, `BreadcrumbList`, `FAQPage`)
- Dynamic endpoints: `/sitemap.xml`, `/llms.txt`, `/llms-full.txt`, and AI-friendly `/robots.txt` (`OAI-SearchBot`, `ChatGPT-User`, `PerplexityBot`, `ClaudeBot`, `Googlebot`)

## Quick Deploy to Any Live WordPress Server
1. Download [`dist/qinwan.zip`](dist/qinwan.zip) (or `docs/qinwan.zip`).
2. In your WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**, upload `qinwan.zip`, and click **Activate**.
3. The theme automatically creates all pages, menus, templates, and SEO routes.
4. Or launch locally via Docker (`docker compose up -d`) or WordPress Playground CLI (`npx @wp-playground/cli server --mount-dir ./wp-content/themes/qinwan /wordpress/wp-content/themes/qinwan --blueprint=./blueprint.json --blueprint-may-read-adjacent-files`).
