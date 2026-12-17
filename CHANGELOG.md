# Changelog — Binlate Effects

## 2.0.3 — 2026-12-17

- Preserve enabled subgroup settings when saving with the master switch off.
- Parse WordPress-localized wind flags correctly in all three snow engines.
- Isolate Snowstorm state from `window`, preserving native browser APIs.
- Prevent Snow 2 / Snow 3 decorations from intercepting clicks or entering the accessibility tree.
- Enforce Snow 1's configured particle ceiling; suspend spawning while hidden. Avoid starting Snow 2's interval in a hidden tab.
- Normalize malformed stored/submitted options against valid fallbacks without modifying data on read.
- Remove dead comments; exclude development files and local caches from Git release archives.
- Add PHP and browser regression checks, installation instructions and a current audit report.

## 2.0.2 — 2026-08-26

Audit fixes (`docs/reports/audit_2026-08-26.md`):

- **C1** Sanitizer keeps previously saved options when form fields are missing (disabled groups no longer reset saved settings to defaults)
- **W1** Snow 3 renders on mobile (count already clamped ≤ 64 on small screens)
- **W2** Move `phao-hoa.mp3` / `nhac-tet.mp3` from `assets/images/` to `assets/audio/`
- **W3** Register `load_plugin_textdomain` for translation support
- **W4** Snow 1: single shared wind-drift animation loop instead of one rAF per particle; clean timer references
- **W5** Snow 3: remove duplicated `excludeMobile` declaration, namespace global to `binlateSnowstorm`
- **W6** Snow 2: clear interval while tab hidden; drop dead `$.animate({rotate})` call
- **S5** Audio: ignore Space/Enter keystrokes inside form fields
- Version bump + this changelog entry

## 2.0.1 — 2026-08-02

Security & feature hardening (`specs/003-binlate-effect-harden`):

- **S1** Allowlist `effect` / `couplet_style` / `bottom_style`; clamp particle count 20–200
- **S2** Cast decoration CSS widths with `absint`
- **S3** Cap density; honor `prefers-reduced-motion` and tab visibility; mobile throttle
- **S4** `uninstall.php` deletes `binlate_effect_options`
- **S5** Move fireworks/audio logic to enqueued `fireworks.js` / `audio.js`
- **S6** Plugin headers (`Requires PHP`, Text Domain, License)
- **F1** Snow 2 / Snow 3 read `count` / `wind` via `BINLATE_SNOW2` / `BINLATE_SNOW3`
- **F2** Separate `enable_falling` and `enable_decorations` toggles under master `enabled`
- **F3** Enqueue `admin.js` on settings page; sync dependent fields
- **F4** Replace identical `phao-hoa.mp3` with distinct generated firework SFX
- **F5** Remove duplicate flower PNGs and unused decoration assets
- **F6** Mute/unmute control for effect audio
- **F7** Reduce firework spawn on narrow viewports
- **F8** Keep Snow 2 / Snow 3 with attribution (no engine rewrite)
- **F9** Version bump + this changelog

## 2.0.0

- Snow 2 / Snow 3 engines, Tet decorations, fireworks, audio options
