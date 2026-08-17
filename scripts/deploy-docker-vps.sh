#!/usr/bin/env bash
# Deploy jsd-theme to a Docker-based VPS (Vultr, DigitalOcean, any Ubuntu
# box running Docker) using docker/docker-compose.prod.yml.
#
# Syncs jsd-theme/ and docker/ (compose file, Caddyfile) over SSH, then
# brings the containers up on the remote host. Never touches
# docker/deploy.env — that stays on the VPS, it holds real DB passwords.
#
# Requires scripts/deploy.env with VPS_SSH_HOST, VPS_SSH_USER,
# VPS_REMOTE_PATH set. Copy scripts/deploy.env.example to start.
#
# Usage: ./scripts/deploy-docker-vps.sh

set -euo pipefail
cd "$(dirname "$0")/.."

if [ ! -f scripts/deploy.env ]; then
	echo "Missing scripts/deploy.env — copy scripts/deploy.env.example and fill it in." >&2
	exit 1
fi
# shellcheck disable=SC1091
source scripts/deploy.env

: "${VPS_SSH_HOST:?set VPS_SSH_HOST in scripts/deploy.env}"
: "${VPS_SSH_USER:?set VPS_SSH_USER in scripts/deploy.env}"
: "${VPS_REMOTE_PATH:?set VPS_REMOTE_PATH in scripts/deploy.env}"

echo "==> Linting PHP..."
for f in jsd-theme/functions.php jsd-theme/front-page.php \
         jsd-theme/inc/cpt-jobs.php jsd-theme/inc/settings.php; do
	php -l "$f"
done

REMOTE="${VPS_SSH_USER}@${VPS_SSH_HOST}"
echo "==> Syncing theme + docker stack to ${REMOTE}:${VPS_REMOTE_PATH}..."
ssh "${REMOTE}" "mkdir -p ${VPS_REMOTE_PATH}"
rsync -az --delete jsd-theme "${REMOTE}:${VPS_REMOTE_PATH}/"
rsync -az --exclude 'deploy.env' docker "${REMOTE}:${VPS_REMOTE_PATH}/"

if ! ssh "${REMOTE}" "test -f ${VPS_REMOTE_PATH}/docker/deploy.env"; then
	cat <<-MSG >&2
		==> docker/deploy.env does not exist on ${VPS_SSH_HOST} yet.
		    SSH in and create it once, from docker/deploy.env.example, before
		    containers can start:
		      ssh ${REMOTE}
		      cp ${VPS_REMOTE_PATH}/docker/deploy.env.example ${VPS_REMOTE_PATH}/docker/deploy.env
		      nano ${VPS_REMOTE_PATH}/docker/deploy.env   # fill in real passwords
	MSG
	exit 1
fi

if ssh "${REMOTE}" "grep -qE 'CHANGE_ME|your-domain\.example' ${VPS_REMOTE_PATH}/docker/deploy.env"; then
	cat <<-MSG >&2
		==> ${VPS_REMOTE_PATH}/docker/deploy.env still holds placeholder values.
		    Replace them before deploying. Leaving them means MariaDB initialises with
		    a password that is public in this repo, and Caddy asks Let's Encrypt for a
		    certificate for "your-domain.example", which is always rejected.
		    MariaDB only reads DB_PASSWORD on FIRST start — fixing it later needs
		    docker compose down -v, which wipes the database.
	MSG
	exit 1
fi

echo "==> Bringing containers up on ${VPS_SSH_HOST}..."
ssh "${REMOTE}" \
	"cd ${VPS_REMOTE_PATH}/docker && docker compose --env-file deploy.env -f docker-compose.prod.yml up -d"

echo "==> Done. Run the smoke checklist (RUNBOOK.md section 2b) against https://<SITE_DOMAIN>."
