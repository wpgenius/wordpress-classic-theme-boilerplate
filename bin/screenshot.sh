#!/usr/bin/env bash
# Renders .wordpress-org/screenshot.svg into screenshot.png (1200×900, the
# size WordPress.org shows) with headless Chrome or Chromium.
#
#   bin/screenshot.sh
#
# Edit the SVG to change the picture: it is the theme's own artwork, so the
# screenshot holds nothing that needs a licence beyond the theme's own.
# Set CHROME to the browser binary if it isn't found.
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."
svg="$PWD/.wordpress-org/screenshot.svg"
[ -f "$svg" ] || { echo "Missing $svg" >&2; exit 1; }

chrome=${CHROME:-}
if [ -z "$chrome" ]; then
	for c in "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" "/Applications/Chromium.app/Contents/MacOS/Chromium" google-chrome google-chrome-stable chromium chromium-browser; do
		if [ -x "$c" ] || command -v "$c" >/dev/null 2>&1; then chrome=$c; break; fi
	done
fi
[ -n "$chrome" ] || { echo "Chrome or Chromium not found; set CHROME=/path/to/browser" >&2; exit 1; }

tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
printf '<!doctype html><html><head><style>html,body{margin:0;overflow:hidden}img{display:block}</style></head><body><img src="file://%s" width="1200" height="900"></body></html>\n' "$svg" > "$tmp/shot.html"
"$chrome" --headless=new --disable-gpu --hide-scrollbars --allow-file-access-from-files \
	--force-device-scale-factor=1 --window-size=1200,900 \
	--screenshot="$PWD/screenshot.png" "file://$tmp/shot.html" >/dev/null 2>&1
file screenshot.png 2>/dev/null || ls -l screenshot.png
