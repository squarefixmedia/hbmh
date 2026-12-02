# HBMH Lalitpur website

Website for Harriet Benson Memorial Hospital, Lalitpur (a unit of Emmanuel Hospital Association).
Plain HTML, no build step. English pages are in the main folder, Hindi pages in `hi/`.

## What's inside

| File / folder | What it is |
| --- | --- |
| `index.html` | Home |
| `about.html`, `services.html`, `community.html`, `contact.html` | Main pages |
| `documents.html` | Audited statements FY 2025-26 and the medicine price list (searchable) |
| `hi/` | The same six pages in Hindi |
| `documents/` | The PDF statements and the Excel price list |
| `assets/img/` | Logo and colour-graded photos |
| `contact.php` | Sends contact-form messages to lalitpur@eha-health.org (works on Hostinger) |
| `.htaccess` | Forces HTTPS and caches images (Hostinger only) |

## Put it on GitHub

1. Sign in at github.com and click **New repository**. Name it `hbmh-website`, keep it **Private**, and click **Create repository**.
2. On the new repository page, click **uploading an existing file**.
3. Unzip this folder on your computer, open it, select everything inside (including the `hi`, `assets` and `documents` folders) and drag it into the browser window.
4. Click **Commit changes**.

Hidden files: on a Mac press Cmd+Shift+. in Finder to see `.htaccess` before dragging; on Windows turn on View > Hidden items.

## Publish it on Hostinger (from GitHub)

1. Buy **hbmh-health.org** in Hostinger (Domains > Get a new domain; 3 years as agreed with the MD). Then in hPanel open **Websites**, choose hbmh-health.org, then **Advanced > GIT**.
2. For a private repository, copy the SSH key Hostinger shows and add it in GitHub under the repository's **Settings > Deploy keys**.
3. Enter the repository address (for example `git@github.com:YOUR-USERNAME/hbmh-website.git`), branch `main`, and leave the install path empty so it deploys to `public_html`. The `public_html` folder must be empty first.
4. Click **Create**, then **Deploy**. To update the site later, change files on GitHub and click **Deploy** again, or turn on **Auto deployment** using the webhook URL Hostinger gives you.
5. In hPanel go to **Security > SSL** and make sure the free SSL certificate is active.

Without GitHub: in hPanel open **File Manager > public_html**, upload the zip and choose **Extract**.

## After it goes live

- Send a test message from the Contact page and check it arrives at lalitpur@eha-health.org. If it doesn't, create a mailbox like `website@yourdomain` in Hostinger Emails; Hostinger delivers mail more reliably from its own domains.
- To replace a document, upload the new file into `documents/` with the same file name.
