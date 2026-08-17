#!/usr/bin/env bash
# Deploy jsd-theme to managed Japanese hosting (ConoHa WING / Xserver).
#
# Always: lints the theme, builds a clean jsd-theme.zip in the repo root.
# Optionally: uploads it straight into wp-content/themes/ over SFTP, if
# scripts/deploy.env sets HOSTING_SFTP_HOST. Without that, it just builds
# the zip and prints the manual upload steps (外観 → テーマ).
#
# Usage: ./scripts/deploy-hosting.sh

set -euo pipefail
cd "$(dirname "$0")/.."

echo "==> Linting PHP..."
for f in jsd-theme/functions.php jsd-theme/front-page.php \
         jsd-theme/inc/cpt-jobs.php jsd-theme/inc/settings.php; do
	php -l "$f"
done

if [ -n "$(git status --porcelain -- jsd-theme)" ]; then
	echo "ERROR: jsd-theme/ has uncommitted changes." >&2
	echo "The zip is built from git history (git archive), not from disk —" >&2
	echo "commit or stash first, or the deploy won't contain your latest edits." >&2
	exit 1
fi

echo "==> Building jsd-theme.zip from the last commit (git archive)..."
rm -f jsd-theme.zip
( cd jsd-theme && git archive --format=zip -o ../jsd-theme.zip HEAD )
echo "    Built: jsd-theme.zip"

if [ -f scripts/deploy.env ]; then
	# shellcheck disable=SC1091
	source scripts/deploy.env
fi

if [ -n "${HOSTING_SFTP_HOST:-}" ]; then
	: "${HOSTING_SFTP_USER:?set HOSTING_SFTP_USER in scripts/deploy.env}"
	: "${HOSTING_SFTP_REMOTE_PATH:?set HOSTING_SFTP_REMOTE_PATH in scripts/deploy.env}"
	echo "==> Uploading to ${HOSTING_SFTP_HOST} over SFTP..."
	sftp -b - "${HOSTING_SFTP_USER}@${HOSTING_SFTP_HOST}" <<-SFTP
		cd ${HOSTING_SFTP_REMOTE_PATH}
		put -r jsd-theme
		bye
	SFTP
	echo "==> Done. Re-run the smoke checklist (RUNBOOK.md section 2b) on the live site."
else
	cat <<-MSG
		==> No SFTP config found. Manual step:

		  1. WP admin -> 外観 -> テーマ -> 新規追加 -> テーマのアップロード
		  2. Choose jsd-theme.zip -> 今すぐインストール -> 有効化
		  3. Run the smoke checklist (RUNBOOK.md section 2b)

		To skip this manual step next time, copy scripts/deploy.env.example to
		scripts/deploy.env and fill in HOSTING_SFTP_HOST / _USER / _REMOTE_PATH.
	MSG
fi
