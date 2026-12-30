#!/usr/bin/env bash
# Turns this boilerplate into your own theme: renames the theme, its folder
# slug and text domain, every function, constant, handle, pattern and block
# style prefix, and resets the version to 1.0.0. Shows what it will do and
# asks before changing anything.
#
#   bin/rename.sh                    # asks a few questions
#   bin/rename.sh "Acme Journal"     # works out the rest from the name
#
# Options (all optional; you are asked for the important ones if left out):
#   --prefix PREFIX      Short prefix for functions, hooks and handles (e.g. acme_journal)
#   --description TEXT   One-line description for style.css and readme.txt
#   --author NAME        Author name (also the copyright holder)
#   --author-uri URL     Author website
#   --theme-uri URL      Theme website (must differ from the author website)
#   --contributors NAME  Your WordPress.org username(s), comma separated (readme.txt)
#   --github OWNER/REPO  GitHub repository (for links in style.css, templates and composer.json)
#   --yes                Don't ask for confirmation (for scripts)
#
# Run it once, from the theme folder, right after cloning.
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."

OLD_SLUG=wordpress-classic-theme-boilerplate
OLD_NAME='WordPress Classic Theme Boilerplate'
OLD_REPO=wpgenius/wordpress-classic-theme-boilerplate
OLD_AUTHOR='Team WPGenius'

die() { printf 'Error: %s\n' "$*" >&2; exit 1; }

grep -q "^Theme Name: $OLD_NAME\$" style.css 2>/dev/null || die "style.css is not the boilerplate's. This looks already renamed, or this is not the boilerplate folder."
command -v perl >/dev/null || die "perl is required (it comes with macOS and Linux)."

# ---------------------------------------------------------------- arguments
NAME="" FUNC="" DESCRIPTION="" AUTHOR="" AUTHOR_URI="" THEME_URI="" CONTRIBUTORS="" GITHUB="" YES=0
while [ $# -gt 0 ]; do
	case "$1" in
		--prefix) FUNC=${2:-}; shift 2 ;;
		--description) DESCRIPTION=${2:-}; shift 2 ;;
		--author) AUTHOR=${2:-}; shift 2 ;;
		--author-uri) AUTHOR_URI=${2:-}; shift 2 ;;
		--theme-uri) THEME_URI=${2:-}; shift 2 ;;
		--contributors) CONTRIBUTORS=${2:-}; shift 2 ;;
		--github) GITHUB=${2:-}; shift 2 ;;
		--yes|-y) YES=1; shift ;;
		-h|--help) sed -n '2,20p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
		-*) die "unknown option $1 (see bin/rename.sh --help)" ;;
		*) [ -z "$NAME" ] || die "give the theme name once, in quotes: bin/rename.sh \"Acme Journal\""; NAME=$1; shift ;;
	esac
done

interactive=0
if [ -t 0 ] && [ "$YES" -eq 0 ]; then interactive=1; fi

ask() { # ask VAR "Question" "default"
	local answer
	if [ "$interactive" -eq 1 ]; then
		if [ -n "$3" ]; then read -r -p "$2 [$3]: " answer; else read -r -p "$2: " answer; fi
		printf -v "$1" '%s' "${answer:-$3}"
	else
		printf -v "$1" '%s' "$3"
	fi
}

# Name helpers (perl, so they behave the same on macOS and Linux).
slugify() { printf '%s' "$1" | perl -pe '$_=lc; s/[^a-z0-9]+/-/g; s/^-+|-+$//g'; }
studly()  { printf '%s' "$1" | perl -pe 's/[^A-Za-z0-9]+/ /g; s/(\w+)/\u$1/g; s/ //g; s/^(\d)/T$1/'; }
snake()   { printf '%s' "$1" | perl -pe '$_=lc; s/[^a-z0-9]+/_/g; s/^_+|_+$//g; s/^(\d)/t$1/'; }

# ---------------------------------------------------------------- questions
if [ -z "$NAME" ]; then
	[ "$interactive" -eq 1 ] || die "give the theme name: bin/rename.sh \"Acme Journal\""
	echo "Let's name your theme. Press Enter to accept the suggestion in [brackets]."
	echo
	while [ -z "$NAME" ]; do ask NAME "Theme name (e.g. Acme Journal)" ""; done
fi

[ -n "$DESCRIPTION" ]  || ask DESCRIPTION "One-line description" ""
[ -n "$AUTHOR" ]       || ask AUTHOR "Author (you or your company)" ""
[ -n "$AUTHOR_URI" ]   || ask AUTHOR_URI "Author website (optional)" ""
[ -n "$CONTRIBUTORS" ] || ask CONTRIBUTORS "Your WordPress.org username (optional; for readme.txt)" ""
[ -n "$GITHUB" ]       || ask GITHUB "GitHub repository, owner/name (optional)" ""

# WordPress.org: the folder, the slug and the text domain all come from the
# theme name (Theme Check compares them).
SLUG=$(slugify "$NAME")
STUDLY=$(studly "$NAME")
[ -n "$FUNC" ] || FUNC=$(snake "$NAME")
FUNC=$(snake "$FUNC")
CONST=$(printf '%s' "$FUNC" | tr '[:lower:]' '[:upper:]')
# Hyphenated form, for script and style handles, CSS classes and pattern names.
KEBAB=$(printf '%s' "$FUNC" | tr '_' '-')
# Class prefix: the function prefix with each word capitalised (acme_journal ->
# Acme_Journal), so PHPCS's prefix check, which ignores case, accepts it.
CLASS=$(printf '%s' "$FUNC" | perl -pe 's/(^|_)([a-z])/$1\u$2/g')

[ -n "$SLUG" ] && [ -n "$STUDLY" ] && [ -n "$FUNC" ] || die "the name must contain letters or numbers."
if [ -n "$GITHUB" ]; then
	[[ "$GITHUB" =~ ^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$ ]] || die "--github must look like owner/name"
fi
# WordPress.org usernames: lowercase letters, numbers, - and _, comma separated.
CONTRIBUTORS=$(printf '%s' "$CONTRIBUTORS" | tr '[:upper:]' '[:lower:]' | perl -pe 's/[^a-z0-9_,-]+//g; s/,+/, /g; s/^[, ]+|[, ]+$//g')
[ -n "$THEME_URI" ] || { [ -n "$GITHUB" ] && THEME_URI="https://github.com/$GITHUB"; } || true
YEAR=$(date +%Y)

# ---------------------------------------------------------------- confirm
cat <<EOF

Your theme:
  Name            $NAME
  Folder / slug   $SLUG   (text domain: $SLUG, translation file: languages/$SLUG.pot)
  Prefix          $FUNC   (functions, hooks)   constants: ${CONST}_*
                  ${CLASS}_*   (classes, in includes/class-$KEBAB-*.php)
                  $KEBAB-*   (script and style handles, pattern names, block styles)
  Author          ${AUTHOR:-(unchanged)}${AUTHOR_URI:+  <$AUTHOR_URI>}
  Theme URI       ${THEME_URI:-(unchanged)}
  Contributors    ${CONTRIBUTORS:-(not set: readme.txt gets a placeholder to replace)}
  GitHub          ${GITHUB:-(not set)}
  Version         reset to 1.0.0, changelog emptied

EOF
if [ "$YES" -eq 0 ]; then
	[ -t 0 ] || die "run it in a terminal to confirm, or add --yes"
	read -r -p "Rename everything now? [y/N] " ok
	case "$ok" in y|Y|yes|YES) ;; *) echo "Nothing changed."; exit 0 ;; esac
fi

# ---------------------------------------------------------------- rename
export NAME SLUG STUDLY CLASS CONST FUNC KEBAB GITHUB OLD_SLUG OLD_NAME OLD_REPO OLD_AUTHOR
export DESCRIPTION AUTHOR AUTHOR_URI THEME_URI CONTRIBUTORS YEAR

files=$(grep -rlI --exclude-dir={.git,.claude,vendor,node_modules,release} \
	--exclude={.git,README.md,composer.lock,package-lock.json,rename.sh,'.*cache'} \
	-e "$OLD_SLUG" -e "$OLD_NAME" -ie mytheme . || true)

if [ -n "$files" ]; then
	printf '%s\n' "$files" | while IFS= read -r f; do
		perl -pi -e '
			s/\Q$ENV{OLD_REPO}\E/$ENV{GITHUB}/g if length $ENV{GITHUB};
			s/\Q$ENV{OLD_SLUG}\E/$ENV{SLUG}/g;
			s/\Q$ENV{OLD_NAME}\E/$ENV{NAME}/g;
			s/MyTheme_/$ENV{CLASS}_/g;         # class names
			s/MyTheme/$ENV{STUDLY}/g;
			s/MYTHEME/$ENV{CONST}/g;
			s/mytheme-/$ENV{KEBAB}-/g;          # handles, CSS classes, pattern and block style names
			s/mytheme/$ENV{FUNC}/g;
		' "$f"
	done
fi

# README.md still describes the boilerplate (its name and links stay), but the
# classes, constants, files and hooks it lists get their new names.
if [ -f README.md ]; then
	perl -pi -e '
		s/MyTheme_/$ENV{CLASS}_/g;
		s/MYTHEME/$ENV{CONST}/g;
		s/mytheme-/$ENV{KEBAB}-/g;
		s/mytheme/$ENV{FUNC}/g;
	' README.md
fi

# package-lock.json repeats the theme name (top level and packages[""]).
if [ -f package-lock.json ]; then
	perl -pi -e 's/"name": "\Q$ENV{OLD_SLUG}\E"/"name": "$ENV{SLUG}"/' package-lock.json
fi

# The "Rename script" CI job belongs to the boilerplate only. Left in, it
# would rename an already renamed theme and fail.
if [ -f .github/workflows/ci.yml ]; then
	perl -0pi -e '
		s/^  rename:\n.*?(?=^  \S)//ms;
		s/^(\s*needs: \[[^\]]*?), rename(\b)/$1$2/m;
		s/^# In the boilerplate itself it also renames a copy and tests the result\.\n//m;
	' .github/workflows/ci.yml
fi

# AGENTS.md: the lines about the boilerplate itself go.
if [ -f AGENTS.md ]; then
	perl -0pi -e 's/^<!-- Boilerplate only \(start\) -->\n.*?^<!-- Boilerplate only \(end\) -->\n\n?//msg' AGENTS.md
fi

# REQUIREMENTS.md describes the boilerplate; your theme starts with the headings.
if [ -f REQUIREMENTS.md ]; then
	cat >REQUIREMENTS.md <<EOF
# Requirements: $NAME

What this theme must do, for the people and the coding agents who change it.
Keep it short and true; update it in the same pull request as a change it describes.
Replace each line in brackets.

## Purpose

[What kind of site it is for and what it should look and feel like, in two or three sentences.]

## Users

[Who uses it: site visitors, editors, administrators, child theme developers.]

## Must-have features

- [Each feature it can't ship without.]

## Out of scope

- [What it deliberately doesn't do, so nobody adds it by accident. Post types,
  shortcodes and other features that must outlive the theme belong in a plugin.]

## Supported versions

- WordPress 6.6 or later (\`Requires at least\`), tested up to the latest release.
- PHP 7.4 or later (\`Requires PHP\`).

## Dependencies and outside services

- [Plugins it works with, bundled fonts, images and scripts with their licences, and
  every outside service it calls: what is sent and when. "None" is an answer.]

## Data stored

- [Theme mods (Customizer settings), menu locations, widget areas and anything else
  it saves. "Nothing of its own" is an answer.]
EOF
fi

# Class files are named after their class (WordPress.Files.FileName), so they
# follow the new class prefix: MyTheme_Setup in class-mytheme-setup.php becomes
# Acme_Journal_Setup in class-acme-journal-setup.php. The requires in
# includes/theme-init.php were already changed with the other mytheme- names.
for f in includes/class-mytheme-*.php; do
	[ -e "$f" ] || continue
	new="includes/class-$KEBAB-${f#includes/class-mytheme-}"
	git mv -f "$f" "$new" 2>/dev/null || mv "$f" "$new"
done

if [ -f "languages/$OLD_SLUG.pot" ]; then
	git mv -f "languages/$OLD_SLUG.pot" "languages/$SLUG.pot" 2>/dev/null || mv "languages/$OLD_SLUG.pot" "languages/$SLUG.pot"
fi

# style.css header: details, version 1.0.0 (the first release of your theme is v1.0.0)
# and the copyright line.
perl -pi -e '
	s/^(Description:\s+).*/$1$ENV{DESCRIPTION}/ if length $ENV{DESCRIPTION};
	s/^(Author:\s+).*/$1$ENV{AUTHOR}/ if length $ENV{AUTHOR};
	s/^(Author URI:\s+).*/$1$ENV{AUTHOR_URI}/ if length $ENV{AUTHOR_URI};
	s/^(Theme URI:\s+).*/$1$ENV{THEME_URI}/ if length $ENV{THEME_URI};
	s/^(Version:\s+)\S+/${1}1.0.0/;
' style.css

# Copyright lines: this year and the new author.
for f in style.css readme.txt "languages/$SLUG.pot"; do
	[ -f "$f" ] || continue
	perl -pi -e '
		s/\(C\) \d{4} \Q$ENV{OLD_AUTHOR}\E/(C) $ENV{YEAR} $ENV{AUTHOR}/g if length $ENV{AUTHOR};
		s/\(C\) \d{4} /(C) $ENV{YEAR} /g;
	' "$f"
done

# The translation template: the header gets the new name and version, and the
# entries that repeat the style.css header take their text from there (quotes
# and backslashes escaped for the .pot format). `composer make-pot` rebuilds
# the whole file.
if [ -f "languages/$SLUG.pot" ]; then
	perl -0pi -e '
		BEGIN {
			local $/ = "\n";
			open my $h, "<", "style.css" or die "style.css: $!";
			while (<$h>) { $v{$1} = $2 if /^(Theme Name|Theme URI|Description|Author|Author URI):[ \t]*(.*?)\s*$/; }
			s/(["\\])/\\$1/g for values %v;
		}
		s/^"Project-Id-Version: .*$/"Project-Id-Version: $v{"Theme Name"} 1.0.0\\n"/m;
		s/^(#\. (Theme Name|Theme URI|Description|Author|Author URI) of the theme\n(?:#.*\n)*msgid ).*$/$1"$v{$2}"/gm;
	' "languages/$SLUG.pot"
fi

if [ -f readme.txt ]; then
	# Never keep the boilerplate author's WordPress.org username.
	CONTRIB=${CONTRIBUTORS:-your-wordpress-org-username} perl -pi -e 's/^(Contributors:[ \t]*).*/$1$ENV{CONTRIB}/i' readme.txt
	perl -0pi -e 's/^(== Changelog ==[ \t]*\n).*?(?=^== |\z)/$1\n/ms' readme.txt
	if [ -n "$DESCRIPTION" ]; then
		perl -0pi -e 's/^(=== .* ===\n(?:[^\n]+\n)*\n)[^\n]*\n/$1$ENV{DESCRIPTION}\n/' readme.txt
	fi
fi

# composer.json package name: owner/slug.
if [ -n "$GITHUB" ] && [ -f composer.json ]; then
	owner=$(printf '%s' "${GITHUB%/*}" | tr '[:upper:]' '[:lower:]')
	OWNER=$owner perl -pi -e 's#"name": "[^"]*/\Q$ENV{SLUG}\E"#"name": "$ENV{OWNER}/$ENV{SLUG}"#' composer.json
fi

left=$(grep -rIl --exclude-dir={.git,.claude,vendor,node_modules,release} --exclude={.git,composer.lock,package-lock.json,rename.sh,README.md,'.*cache'} \
	-e "$OLD_SLUG" -ie mytheme . || true)

cat <<EOF
Done. "$NAME" is ready in this folder.

Next:
  1. Read through style.css and readme.txt (description, FAQ, Copyright,
     Resources, Contributors = your WordPress.org username) and adjust the wording.
  2. Draw your own screenshot: edit .wordpress-org/screenshot.svg, then run bin/screenshot.sh.
  3. Replace README.md with your own (it still describes the boilerplate).
  4. Try it: cp .env.example .env && docker compose up -d, then open http://localhost:8000
     (or copy this folder into wp-content/themes/ of any site and activate it).
  5. Publish it: see "Publish to GitHub" in the boilerplate README.
  6. Run 'composer install && composer make-pot' to refresh the translation template.
EOF
if [ -n "$left" ]; then
	echo
	echo "Note: these files still mention the boilerplate; check them by hand:"
	printf '  %s\n' $left
fi
if [ -z "$CONTRIBUTORS" ] && [ -f readme.txt ]; then
	echo
	echo "Note: set 'Contributors:' in readme.txt to your WordPress.org username"
	echo "      (it now holds a placeholder), or delete the line for a private theme."
fi
