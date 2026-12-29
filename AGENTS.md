# Instructions for coding agents

Read this before changing anything. What the theme must do is in
[REQUIREMENTS.md](REQUIREMENTS.md); how to use and set it up is in README.md.

<!-- Boilerplate only (start) -->
This repo is the boilerplate itself: the starter kit for classic themes. Changes
here reach every theme made from it, and `bin/rename.sh` must keep working on them
(CI's "Rename script" job renames a copy and tests it). `.github/scripts/`, the
release and deploy workflows and `bin/setup-github.sh` are shared with
`wordpress-plugin-boilerplate`: change them there first, then copy them here.
<!-- Boilerplate only (end) -->

## Before changing block patterns

Read `.claude/skills/wp-patterns` (registration, categories, block markup, design
tokens from `theme.json`, accessibility and translation in patterns).

## Commands

| Command | What it does |
|---|---|
| `composer install` / `npm ci` | Install the development tools |
| `composer lint` | PHP syntax of every file |
| `composer phpcs` / `composer phpcbf` | WordPress Coding Standards / fix what can be fixed |
| `composer security` | Every security finding (escaping, input, nonces, SQL) |
| `npm run lint` | JS and CSS lint |
| `composer make-pot` | Refresh the translation template in `languages/` |
| `bin/presubmit/run.sh` | Theme Check, and every kind of page opened with `WP_DEBUG` on (WordPress Playground) |
| `bin/screenshot.sh` | Render `screenshot.png` from `.wordpress-org/screenshot.svg` |

Run lint, PHPCS and `bin/presubmit/run.sh` before opening a pull request; CI runs
all of them, plus the security sniffs on the lines a change touches. There are no
unit tests and no build step.

## Layout

- `style.css`: the theme header only. `functions.php`: loads `includes/theme-init.php`,
  nothing else.
- `includes/`: the functionality, one class per file (`class-mytheme-{name}.php`), each
  required by one line in `theme-init.php`; `theme-hooks.php` holds the template hooks
  and `template-tags.php` the template tags.
- Root templates (`index.php`, `single.php`, `header.php`...): the template hierarchy.
  They call hooks; the markup is in `template-parts/`.
- `assets/css/style.css`: the styles. `assets/css/editor-style.css`: the editor's.
  `assets/js/`: scripts that ship as written.
- `theme.json`: colours, font sizes and layout widths for the editor and the site.
- `languages/`: translation template. `bin/`: developer scripts. `.github/`: CI,
  release and deploy workflows.
- `.distignore` decides what ships: anything not listed there is in the zip.

## Theme rules

- No plugin territory: post types, taxonomies, shortcodes, custom blocks, analytics
  and other features that must outlive the theme belong in a plugin.
- Escape in the templates, where the value is printed (`esc_html()`, `esc_attr()`,
  `esc_url()`, `wp_kses_post()`), translated strings included.
- Give every Customizer setting a `sanitize_callback`, and escape its value again
  when printing it. Validate and sanitize any other input, check nonces and
  capabilities on every action, prepare SQL.
- Keep `wp_head()`, `wp_body_open()` and `wp_footer()`, the skip link and
  `<main id="primary">`. Enqueue scripts and styles; never print them in a template.
- Prefix everything global with `mytheme`, and use the theme's text domain.
- Every bundled image, font or script needs a GPL-compatible licence, listed under
  Resources in `readme.txt`.

## Rules for this repo

- Every change starts with a GitHub issue, one per change, with a type label
  (`enhancement`, `bug`, `security`, `maintenance`).
- Work on a branch and open a pull request that closes the issues (`Closes #N`,
  one line each). It is squash-merged; `main` is protected.
- Releases are automatic: a merge that changes the shipped files makes one. Never
  edit the version in `style.css` or the changelog in `readme.txt` by hand; the
  changelog comes from the closed issues' titles.
- No credits to an AI tool in commits or pull requests, and never write the
  phrases that skip CI in a pull request title or body.
