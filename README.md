# CLSU Collegian Laravel + Statamic Guide

This project is a Laravel site that uses Statamic for flat-file content. Article entries are stored as Markdown files in the repository, and can also be edited in Statamic's browser-based Control Panel.

What is already in Statamic:
- Articles

What is still in the legacy static files for now:
- Multimedia
- Issues / Archives
- Site config

If you want, we can migrate multimedia and issues into Statamic later too. For now, this README explains how to update everything that is currently in the repo.

## Control Panel

Statamic has a browser-based admin area called the Control Panel.

Local:
- `http://127.0.0.1:8010/cp`

If the site is already deployed:
- `https://your-domain/cp`

What it is for:
- Create and edit Statamic entries
- Manage content without opening Markdown files directly
- Publish or unpublish content

### Statamic Pro trial notice

This local project has Statamic Pro enabled so more than one editor account can use the Control Panel. You may see a licensing alert after signing in.

- For local development, click **Snooze** and continue working.
- Before deploying a live site, add a valid Statamic Pro license through **Manage Licenses**.

### Accounts and password resets

If you do not have a login yet, create a Statamic user from the terminal:

```powershell
php please make:user
```

Choose:
- your name
- your email
- a password
- `yes` when asked if the user should be a super user

The local `.env` uses `MAIL_MAILER=log`, so password-reset messages are saved to the local log instead of being delivered to an email inbox. To send real password-reset emails on a deployed site, configure a real SMTP provider in `.env` (`MAIL_MAILER`, host, port, username, password, and from address).

## Recommended workflow

You have two ways to update the site:

1. Use the Statamic Control Panel for articles
2. Use VS Code to edit the flat files directly

For multimedia and issues, you will still edit the JS files in VS Code until those sections are migrated too.

## Articles

Articles now live in:

```text
content/collections/articles/
```

Each article is one Markdown file.

Example file:

```text
content/collections/articles/2026-07-15.clsu-posts-38-new-master-plumbers-in-july-2026-mple.md
```

### Edit an existing article in VS Code

1. Open `content/collections/articles/`
2. Open the article's `.md` file. The filename begins with its date and slug.
3. Update the YAML front matter between the opening `---` and closing `---`.
4. Update the article body below the closing `---` using HTML or Markdown.
5. Save the file and refresh the article page.

For example, this article is edited here:

```text
content/collections/articles/2026-05-21.gov-umali-to-be-awarded-honoris-causa-once-ched-oks-clsu-bor-endorsement.md
```

### Add a new article in VS Code

1. Open `content/collections/articles/`
2. Duplicate an existing `.md` file
3. Rename it using a date and slug, for example:
   `2026-07-26.my-new-article.md`
4. Open the file and edit the front matter at the top
5. Update the article body below the `---`
6. Save the file
7. Refresh the page in the browser

### Important article fields

Use these fields in the front matter:

- `title`
- `slug`
- `category`
- `displayCategory`
- `summary`
- `author`
- `authorLine`
- `date`
- `readTime`
- `image`
- `imageAlt`
- `imageCaption`
- `featured`
- `published`

Example:

```yaml
---
title: 'My New Article'
slug: my-new-article
category: 'News'
displayCategory: 'NEWS'
summary: 'Short summary shown in cards and previews.'
author: 'YOUR NAME'
authorLine: 'By YOUR NAME/CLSU Collegian'
date: '2026-07-26'
readTime: '3 min read'
image: 'PHOTOS/NEWS/my-image.jpg'
imageAlt: 'Description of the image'
imageCaption: 'Optional caption'
featured: true
published: true
---
```

### Create or update an article in the Control Panel

1. Open `http://127.0.0.1:8010/cp`
2. Log in
3. Go to `Collections`
4. Open `Articles`
5. To update an article, click its title. To create one, click `Create Entry`.
6. Update the fields and article body.
7. Click `Save & Publish` when the article is ready to appear on the site.

### What happens after you save

- The article appears in the correct section page
- The homepage can pick it up for cards and featured areas
- The article has its own URL
- Social previews use the article title, summary, and image

## Multimedia

Multimedia entries are still stored in:

```text
public/data/multimedia.js
```

### Step-by-step: add a video

1. Open `public/data/multimedia.js`
2. Find the `window.CLSU_MULTIMEDIA = [...]` list
3. Copy one existing object
4. Paste it below the others
5. Update the fields
6. Save the file
7. Refresh the browser

### Multimedia fields

- `title`
- `date`
- `platform`
- `featured`
- `presenterLabel`
- `presenter`
- `editorLabel`
- `editor`
- `technicalDirectorLabel`
- `technicalDirector`
- `videographerLabel`
- `videographer`
- `embedUrl`
- `sourceUrl`
- `aspectRatio`

Example:

```js
{
    title: "New Video Title",
    date: "2026-07-26",
    platform: "Facebook Reel",
    featured: false,
    presenterLabel: "Host:",
    presenter: "YOUR NAME",
    editorLabel: "Editor:",
    editor: "YOUR NAME",
    embedUrl: "https://www.facebook.com/plugins/video.php?...",
    sourceUrl: "https://www.facebook.com/reel/...",
    aspectRatio: "portrait"
}
```

### Notes for multimedia

- Set `featured: true` only for the videos you want shown in the featured video row
- Use a valid embed URL and source URL
- Save the file in VS Code, then refresh the site

## Issues / Archives

Issues are still stored in:

```text
public/data/issues.js
```

### Step-by-step: add a new issue

1. Open `public/data/issues.js`
2. Find the `window.CLSU_ISSUES = [...]` list
3. Copy one issue object
4. Paste it below the others
5. Update the fields
6. Save the file
7. Refresh the browser

### Issue fields

- `slug`
- `title`
- `titleLineTwo`
- `label`
- `date`
- `subtitle`
- `summary`
- `image`
- `imageAlt`
- `links`

Example:

```js
{
    slug: "my-new-issue",
    title: "MY NEW ISSUE",
    titleLineTwo: "VOL. 67 SPECIAL ISSUE",
    label: "Issue Release",
    date: "2026-07-26",
    subtitle: "A short subtitle for the issue",
    summary: "A longer description of the issue.",
    image: "PHOTOS/ISSUES/my-issue.jpg",
    imageAlt: "My new issue cover",
    links: [
        {
            label: "Google Drive",
            url: "https://example.com"
        },
        {
            label: "Flipbook",
            url: "https://example.com"
        }
    ]
}
```

## Site config

General homepage settings are still in:

```text
public/data/site-config.js
```

That file usually controls:
- breaking ticker text
- featured article settings
- trending list data

## Assets

Put images and files in the `public/` folder.

Common paths:
- `public/PHOTOS/`
- `public/assets/`
- `public/css/`
- `public/js/`
- `public/data/`

When you reference an image in an article or issue, use the path from `public/`.

Example:

```text
PHOTOS/NEWS/news16.jpg
```

## How updates reach the live site

1. Edit the file in VS Code or in the Control Panel
2. Save your changes
3. Test locally
4. Commit and push to GitHub
5. Render or your host deploys the new version

## Production deployment requirements

The Docker image runs Nginx and PHP-FPM as an unprivileged `app` user. It does not run Laravel's development server or database migrations at startup.

Set these service environment variables in Railway or another Docker host:

- `APP_KEY`: a unique Laravel application key. Generate one locally with `php artisan key:generate --show` and save it as a secret in the host dashboard.
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL`: the public HTTPS URL of the deployed site.
- `SESSION_DRIVER=cookie`
- `SESSION_SECURE_COOKIE=true`
- `CACHE_STORE=array`
- `STATAMIC_PRO_ENABLED=true` if the site will keep multiple Statamic editor accounts. A Statamic Pro license is required before the site goes live.

Articles and Statamic editor accounts are file-based (`content/` and `users/`), so they are deployed with the repository and do not depend on SQLite. The app does not use the SQLite database at runtime with the configuration above. If you later add database-backed Laravel users, queues, sessions, cache, or other persistent application data, provision a managed database or persistent disk first.

## Quick summary

- Articles: use Statamic entries in `content/collections/articles/` or the Control Panel
- Multimedia: edit `public/data/multimedia.js`
- Issues: edit `public/data/issues.js`
- Control Panel: `http://127.0.0.1:8010/cp`
# Statamic Control Panel and article photos

## Open the Statamic Control Panel

On Windows, start the Laravel site with `.\scripts\serve-windows.ps1` (or run the **Laravel: Serve** VS Code task), then open **http://127.0.0.1:8010/cp**. This selects a PHP runtime with GD JPEG support so Statamic can process `.jpg` uploads after sending them to Google Drive. On macOS or Linux, use PHP 8.4 with GD built with JPEG support, then run `php artisan serve`. Sign in with your Statamic user account. The Control Panel is served at `/cp`; no separate Statamic application is needed. If you do not have an account yet, run `php please make:user` and follow the prompts to create one. On the deployed site, use `https://YOUR-DOMAIN/cp`.

If `/cp` redirects or its appearance differs from what you expect, check `config/statamic/cp.php` and the user's role/permissions. The CP configuration may be edited independently of the public site.

## Google Drive image storage setup

The `article_photos` Statamic asset container uses the `google` filesystem disk. Existing `PHOTOS/...` files and content values remain in place and continue rendering. New images uploaded in the CP are served through `/media/...`; the first request copies an image into `storage/app/media-cache/` so later page views do not call Drive.

### Configure Google Drive OAuth

Use an OAuth client tied to the Google account that owns or can edit the article-photo Drive folder. A user refresh token gives uploads storage in that user's Drive quota.

1. In [Google Cloud Console](https://console.cloud.google.com/), select a project, enable the **Google Drive API**, and configure the OAuth consent screen. Add the `https://www.googleapis.com/auth/drive` scope and add your Google account as a test user while the app is in testing.
2. Under **APIs & Services → Credentials**, create an **OAuth client ID** (Desktop app is suitable for a local project). Copy its client ID and client secret.
3. On the OAuth consent screen, change the Publishing status to **In production** before creating the refresh token. Google refresh tokens for an External app left in Testing expire after 7 days.
4. Open the [OAuth 2.0 Playground](https://developers.google.com/oauthplayground/). Click the settings gear, enable **Use your own OAuth credentials**, and enter the OAuth client ID and secret. In Step 1, authorize `https://www.googleapis.com/auth/drive`; in Step 2, exchange the authorization code for tokens and copy the refresh token.
5. Create or choose a folder in the user's Google Drive and copy the folder ID from its URL (the part after `/folders/`).
6. Set these variables in `.env` locally and in your deployment's environment settings:

   ```dotenv
   GOOGLE_DRIVE_FOLDER_ID=your-folder-id
   GOOGLE_DRIVE_CLIENT_ID=your-oauth-client-id
   GOOGLE_DRIVE_CLIENT_SECRET=your-oauth-client-secret
   GOOGLE_DRIVE_REFRESH_TOKEN=your-refresh-token
   GOOGLE_DRIVE_CA_BUNDLE=
   ```

   Keep the client secret and refresh token private. `.env` is gitignored; never commit OAuth credentials. The legacy `GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON_BASE64` setting is an optional fallback only when all three OAuth variables are empty.

The app can start without Drive credentials, and legacy local `PHOTOS/...` images keep working. After changing hosted environment variables, redeploy/restart the service so Laravel reloads configuration.

### Upload images in Statamic

1. Sign in at `/cp` with a user who can edit articles and assets.
2. Open **Collections → Articles**, create or edit an article, and use **Featured Image** to upload a JPG, JPEG, PNG, or WebP file or select an existing asset.
3. Save/publish the entry. The upload is stored in the shared Drive folder; the article page, listing cards, related stories, and share metadata use the same image.

The container rejects files larger than 10 MB. Keep `public/PHOTOS/` in place while old content still references it. The optional bulk migration is intentionally not run automatically.
