# Requirements

What this project must do, for the people and the coding agents who change it.
Keep it short and true; update it in the same pull request as a change it describes.

## Purpose

A starter kit for classic WordPress themes: a small, accessible theme that follows
the Theme Handbook, plus the tooling around it (coding standards, Theme Check,
automatic releases, deploys, WordPress.org pre-submission checks). `bin/rename.sh`
turns a copy into a new theme.

## Users

- Developers starting a new classic theme from it.
- Maintainers bringing an existing theme up to the standard (the
  `wp-repo-standard` Claude Code plugin copies its tooling).

## Must-have features

- Every template a classic theme needs, printing its markup through action hooks,
  so a child theme or a plugin can add to it or replace parts of it.
- Accessible markup: a skip link, landmarks, labelled navigation and a menu button
  that works with the keyboard.
- A primary and a footer menu, a sidebar widget area, a custom logo, a header image
  and a custom background.
- Block editor support: `theme.json` shared by the editor and the site, an editor
  style, and a block pattern and a block style as examples.
- No build step: it runs straight from a clone or a zip.
- Theme Check without REQUIRED or WARNING findings, and no PHP notices on any kind
  of page.
- CI on every pull request; versioned releases and changelog made automatically
  from the issues each change closes; deploys behind an on/off switch.

## Out of scope

- Plugin territory: post types, taxonomies, shortcodes, custom blocks, analytics
  and anything else that must keep working after the theme is switched.
- Block templates and the Site Editor: that is the block theme starter's job.
- A finished design or a page builder: the look is there to be replaced.
- Paid upgrades, licensing or remote updates.

## Supported versions

- WordPress 6.6 or later (`Requires at least`), tested up to the latest release.
- PHP 7.4 to 8.5 (`Requires PHP`).
- Node.js 20.19+ or 22.12+ for the JS/CSS lint; 22+ for `bin/presubmit/run.sh`.

## Dependencies and outside services

- No runtime dependencies beyond WordPress, and no bundled third-party code, fonts
  or images; Composer and npm packages are for development only and don't ship.
- It does not connect to any outside service.

## Data stored

- Nothing of its own: no options, tables, post types or scheduled events.
- WordPress stores the choices made in the Customizer (logo, header image,
  background), the menu locations and the widgets, as it does for any theme.
