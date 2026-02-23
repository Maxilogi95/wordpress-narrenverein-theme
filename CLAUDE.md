# Narrenverein WordPress Theme — Developer Notes

## Overview
Generic WordPress theme for schwäbisch-alemannische Fasnet Narrengruppen.
Dark dramatic aesthetic. Fully reusable — all group-specific content via admin settings.

## Naming Conventions
- **Text domain:** `narrenverein`
- **PHP function/option prefix:** `narrenverein_`
- **CSS class prefix:** `nv-`
- **JS variable prefix:** `narrenverein`
- **Admin page slug:** `narrenverein-einstellungen`
- **Admin hook:** `appearance_page_narrenverein-einstellungen`

## Architecture
- `declare(strict_types=1)` in every PHP file
- All logic in `inc/` files, autoloaded in `functions.php`
- `get_template_part()` for all reusable template sections
- No ACF, no Gutenberg blocks, no external frameworks
- Vanilla JS only, deferred, conditionally enqueued per template

## Custom Post Types
- `events` → archive slug `/termine/`
- `gallery` → archive slug `/galerie/`
- Taxonomy: `event_type` (for events CPT)

## Key Options Keys
All prefixed `narrenverein_`:
- `group_name`, `group_tagline` — used throughout in place of hardcoded names
- `hero_image_id`, `hero_h1`, `hero_subline`, `hero_btn1_*`, `hero_btn2_*`
- `impressionen_images` — JSON array of up to 6 attachment IDs
- `haes_bestandteile` — JSON repeater array for Häs components
- `osm_lat`, `osm_lng` — OpenStreetMap coordinates

## Häs Bestandteile Repeater
- `<template id="bestandteil-tpl">` in options.php
- `admin.js` clones and serializes to JSON → hidden input `narrenverein_haes_bestandteile`
- Sanitized via `narrenverein_sanitize_haes_bestandteile()` in helpers.php

## Fonts
Self-hosted in `assets/fonts/`. Font files (woff2) must be downloaded:
- Cinzel: https://gwfh.mranftl.com/fonts/cinzel?subsets=latin
- Source Sans 3: https://gwfh.mranftl.com/fonts/source-sans-3?subsets=latin

Required files:
- `cinzel-v23-latin-regular.woff2`
- `cinzel-v23-latin-700.woff2`
- `source-sans-3-v15-latin-regular.woff2`
- `source-sans-3-v15-latin-700.woff2`

## WP Setup Checklist
| Page | Slug | Template |
|---|---|---|
| Startseite | `startseite` | (front page, no template) |
| Über uns | `ueber-uns` | Über uns |
| Das Häs | `haes` | Das Häs |
| Mitmachen | `mitmachen` | Mitmachen |
| Kontakt | `kontakt` | Kontakt |
| Impressum | `impressum` | Impressum |
| Datenschutzerklärung | `datenschutzerklaerung` | Datenschutzerklärung |

- Settings > Reading → Static front page → Startseite
- Settings > Permalinks → `/%postname%/`
- Appearance > Menus: Hauptnavigation + Footer-Navigation
- Appearance > Narrenverein Einstellungen: fill all sections A–L

## Color Tokens
```css
--color-bg:      #0F0C09   /* near-black warm */
--color-primary: #8B1A1A   /* deep Fasnet red */
--color-accent:  #C8922A   /* warm gold */
--color-text:    #F0EBE1   /* warm off-white */
```
Override via Customizer (Appearance > Customize > Narrenverein > Farben).

## OSM Consent
- Storage key: `narrenverein_osm_consent` (localStorage)
- Enqueued only on Kontakt template
- No data sent to OSM until user clicks "Karte anzeigen"

## DSGVO
- Zero external HTTP requests (fonts self-hosted, no Google Fonts, no CDN)
- No analytics or tracking scripts
- Contact form: `wp_mail()` only, no DB writes
- OSM: consent gate before any external requests
