#!/usr/bin/env bash
# Pre-submission checks for WordPress.org, run on the theme as it ships (the
# files .distignore keeps) in WordPress Playground. Nothing to install: npx
# fetches the Playground CLI. Needs Node 22+, curl and a network connection.
#
#   bin/presubmit/run.sh              # all checks
#   bin/presubmit/run.sh themecheck   # Theme Check and the core includes list
#   bin/presubmit/run.sh runtime      # WP_DEBUG runs only
#   bin/presubmit/run.sh --strict     # exit 1 when any check fails (CI)
#
# --strict fails on any Theme Check REQUIRED or WARNING finding not matched by
# a pattern in bin/presubmit/accepted-warnings.txt (per theme, for findings
# WordPress.org accepts). RECOMMENDED and INFO findings are printed, never fail.
#
# Checks:
#   themecheck  Theme Check, the plugin the WordPress.org theme review runs.
#               Runs with the core includes list (below).
#   includes    Every line in the package's PHP that includes a core file
#               (require/include with ABSPATH, WPINC, wp-admin/includes/,
#               wp-includes/, wp-load.php, wp-config.php, wp-blog-header.php),
#               in release/presubmit/core-includes.txt. WordPress.org allows
#               one only with require_once, a function from that file used
#               right after, where the request doesn't already load it
#               (admin-ajax.php and admin screens load
#               wp-admin/includes/admin.php). Review by hand: report only,
#               never fails --strict.
#   runtime     A site with WP_DEBUG on the lowest PHP ("Requires PHP") and the
#               newest: switching to the theme prints nothing, then the home
#               page, a single post (and its second page), a page, a category,
#               a tag, an author archive, search results (with and without
#               matches), a 404 and the feed are opened over HTTP. Each must
#               answer with the right status, load the theme's stylesheet,
#               the skip link and <main id="primary"> (not the feed), and show
#               no PHP error; the debug log must stay empty.
#
# Results go to release/presubmit/ (ignored by git and left out of the zip).
#
# Your theme: content.php adds the content that is opened (edit it to add
# your own post types or views); accepted-warnings.txt lists the findings
# your theme accepts. activate.php, theme-check.php and this script are the
# same in every theme. These files are test scripts, not theme code: they are
# not in the zip and PHPCS skips them.
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/../.."
# shellcheck source=../../.github/scripts/lib.sh
. .github/scripts/lib.sh

# Newer Playground CLI versions need Node 24; this one runs on Node 22.
PLAYGROUND=${PLAYGROUND:-@wp-playground/cli@3.1.61}
PHP_HIGH=${PHP_HIGH:-8.5}
PORT=${PRESUBMIT_PORT:-9411}   # first of two ports (one per PHP version)
what=all
strict=0
for arg in "$@"; do
	case "$arg" in
		--strict) strict=1 ;;
		all|themecheck|runtime) what=$arg ;;
		*) echo "Unknown argument: $arg (use all, themecheck, runtime, --strict)" >&2; exit 2 ;;
	esac
done

main_file=$(main_plugin_file)
[ "$main_file" = style.css ] || { echo "No theme here (style.css with a 'Theme Name:' header)." >&2; exit 2; }
# The theme folder: THEME_SLUG, else the Text Domain header (= the WordPress.org slug).
text_domain=$(head -n 30 style.css | sed -nE "s/^[[:space:]/*#@]*Text Domain:[[:space:]]*([^[:space:]]+).*/\1/Ip" | head -n 1)
slug=${THEME_SLUG:-${text_domain:-$(basename "$PWD")}}
php_low=$(head -n 30 style.css | sed -nE 's/^[[:space:]/*#@]*Requires PHP:[[:space:]]*([0-9.]+).*/\1/Ip' | head -n 1)
php_low=${php_low:-7.4}

out="$PWD/release/presubmit"
pkg="$out/package/$slug"
# A single check keeps the other check's results.
if [ "$what" = all ]; then rm -rf "$out"; else rm -rf "$out/package"; fi
mkdir -p "$out"
build_package "$pkg"
cp bin/presubmit/*.php "$out/"
mounts=(--mount="$pkg:/wordpress/wp-content/themes/$slug" --mount="$out:/sp")

# Core file includes in the package, as "file:line: code" (report only).
core_includes="$out/core-includes.txt"
if [ "$what" = all ] || [ "$what" = themecheck ]; then
	( cd "$pkg" && grep -rnE --include='*.php' \
		'(^|[^A-Za-z0-9_])(require|include)(_once)?([^A-Za-z0-9_]|$).*(ABSPATH|WPINC|wp-admin/includes/|wp-includes/|wp-load\.php|wp-config\.php|wp-blog-header\.php)' . \
		|| true ) | sed -E 's#^\./##; s#^([^:]+:[0-9]+):[[:space:]]*#\1: #' | sort -t: -k1,1 -k2,2n > "$core_includes"
fi

# run-blueprint doesn't print runPHP output, so the scripts write to /sp.
if [ "$what" = all ] || [ "$what" = themecheck ]; then
	cat > "$out/bp-themecheck.json" <<JSON
{"preferredVersions":{"php":"8.3","wp":"latest"},"constants":{"PRESUBMIT_THEME":"$slug"},"steps":[
{"step":"installPlugin","pluginData":{"resource":"wordpress.org/plugins","slug":"theme-check"}},
{"step":"runPHP","code":"<?php require '/sp/theme-check.php';"}]}
JSON
	echo "Theme Check..."
	npx -y "$PLAYGROUND" run-blueprint --quiet --blueprint="$out/bp-themecheck.json" "${mounts[@]}"
	cat "$out/theme-check.txt"
fi

# Stops a process and everything it started (npx runs the server as a child,
# which would otherwise keep the port).
kill_tree() { # pid
	local child
	for child in $(pgrep -P "$1" 2>/dev/null || true); do kill_tree "$child"; done
	kill "$1" 2>/dev/null || true
}

# Starts a Playground server with the blueprint, opens every URL content.php
# listed, and appends one result line per URL to runtime-<php>.txt.
render() { # php port
	local php=$1 base="http://127.0.0.1:$2" log="$out/server-$1.log" pid name path status body ok
	npx -y "$PLAYGROUND" server --blueprint="$out/bp-runtime-$php.json" --port="$2" "${mounts[@]}" > "$log" 2>&1 &
	pid=$!
	for _ in $(seq 1 300); do
		if [ -s "$out/urls-$php.txt" ] && curl -fso /dev/null "$base/"; then break; fi
		kill -0 "$pid" 2>/dev/null || break
		sleep 1
	done
	if [ ! -s "$out/urls-$php.txt" ] || ! curl -fso /dev/null "$base/"; then
		echo "server=failed (see $log)" >> "$out/runtime-$php.txt"
		kill_tree "$pid"
		wait "$pid" 2>/dev/null || true
		return 0
	fi
	echo "server=ok" >> "$out/runtime-$php.txt"
	while read -r name path; do
		[ -n "$name" ] || continue
		body="$out/page-$php-$name.html"
		status=$(curl -sL -o "$body" -w '%{http_code}' "$base$path" || echo 000)
		ok=yes
		case "$name" in 404) [ "$status" = 404 ] || ok=no ;; *) [ "$status" = 200 ] || ok=no ;; esac
		if [ "$name" != feed ]; then
			grep -qE "wp-content/themes/$slug/(assets/css/)?style\.css" "$body" || ok=no
			grep -q 'class="skip-link' "$body" || ok=no
			grep -q '<main id="primary"' "$body" || ok=no
		fi
		if grep -qiE '<b>(fatal error|warning|notice|deprecated|parse error)</b>|^(PHP )?(Fatal error|Warning|Notice|Deprecated):' "$body"; then
			ok=no
		fi
		echo "render $name status=$status ok=$ok" >> "$out/runtime-$php.txt"
	done < "$out/urls-$php.txt"
	kill_tree "$pid"
	wait "$pid" 2>/dev/null || true
}

if [ "$what" = all ] || [ "$what" = runtime ]; then
	port=$PORT
	for php in "$php_low" "$PHP_HIGH"; do
		rm -f "$out/urls-$php.txt" "$out/debug-$php.log" "$out/runtime-$php.txt"
		cat > "$out/bp-runtime-$php.json" <<JSON
{"preferredVersions":{"php":"$php","wp":"latest"},
"constants":{"WP_DEBUG":true,"WP_DEBUG_DISPLAY":true,"WP_DEBUG_LOG":"/sp/debug-$php.log","PRESUBMIT_THEME":"$slug"},
"steps":[{"step":"runPHP","code":"<?php require '/sp/activate.php';"},{"step":"runPHP","code":"<?php require '/sp/content.php';"}]}
JSON
		echo
		echo "WP_DEBUG run on PHP $php..."
		# A port per run, so a server that is slow to exit can't block the next.
		render "$php" "$port"
		port=$((port + 1))
		cat "$out/runtime-$php.txt"
	done
fi

if [ "$what" = all ] || [ "$what" = themecheck ]; then
	echo
	echo "Core file includes (review by hand: require_once only, a function from the file used right after, and only where the request doesn't already load it; admin-ajax.php and admin screens load wp-admin/includes/admin.php): $(grep -c . "$core_includes" || true)"
	sed 's/^/  /' "$core_includes"
fi

echo
echo "Results: $out"

# --strict: fail when a result is not clean.
if [ "$strict" -eq 1 ]; then
	failed=0
	fail() { echo "::error::$1"; failed=1; }
	if [ "$what" = all ] || [ "$what" = themecheck ]; then
		tc="$out/theme-check.txt"
		# Findings listed in accepted-warnings.txt (grep -E patterns) don't fail.
		accepted=bin/presubmit/accepted-warnings.txt
		patterns=$(grep -Ev '^[[:space:]]*(#|$)' "$accepted" 2>/dev/null || true)
		findings=$(grep -E '^(REQUIRED|WARNING) ' "$tc" 2>/dev/null || true)
		open_findings=$findings
		if [ -n "$patterns" ] && [ -n "$findings" ]; then
			open_findings=$(grep -vEf <(printf '%s\n' "$patterns") <<<"$findings" || true)
			accepted_findings=$(grep -Ef <(printf '%s\n' "$patterns") <<<"$findings" || true)
			if [ -n "$accepted_findings" ]; then
				echo "Accepted Theme Check findings ($accepted):"
				printf '%s\n' "$accepted_findings" | sed 's/^/  /'
			fi
		fi
		if ! grep -qE '^required=[0-9]+ warnings=[0-9]+ ' "$tc" 2>/dev/null; then
			fail "Theme Check: $(grep -E '^FATAL' "$tc" || echo 'no result') (see $tc)"
		elif [ -n "$open_findings" ]; then
			fail "Theme Check: $(grep -c . <<<"$open_findings") REQUIRED or WARNING finding(s) not in $accepted (see $tc):"
			printf '%s\n' "$open_findings" | sed 's/^/  /'
		fi
	fi
	if [ "$what" = all ] || [ "$what" = runtime ]; then
		for php in "$php_low" "$PHP_HIGH"; do
			result="$out/runtime-$php.txt"
			for want in 'activate=ok output_bytes=0' 'server=ok'; do
				grep -qF -- "$want" "$result" 2>/dev/null || fail "PHP $php: expected '$want' (see $result)"
			done
			grep -q '^render ' "$result" 2>/dev/null || fail "PHP $php: no page was rendered (see $result)"
			if grep -q ' ok=no$' "$result" 2>/dev/null; then
				fail "PHP $php: pages that did not render cleanly (HTML in $out/page-$php-*.html):"
				grep ' ok=no$' "$result" | sed 's/^/  /'
			fi
			log="$out/debug-$php.log"
			if [ -s "$log" ]; then
				fail "PHP $php: $log is not empty:"
				head -n 20 "$log"
			fi
		done
	fi
	if [ "$failed" -ne 0 ]; then
		exit 1
	fi
	echo "Strict: every check passed."
fi
