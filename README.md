# Digitalkompetenz.nrw — WordPress theme

Block theme for the Digitalkompetenz.nrw landing page. The repository root is the theme directory (`dk-theme`); `docker-compose.yml` and this file are only used for local development and are ignored by WordPress.

## Deploying the theme

Two options, both without a build step.

**A — WordPress pulls from GitHub** (Git Updater, WP Pusher or similar): point the plugin at `orca-nrw/digitalkompetenz-nrw`, branch `main`. The `GitHub Theme URI` header in `style.css` is already set. Updates are triggered from the WordPress admin.

**B — Volume mount:** clone the repository next to your `docker-compose.yml` and add one volume to the `wordpress` service:

```yaml
volumes:
  - ./digitalkompetenz-nrw:/var/www/html/wp-content/themes/dk-theme
```

Updates: `git pull` inside the cloned directory.

In both cases, activate **DK Theme** under Design → Themes. Make sure `/var/www/html` (or at least `wp-content`) is a persistent volume so uploads and plugins survive container recreation.

## Local development

Requires Docker.

```bash
docker compose up -d
```

Open `http://localhost:8080`, run the WordPress installer, then activate **DK Theme** under Design → Themes. Set `WP_PORT` in a `.env` file to use a different port.

## Layout

```
style.css          theme header
theme.json         design tokens and editor settings
templates/         block templates
parts/             header, footer
patterns/          page sections
blocks/            custom blocks
assets/            images, fonts
```
