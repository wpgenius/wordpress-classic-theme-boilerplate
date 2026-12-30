# WordPress classic theme boilerplate

A starter kit for classic WordPress themes that is ready on day one: a small,
accessible theme that follows the Theme Handbook, plus the whole workflow
around it (coding standards, Theme Check, CI, automatic versioned releases and
optional deploys). Rename it with one command and start building.

[![Latest release](https://img.shields.io/github/v/release/wpgenius/wordpress-classic-theme-boilerplate)](https://github.com/wpgenius/wordpress-classic-theme-boilerplate/releases/latest)
[![Try it in your browser](https://img.shields.io/badge/WordPress_Playground-Try_it_in_your_browser-3858e9?logo=wordpress)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/wpgenius/wordpress-classic-theme-boilerplate/main/.wordpress-org/blueprints/blueprint.json)
[![CI](https://github.com/wpgenius/wordpress-classic-theme-boilerplate/actions/workflows/ci.yml/badge.svg)](https://github.com/wpgenius/wordpress-classic-theme-boilerplate/actions/workflows/ci.yml)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

Building a block theme instead? Start from
[wordpress-block-theme-boilerplate](https://github.com/wpgenius/wordpress-block-theme-boilerplate).
Building a plugin? Start from
[wordpress-plugin-boilerplate](https://github.com/wpgenius/wordpress-plugin-boilerplate).

![The theme: site title and menu, a post with its featured image, a highlighted quote and the sidebar](screenshot.png)

## What you get

**A theme you can keep, change or trim**
- Every template a classic theme needs: `index.php`, `single.php`, `page.php`,
  `archive.php`, `search.php`, `404.php`, `comments.php`, `sidebar.php`,
  `searchform.php`, `header.php` and `footer.php`, with the post markup in
  `template-parts/`.
- Accessible markup: a skip link, landmarks (header, navigation, main, aside,
  footer), labelled navigation, and a menu button for small screens that works
  with the keyboard (`aria-expanded`, Escape closes it).
- Theme supports: title tag, feed links, featured images, HTML5 markup, custom
  logo, header image and background, responsive embeds, wide alignments, block
  styles and editor styles. A primary and a footer menu, and a sidebar widget area.
- A small `theme.json` (colours, font sizes, content and wide width) shared by the
  editor and the site, a block pattern and a block style as examples.
- Output escaped late, everything prefixed, translation ready (`languages/*.pot`),
  no third-party code: one licence, GPL-2.0-or-later.
- No build step: plain PHP, CSS and one small script. It runs straight from a
  clone or a zip.

**The workflow around it**
- WordPress Coding Standards, PHP compatibility (7.4–8.5), JS/CSS lint and
  **Theme Check** (the plugin the WordPress.org theme review runs), all run on
  every pull request, plus a `WP_DEBUG` run that opens every kind of page and
  security checks on the lines the pull request changes.
- **Automatic releases:** merge a pull request and, if the theme changed, a new
  version is tagged, the changelog is written from the closed issues, and a
  zip is published. Docs-only changes don't make a release.
- **Optional deploys** to FTPS or SSH, behind an on/off switch.
- A protected `main` branch, issue-linked pull requests, Dependabot, and a
  one-command GitHub setup.
- A local WordPress in Docker, and a rename script so the first five minutes
  are easy.

**Using Claude Code?** The [wp-repo-standard](https://github.com/wpgenius/wp-repo-standard)
plugin does the setup for you: `/wp-repo-standard:new` starts a theme from this
boilerplate, and `/wp-repo-standard:adopt` brings any existing plugin or theme repo
up to the same workflow. See [With Claude Code](#with-claude-code-optional).

## Try it in your browser

[**Open the demo in WordPress Playground**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/wpgenius/wordpress-classic-theme-boilerplate/main/.wordpress-org/blueprints/blueprint.json):
a full WordPress site that runs in your browser, with the latest release active,
a menu, a sidebar and sample posts. You are logged in as admin, so you can open the
block editor and the Customizer too. The demo is described in
[`.wordpress-org/blueprints/blueprint.json`](.wordpress-org/blueprints/blueprint.json).
For your own theme, the demo works once the repo is public and has a release
(Playground downloads `releases/latest/download/<slug>.zip`).

## Requirements

- **To run the theme:** WordPress 6.6 or later and PHP 7.4 or later.
- **To start your own theme:** `git`, `perl` and the [GitHub CLI](https://cli.github.com)
  (see below).
- **For development (optional):** Composer for the PHP checks, Node 20.19+ or
  22.12+ (`.nvmrc`) for the JS/CSS lint and the Playground checks, and Docker for
  the local WordPress site.

## Start a new theme

You need `git`, `perl` (both preinstalled on macOS and Linux) and, for step 4,
the [GitHub CLI](https://cli.github.com) signed in with `gh auth login`.
The examples create a theme called **Acme Journal**; use your own names.

> **Tip:** with Claude Code, `/wp-repo-standard:new` runs all of these steps for you
> (choose "classic theme"), including the GitHub repo and its settings. See
> [With Claude Code](#with-claude-code-optional) to install it.

### 1. Get the code

Either click **Use this template** on GitHub and clone your new repo, or clone this
one and start a fresh history:

```bash
git clone https://github.com/wpgenius/wordpress-classic-theme-boilerplate.git acme-journal
```

```bash
cd acme-journal && rm -rf .git && git init -b main
```

### 2. Rename the theme

From the theme folder, run:

```bash
bin/rename.sh
```

It asks for the theme name, a one-line description and the author, suggests
everything else, shows you the result and asks before changing anything:

```
Your theme:
  Name            Acme Journal
  Folder / slug   acme-journal   (text domain: acme-journal, translation file: languages/acme-journal.pot)
  Prefix          acme_journal   (functions, hooks)   constants: ACME_JOURNAL_*
                  Acme_Journal_*   (classes, in includes/class-acme-journal-*.php)
                  acme-journal-*   (script and style handles, pattern names, block styles)
  Version         reset to 1.0.0, changelog emptied
```

It renames every function, class (and its file), constant, handle, pattern,
block style and text domain, fills in the `style.css` header and the copyright lines, and resets the
version to 1.0.0. The slug comes from the theme name, as WordPress.org requires
(Theme Check compares them), so name the repo and the theme folder after it.

You can also pass everything at once, e.g. for scripts:

```bash
bin/rename.sh "Acme Journal" --author "Acme Inc" --author-uri https://example.com --github acme/acme-journal --yes
```

See `bin/rename.sh --help` for every option. Afterwards, read through `style.css`
and `readme.txt`, fill in `REQUIREMENTS.md`, draw your own screenshot (see
[Screenshot](#screenshot)), and replace this README with your own.

### 3. Run it locally

The theme runs straight from the checkout; nothing to build. To get a WordPress
site for it, see [Local development](#local-development). You can also clone
straight into an existing site's `wp-content/themes/` folder.

### 4. Publish to GitHub and apply the repo settings

```bash
git add -A && git commit -m "Start Acme Journal from wordpress-classic-theme-boilerplate"
```

```bash
gh repo create acme-journal --private --source=. --push
```

```bash
bin/setup-github.sh
```

GitHub templates and clones copy files only, so `bin/setup-github.sh` applies the
settings once: squash-only merges, the release labels (`release:minor`, `release:major`,
`release:skip`, `changelog:skip`) and type labels (`security`, `enhancement`, `bug`,
`fix`, `maintenance`), `DEPLOY_ENABLED=false`, and a "Protect main" ruleset. The
ruleset requires PRs with a linked issue and passing CI, and lets repo admins and
the release workflow (through a `release-bot` deploy key it creates) bypass it (see
[How changes ship](#how-changes-ship)). It needs admin rights on the repo and is
safe to re-run.

> **Private repo on a free GitHub plan?** GitHub enforces rulesets on private
> repos only on paid plans (Pro, Team or Enterprise). On a free plan the script
> stops at the ruleset step and says so; everything else is applied. Use a
> public repo or a paid plan to protect `main`.

The first push to `main` publishes **v1.0.0** ("Initial release") with the theme
zip; the version comes from the `style.css` header you reset in step 2. From then
on, every change follows the flow below: open an issue, branch, PR, merge.

## Local development

**WordPress in Docker** (mounts this repo as the theme):

```bash
cp .env.example .env
```

```bash
docker compose up -d
```

WordPress runs at http://localhost:8000 and phpMyAdmin at http://localhost:8080;
activate the theme under Appearance → Themes. Change `WP_HTTP_PORT` /
`PMA_HTTP_PORT` in `.env` if those ports are taken.

**Code checks** (Composer and npm are for development tools only):

```bash
composer install
```

| Command | What it does |
|---|---|
| `composer lint` | PHP syntax check |
| `composer phpcs` / `composer phpcbf` | WordPress Coding Standards (check / auto-fix) |
| `composer security` | Every security finding: escaping, input validation and sanitizing, nonces, prepared SQL (`phpcs-security.xml.dist`). For reviews; CI checks only the lines a change touches |
| `composer make-pot` | Regenerate `languages/*.pot` |
| `npm ci` then `npm run lint` | JS and CSS lint (`@wordpress/scripts`) |
| `bin/presubmit/run.sh` | Theme Check, then a `WP_DEBUG` run on the lowest and newest PHP that opens every kind of page, in WordPress Playground (no Docker). See [Submitting to WordPress.org](#submitting-to-wordpressorg) |
| `bin/screenshot.sh` | Render `screenshot.png` from `.wordpress-org/screenshot.svg` with headless Chrome |

**Claude Code skills.** [`.claude/skills/`](.claude/skills/) holds the block
patterns skill from [WordPress/agent-skills](https://github.com/WordPress/agent-skills),
which Claude Code loads in this repo. A monthly workflow opens a pull request when it
changes upstream. It is not part of the theme zip.

**For people and coding agents.** [`REQUIREMENTS.md`](REQUIREMENTS.md) says what the
theme must do (purpose, users, features, out of scope, versions, services, data);
[`AGENTS.md`](AGENTS.md) gives agents the commands, the layout, the theme rules and the
repo rules, and `CLAUDE.md` points Claude Code to it. `bin/rename.sh` gives your theme a
`REQUIREMENTS.md` to fill in. None of them ship.

## Theme structure

Root files hold no code of their own: `functions.php` only loads
`includes/theme-init.php`, `style.css` only holds the theme header, and the
templates call hooks. The functionality lives in `includes/`, one class per job.

```
style.css                    theme header only (name, version, requirements, tags)
functions.php                loads includes/theme-init.php, nothing else
theme.json                   colours, font sizes and layout widths for the editor and the site

includes/
  theme-init.php             the loader: defines MYTHEME_VERSION and requires every file below
  theme-hooks.php            the template hooks (mytheme_header() fires mytheme_header, ...)
  template-tags.php          date and author, categories and tags, featured image
  class-mytheme-setup.php    theme supports, menus, content width, widget area, body classes
  class-mytheme-enqueue.php  scripts and styles
  class-mytheme-block-patterns.php  a block pattern, its category and a block style
  class-mytheme-layout.php   prints the site header and footer on their hooks
  class-mytheme-loop.php     prints the page title, the posts and the pagination in <main>

header.php / footer.php      <head>, skip link, wp_head/wp_footer and the hooks around them
index.php                    blog index, and the fallback for every view
single.php / page.php        a post / a page (the loop adds post links and comments)
archive.php / search.php     archives / search results
404.php                      page not found, with a search form
comments.php                 the comment list and form
sidebar.php                  the "Sidebar" widget area (shown only when it has widgets)
searchform.php               the search form, with a label tied to its field

template-parts/
  header/site-header.php     header image, site title or logo, tagline, primary menu
  footer/site-footer.php     footer menu and credits
  page-header.php            the title above the posts page, archives and search results
  content*.php               the post markup per view: content, -single, -page, -search, -none

assets/css/style.css         the theme styles
assets/css/editor-style.css  extra styles for the block editor
assets/js/navigation.js      the menu button on small screens
languages/                   translation template (.pot)
screenshot.png               1200×900, rendered from .wordpress-org/screenshot.svg
```

**Add functionality:** create `includes/class-mytheme-{name}.php` with one
class, following the other class files: wrap it in
`if ( ! class_exists( 'MyTheme_{Name}' ) )`, give it a static `init()` that
creates the single instance, add the hooks in its private constructor and call
`MyTheme_{Name}::init();` at the end of the file. Then add one `require` line
to `includes/theme-init.php`. Name the file after the class (`MyTheme_Footer_Widgets`
goes in `class-mytheme-footer-widgets.php`); `composer phpcs` checks it.

**Use a template hook:** the templates call these, in this order:

| Template | Hooks |
|---|---|
| `header.php` | `mytheme_html_before`, `mytheme_head_top`, `mytheme_head_bottom`, `mytheme_body_top`, `mytheme_header_before`, `mytheme_header`, `mytheme_header_after`, `mytheme_content_before`, `mytheme_content_top` |
| `index.php`, `single.php`, `page.php`, `archive.php`, `search.php` | `mytheme_primary_content_top`, `mytheme_content_loop`, `mytheme_pagination`, `mytheme_primary_content_bottom` |
| `sidebar.php` | `mytheme_sidebars_before`, `mytheme_sidebars_after` |
| `footer.php` | `mytheme_content_bottom`, `mytheme_content_after`, `mytheme_footer_before`, `mytheme_footer`, `mytheme_footer_after`, `mytheme_body_bottom` |

Add markup with `add_action()`, and take the theme's own markup off with
`remove_action()` on the instance:

```php
// A bar above the site header.
add_action( 'mytheme_header_before', 'myplugin_announcement_bar' );

// Replace the site footer.
remove_action( 'mytheme_footer', array( MyTheme_Layout::init(), 'site_footer' ) );
add_action( 'mytheme_footer', 'myplugin_footer' );
```

**Add styles:** write CSS in `assets/css/style.css`, not in the root `style.css`.

**Add a template:** follow the [template hierarchy](https://developer.wordpress.org/themes/basics/template-hierarchy/):
`front-page.php`, `category.php` or `single-{post_type}.php` are picked up by name.

**Add a pattern:** register it in `includes/class-mytheme-block-patterns.php`, or drop a file in a
`patterns/` folder (WordPress registers those itself). The `wp-patterns` skill
in `.claude/skills/` covers both.

**Colours and sizes:** change them in `theme.json`; `assets/css/style.css` reads them as
`var(--wp--preset--color--primary)` and so on, so the editor and the site stay in step.

### Screenshot

`screenshot.png` is what WordPress shows under Appearance → Themes and on
WordPress.org: 1200×900, PNG or JPG. Everything in it needs a GPL-compatible
licence listed in `readme.txt`, so the boilerplate draws its own: edit
`.wordpress-org/screenshot.svg` (left out of the zip) and run `bin/screenshot.sh`.

## How changes ship

```
issue  →  branch  →  pull request (Closes #N)  →  squash merge to main  →  automatic release  →  deploy (if enabled)
```

- **`main` is protected.** Changes go through pull requests, merged with squash.
  Repository admins can still bypass the rules (e.g. a quick edit on GitHub).
- **Every PR closes an issue** (you can switch this off: `bin/setup-github.sh --linked-issue off`).
  The *Linked issue* check fails a PR whose description has no `Closes #N`. One
  request with several changes = one issue per change, delivered in one PR.
- **CI** runs on every PR and must pass before merging: PHP 7.4–8.5 syntax, PHPCS,
  the security sniffs, JS/CSS lint, Theme Check, and the `WP_DEBUG` render run (home,
  post, page, archives, search, 404 and the feed on the lowest and newest PHP). Theme Check's
  REQUIRED and WARNING findings fail it; RECOMMENDED and INFO ones are listed.
  The **Security** job fails only on security errors in lines the PR adds or edits
  (`.github/scripts/security-check.sh`), so a theme with older findings isn't stuck;
  it can't see a check that was removed, so it doesn't replace a review.
  Bump `Tested up to` in `style.css` and `readme.txt` after testing each new
  WordPress version.
- **Props Bot** comments on each PR with the people to credit (authors, reviewers,
  commenters, reporters of the linked issues). Paste the lines that fit into the PR
  description before merging. It sends their GitHub usernames and the repo's name to
  WordPress.org; delete `.github/workflows/props-bot.yml` if you don't want that.
- **Releases are automatic.** On each merge to `main`, the
  [Release workflow](.github/workflows/release.yml):
  1. releases only if the theme zip would change: it compares the package
     (everything [`.distignore`](.distignore) doesn't exclude) with the last
     release. Docs, CI and config changes don't release;
  2. bumps the version: patch by default, or minor/major when the PR has the
     `release:minor` / `release:major` label;
  3. writes the new version into the `style.css` header and the changelog into
     `readme.txt`, and commits that to `main` (see the format below);
  4. tags the commit and publishes a GitHub release with the theme zip
     (`releases/latest/download/<slug>.zip`).

  Forks don't make releases, unless the fork sets the repo variable
  `RELEASE_ON_FORK` to `true` (for a fork that is a project of its own).
- **Deploys are off by default.** See below. When they are on, merging several
  PRs in a row deploys only the newest release.

**The changelog.** Each release adds an entry like this to `readme.txt`:

```
= 1.4.0 - 2026-11-28 =

* Security: Escape the search query in the results heading
* Enhancement: Footer widget area
* Fix: Menu button stays open after Escape
* Maintenance: Tested up to WordPress 7.2
```

- One line per issue the release's PRs closed, using the **issue title**. Titles
  are what users read: write them for users, and never name trademarks such as
  "Gutenberg" (say "block editor").
- Give each issue **one type label**; the line gets its prefix: `security` →
  Security, `enhancement` → Enhancement, `bug` or `fix` → Fix, `maintenance` →
  Maintenance. Lines are grouped in that order; an issue without a type label
  gets no prefix (and is listed last). Don't put the prefix in the title.
- The heading carries the release date. An entry you write yourself ahead of a
  release (`= 1.4.0 =` or `= 1.4.0 - date =`) is kept as written, and gets the
  date if it has none: the way to word an entry by hand.
- The GitHub release notes have the same lines, each ending with its issue
  number as a link (`(#12)`); `readme.txt` leaves the numbers out.
- **`changelog:skip`** hides an issue's line, not the release: dev-only issues
  (CI, tooling). A merge that changes the zip still releases, and with deploys
  on, it reaches every site, even if its only line is hidden (the entry then
  says "Maintenance release.").
- **`release:skip`** on a PR (or on every issue it closes) holds the change back:
  a merge whose changes are all held makes no release. It stays in `main` and
  ships, with its line, in the next release. Use it for edits that change the
  zip but don't need to go out alone, such as `readme.txt` wording.
- In repos with the linked-issue rule off, the PR title is the line and the PR's
  labels give the type.

## Submitting to WordPress.org

Themes are reviewed by the Themes Team; the [theme review requirements](https://make.wordpress.org/themes/handbook/review/required/)
are the list to meet. Before you upload (and before big releases):

1. Run `bin/rename.sh`. WordPress.org themes may not use "WordPress" in their
   name; the boilerplate's own name goes away with it.
2. In `style.css` and `readme.txt`: a description of your theme, `Tested up to` =
   the latest WordPress, tags from the [allowed list](https://make.wordpress.org/themes/handbook/review/required/theme-tags/),
   a Theme URI that differs from the Author URI, and in `readme.txt` your
   WordPress.org username in `Contributors`, the **Copyright** section and every
   bundled resource (images, fonts, scripts) with its licence under **Resources**.
3. Draw your own screenshot (see [Screenshot](#screenshot)): no stock photos or
   logos you can't license under the GPL.
4. Run the checks on the theme as it ships:

   ```bash
   bin/presubmit/run.sh
   ```

   Theme Check, then a clean site with `WP_DEBUG` on the lowest and newest PHP:
   no output when switching to the theme, and the home page, a post (and its
   second page), a page, a category, a tag, an author archive, search results, a
   404 and the feed all answer with the right status, load the theme's stylesheet,
   the skip link and `<main id="primary">`, with no PHP notices and an empty debug
   log. Results are in `release/presubmit/` (each page's HTML included). Add your
   own views (custom post types, a front page) to `bin/presubmit/content.php`.
5. Upload the zip from the latest GitHub release at
   [wordpress.org/themes/upload](https://wordpress.org/themes/upload/).

**Updates on WordPress.org** are uploads too: upload the newer release zip (its
`Version` must be higher) the same way. There is no SVN deploy for themes, so the
deploy workflow's `wporg` method is for plugins only and refuses to run for a theme.

## Deploys

The [Deploy workflow](.github/workflows/deploy.yml) runs after each release while
the repo variable `DEPLOY_ENABLED` is `true`, and uploads the theme (the files
`.distignore` keeps) to your own site. Choose the target with `DEPLOY_METHOD`:

| `DEPLOY_METHOD` | Target | Settings (variables / secrets) |
|---|---|---|
| `ftps` | FTP with TLS (shared hosting) | `FTP_PORT`, `FTP_REMOTE_PATH`, `FTP_SSL_VERIFY` / `FTP_HOST`, `FTP_USERNAME`, `FTP_PASSWORD` |
| `ssh` | rsync over SSH | `SSH_PORT`, `SSH_REMOTE_PATH`, `SSH_DELETE` / `SSH_HOST`, `SSH_USER`, `SSH_PRIVATE_KEY`, `SSH_KNOWN_HOSTS` |

Point the remote path at the theme folder, e.g. `/var/www/example/wp-content/themes/acme-journal`.

**Several merges in a row deploy once.** Each merge still makes its own release,
but an automatic deploy first waits `DEPLOY_DELAY_MINUTES` (repo variable, default
15; `0` deploys straight away) and then deploys only if its release is still the
latest. Merge several PRs within that window and only the last release deploys;
the others stop with a notice ("v1.2.3 is superseded by v1.2.4"). Manual runs
don't wait.

To test the connection without uploading, run **Deploy** manually from the
Actions tab with *deploy* unticked. The *assets_only* input (WordPress.org
directory images through plugin SVN) belongs to the `wporg` method, so for a
theme it stops with an error; a theme's image is its `screenshot.png`, which
ships in the zip. The `WPORG_AUTO_DEPLOY` variable mentioned in the workflows is
also for `wporg` only: FTPS and SSH deploy every release while `DEPLOY_ENABLED`
is `true`.

## Bring an existing theme up to the standard

Everything under [How changes ship](#how-changes-ship) and [Deploys](#deploys) works
in any WordPress theme or plugin repo, not only in themes started from this one.

### With Claude Code (optional)

The Claude Code plugin **[wp-repo-standard](https://github.com/wpgenius/wp-repo-standard)**
does all of this for you. Install it from the
[Claude plugin directory](https://claude.ai/customize/plugins/id/79b782a9-6c8c-41f9-bef5-64db744f573e%40anthropic-plugin-directory) (Verified), or from its marketplace:

```bash
claude plugin marketplace add wpgenius/wp-repo-standard
```

```bash
claude plugin install wp-repo-standard@wpgenius
```

Inside Claude Code the same is `/plugin marketplace add wpgenius/wp-repo-standard`
and then `/plugin install wp-repo-standard@wpgenius`. It adds four commands:

| Command | What it does |
|---|---|
| `/wp-repo-standard:new` | Starts a new plugin, classic theme or block theme from the matching starter (this repo for a classic theme): the rename steps above, version 1.0.0, the GitHub repo and its settings. |
| `/wp-repo-standard:adopt` | Audits the current theme or plugin repo against this standard, then adds the files and GitHub settings in one pull request (one issue per change). Code restructuring is only proposed. |
| `/wp-repo-standard:submit` | Gets a plugin or theme through WordPress.org review. For a theme: the Theme Review handbook's required items, the Theme Unit Test, replies on the review ticket and the zip uploads. |
| `/wp-repo-standard:assets` | WordPress.org icon, banner and screenshots for a plugin (a theme's image is its `screenshot.png`). |

Issues and changes to the plugin itself belong in
[wpgenius/wp-repo-standard](https://github.com/wpgenius/wp-repo-standard).

### By hand

1. **Layout.** The theme (`style.css` with `Theme Name:`) must be at the repo
   root, not in a subfolder.
2. **Copy** from this repo, unchanged: `.github/workflows/release.yml`,
   `deploy.yml`, `linked-issue.yml`, the `.github/scripts/` folder,
   `.github/dependabot.yml` and `bin/setup-github.sh`. Delete any older release or
   deploy workflow, or every change would be released twice. CI and tooling
   (`ci.yml`, `bin/presubmit/`, `composer.json`, `phpcs.xml.dist`,
   `phpcs-security.xml.dist`, `package.json`, Docker) are optional. CI's Security job
   needs `phpcs-security.xml.dist` and WordPress Coding Standards in Composer; it checks
   only changed lines, so it is safe to add to a theme with older findings.
3. **Ignore files.** Start from this repo's `.gitignore` and `.distignore`, then add
   your project's own rules. Anything `.distignore` doesn't exclude ships in the zip,
   so check the package contains your runtime files (`languages/`, compiled
   assets) and nothing dev-only.
4. **readme.txt** needs a `== Changelog ==` section. Themes keep their version in
   `style.css` (no `Stable tag`).
5. **Versions.** Existing `vX.Y.Z` tags carry on: the next release is the next patch
   (or minor/major with a label). With no such tags, the first release takes the
   `style.css` version. If the header is ahead of your latest tag, line them up first.
6. **Merge and protect.** Open a pull request that closes an issue, merge it, and run
   `bin/setup-github.sh` (admin rights needed). That merge usually makes the first
   automatic release.

## Repo files

| Path | Purpose |
|---|---|
| `readme.txt` | WordPress.org theme readme; the changelog is maintained by the release workflow |
| `.distignore` | What stays out of the zip and deploys (and so never triggers a release) |
| `.github/` | CI, release, deploy, linked-issue check, Props Bot, Dependabot, agent skills sync |
| `bin/rename.sh` | Turns the boilerplate into your theme (names, prefix, version) |
| `bin/setup-github.sh` | One-time GitHub settings for a new repo |
| `bin/presubmit/` | Pre-submission checks (Theme Check, `WP_DEBUG` render run) |
| `bin/screenshot.sh`, `.wordpress-org/` | The screenshot's source and the Playground demo (not shipped) |
| `REQUIREMENTS.md`, `AGENTS.md`, `CLAUDE.md` | What the theme must do; instructions for coding agents (not shipped) |
| `.claude/skills/` | WordPress skills for Claude Code (from WordPress/agent-skills; not shipped) |
| `CONTRIBUTING.md`, `SECURITY.md`, `.github/ISSUE_TEMPLATE/` | How to contribute and report security issues |
| `docker-compose.yml`, `.env.example` | Local WordPress + MariaDB + phpMyAdmin |
| `composer.json`, `phpcs.xml.dist` | PHP dev tools: syntax check, coding standards, translation template |
| `phpcs-security.xml.dist`, `.github/scripts/security-check.sh` | Security sniffs only: CI's Security job (changed lines) and `composer security` (all) |
| `package.json` | JS/CSS lint (`@wordpress/scripts`) |

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
