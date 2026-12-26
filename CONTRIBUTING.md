# Contributing

Thanks for helping improve the WordPress classic theme boilerplate.

## How a change gets in

Every change starts with an issue, and the changelog of each release is built
from the issues it closes.

1. **Open an issue** (or comment on an existing one) describing the bug or
   the change. For anything large, wait for a reply before you start.
2. **Fork and branch** from `main`. Use a short descriptive branch name, such
   as `fix-menu-toggle` or `footer-widgets`.
3. **Make the change** and run the checks below.
4. **Open a pull request** whose description says what changed and includes
   `Closes #<issue number>` (one line per issue). The *Linked issue* check
   fails without it.
5. A maintainer squash-merges it. If the theme itself changed, a new version
   is released automatically.

## Local setup

```bash
composer install
```

```bash
npm ci
```

A WordPress site to try it in: `cp .env.example .env && docker compose up -d`,
then open http://localhost:8000 and activate the theme under Appearance → Themes.

## Checks to run before a pull request

| Command | What it checks |
|---|---|
| `composer lint` | PHP syntax |
| `composer phpcs` | WordPress Coding Standards (`composer phpcbf` fixes most issues) |
| `npm run lint` | JS and CSS |
| `bin/presubmit/run.sh` | Theme Check, and every kind of page rendered with `WP_DEBUG` on the lowest and newest PHP (WordPress Playground; needs Node 22+) |

CI runs the same checks on every pull request.

## Code style

- Follow the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/);
  PHPCS enforces them.
- Prefix every function, global, hook and handle with the theme prefix.
- Keep root files free of code: add functionality as a class in `includes/`
  (see "Theme structure" in the README) and CSS in `assets/css/style.css`.
- Escape output late, sanitise input, and keep the markup accessible (skip
  link, landmarks, labels, keyboard use).
- Keep PHP 7.4 compatible (the minimum in `style.css`).
- Don't edit the version in `style.css` or the changelog in `readme.txt`: the
  release workflow writes them.

## Reporting a security issue

Please don't open a public issue. See [SECURITY.md](SECURITY.md).
