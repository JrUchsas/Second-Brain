---
name: SecondBrain.ai
description: Zettelkasten index card and brass-tabbed archival slipbox design system for SecondBrain.ai
colors:
  vermilion-stamp: "#C73827"
  vermilion-stamp-hover: "#A92D1F"
  vermilion-stamp-dark: "#E05240"
  brass-tab: "#D8780D"
  brass-tab-mid: "#E7A95C"
  brass-tab-border: "#853E0D"
  slipbox-stone: "#EBEADB"
  slipbox-stone-deep: "#DFDCC9"
  rag-card: "#F7F6EE"
  rag-card-inset: "#F1EFE4"
  carbon-ink: "#0C0C0B"
  graphite-body: "#3E3E3B"
  ash-muted: "#6A6962"
  hairline-rule: "#CBC8BA"
  hairline-strong: "#9E9B8E"
  carbon-desk: "#141412"
  carbon-card: "#1C1B18"
  carbon-elevated: "#24231E"
  carbon-rule: "#35332C"
  warm-chalk: "#F4F3EB"
typography:
  display:
    fontFamily: "Heebo, system-ui, sans-serif"
    fontSize: "3.15rem"
    fontWeight: 700
    lineHeight: 1.04
    letterSpacing: "-0.025em"
  headline:
    fontFamily: "Heebo, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 700
    lineHeight: 1.15
    letterSpacing: "-0.025em"
  title:
    fontFamily: "Heebo, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.35
    letterSpacing: "-0.015em"
  body:
    fontFamily: "\"Libre Caslon Text\", Georgia, serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.75
    letterSpacing: "0em"
  label:
    fontFamily: "\"Fira Code\", ui-monospace, monospace"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.4
    letterSpacing: "0.08em"
rounded:
  xs: "4px"
  sm: "5px"
  md: "6px"
  lg: "8px"
  xl: "10px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  "2xl": "48px"
components:
  button-primary:
    backgroundColor: "{colors.vermilion-stamp}"
    textColor: "{colors.rag-card}"
    rounded: "{rounded.sm}"
    padding: "10px 20px"
  button-primary-hover:
    backgroundColor: "{colors.vermilion-stamp-hover}"
  button-secondary:
    backgroundColor: "{colors.rag-card}"
    textColor: "{colors.carbon-ink}"
    rounded: "{rounded.sm}"
    padding: "10px 18px"
  card-index:
    backgroundColor: "{colors.rag-card}"
    textColor: "{colors.carbon-ink}"
    rounded: "{rounded.xl}"
    padding: "24px 28px"
  tab-brass-active:
    backgroundColor: "{colors.brass-tab-mid}"
    textColor: "{colors.carbon-ink}"
    rounded: "{rounded.md}"
    padding: "8px 16px"
  chip-tag:
    backgroundColor: "{colors.rag-card-inset}"
    textColor: "{colors.graphite-body}"
    rounded: "{rounded.xs}"
    padding: "3px 8px"
  input-field:
    backgroundColor: "#FCFBF6"
    textColor: "{colors.carbon-ink}"
    rounded: "{rounded.xs}"
    padding: "10px 12px"
---

# Design System: SecondBrain.ai

## Overview

**Creative North Star: "The Brass-Tabbed Slipbox"**

SecondBrain.ai rejects the weightless purple-glow dark SaaS dashboard in favor of a physical Zettelkasten filing cabinet rendered for modern knowledge work. Raw unstructured notes arrive like torn pocket slips and settle into numbered, hairline-ruled rag-stock index cards cataloged with stamped vermilion identifiers (`CARD #042`) and notched brass drawer dividers.

Every interface honors both speed of capture and permanence of reading: workspace tables pair compact, tabular catalog controls with calm ~68ch serif reading columns in `Libre Caslon Text`. In evening sessions, the workspace shifts onto a matte carbon desk (`#141412` and `#1C1B18`) without reverting to generic blue-slate surfaces.

**Key Characteristics:**
- Archival paper ground (`paper-ground.png` seamless grain over `#EBEADB`) paired with ruled ivory index card stock (`#F7F6EE`).
- Single bold vermilion stamp accent (`#C73827` light / `#E05240` dark) strictly reserved for primary actions and card IDs.
- Physical brass divider tabs (`#E7A95C` / `#D8780D`) acting as drawer switchers on the landing mechanism and notebook filters in the workspace.
- Three self-hosted typefaces (`Heebo`, `Libre Caslon Text`, `Fira Code`) with zero external font CDNs.

## Colors

The palette pairs warm unbleached rag paper and archival stone neutrals with tactile vermilion ink and burnished brass tabs, plus an evening carbon desk theme (`dark` class).

### Primary
- **Vermilion Stamp** (`{colors.vermilion-stamp}`): Used for primary call-to-action buttons (`Get Started`, `Capture Note`, `Process with AI`), card catalog stamps (`CARD #042`), active focus outlines, and destructive confirmations (`#9E2B1E`). Dark-desk mode brightens this to **Vermilion Dark** (`{colors.vermilion-stamp-dark}`) to maintain ≥4.5:1 contrast.

### Secondary
- **Brass Tab** (`{colors.brass-tab}`) & **Brass Mid** (`{colors.brass-tab-mid}`): Used exclusively on physical notebook filter tabs, active navigation bottom rules, pinning states, and the hero slipbox rail (`1.25px` borders in `{colors.brass-tab-border}`).

### Neutral
- **Slipbox Stone** (`{colors.slipbox-stone}`): Base canvas across landing and light workspace surfaces, layered under a 220x220 seamless fibrous grain texture.
- **Rag Card** (`{colors.rag-card}`): Primary card stock background with subtle horizontal index rules (`28px` pitch in `#E6E3D6`).
- **Carbon Ink** (`{colors.carbon-ink}`): Display headings, primary titles, and active controls on light surfaces; pairs with **Graphite Body** (`{colors.graphite-body}`) and **Ash Muted** (`{colors.ash-muted}`).
- **Carbon Desk** (`{colors.carbon-desk}`) & **Carbon Card** (`{colors.carbon-card}`): Dark-mode desk and index-card equivalents paired with **Warm Chalk** (`{colors.warm-chalk}`) prose and `#9A9688` muted metadata (≥4.5:1 contrast).

### Named Rules
**The One Stamp Rule.** Vermilion (`#C73827`) marks primary actions and canonical catalog IDs only; secondary actions stay in quiet paper outlines so the focal trigger never competes with chrome.

## Typography

**Display Font:** Heebo (self-hosted WOFF2, weight 700, fallback sans-serif)
**Body Font:** Libre Caslon Text (self-hosted WOFF2, weights 400 & 700, fallback Georgia serif)
**Label/Mono Font:** Fira Code (self-hosted WOFF2, weights 400–700, fallback monospace)

**Character:** Tight, unvarnished grotesque headings (`Heebo`) establish clear index structure, while high-contrast bookish prose (`Libre Caslon Text`) rewards sustained reading inside cards and Markdown views; `Fira Code` is reserved strictly for card IDs, raw unstructured note drafts, `#tag` labels, code snippets, and tabular word/note counts.

### Hierarchy
- **Display** (`700`, `3.15rem` / proportional `cqw` hero scale, `1.04` line-height, `-0.025em` tracking): Landing hero statement (`Rough Notes In. Indexed Knowledge Out.`).
- **Headline** (`700`, `2.25rem`, `1.15` line-height, `-0.025em` tracking): Section titles and archival drawers.
- **Title** (`700`, `1.125rem`, `1.35` line-height): Card titles on index cards, workspace headers, and pipeline stages.
- **Body** (`400`, `1rem`, `1.75–1.78` line-height): Summaries, prose, and Markdown note bodies constrained to a comfortable `65–72ch` measure (`max-w-[68ch]`).
- **Label** (`500`, `0.75rem`, `0.08em` tracking, uppercase where catalog meta): Header field stamps (`CARD #042`, `INPUT // UNSTRUCTURED SLIP`) and `#tag` ledger chips.

### Named Rules
**The Honest Monospace Rule.** Use `Fira Code` only for identifiers, tags, status stamps, code, and tabular counts (`font-variant-numeric: tabular-nums`), never as decorative chrome around narrative copy.

## Layout

The landing hero operates within a `1344x756` proportional stage (`aspect-ratio: 16/9`, `max-width: 1600px`) scaled via container query units (`cqw`) on desktop (`> 900px`) and collapses gracefully into a single-column vertical flow at `≤ 900px`. Below the fold and inside the authenticated workspace, content sits inside centered `1120px–1280px` (`max-w-7xl` / `max-w-4xl`) containers with `24px–32px` outer padding, `24px` card grids (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3`), and generous vertical breathing room (`py-10`).

## Elevation & Depth

Surfaces establish hierarchy primarily through crisp `1px` hairline borders (`#9E9B8E` / `#CBC8BA` on light paper, `#35332C` on dark desk), alternating tonal fills (`#EBEADB` ground -> `#F7F6EE` card -> `#F1EFE4` inset strip), and horizontal index rules rather than heavy drop shadows. Primary physical index cards and modals carry a single grounded offset shadow to lift them cleanly off the stone surface.

### Shadow Vocabulary
- **Index Card Lift** (`box-shadow: 0 12px 28px rgba(24, 24, 27, 0.08)`): Applied to primary ruled cards, drawers, auth slips, and the graph frame.
- **Workspace Card Rest** (`box-shadow: 0 8px 20px rgba(24, 24, 27, 0.06)`): Subtle card separation inside the multi-column notes grid.
- **Modal Overlay Lift** (`box-shadow: 0 18px 40px rgba(24, 24, 27, 0.20)`): Dialogs (`Create New Notebook`, `Manage Notebook`) over `bg-carbon/60`.

### Named Rules
**The Hairline First Rule.** Card boundaries rely on crisp `1px` borders and contrasting paper stocks; colored neon halos and zero-offset drop glows are prohibited.

## Shapes

All interactive controls, index cards, and form fields favor subtle mechanical corners (`4px–10px` radius) rather than full capsules (`rounded-full` pills are absent from interactive chrome and cards, reserved only for tiny `6px–10px` status dots). Top index divider tabs use a perspective-tilted trapezoidal tab silhouette (`::before`) above a solid `12px` brass rail on desktop and crisp bordered folder tabs on mobile.

## Components

### Buttons
- **Shape:** Subtle rectangular radius (`4px–5px`), `whitespace-nowrap`.
- **Primary:** Solid `{colors.vermilion-stamp}` fill with warm ivory text (`#FAF7F0`), `10px 20px` padding, shifting to `{colors.vermilion-stamp-hover}` on hover and translating `-1px` on primary landing links.
- **Secondary / Outline:** `{colors.rag-card}` fill with `1px solid #9E9B8E` stroke and `{colors.carbon-ink}` text, shifting to `#EFECE0` on hover.

### Chips
- **Style:** `#tag` and catalog chips (`rounded.xs`, `11.5px` `Fira Code`, `{colors.rag-card-inset}` fill, `1px solid #CBC8BA` border).
- **State:** Hover transitions border and text to `{colors.vermilion-stamp}`; no pill badges for tags.

### Cards / Containers
- **Corner Style:** `8px–10px` crisp corners (`rounded-lg`).
- **Background:** Horizontal `28px`-spaced index rules (`#E6E3D6` light / `rgba(255,250,232,0.05)` dark) over `#F7F6EE` / `#1C1B18`, paired with a `1px` top metadata strip for `CARD #ID` and status stamps.

### Inputs / Fields
- **Style:** Crisp `1px solid #BDBAA9` (`dark:border-desk-rule`) stroke, warm cream fill (`#FCFBF6` / `#141412`), `4px` radius, `Fira Code` monospace for raw Markdown note capture/edit areas and `Heebo` for titles/search.
- **Focus:** Shifts border and 2px focus ring cleanly to `{colors.vermilion-stamp}`.

### Navigation
- **Style:** Top bar grounded on `{colors.rag-card}` (`64px` height, bottom hairline `#9E9B8E`), crisp brain line SVG mark (`1.6px` stroke), active route indicated by a `2px` bottom brass border (`{colors.brass-tab}`), single-click theme switcher, and `Capture Note` vermilion action button; collapses to a responsive drawer below `640px`.

## Do's and Don'ts

### Do:
- **Do** preserve `1px` hairline borders and horizontal card ruling (`28px` pitch) as the structural skeleton of cards and drawers.
- **Do** self-host `Heebo`, `Libre Caslon Text`, and `Fira Code` from `/fonts/*.woff2` without external font network requests.
- **Do** keep dark-mode muted text at `#9A9688` or lighter on `#1C1B18` so contrast stays ≥4.5:1 across placeholders and empty states.
- **Do** pair inline crisp hairline SVGs (`1.6px–2px` stroke) consistently across navigation, empty states, and controls.

### Don't:
- **Don't** apply gradient text (`bg-clip-text`), blurred neon halo blobs, or side accent stripes to cards or logos.
- **Don't** use Unicode emojis (`📚`, `🕸️`, `🔍`, `💡`) in place of drawn SVG icons.
- **Don't** invent placeholder customer testimonials, fake metrics, or pricing tiers not supported by `PRODUCT.md`.
