# DOMAG Holland B.V. — WordPress & Docker Platform

Corporate & veterinary pharmaceutical product catalogue built on **WordPress** (`domag-holland` custom theme), ready for one-click Docker deployment via GitHub Container Registry (`ghcr.io`), Coolify, Docker Compose, or local Windows preview.

---

## 1. Local Windows Preview (No Docker Needed)
1. Double-click **`start-domag-wordpress.bat`** (or run `php -S 127.0.0.1:8085 router.php`).
2. Website: `http://127.0.0.1:8085/`
3. Admin Dashboard: `http://127.0.0.1:8085/wp-admin/`

---

## 2. Docker Deployment (Single Container or MySQL Stack)

### Option A — Zero-Config Single Container (SQLite)
Ideal for Coolify, Railway, Render, Fly.io, or quick VPS deployment:
```bash
docker compose up -d --build
```
The container automatically:
- Installs WordPress with the `domag-holland` theme active
- Seeds all 8 product categories, 81 veterinary products, corporate pages (`About Us`, `Certificates`, `Ingredients`, `Contact`), and primary menu
- Stores database state in persistent volume `/var/www/html/wp-content/database`

### Option B — Full MySQL 8 + WordPress Production Stack
```bash
DOMAG_DB_MODE=mysql WORDPRESS_DB_HOST=domag-db:3306 docker compose --profile mysql up -d --build
```

### Environment Variables
| Variable | Default | Description |
| :--- | :--- | :--- |
| `PORT` | `8085` | Host HTTP port mapped to container `:80` |
| `DOMAG_DB_MODE` | `sqlite` | `sqlite` (zero-config) or `mysql` |
| `DOMAG_ADMIN_USER` | `admin` | Initial WordPress admin username |
| `DOMAG_ADMIN_PASSWORD` | `Domag@2026!` | Initial WordPress admin password (change after login) |
| `DOMAG_ADMIN_EMAIL` | `info@domag.site` | Initial WordPress admin email |

---

## 3. GitHub Actions Auto-Build & Deploy (`ghcr.io`)
A ready-to-use GitHub Actions workflow is included at **`deploy/docker-deploy.yml`**.
To enable automatic Docker builds & pushes to `ghcr.io/<owner>/domag:latest` on every push to `main`:
1. Copy `deploy/docker-deploy.yml` to `.github/workflows/docker-deploy.yml` via the GitHub Web UI (**Add file -> Create new file**), **or** run locally:
   ```bash
   gh auth refresh -h github.com -s workflow
   mkdir -p .github/workflows && mv deploy/docker-deploy.yml .github/workflows/docker-deploy.yml
   git add -A && git commit -m "Enable GitHub Actions Docker workflow" && git push
   ```

Optional GitHub Repository Secrets for auto-deploying after build:
- **Webhook deploy (Coolify / Dokploy / Portainer):** `DEPLOY_WEBHOOK_URL`
- **SSH Docker Compose deploy:** `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_SSH_KEY`
