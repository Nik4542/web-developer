# Web Developer Portfolio

This repository contains two versions of the same portfolio frontend:

- `index.php` is the real PHP website.
- `index.html` is a static preview for GitHub Pages.

GitHub Pages automatically opens `index.html`. It does not execute PHP files.

## Run the PHP version locally

The PHP version uses:

- `index.php`
- `api/contact.php`
- `assets/css/style.css`
- `assets/js/main.js`
- `assets/videos/`

From the project directory, start the PHP development server:

```powershell
php -S 127.0.0.1:8100 -t .
```

If PHP is installed through XAMPP and is not available in `PATH`, use:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8100 -t .
```

Then open:

```text
http://127.0.0.1:8100/
```

## Publish the static preview with GitHub Pages

1. Create a GitHub repository and push this project to it.
2. Open the repository on GitHub.
3. Go to **Settings → Pages**.
4. Under **Build and deployment**, select **Deploy from a branch**.
5. Select the branch containing the website, usually `main`.
6. Select the folder `/ (root)`.
7. Save the settings and wait for GitHub to provide the Pages URL.

The preview uses only relative paths:

```text
assets/css/style.css
assets/js/main.js
assets/videos/hero-animation.mp4
```

## Contact form

The form in `index.html` is a visual preview. It does not send data and displays a preview message after validation.

GitHub Pages cannot execute:

- PHP
- `api/contact.php`
- Telegram bot logic
- server-side email sending

Real contact form delivery requires PHP-compatible hosting. Telegram tokens, email credentials, rate limiting, and spam protection must be configured securely on that server and must never be placed in frontend JavaScript.
