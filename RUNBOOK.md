# RUNBOOK — how to run, test, deploy, and survive alone

For the day you (Jeffery) are the only person maintaining this. Everything here is
copy-paste ready. No memory required.

---

## 1. Run it locally

```bash
# Fast visual check (no Docker, ~18s):
npx @wp-playground/cli@latest start --path=jsd-theme --port=8881 --php=8.2
# → http://localhost:8881  (auto-logged-in as admin)

# Real stack (needs OrbStack/Docker running) — use this for anything serious:
npx @wordpress/env start
# → http://localhost:8888  admin / password
# First time only:
npx @wordpress/env run cli wp theme activate jsd-theme
```

Broken beyond repair? Reset and start clean:

```bash
npx @wordpress/env destroy && npx @wordpress/env start
npx @wordpress/env run cli wp theme activate jsd-theme
```

---

## 2. Test after ANY code change

There are no automated tests — that is normal for a classic WP theme this size.
The workflow is: **lint → smoke checklist → mobile check**.

### 2a. Lint (10 seconds, catches white-screens)

```bash
php -l jsd-theme/functions.php && php -l jsd-theme/front-page.php \
  && php -l jsd-theme/inc/cpt-jobs.php && php -l jsd-theme/inc/settings.php
```

A PHP syntax error takes the WHOLE site down. This catches it before upload.

### 2b. Smoke checklist (2 minutes, in the browser)

- [ ] Front page loads, all 6 sections visible (hero / about / jobs / results / recruit / contact)
- [ ] 職種 admin: add a test job → appears on front page, numbered by order
- [ ] 職種 admin: delete it → demo fallback cards return
- [ ] JSD設定: change one field, save → text changes on front page
- [ ] JSD設定: empty that field, save → default text returns
- [ ] No PHP warnings printed on the page (WP_DEBUG is on locally — warnings show)

### 2c. Mobile check

Narrow the browser below 768px. Everything must remain usable.
(Known open defect: no nav menu below 768px — see README todos.)

### 2d. Injection check (after touching settings.php or any form code)

```bash
npx @wordpress/env run cli wp eval \
  'update_option("jsd_content", jsd_content_sanitize(array("stats"=>array(array("X","<script>alert(1)</script>")))));'
curl -s http://localhost:8888/ | grep -o "<script>alert" && echo "FAIL: XSS!" || echo "OK: stripped"
npx --yes @wordpress/env run cli wp option delete jsd_content
```

---

## 3. Deploy to real hosting (ConoHa / Xserver)

The theme is plain files — deployment is "upload the folder".

**Scripted:** `./scripts/deploy-hosting.sh` — lints the theme, builds the zip, and (if
`scripts/deploy.env` has `HOSTING_SFTP_*` set) uploads it straight over SFTP. Without that
config it just builds the zip and prints the manual steps below. See section 3d.

**Manual:**

```bash
# Build a zip from exactly what's committed (git archive, not the raw disk —
# commit first, uncommitted edits won't be included):
cd jsd-theme && git archive --format=zip -o ../jsd-theme.zip HEAD && cd ..
```

1. WP admin → 外観 → テーマ → 新規追加 → テーマのアップロード → `jsd-theme.zip` → 有効化
2. Re-run the smoke checklist (section 2b) on the live site
3. Set: 設定 → 表示設定 → homepage = 固定ページ (front-page.php takes over automatically)

**Update an already-live theme:** same zip, upload via 外観 → テーマ; WP asks to replace. Or
FTP/File Manager: overwrite `wp-content/themes/jsd-theme/`. Always lint (2a) BEFORE uploading —
a syntax error white-screens the live site.

**Content survives theme updates.** Jobs and JSD設定 text live in the DATABASE, not the theme
folder. Replacing the theme never touches them. (Exception: Customizer settings are tied to the
theme name — don't rename the theme folder.)

---

## 3b. Deploy to a bare VPS (Vultr / DigitalOcean / any Ubuntu 24.04 LTS or newer box)

This is a **different mechanism** from local dev, not a bigger version of it. `wp-env` and
`wp-playground` are Node tools for a laptop — a VPS gets the real stack installed directly:
nginx + PHP-FPM + MariaDB as system services. No `npx`, no Docker, no containers.

Use this for the Vultr staging box (see AGENTS.md decision 3). Run as a non-root sudo user.
This is the manual, native-install path — see section 3c for the scripted Docker alternative.

**24.04 is a floor, not a requirement.** Any newer Ubuntu LTS works. The version that has to
be right is **PHP 8.2** (it matches ConoHa/Xserver), and step 2 installs that from
`ppa:ondrej/php` rather than from Ubuntu's own repo — so the distro's bundled PHP version
never comes into it. On a just-released LTS, check that `ppa:ondrej/php` publishes for that
codename before you commit to it.

```bash
# 1. Update the system
sudo apt update && sudo apt upgrade -y

# 2. Web server + database + PHP 8.2 (matches .wp-env.json / hosting target)
sudo apt install -y nginx mariadb-server software-properties-common unzip
sudo add-apt-repository -y ppa:ondrej/php && sudo apt update
sudo apt install -y php8.2-fpm php8.2-mysql php8.2-curl php8.2-gd \
  php8.2-mbstring php8.2-xml php8.2-zip php8.2-imagick php8.2-intl

# 3. Secure MariaDB (interactive — set a root password, answer Y to the rest)
sudo mysql_secure_installation

# 4. Create the WordPress database + user
sudo mysql -u root -p <<'SQL'
CREATE DATABASE jsd_wp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'jsd_wp'@'localhost' IDENTIFIED BY 'CHANGE_ME_STRONG_PASSWORD';
GRANT ALL PRIVILEGES ON jsd_wp.* TO 'jsd_wp'@'localhost';
FLUSH PRIVILEGES;
SQL

# 5. Install WP-CLI — makes the rest of this scriptable, no admin-UI clicking
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar && sudo mv wp-cli.phar /usr/local/bin/wp

# 6. Download WordPress core
sudo mkdir -p /var/www/jsd
sudo -u www-data wp core download --path=/var/www/jsd

# 7. wp-config.php
sudo -u www-data wp config create --path=/var/www/jsd \
  --dbname=jsd_wp --dbuser=jsd_wp --dbpass='CHANGE_ME_STRONG_PASSWORD' --dbhost=localhost

# 8. Install WordPress itself (creates the site + first admin user)
sudo -u www-data wp core install --path=/var/www/jsd \
  --url="https://your-domain.example" \
  --title="株式会社JSD" \
  --admin_user="CHOOSE_A_USERNAME" \
  --admin_password="CHANGE_ME_STRONG_PASSWORD" \
  --admin_email="you@example.com"

# 9. Deploy this theme (clone the repo, copy just jsd-theme/ into place)
git clone <this-repo-url> /tmp/kibou-base-theme
sudo cp -r /tmp/kibou-base-theme/jsd-theme /var/www/jsd/wp-content/themes/
sudo chown -R www-data:www-data /var/www/jsd/wp-content/themes/jsd-theme
sudo -u www-data wp theme activate jsd-theme --path=/var/www/jsd

# 10. nginx site config
sudo tee /etc/nginx/sites-available/jsd.conf > /dev/null <<'NGINX'
server {
    listen 80;
    server_name your-domain.example;
    root /var/www/jsd;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }
    location ~ /\.ht {
        deny all;
    }
}
NGINX
sudo ln -s /etc/nginx/sites-available/jsd.conf /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx

# 11. Free SSL (needs a real domain pointed at this server's IP first)
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.example

# 12. Basic firewall + brute-force protection
sudo ufw allow OpenSSH && sudo ufw allow 'Nginx Full' && sudo ufw enable
sudo apt install -y fail2ban
```

**Redeploying after a code change** (once the above is done once):

```bash
cd /tmp/kibou-base-theme && git pull
sudo cp -r jsd-theme/* /var/www/jsd/wp-content/themes/jsd-theme/
sudo chown -R www-data:www-data /var/www/jsd/wp-content/themes/jsd-theme
```

Content (jobs, JSD設定) is in the database — untouched by this. Same rule as managed hosting.

**Why steps 3–4 use `mysql`, not `wp db create`:** `wp-cli` needs `wp-config.php` to exist
before it can talk to the database, and `wp-config.php` needs the database to exist first.
The order above breaks that circular dependency.

---

## 3c. Deploy to a VPS with Docker (scripted)

Alternative to 3b for the same Vultr-style box — same end result, different mechanism. See
`docker/docker-compose.prod.yml` for the reasoning (Caddy instead of nginx+certbot, named
volumes, `WP_DEBUG` off — a different, production-shaped file from `.wp-env.json`).

**First time only, on the VPS itself:**
```bash
ssh you@your-vps
sudo apt update && sudo apt install -y docker.io docker-compose-plugin
mkdir -p /home/you/jsd-site/docker
```
Then create `docker/deploy.env` on the VPS from `docker/deploy.env.example` — real DB
passwords go here, and only here. It never gets created or synced from your laptop.

**Every deploy after that, from your Mac:**
```bash
cp scripts/deploy.env.example scripts/deploy.env   # first time only — fill in VPS_SSH_*
./scripts/deploy-docker-vps.sh
```

What it does: lints the theme, `rsync`s `jsd-theme/` and `docker/` (compose file + Caddyfile,
never `deploy.env`) to the VPS over SSH, then runs `docker compose up -d` remotely.

Reset: `ssh you@your-vps "cd jsd-site/docker && docker compose down"` (add `-v` to also wipe
the database — same danger as `wp-env destroy`, don't run it against real content).

---

## 3e. First deploy — do it in this order

A freshly deployed WordPress has **no admin account**. Whoever loads
`/wp-admin/install.php` first creates it and owns the site. This is not theoretical:
Caddy's new certificate is published to public Certificate Transparency logs within
minutes, and scanners watch those logs, so an obscure hostname is not protection.

Close the window before it opens:

1. **Vultr firewall — restrict port 443 to your own IP** (`curl -s https://ifconfig.me`).
   Leave port 80 open to everyone; Let's Encrypt validates over HTTP and cannot issue
   or renew without it.
2. `./scripts/deploy-docker-vps.sh` — starts the containers. This does **not** decide
   who can reach them; the firewall does.
3. Run `install.php`, pick 日本語 on the first screen, and use a username that is not
   `admin`.
4. Configure: activate the theme, set permalinks to 投稿名 (also flushes the `jsd_job`
   rewrite rules), tick the "discourage search engines" box, delete Hello Dolly, Akismet,
   and the sample post/page.
5. **Then** widen the 443 rule to `0.0.0.0/0` — and add a separate `::/0` rule, because
   Vultr keeps IPv4 and IPv6 rules as distinct entries.

**Never leave a deployed-but-uninstalled WordPress reachable from the internet**, not even
for a few minutes.

`docker compose down -v` wipes `caddy_data` along with the database, so the certificate is
re-issued from scratch on the next deploy. Let's Encrypt allows 5 duplicate certificates per
hostname per week — don't loop on `down -v`.

---

## 3d. Why these are scripts, not just copy-paste

`scripts/deploy-hosting.sh` and `scripts/deploy-docker-vps.sh` wrap sections 3 and 3c so a
future dev runs one command instead of retyping steps by hand.

**What the scripts add over copy-paste:**
- Lint runs automatically, every time, before anything touches a server — can't forget it
- Config lives in one gitignored file per machine (`scripts/deploy.env`), not scattered
  across memory or old terminal history
- Fail loudly and stop (`set -euo pipefail`, explicit checks) instead of half-completing

**What they deliberately don't do:**
- No hidden defaults. Missing config = the script refuses to run, not "guesses" a target.
- No secrets pass through them or through this repo. `scripts/deploy.env` holds only
  hostnames/paths; the real database passwords in `docker/deploy.env` are created directly
  on the VPS and are never read, synced, or touched by anything that runs on a laptop.
- They don't replace the manual steps in 3 / 3b / 3c — those stay, because a script that
  fails is easiest to debug by someone who's read the steps it's standing in for.

Both scripts are executable (`chmod +x` already applied) — run with `./scripts/<name>.sh`,
not `sh scripts/<name>.sh` (the shebang already picks bash; `sh` on some systems is a
stricter shell and can reject syntax the script actually needs).

---

## 4. Security — before launch and ongoing

### Before launch (one-time)
- [ ] Admin password: long and unique (NOT admin/password — that is local-only)
- [ ] Admin username: not "admin"
- [ ] Install SiteGuard WP Plugin: changes login URL, adds captcha, blocks brute force
- [ ] WP auto-updates ON (core + plugins) — most hacks come through outdated plugins
- [ ] HTTPS on (hosts give free SSL — one click)
- [ ] Delete unused themes/plugins on the server (each one is attack surface)

### Ongoing (monthly, 10 min)
- [ ] Log into WP admin — apply any pending updates
- [ ] Check the host's backup ran (ConoHa/Xserver include automatic backups — verify, don't assume)
- [ ] Glance at SiteGuard's login-attempt log

### Theme code rules (when editing PHP)
- Every `echo` of a variable → wrap in `esc_html()` / `esc_url()` / `esc_attr()`
- Every form → nonce + capability check (see inc/settings.php for the working pattern)
- Every saved input → sanitize (see jsd_content_sanitize)
- Never trust anything from `$_POST` / `$_GET` / the database

---

## 5. If you are the only one left

### What lives where — the mental map

| Thing | Lives in | Lost if… |
|---|---|---|
| Design + code | `jsd-theme/` in this git repo | repo lost → push a remote NOW |
| Site text (jobs, JSD設定) | the server's **database** | server lost without backup |
| Uploaded images | server's `wp-content/uploads/` | server lost without backup |
| Hosting + domain | the CLIENT's account | client stops paying |

### The three files that explain everything
1. `AGENTS.md` — what this project is, every decision and why
2. `README.md` — todo list + local dev commands
3. This file — operations

### Disaster playbook

**Site is white-screened after a theme update** → re-upload the last working zip via FTP/host
file manager. This is why you lint before deploying and keep the previous zip.

**Site hacked / defaced** → host support (Japanese, phone) can restore from their backup.
That's most of why we chose a Japanese managed host. Then: change all passwords, update
everything, ask the host for the infection report.

**Locked out of WP admin** → hosts have a phpMyAdmin; reset the password directly in the
database (`wp_users` table) or via host support.

**Client's staff broke the content** → content is data, the design is code. Nothing they do in
职種/JSD設定 can break layout. Restore text by hand or from a DB backup.

**You inherit this repo with zero memory** → read AGENTS.md, run section 1 of this file,
click through the admin. Total time to working knowledge: ~30 minutes.

### The one thing to do today
This repo has **no remote**. If your laptop dies, everything is gone:

```bash
# after creating an empty private repo on GitHub:
git remote add origin git@github.com:<you>/kibou-base-theme.git
git add -A && git commit -m "Admin interface + docs" && git push -u origin master
```

Last updated: 2026-08-08
