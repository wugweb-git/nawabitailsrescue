# Nawabi Tails Rescue (nawabitailsrescue.org)

WordPress source and deployment repository for [nawabitailsrescue.org](https://nawabitailsrescue.org/) hosted on **Hostinger**.

---

## 📁 Repository Structure & Strategy

For WordPress sites on shared/cloud hosting (Hostinger), there are two standard ways to manage Git:

### Option 1: Track Custom Code Only (Recommended)
Track your custom child theme (e.g. `astra-child`), custom snippets, or custom plugins:
- Keeps the repo small, fast, and secure.
- WP Core updates and general plugin updates happen safely in WordPress Admin.
- Auto-deploys straight into `public_html/wp-content/themes/<your-theme>/` or `public_html/wp-content/`.

### Option 2: Track `wp-content`
Track plugins, themes, and mu-plugins in `wp-content/`:
- Version controls all themes and plugins together.
- `.gitignore` ignores `wp-content/uploads/`, cache, and `wp-config.php`.

---

## 🚀 Auto-Deployment Options on Hostinger

You can use either of the following two deployment methods:

### Method A: Hostinger Native Git (via Webhook)
Hostinger hPanel has a built-in Git deployment tool:
1. Log in to **Hostinger hPanel** -> Select your website `nawabitailsrescue.org`.
2. Go to **Advanced** -> **Git**.
3. Fill in:
   - **Repository**: `https://github.com/wugweb-git/nawabitailsrescue.git`
   - **Branch**: `main`
   - **Install directory**: `public_html` (or `public_html/wp-content/themes/astra-child`)
4. Click **Create**.
5. Once created, Hostinger will show an **Auto-Deployment Webhook URL**.
6. In GitHub, go to **Settings** -> **Webhooks** -> **Add webhook**:
   - **Payload URL**: Paste the Hostinger Webhook URL.
   - **Content type**: `application/json`.
   - **Trigger**: `Just the push event`.
7. Click **Add webhook**. Every push to `main` will automatically deploy!

---

### Method B: GitHub Actions via FTPS / SFTP (Included in `.github/workflows/deploy.yml`)
1. Go to your Hostinger hPanel -> **Files** -> **FTP Accounts**.
2. Note your **FTP Host/IP**, **Username**, and **Password**.
3. In this GitHub repository, go to **Settings** -> **Secrets and variables** -> **Actions**.
4. Add three repository secrets:
   - `FTP_SERVER`: Your Hostinger FTP Host (e.g., `ftp.nawabitailsrescue.org` or server IP).
   - `FTP_USERNAME`: Your FTP username.
   - `FTP_PASSWORD`: Your FTP password.
5. Pushing to `main` will automatically sync changed files via GitHub Actions.

---

## 🔒 Security Notice
- Never commit `wp-config.php` (contains database passwords & authentication salts).
- Never commit `wp-content/uploads/` (user-uploaded media files).
- Keep `.gitignore` updated.
