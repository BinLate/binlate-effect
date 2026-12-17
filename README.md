# Binlate Effects

WordPress plugin for snow, rain, falling flowers, Tet decorations, fireworks and gesture-triggered audio.

Requires WordPress 5.8+ and PHP 7.4+. Current version: 2.0.3.

## Installation

Create an installable ZIP from a committed revision:

```sh
git archive --format=zip --prefix=binlate-effect/ --output=../binlate-effect.zip HEAD
```

Upload through **Plugins → Add New → Upload Plugin**, activate, then open **Settings → Binlate Effects**. Git archives exclude tests, audit reports, AI configuration and local state via `.gitattributes`. Do not zip the entire working directory for installation.

The master switch controls all output. Falling effects and Tet decorations have separate switches; their saved configuration survives disabling a group. Mouse wind and particle density apply to all snow engines. Mobile density is capped. Falling effects and fireworks respect the browser's reduced-motion preference at page load. Side decorations are hidden at widths ≤1024px; bottom decorations at ≤768px. Audio starts after an interaction and provides a mute button.

Uninstalling deletes the current site's `binlate_effect_options` setting. Network-wide multisite cleanup is not implemented.

## Verification

No build step or production package dependencies are required.

```sh
php -l binlate.effect.php
php -l uninstall.php
php tests/options.php
node --check assets/admin.js
node --check assets/audio.js
node --check assets/fireworks.js
node --check assets/snow.js
node --check assets/snow2.js
node --check assets/snow3.js
```

Browser checks use Python Playwright, an installed Chromium, and jQuery from a local WordPress installation. They render actual plugin markup with minimal WordPress doubles, without accessing a site's database:

```sh
php -S 127.0.0.1:8765 -t .
# In another terminal:
python tests/browser.py --jquery /path/to/wordpress/wp-includes/js/jquery/jquery.min.js
```

This fixture checks behavior at mobile/tablet/desktop widths; it does not replace integration testing in WordPress with the site's theme, admin styles and other plugins.

See [the current audit](docs/reports/audit_2026-12-17.md) for findings and verification limits. Vendored Snow 2 and Snowstorm attribution remains in their source files.
