# SecondBrain.ai — AI-Powered Personal Knowledge Base

![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=black)
![OpenAI](https://img.shields.io/badge/OpenAI-GPT--4o--mini-412991?style=for-the-badge&logo=openai&logoColor=white)
![Pest PHP](https://img.shields.io/badge/Pest_PHP-3.x-FF2D20?style=for-the-badge&logo=pest&logoColor=white)

> **SecondBrain.ai** is a Laravel 12 personal knowledge application that captures unstructured notes and turns them into structured, cross-referenced reference cards. Paste meeting notes, study material, or raw ideas and queued workers generate a concise title, executive summary, key takeaways, normalized `#tags`, and bidirectional note connections.

---

## Features

- **Asynchronous AI Enrichment**: Queued background processing via the `AnalyzeNote` job with live JSON status polling (`/notes/{note}/status`) and retry/re-analyze support:
  - Concise auto-generated **Title**
  - **Executive Summary** callout
  - **Actionable Ideas & Key Takeaways** stored separately (`ai_ideas`) without altering your Markdown prose
  - Normalized lowercase **#Tags**
- **Hybrid OpenAI & Local NLP Engine**: Integrates with OpenAI `gpt-4o-mini` (`OpenAIService`) and falls back to a typo-tolerant local multi-domain classifier when an API key is absent or rate-limited.
- **Full Note Lifecycle**:
  - **Create, Edit & Re-analyze**: Edit titles, notebooks, manual comma-separated tags, and Markdown body (`notes.edit` / `notes.update`), optionally re-queuing AI analysis.
  - **Safe Markdown Rendering & Export**: Renders Markdown notes with `Str::markdown()` (`html_input => 'strip'`, `allow_unsafe_links => false`) and downloads clean `.md` files (`notes.export`).
  - **Pinning & Deletion**: Pin priority notes (`is_pinned`) to keep them prominent and delete cards cleanly with confirmation.
- **Notebooks & Filtering**:
  - User-owned **Notebooks** with customizable names, colors, icons, note counts, and modal edit/delete management (`NotebookController`).
  - Clickable **`#tag`** filtering, **Laravel Scout** full-text search across notes and tags, pagination, and keyboard shortcuts (`/` to search, `N` to create a note).
- **Bidirectional Linking & 2D Knowledge Graph**:
  - Symmetric **auto-linking** (`note_links` kept updated in both directions via `Note::syncBidirectionalLinks()`).
  - Interactive **Vis.js Network** 2D graph (`/graph` & `/graph/data`) with notebook color-coding, notebook filter, node search, inspector card, double-click navigation, and live Light/Dark mode canvas re-theming.
- **Archival UI, Self-Hosted Typography & Theme Support**:
  - Tactile paper/carbon design system (`DESIGN.md`) with self-hosted `Heebo`, `Libre Caslon Text`, and `Fira Code` WOFF2 fonts (`public/fonts/`).
  - Persistent Light & Dark mode switching across app, auth, and graph screens (`localStorage`), plus Show/Hide password toggles on auth forms.
- **Authorization & Validation**: Scoped `NotePolicy` and `NotebookPolicy` with dedicated Form Requests enforcing resource ownership.
- **Automated Test Suite**: 41 Pest feature tests (157 assertions) covering auth, CRUD, queue dispatch, OpenAI mocking, status polling, authorization policies, notebook CRUD, tag filtering, search, Markdown export, bidirectional links, and Knowledge Graph JSON endpoints.

---

## Technology Stack

| Component | Technology | Description |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 12 | PHP 8.2+ streamlined application architecture |
| **Authentication** | Laravel Breeze | Blade & Alpine.js auth scaffolding + password visibility toggles |
| **Database** | MongoDB Atlas | Document store via `mongodb/laravel-mongodb` (`ext-mongodb`) |
| **Queue Worker** | MongoDB Queue | Asynchronous `AnalyzeNote` enrichment background jobs |
| **Search Engine** | Laravel Scout | Full-text indexing across note titles, summaries, body, and tags |
| **AI Integration** | OpenAI API / Local NLP | `gpt-4o-mini` structured JSON API with multi-domain NLP fallback |
| **Knowledge Graph** | Vis.js Network | Interactive 2D physics graph for notes, notebooks, and tags |
| **Frontend Styling** | Tailwind CSS 3.x + Vite 7 | Class-based Light/Dark mode & self-hosted font system |
| **Interactivity** | Alpine.js 3.x | Live polling, modals, shortcuts, and theme state management |
| **Testing & Style** | Pest PHP 3.x & Pint | Feature test suite and automated Laravel code formatting |

---

## Application Architecture

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── NoteController.php          # CRUD, search, pin, reanalyze, export, status polling, graphData
│   │   └── NotebookController.php      # Notebook creation, editing, deletion
│   └── Requests/                       # StoreNoteRequest, UpdateNoteRequest, Store/UpdateNotebookRequest
├── Jobs/
│   └── AnalyzeNote.php                 # Queued AI enrichment, tag sync, bidirectional link sync
├── Models/
│   ├── Note.php                        # Scout Searchable, tags, bidirectional linkedNotes, notebook
│   ├── Notebook.php                    # User notebooks with colors/icons
│   ├── Tag.php                         # Normalized tags
│   └── User.php                        # User relationships
├── Policies/
│   ├── NotePolicy.php                  # Ownership authorization for note actions
│   └── NotebookPolicy.php              # Ownership authorization for notebook actions
└── Services/
    └── OpenAIService.php               # gpt-4o-mini client + typo-correcting local NLP fallback
resources/
├── css/
│   └── app.css                         # Tailwind base + paper/carbon surface tokens & Markdown styles
├── js/
│   └── app.js                          # Alpine.js store & Light/Dark toggle
└── views/
    ├── welcome.blade.php               # Public landing page with interactive mechanism drawer
    ├── layouts/                        # app.blade.php, guest.blade.php, navigation.blade.php
    ├── auth/                           # Login, register, reset/confirm password with show/hide toggles
    ├── notes/                          # index.blade.php, create.blade.php, edit.blade.php, show.blade.php
    └── graph.blade.php                 # Interactive 2D Knowledge Graph with live theme updates
```

---

## Getting Started

### 1. Prerequisites
- **PHP**: 8.2 or higher (`ext-mongodb ^1.21 | ^2.0` enabled)
- **Composer**: 2.x
- **Node.js**: 18.x or higher & npm
- **MongoDB Atlas / MongoDB**: MongoDB URI in `.env` (`MONGODB_URI`, `MONGODB_DATABASE`)

### 2. Installation Steps

1. **Clone the repository**:
   ```bash
   git clone https://github.com/JrUchsas/Second-Brain.git
   cd Second-Brain
   ```

2. **Install dependencies, set up `.env`, migrate, and build assets**:
   `composer setup` or step-by-step:
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   npm run build
   ```
   Configure your MongoDB Atlas URI and database in `.env`:
   ```env
   DB_CONNECTION=mongodb
   MONGODB_URI="mongodb+srv://<username>:<password>@<cluster>.mongodb.net/"
   MONGODB_DATABASE=second_brain
   ```

3. **Set Up OpenAI API Key (Optional)**:
   Add your OpenAI API key to `.env`:
   ```env
   OPENAI_API_KEY=sk-proj-your-openai-api-key-here
   ```
   *(If no key is set or quota is unavailable, SecondBrain.ai falls back to its local NLP engine.)*

### 3. Running Locally

Start the Laravel server, queue listener, and Vite dev server together:

```bash
composer run dev
```

Or run each process separately:
```bash
php artisan serve
php artisan queue:listen --tries=1 --timeout=0
npm run dev
```

Then open `http://127.0.0.1:8000` in your browser.

---

## Testing & Code Quality

Run the automated Pest test suite:

```bash
php artisan test --compact
```

Format PHP files with Laravel Pint:

```bash
php vendor/bin/pint --dirty --format agent
```

---

## Design System

Visual tokens, typography scales, elevation rules, and component specs are documented in [DESIGN.md](DESIGN.md) and [.impeccable/design.json](.impeccable/design.json).

---

## Deploying to Render (Free Tier)

This repository ships with a multi-stage [Dockerfile](Dockerfile), [docker/start.sh](docker/start.sh), [.dockerignore](.dockerignore), and [render.yaml](render.yaml) configured for Render's free Docker Web Service:

1. In **MongoDB Atlas** -> **Security -> Network Access**, add **`0.0.0.0/0`** so Render's dynamic IPs can connect.
2. Push this repository to GitHub and in **Render** create a **New -> Blueprint** (using `render.yaml`) or a **New -> Web Service** with **Docker** runtime on the **Free** plan.
3. Set these Environment Variables in Render:
   - `APP_KEY`: generate locally with `php artisan key:generate --show`
   - `APP_URL`: your Render URL (e.g. `https://secondbrain-ai.onrender.com`)
   - `MONGODB_URI`: your MongoDB Atlas `mongodb+srv://...` connection string
   - `OPENAI_API_KEY`: optional (falls back to the local NLP analyzer if omitted)
4. Click **Deploy** — Render builds Vite assets + PHP 8.2 + `ext-mongodb` and checks health on `/up`.

---

## License

This project is open-source software licensed under the MIT License (`composer.json`).
