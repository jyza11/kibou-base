# CLAUDE.md

Read [AGENTS.md](AGENTS.md) first — it is the source of truth for this repo.

Task list and local-dev commands: [README.md](README.md).

Quick orientation:
- The deliverable is `jsd-theme/` — a classic PHP WordPress theme for a Japanese staffing
  company. No build step.
- Active task: move hardcoded content out of `front-page.php:10-43` into the WordPress admin.
- Local dev: `npx @wordpress/env start` (real MySQL, port 8888) or
  `npx @wp-playground/cli@latest start --path=jsd-theme --port=8881 --php=8.2` (fast, SQLite).
- Do security testing on wp-env only. Playground uses SQLite and gives misleading results.
