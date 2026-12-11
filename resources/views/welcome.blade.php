<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SecondBrain.ai — AI-Powered Personal Knowledge Base</title>
        <style>
            @font-face {
                font-family: "Heebo";
                font-style: normal;
                font-weight: 400;
                font-display: swap;
                src: url("/fonts/heebo-latin-ext.woff2") format("woff2");
                unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF;
            }
            @font-face {
                font-family: "Heebo";
                font-style: normal;
                font-weight: 400;
                font-display: swap;
                src: url("/fonts/heebo-latin.woff2") format("woff2");
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }
            @font-face {
                font-family: "Heebo";
                font-style: normal;
                font-weight: 500;
                font-display: swap;
                src: url("/fonts/heebo-latin.woff2") format("woff2");
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }
            @font-face {
                font-family: "Heebo";
                font-style: normal;
                font-weight: 700;
                font-display: swap;
                src: url("/fonts/heebo-latin.woff2") format("woff2");
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }
            @font-face {
                font-family: "Fira Code";
                font-style: normal;
                font-weight: 400;
                font-display: swap;
                src: url("/fonts/fira-code-latin.woff2") format("woff2");
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }
            @font-face {
                font-family: "Fira Code";
                font-style: normal;
                font-weight: 500;
                font-display: swap;
                src: url("/fonts/fira-code-latin.woff2") format("woff2");
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }
            @font-face {
                font-family: "Fira Code";
                font-style: normal;
                font-weight: 600;
                font-display: swap;
                src: url("/fonts/fira-code-latin.woff2") format("woff2");
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }
            @font-face {
                font-family: "Libre Caslon Text";
                font-style: normal;
                font-weight: 400;
                font-display: swap;
                src: url("/fonts/libre-caslon-text-400-latin.woff2") format("woff2");
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }
            @font-face {
                font-family: "Libre Caslon Text";
                font-style: normal;
                font-weight: 700;
                font-display: swap;
                src: url("/fonts/libre-caslon-text-700-latin.woff2") format("woff2");
                unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
            }

            :root {
                --paper-stone: #ebeadb;
                --paper-desk: #e3e1d0;
                --rag-card: #f7f6ee;
                --ink-carbon: #0c0c0b;
                --ink-body: #1f1f1d;
                --ink-muted: #45443d;
                --stamp-vermilion: #c73827;
                --stamp-vermilion-hover: #ab2f20;
                --brass-active: #e7a95c;
                --brass-mid: #d7790f;
                --brass-border: #8a5a1b;
                --rule-hairline: #cbc8ba;
                --ease-slip: cubic-bezier(0.22, 1, 0.36, 1);

                --r-header-bar-x: 0.000%; --r-header-bar-y: 0.000%; --r-header-bar-w: 100.000%; --r-header-bar-h: 8.862%;
                --r-brand-logo-x: 4.550%; --r-brand-logo-y: 22%; --r-brand-logo-w: 17.110%; --r-brand-logo-h: 58%;
                --r-header-series-x: 37.950%; --r-header-series-y: 32%; --r-header-series-w: 24.400%; --r-header-series-h: 36%;
                --r-nav-signin-x: 75.740%; --r-nav-signin-y: 25%; --r-nav-signin-w: 5.650%; --r-nav-signin-h: 50%;
                --r-nav-cta-x: 82.350%; --r-nav-cta-y: 24%; --r-nav-cta-w: 12.500%; --r-nav-cta-h: 52%;

                --r-hero-headline-x: 27.980%; --r-hero-headline-y: 18.780%; --r-hero-headline-w: 44.050%; --r-hero-headline-h: 15.610%;
                --r-hero-subtitle-x: 29.320%; --r-hero-subtitle-y: 34.920%; --r-hero-subtitle-w: 41.370%; --r-hero-subtitle-h: 7.670%;
                --r-draft-slip-paper-x: 11.900%; --r-draft-slip-paper-y: 49.470%; --r-draft-slip-paper-w: 33.330%; --r-draft-slip-paper-h: 32.280%;
                --r-draft-label-x: 14.290%; --r-draft-label-y: 53.170%; --r-draft-label-w: 17.860%; --r-draft-label-h: 3.970%;
                --r-draft-prose-x: 14.290%; --r-draft-prose-y: 57.940%; --r-draft-prose-w: 27.980%; --r-draft-prose-h: 16.400%;
                --r-transform-arrow-x: 45.830%; --r-transform-arrow-y: 64.020%; --r-transform-arrow-w: 3.420%; --r-transform-arrow-h: 3.700%;

                --r-index-card-shell-x: 50.150%; --r-index-card-shell-y: 47.090%; --r-index-card-shell-w: 38.100%; --r-index-card-shell-h: 38.620%;

                --r-brass-rail-x: 0.000%; --r-brass-rail-y: 98.150%; --r-brass-rail-w: 100.000%; --r-brass-rail-h: 1.850%;
                --r-tab-summarize-x: 28.900%; --r-tab-summarize-y: 93.850%; --r-tab-summarize-w: 15.100%; --r-tab-summarize-h: 4.500%;
                --r-tab-tagging-x: 44.150%; --r-tab-tagging-y: 93.850%; --r-tab-tagging-w: 11.450%; --r-tab-tagging-h: 4.500%;
                --r-tab-linking-x: 55.900%; --r-tab-linking-y: 93.850%; --r-tab-linking-w: 14.150%; --r-tab-linking-h: 4.500%;
            }

            *, *::before, *::after {
                box-sizing: border-box;
            }

            ::selection {
                background: var(--stamp-vermilion);
                color: var(--rag-card);
            }

            html {
                scroll-behavior: smooth;
            }

            html, body {
                margin: 0;
                padding: 0;
                background-color: var(--paper-stone);
                background-image: url("/assets/plates/paper-ground.png");
                background-repeat: repeat;
                background-size: 220px 220px;
                color: var(--ink-carbon);
                font-family: "Heebo", sans-serif;
                -webkit-font-smoothing: antialiased;
            }

            a:focus-visible, button:focus-visible {
                outline: 2px solid var(--stamp-vermilion);
                outline-offset: 2px;
            }

            .hero-stage {
                position: relative;
                width: 100%;
                container-type: inline-size;
                aspect-ratio: 1344 / 756;
                margin: 0 auto;
                overflow: hidden;
                background-color: var(--paper-stone);
                background-image: url("/assets/plates/paper-ground.png");
                background-repeat: repeat;
                background-size: 220px 220px;
            }

            .header-bar {
                position: absolute;
                left: var(--r-header-bar-x);
                top: var(--r-header-bar-y);
                width: var(--r-header-bar-w);
                height: var(--r-header-bar-h);
                border-bottom: 1.5px solid #9e9b8e;
            }

            .brand-logo {
                position: absolute;
                left: var(--r-brand-logo-x);
                top: var(--r-brand-logo-y);
                width: var(--r-brand-logo-w);
                height: var(--r-brand-logo-h);
                display: inline-flex;
                align-items: center;
                gap: 0.74cqw;
                text-decoration: none;
                color: var(--ink-carbon);
                font-family: "Heebo", sans-serif;
                font-weight: 700;
                font-size: 1.56cqw;
                letter-spacing: -0.02em;
            }

            .brand-logo svg {
                width: 1.93cqw;
                height: 1.93cqw;
                flex-shrink: 0;
            }

            .header-series {
                position: absolute;
                left: var(--r-header-series-x);
                top: var(--r-header-series-y);
                width: var(--r-header-series-w);
                height: var(--r-header-series-h);
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: "Fira Code", monospace;
                font-size: 0.97cqw;
                font-weight: 400;
                letter-spacing: 0.015em;
                color: #2f2e28;
                white-space: nowrap;
            }

            .nav-signin {
                position: absolute;
                left: var(--r-nav-signin-x);
                top: var(--r-nav-signin-y);
                width: var(--r-nav-signin-w);
                height: var(--r-nav-signin-h);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                color: #2c2b26;
                font-family: "Heebo", sans-serif;
                font-size: 1.04cqw;
                font-weight: 400;
            }

            .nav-signin:hover {
                color: var(--ink-carbon);
                text-decoration: underline;
                text-underline-offset: 4px;
            }

            .nav-cta {
                position: absolute;
                left: var(--r-nav-cta-x);
                top: var(--r-nav-cta-y);
                width: var(--r-nav-cta-w);
                height: var(--r-nav-cta-h);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: var(--stamp-vermilion);
                color: #faf7f0;
                text-decoration: none;
                border-radius: 5px;
                font-family: "Heebo", sans-serif;
                font-size: 1.04cqw;
                font-weight: 400;
                transition: background-color 160ms var(--ease-slip), transform 160ms var(--ease-slip);
            }

            .nav-cta:hover {
                background-color: var(--stamp-vermilion-hover);
                transform: translateY(-1px);
            }

            .hero-headline {
                position: absolute;
                left: var(--r-hero-headline-x);
                top: var(--r-hero-headline-y);
                width: var(--r-hero-headline-w);
                height: var(--r-hero-headline-h);
                margin: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
                font-family: "Heebo", sans-serif;
                font-weight: 700;
                font-size: 3.87cqw;
                line-height: 1.07;
                letter-spacing: -0.025em;
                color: var(--ink-carbon);
            }

            .hero-subtitle {
                position: absolute;
                left: var(--r-hero-subtitle-x);
                top: var(--r-hero-subtitle-y);
                width: var(--r-hero-subtitle-w);
                height: var(--r-hero-subtitle-h);
                margin: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
                font-family: "Fira Code", monospace;
                font-weight: 400;
                font-size: 1.08cqw;
                line-height: 1.48;
                color: #1a1a18;
            }

            .draft-slip-plate {
                position: absolute;
                left: var(--r-draft-slip-paper-x);
                top: var(--r-draft-slip-paper-y);
                width: var(--r-draft-slip-paper-w);
                height: var(--r-draft-slip-paper-h);
                margin: 0;
            }

            .draft-slip-plate img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .draft-label {
                position: absolute;
                left: var(--r-draft-label-x);
                top: var(--r-draft-label-y);
                width: var(--r-draft-label-w);
                height: var(--r-draft-label-h);
                display: flex;
                align-items: center;
                font-family: "Fira Code", monospace;
                font-size: 0.82cqw;
                font-weight: 500;
                letter-spacing: 0.015em;
                color: #5b5951;
                white-space: nowrap;
            }

            .draft-prose {
                position: absolute;
                left: var(--r-draft-prose-x);
                top: var(--r-draft-prose-y);
                width: var(--r-draft-prose-w);
                height: var(--r-draft-prose-h);
                margin: 0;
                font-family: "Fira Code", monospace;
                font-size: 1.23cqw;
                font-weight: 400;
                line-height: 1.45;
                color: #151412;
            }

            .transform-arrow {
                position: absolute;
                left: var(--r-transform-arrow-x);
                top: var(--r-transform-arrow-y);
                width: var(--r-transform-arrow-w);
                height: var(--r-transform-arrow-h);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #8f8b81;
            }

            .transform-arrow svg {
                width: 2.53cqw;
                height: 1.34cqw;
            }

            .index-card-shell {
                position: absolute;
                left: var(--r-index-card-shell-x);
                top: var(--r-index-card-shell-y);
                width: var(--r-index-card-shell-w);
                height: var(--r-index-card-shell-h);
                background-color: var(--rag-card);
                background-image:
                    linear-gradient(to bottom, transparent 17.8%, #cbc8ba 17.8%, #cbc8ba 18.3%, transparent 18.3%),
                    repeating-linear-gradient(to bottom, transparent 0, transparent 2.06cqw, #eae7dc 2.06cqw, #eae7dc 2.13cqw);
                background-position: 0 0, 0 18.5%;
                border: 1px solid #d5d2c4;
                border-radius: 10px;
                box-shadow: 0 14px 32px rgba(24, 24, 27, 0.11);
                transition: transform 280ms var(--ease-slip), box-shadow 280ms var(--ease-slip);
            }

            .card-kicker {
                position: absolute;
                left: 4.688%;
                top: 8.219%;
                width: 57.617%;
                height: 7.534%;
                display: flex;
                align-items: center;
                font-family: "Fira Code", monospace;
                font-size: 0.82cqw;
                font-weight: 500;
                letter-spacing: 0.03em;
                color: #45443d;
                white-space: nowrap;
            }

            .card-id {
                position: absolute;
                left: 76.953%;
                top: 8.219%;
                width: 18.359%;
                height: 7.534%;
                display: flex;
                align-items: center;
                justify-content: flex-end;
                font-family: "Fira Code", monospace;
                font-size: 0.86cqw;
                font-weight: 600;
                color: var(--stamp-vermilion);
                white-space: nowrap;
                font-variant-numeric: tabular-nums;
            }

            .card-title {
                position: absolute;
                left: 4.688%;
                top: 19.863%;
                width: 68.359%;
                height: 13.014%;
                margin: 0;
                display: flex;
                align-items: center;
                font-family: "Heebo", sans-serif;
                font-size: 1.79cqw;
                font-weight: 700;
                letter-spacing: -0.02em;
                color: var(--ink-carbon);
                white-space: nowrap;
            }

            .card-summary {
                position: absolute;
                left: 4.688%;
                top: 33.562%;
                width: 89.844%;
                height: 30.137%;
                margin: 0;
                font-family: "Libre Caslon Text", serif;
                font-size: 1.08cqw;
                font-weight: 400;
                line-height: 1.92;
                color: #1c1b18;
            }

            .card-tag {
                position: absolute;
                top: 66.781%;
                height: 8.562%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: #f4f3eb;
                border: 1px solid #cbc8ba;
                border-radius: 4px;
                font-family: "Fira Code", monospace;
                font-size: 0.89cqw;
                font-weight: 400;
                letter-spacing: -0.02em;
                color: #24231f;
                text-decoration: none;
            }

            .card-tag-1 {
                left: 6.445%;
                width: 21.289%;
            }

            .card-tag-2 {
                left: 29.102%;
                width: 11.719%;
            }

            .card-links {
                position: absolute;
                left: 4.688%;
                top: 80.137%;
                width: 33.203%;
                height: 8.219%;
                margin: 0;
                display: flex;
                align-items: center;
                font-family: "Fira Code", monospace;
                font-size: 0.89cqw;
                font-weight: 400;
                color: #46443e;
                white-space: nowrap;
                font-variant-numeric: tabular-nums;
            }

            .brass-rail {
                position: absolute;
                left: var(--r-brass-rail-x);
                top: var(--r-brass-rail-y);
                width: var(--r-brass-rail-w);
                height: var(--r-brass-rail-h);
                background-color: var(--brass-active);
                border-top: 1.5px solid var(--brass-border);
                z-index: 1;
            }

            .divider-tab {
                position: absolute;
                top: var(--r-tab-summarize-y);
                height: var(--r-tab-summarize-h);
                padding-top: 4px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-family: "Heebo", sans-serif;
                font-size: 1.04cqw;
                font-weight: 500;
                letter-spacing: -0.01em;
                color: var(--ink-carbon);
                text-decoration: none;
                background: transparent;
                border: none;
                cursor: pointer;
                z-index: 2;
                transition: transform 200ms var(--ease-slip);
            }

            .divider-tab::before {
                content: "";
                position: absolute;
                inset: 0;
                border: 1.25px solid var(--brass-border);
                border-bottom: none;
                border-radius: 6px 6px 0 0;
                transform: perspective(85px) rotateX(18deg);
                transform-origin: bottom center;
                z-index: -1;
                transition: background-color 180ms var(--ease-slip);
            }

            .tab-summarize {
                left: var(--r-tab-summarize-x);
                width: var(--r-tab-summarize-w);
            }

            .tab-tagging {
                left: var(--r-tab-tagging-x);
                width: var(--r-tab-tagging-w);
            }

            .tab-linking {
                left: var(--r-tab-linking-x);
                width: var(--r-tab-linking-w);
            }

            .divider-tab[data-active="true"]::before {
                background-color: var(--brass-active);
            }

            .divider-tab[data-active="false"]::before {
                background-color: var(--brass-mid);
            }

            .divider-tab[data-active="false"]:hover {
                transform: translateY(-2px);
            }

            /* Below-the-fold Zettelkasten Catalog Sections */
            .slipbox-band {
                background-color: #dfdcc9;
                border-bottom: 1.5px solid #9e9b8e;
                padding: 56px 24px 64px;
            }

            .container {
                max-width: 1120px;
                margin: 0 auto;
            }

            .drawer-panel {
                display: grid;
                grid-template-columns: 1.15fr 1fr;
                gap: 32px;
                align-items: start;
                background-color: var(--rag-card);
                border: 1px solid #c5c2b2;
                border-radius: 10px;
                padding: 36px;
                box-shadow: 0 12px 28px rgba(24, 24, 27, 0.08);
                animation: cardSettle 260ms var(--ease-slip);
            }

            @keyframes cardSettle {
                from {
                    opacity: 0.72;
                    transform: translateY(6px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .drawer-panel[hidden] {
                display: none;
            }

            .drawer-title {
                margin: 0 0 12px;
                font-family: "Heebo", sans-serif;
                font-size: 30px;
                font-weight: 700;
                letter-spacing: -0.02em;
                color: var(--ink-carbon);
            }

            .drawer-prose {
                margin: 0 0 22px;
                font-family: "Libre Caslon Text", serif;
                font-size: 16px;
                line-height: 1.75;
                color: var(--ink-body);
                max-width: 60ch;
            }

            .drawer-facts {
                margin: 0;
                padding: 0;
                list-style: none;
                border-top: 1px solid var(--rule-hairline);
            }

            .drawer-facts li {
                display: flex;
                align-items: baseline;
                gap: 12px;
                padding: 12px 0;
                border-bottom: 1px solid #e3e0d3;
                font-size: 14.5px;
                color: var(--ink-body);
            }

            .fact-code {
                font-family: "Fira Code", monospace;
                font-size: 12px;
                font-weight: 600;
                color: var(--stamp-vermilion);
                flex-shrink: 0;
                font-variant-numeric: tabular-nums;
            }

            .drawer-specimen {
                background-color: #f6f4ea;
                background-image: repeating-linear-gradient(to bottom, transparent 0, transparent 27px, #eae7dc 27px, #eae7dc 28px);
                border: 1px solid var(--rule-hairline);
                border-radius: 8px;
                padding: 20px 22px;
            }

            .specimen-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding-bottom: 10px;
                margin-bottom: 14px;
                border-bottom: 1.5px solid var(--rule-hairline);
                font-family: "Fira Code", monospace;
                font-size: 11.5px;
                color: var(--ink-muted);
            }

            .specimen-stamp {
                color: var(--stamp-vermilion);
                font-weight: 600;
            }

            .specimen-body {
                margin: 0;
                font-family: "Fira Code", monospace;
                font-size: 13px;
                line-height: 2.15;
                color: var(--ink-carbon);
            }

            .ledger-section {
                padding: 80px 24px 64px;
            }

            .ledger-header {
                display: flex;
                flex-wrap: wrap;
                align-items: flex-end;
                justify-content: space-between;
                gap: 20px;
                margin-bottom: 32px;
            }

            .ledger-heading {
                margin: 0;
                font-family: "Heebo", sans-serif;
                font-size: 36px;
                font-weight: 700;
                letter-spacing: -0.025em;
                color: var(--ink-carbon);
            }

            .ledger-lead {
                margin: 8px 0 0;
                font-family: "Libre Caslon Text", serif;
                font-size: 16px;
                color: var(--ink-body);
                max-width: 56ch;
                line-height: 1.6;
            }

            .ledger-table {
                width: 100%;
                background-color: var(--rag-card);
                border: 1px solid #c5c2b2;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 10px 26px rgba(24, 24, 27, 0.06);
            }

            .ledger-row {
                display: grid;
                grid-template-columns: 110px 1.1fr 1.6fr 170px;
                gap: 20px;
                align-items: center;
                padding: 20px 26px;
                border-bottom: 1px solid #e3e0d3;
            }

            .ledger-row:last-child {
                border-bottom: none;
            }

            .ledger-row-head {
                background-color: #efede0;
                border-bottom: 1.5px solid var(--rule-hairline);
                font-family: "Fira Code", monospace;
                font-size: 11.5px;
                font-weight: 600;
                color: var(--ink-muted);
                text-transform: uppercase;
                letter-spacing: 0.04em;
            }

            .ledger-id {
                font-family: "Fira Code", monospace;
                font-size: 12.5px;
                font-weight: 600;
                color: var(--stamp-vermilion);
                font-variant-numeric: tabular-nums;
            }

            .ledger-stage {
                font-family: "Heebo", sans-serif;
                font-size: 17px;
                font-weight: 700;
                color: var(--ink-carbon);
            }

            .ledger-desc {
                font-family: "Libre Caslon Text", serif;
                font-size: 15px;
                line-height: 1.6;
                color: var(--ink-body);
            }

            .ledger-chip {
                display: inline-flex;
                justify-self: start;
                padding: 4px 10px;
                border-radius: 4px;
                background-color: #f1efe4;
                border: 1px solid var(--rule-hairline);
                font-family: "Fira Code", monospace;
                font-size: 11.5px;
                color: var(--ink-body);
            }

            .closing-section {
                padding: 24px 24px 80px;
            }

            .closing-card {
                background-color: var(--rag-card);
                border: 1px solid #c5c2b2;
                border-radius: 10px;
                padding: 44px 40px;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 28px;
                box-shadow: 0 14px 32px rgba(24, 24, 27, 0.09);
                background-image: repeating-linear-gradient(to bottom, transparent 0, transparent 27px, #ece9dc 27px, #ece9dc 28px);
            }

            .closing-title {
                margin: 0 0 8px;
                font-family: "Heebo", sans-serif;
                font-size: 32px;
                font-weight: 700;
                letter-spacing: -0.02em;
                color: var(--ink-carbon);
            }

            .closing-copy {
                margin: 0;
                font-family: "Libre Caslon Text", serif;
                font-size: 16px;
                line-height: 1.65;
                color: var(--ink-body);
                max-width: 56ch;
            }

            .closing-actions {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 14px;
            }

            .btn-vermilion {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 12px 22px;
                border-radius: 5px;
                background-color: var(--stamp-vermilion);
                color: #faf7f0;
                font-family: "Heebo", sans-serif;
                font-size: 15px;
                font-weight: 500;
                text-decoration: none;
                transition: background-color 160ms var(--ease-slip), transform 160ms var(--ease-slip);
            }

            .btn-vermilion:hover {
                background-color: var(--stamp-vermilion-hover);
                transform: translateY(-1px);
            }

            .btn-outline {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 12px 20px;
                border-radius: 5px;
                background-color: var(--rag-card);
                border: 1px solid #9e9b8e;
                color: var(--ink-carbon);
                font-family: "Heebo", sans-serif;
                font-size: 15px;
                font-weight: 500;
                text-decoration: none;
            }

            .btn-outline:hover {
                background-color: #efede2;
            }

            .colophon {
                border-top: 1.5px solid #9e9b8e;
                padding: 24px;
                font-family: "Fira Code", monospace;
                font-size: 12px;
                color: var(--ink-muted);
            }

            .colophon-inner {
                max-width: 1120px;
                margin: 0 auto;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            @media (max-width: 900px) {
                .hero-stage {
                    aspect-ratio: auto;
                    height: auto;
                    overflow: visible;
                    padding-bottom: 0;
                }

                .header-bar,
                .brand-logo,
                .header-series,
                .nav-signin,
                .nav-cta,
                .hero-headline,
                .hero-subtitle,
                .draft-slip-plate,
                .draft-label,
                .draft-prose,
                .transform-arrow,
                .index-card-shell,
                .card-kicker,
                .card-id,
                .card-title,
                .card-summary,
                .card-tag,
                .card-links,
                .brass-rail,
                .divider-tab {
                    position: static;
                    left: auto;
                    top: auto;
                    width: auto;
                    height: auto;
                }

                .header-bar {
                    display: flex;
                    flex-wrap: nowrap;
                    align-items: center;
                    justify-content: space-between;
                    gap: 8px;
                    padding: 14px 16px;
                }

                .brand-logo {
                    font-size: 16.5px;
                    gap: 7px;
                    flex-shrink: 0;
                }

                .brand-logo svg {
                    width: 22px;
                    height: 22px;
                }

                .header-series {
                    display: none;
                }

                .nav-signin {
                    font-size: 13px;
                    margin-left: auto;
                    padding: 6px 8px;
                    white-space: nowrap;
                }

                .nav-cta {
                    font-size: 13px;
                    padding: 7px 12px;
                    white-space: nowrap;
                    flex-shrink: 0;
                }

                .hero-headline {
                    display: block;
                    font-size: 34px;
                    line-height: 1.08;
                    padding: 36px 20px 12px;
                }

                .hero-subtitle {
                    display: block;
                    font-size: 14px;
                    line-height: 1.5;
                    padding: 0 20px 28px;
                }

                .draft-slip-plate {
                    margin: 0 20px;
                    position: relative;
                }

                .draft-slip-plate img {
                    height: 210px;
                    border-radius: 6px;
                }

                .draft-label {
                    margin: -188px 36px 8px;
                    position: relative;
                    z-index: 2;
                    font-size: 11px;
                }

                .draft-prose {
                    margin: 0 36px 36px;
                    position: relative;
                    z-index: 2;
                    font-size: 14px;
                    min-height: 118px;
                }

                .transform-arrow {
                    margin: 12px auto;
                    transform: rotate(90deg);
                    width: 32px;
                    height: 32px;
                }

                .transform-arrow svg {
                    width: 28px;
                    height: 16px;
                }

                .index-card-shell {
                    margin: 8px 20px 28px;
                    padding: 18px 18px 20px;
                    background-image:
                        linear-gradient(to bottom, transparent 46px, #cbc8ba 46px, #cbc8ba 47.5px, transparent 47.5px),
                        repeating-linear-gradient(to bottom, transparent 0, transparent 27px, #e3e0d3 27px, #e3e0d3 28px);
                    background-position: 0 0, 0 48px;
                }

                .card-kicker,
                .card-id {
                    font-size: 11px;
                    display: inline-flex;
                }

                .card-id {
                    float: right;
                }

                .card-title {
                    font-size: 21px;
                    margin: 20px 0 10px;
                    white-space: normal;
                }

                .card-summary {
                    font-size: 14.5px;
                    line-height: 1.85;
                    margin-bottom: 14px;
                }

                .card-tag {
                    display: inline-flex;
                    padding: 4px 10px;
                    font-size: 12px;
                    margin: 0 6px 12px 0;
                }

                .card-links {
                    font-size: 12px;
                }

                .divider-tab {
                    display: inline-flex;
                    position: relative;
                    z-index: 1;
                    padding: 8px 12px;
                    font-size: 12.5px;
                    margin: 12px 0 12px 12px;
                    border: 1.25px solid var(--brass-border);
                    border-radius: 6px;
                    background-color: var(--brass-mid);
                }

                .divider-tab::before {
                    display: none;
                }

                .divider-tab[data-active="true"] {
                    background-color: var(--brass-active);
                    box-shadow: 0 2px 6px rgba(133, 62, 13, 0.2);
                }

                .tab-summarize {
                    margin-left: 20px;
                }

                .brass-rail {
                    height: 8px;
                    margin-top: 0;
                }

                .drawer-panel {
                    grid-template-columns: 1fr;
                    padding: 24px 20px;
                }

                .ledger-row {
                    grid-template-columns: 1fr;
                    gap: 8px;
                    padding: 16px 20px;
                }

                .ledger-row-head {
                    display: none;
                }

                .closing-card {
                    padding: 28px 22px;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after {
                    animation-duration: 0.01ms !important;
                    transition-duration: 0.01ms !important;
                    scroll-behavior: auto !important;
                }
            }
        </style>
    </head>
    <body>
        <main class="hero-stage">
            <header class="header-bar">
                <a href="{{ url('/') }}" class="brand-logo">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9.5 4.5a3 3 0 0 0-3 3v.5a2.5 2.5 0 0 0-2 2.45A2.5 2.5 0 0 0 6 12.8V14a3 3 0 0 0 3 3h1.5V4.5H9.5Z"/>
                        <path d="M14.5 4.5a3 3 0 0 1 3 3v.5a2.5 2.5 0 0 1 2 2.45 2.5 2.5 0 0 1-1.5 2.35V14a3 3 0 0 1-3 3H13V4.5h1.5Z"/>
                        <path d="M9 9.5h1.5M13.5 9.5H15M8.5 13h2M13.5 13h2"/>
                    </svg>
                    <span>SecondBrain.ai</span>
                </a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('notes.index') }}" class="nav-cta">My Notes</a>
                    @else
                        <a href="{{ route('login') }}" class="nav-signin">Sign In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nav-cta">Get Started</a>
                        @endif
                    @endauth
                @endif
            </header>

            <h1 class="hero-headline">Rough Notes In.<br>Indexed Knowledge Out.</h1>

            <p class="hero-subtitle">An AI-powered notebook that turns chaotic daily notes into interconnected, permanent reference cards.</p>

            <figure class="draft-slip-plate">
                <img src="/assets/plates/draft-slip-paper.png" alt="Raw unstructured note slip">
            </figure>

            <div class="draft-label">INPUT / UNSTRUCTURED NOTE</div>
            <p class="draft-prose">sync w/ infra team &ndash; redis cluster latency spikes around 2pm, maybe TTL too short? need cache-aside pattern + eviction policy review...</p>

            <div class="transform-arrow" aria-hidden="true">
                <svg width="34" height="18" viewBox="0 0 34 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 9h29"/>
                    <path d="m24 3 7 6-7 6"/>
                </svg>
            </div>

            <article class="index-card-shell">
                <div class="card-kicker">SECOND BRAIN SYNTHESIS // ARCHIVE</div>
                <div class="card-id">CARD #042</div>
                <h2 class="card-title">Distributed Caching Notes</h2>
                <p class="card-summary">Adopt a cache-aside pattern with staggered TTLs to eliminate afternoon Redis latency spikes. Coordinate cluster invalidation events with upstream write queues to preserve read consistency.</p>
                <span class="card-tag card-tag-1">#architecture</span>
                <span class="card-tag card-tag-2">#redis</span>
                <p class="card-links">See also: #019, #031</p>
            </article>

            <div class="brass-rail"></div>
            <button type="button" class="divider-tab tab-summarize" data-tab="summarize" data-active="true" aria-controls="panel-summarize" aria-selected="true">Instant Summarization</button>
            <button type="button" class="divider-tab tab-tagging" data-tab="tagging" data-active="false" aria-controls="panel-tagging" aria-selected="false">Smart Tagging</button>
            <button type="button" class="divider-tab tab-linking" data-tab="linking" data-active="false" aria-controls="panel-linking" aria-selected="false">Auto-Linked Notes</button>
        </main>

        <!-- Interactive Slipbox Divider Drawer -->
        <section id="slipbox-drawers" class="slipbox-band" aria-label="Core SecondBrain.ai Mechanisms">
            <div class="container">
                <div id="panel-summarize" class="drawer-panel" data-panel="summarize">
                    <div>
                        <h2 class="drawer-title">Asynchronous AI Summarization</h2>
                        <p class="drawer-prose">Paste meeting transcripts, study fragments, or rough engineering thoughts. A queued background worker distills a crisp title, two-sentence executive summary, and actionable takeaways while leaving your original Markdown prose completely untouched.</p>
                        <ul class="drawer-facts">
                            <li><span class="fact-code">QUEUE</span><span>Dispatched via <code>AnalyzeNote</code> with live dashboard polling.</span></li>
                            <li><span class="fact-code">HYBRID</span><span>Powered by OpenAI <code>gpt-4o-mini</code> with a typo-correcting local NLP fallback.</span></li>
                            <li><span class="fact-code">CLEAN</span><span>Summaries and takeaways sit in dedicated fields, never overwriting your text.</span></li>
                        </ul>
                    </div>
                    <div class="drawer-specimen">
                        <div class="specimen-head">
                            <span>JOB // AnalyzeNote.php</span>
                            <span class="specimen-stamp">STATUS: COMPLETED</span>
                        </div>
                        <p class="specimen-body">
                            title: "Distributed Caching Notes"<br>
                            summary: "Adopt cache-aside with staggered TTLs..."<br>
                            takeaways:<br>
                            &bull; Stagger TTL jitter across hot keys<br>
                            &bull; Invalidate via queued write listeners
                        </p>
                    </div>
                </div>

                <div id="panel-tagging" class="drawer-panel" data-panel="tagging" hidden>
                    <div>
                        <h2 class="drawer-title">Smart Auto-Tagging &amp; Notebooks</h2>
                        <p class="drawer-prose">Every captured note receives normalized lowercase <code>#tags</code> and can be filed into color-coded, icon-badged notebooks. Click any tag pill anywhere in your workspace to filter matching notes, or search across titles, takeaways, and tags.</p>
                        <ul class="drawer-facts">
                            <li><span class="fact-code">TAGS</span><span>Auto-generated on capture and manually editable anytime.</span></li>
                            <li><span class="fact-code">BOXES</span><span>Custom notebooks with color accents, icons, and note counts.</span></li>
                            <li><span class="fact-code">SEARCH</span><span>Laravel Scout full-text indexing across content, summaries, and tags.</span></li>
                        </ul>
                    </div>
                    <div class="drawer-specimen">
                        <div class="specimen-head">
                            <span>INDEX // Scout + Notebooks</span>
                            <span class="specimen-stamp">3 TAGS SYNCED</span>
                        </div>
                        <p class="specimen-body">
                            notebook: "Infrastructure &amp; Backend"<br>
                            tags: [#architecture] [#redis] [#laravel]<br>
                            shortcut: Press "/" to search, "N" to capture<br>
                            export: Download any card as clean .md
                        </p>
                    </div>
                </div>

                <div id="panel-linking" class="drawer-panel" data-panel="linking" hidden>
                    <div>
                        <h2 class="drawer-title">Bidirectional Links &amp; Knowledge Graph</h2>
                        <p class="drawer-prose">Notes that share topics automatically link to each other in both directions, so older cards discover newer insights too. Switch to the 2D Knowledge Graph to inspect clusters by notebook, search nodes, and jump straight into any note.</p>
                        <ul class="drawer-facts">
                            <li><span class="fact-code">LINKS</span><span>Symmetric <code>note_links</code> updated automatically whenever tags change.</span></li>
                            <li><span class="fact-code">GRAPH</span><span>Interactive Vis.js physics network colored by notebook.</span></li>
                            <li><span class="fact-code">READER</span><span>Inspect node summaries on click before opening the full note.</span></li>
                        </ul>
                    </div>
                    <div class="drawer-specimen">
                        <div class="specimen-head">
                            <span>GRAPH // /graph/data</span>
                            <span class="specimen-stamp">BIDIRECTIONAL</span>
                        </div>
                        <p class="specimen-body">
                            CARD #042 &harr; CARD #019 (shared: #redis)<br>
                            CARD #042 &harr; CARD #031 (shared: #architecture)<br>
                            edge_dedupe: undirected pair key<br>
                            filter: by notebook or node label
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How the Slipbox Pipeline Works -->
        <section class="ledger-section" aria-label="Capture to Graph Workflow">
            <div class="container">
                <div class="ledger-header">
                    <div>
                        <h2 class="ledger-heading">From fleeting thought to permanent index</h2>
                        <p class="ledger-lead">Built for developers, students, and researchers who want zero friction at capture time and reliable structure later.</p>
                    </div>
                </div>

                <div class="ledger-table">
                    <div class="ledger-row ledger-row-head">
                        <span>Step</span>
                        <span>Stage</span>
                        <span>What happens to your note</span>
                        <span>Surface</span>
                    </div>
                    <div class="ledger-row">
                        <span class="ledger-id">STEP 01</span>
                        <span class="ledger-stage">Raw Thought Capture</span>
                        <span class="ledger-desc">Paste rough Markdown, meeting notes, or study bullets with an optional notebook assignment.</span>
                        <span class="ledger-chip">/notes/create</span>
                    </div>
                    <div class="ledger-row">
                        <span class="ledger-id">STEP 02</span>
                        <span class="ledger-stage">Queued AI Distillation</span>
                        <span class="ledger-desc"><code>AnalyzeNote</code> extracts a concise title, executive summary, key takeaways, and normalized tags.</span>
                        <span class="ledger-chip">OpenAI + NLP</span>
                    </div>
                    <div class="ledger-row">
                        <span class="ledger-id">STEP 03</span>
                        <span class="ledger-stage">Bidirectional Linking</span>
                        <span class="ledger-desc">Related notes sharing tags link symmetrically so both old and new cards stay connected.</span>
                        <span class="ledger-chip">note_links</span>
                    </div>
                    <div class="ledger-row">
                        <span class="ledger-id">STEP 04</span>
                        <span class="ledger-stage">Read, Refine &amp; Explore</span>
                        <span class="ledger-desc">Read clean rendered Markdown, pin priority cards, export <code>.md</code> files, or browse the 2D graph.</span>
                        <span class="ledger-chip">/graph</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Closing CTA -->
        <section class="closing-section" aria-label="Get Started">
            <div class="container">
                <div class="closing-card">
                    <div>
                        <h2 class="closing-title">Start organizing your Second Brain.</h2>
                        <p class="closing-copy">Capture your first raw note in seconds and watch SecondBrain.ai turn it into a linked reference card.</p>
                    </div>
                    <div class="closing-actions">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-vermilion">Get Started</a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn-outline">Sign In</a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <footer class="colophon">
            <div class="colophon-inner">
                <span>SecondBrain.ai &middot; AI Personal Knowledge Base</span>
                <span>Laravel 12 &middot; OpenAI gpt-4o-mini &middot; Vis.js Network</span>
            </div>
        </footer>

        <script>
            (function () {
                const tabs = document.querySelectorAll('.divider-tab[data-tab]');
                const panels = document.querySelectorAll('.drawer-panel[data-panel]');
                if (!tabs.length || !panels.length) return;

                function activate(tabName, shouldScroll) {
                    tabs.forEach((btn) => {
                        const isActive = btn.dataset.tab === tabName;
                        btn.dataset.active = isActive ? 'true' : 'false';
                        btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    });

                    panels.forEach((panel) => {
                        panel.hidden = panel.dataset.panel !== tabName;
                    });

                    if (shouldScroll) {
                        document.getElementById('slipbox-drawers')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                }

                tabs.forEach((btn) => {
                    btn.addEventListener('click', () => activate(btn.dataset.tab, true));
                });
            })();
        </script>
    </body>
</html>
