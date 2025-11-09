# Repository Guidelines

## 📚 Documentation Index

This repository contains comprehensive documentation for the BISSI project:

- **[README.md](README.md)** - Project overview, quick start, and general information
- **[INSTALL.md](INSTALL.md)** - Detailed installation and configuration guide
- **[ARCHITECTURE.md](ARCHITECTURE.md)** - Technical architecture documentation
- **[CLAUDE.md](CLAUDE.md)** - Guide for working with Claude AI on this project
- **[AGENTS.md](AGENTS.md)** - This file: Development guidelines and standards

---

## Project Structure & Module Organization
The WordPress application lives entirely in `target/`, which mirrors `/var/www/html` inside the container. Custom business logic ships as plugins under `target/wp-content/plugins/bissi-*` (`includes/` for PHP orchestration, `assets/` for JS/CSS). Database seeds (`bissi.sql`, `bissi_shortened.sql`) and helper scripts (`import_bissi.php`, `bissi_importer_claude.php`) sit at `target/` root. Keep any new tooling outside `target/wp-content` unless it must run inside WordPress.

## Build, Test, and Development Commands
- `docker compose up -d` — boots MariaDB, WordPress, and Adminer; code in `target/` is live-mounted.
- `docker compose exec web wp plugin list` — confirms expected plugins (especially `bissi-*`) are active.
- `docker compose exec web wp eval-file /var/www/html/import_bissi.php` — replays the importer script for smoke tests.
- `docker compose exec web wp db import /var/www/html/bissi_shortened.sql` — loads the trimmed dataset for deterministic validation.
- `docker compose down -v` — resets containers and clears the persistent `data` volume when you need a clean slate.

## Coding Style & Naming Conventions
Follow the WordPress PHP coding standard: tab-indented blocks, `snake_case` functions/hooks, and `StudlyCaps` classes stored under `includes/`. Enqueue scripts via `assets/` and prefix handles with `bissi-` to prevent collisions. Keep file names lowercased with hyphens (`bissi-taxonomy-manager.php`). Lint locally with `php -l file.php` and favor small, filter-driven functions over large procedural blocks.

## Testing Guidelines
There is no bundled PHPUnit harness yet; rely on containerized WP-CLI checks and dataset replays. Add regression scripts under each plugin’s `tests/` folder (name files `test-*.php`) and run them with `docker compose exec web phpunit path/to/tests.php` once introduced. Cover every new validator or CPT registration with: (1) a WP-CLI smoke test, (2) a dataset import proving the validator fails/succeeds, and (3) screenshots of the corresponding UI in wp-admin. Document manual steps in the PR description.

## Commit & Pull Request Guidelines
History so far uses concise, imperative subjects (`First commit`). Keep summaries under 50 chars and elaborate in the body with context, references to SQL fixtures, and testing notes. Squash work per logical change (plugin, importer, or schema tweak). Every PR should include: purpose, affected plugin(s) or scripts, commands run (`wp eval-file`, imports, etc.), screenshots for UI tweaks, and confirmation that `docker compose up` succeeds from a clean checkout.

## Security & Configuration Tips
Secrets live only inside `docker-compose.yaml`; never commit real credentials or modify checked-in `wp-config.php` with environment-specific keys. Prefer new `.env` entries and document them here. Limit direct edits under `wp-admin/` and `wp-includes/`; extend WordPress via plugins so that upstream updates remain painless.
