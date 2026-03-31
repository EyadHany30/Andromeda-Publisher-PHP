# Andromeda Publishing — PHP Version

The **second version** of the Andromeda Publishing and Academic Services website. This is the rebuild from static HTML into a dynamic PHP application — introducing server-side rendering, reusable includes, a working contact form with smart email routing, and server-side logging.

This version sits between the original HTML project and the final React SPA, and represents the transition from static pages to a real server-side application.

---

## 🌐 Live Site

Coming Soon

---

## 📁 Project Structure

```
PHP LAST VERSION/
├── index.php               # Home page
├── about.php
├── journals.php
├── books.php
├── conference.php
├── proceeding.php
├── contact.php
├── contact_handler.php     # Server-side form handler with smart email routing
├── career.php
├── right.php
├── p&a.php
├── bsm2025.php             # Proceeding detail pages
├── bsm2023.php
├── bsm2021.php
├── nudm2020.php
├── bsm2017.php
├── includes/
│   ├── header.php          # Shared HTML head — dynamic title, meta, CSS injection
│   ├── nav.php             # Shared navigation — included once, used on all pages
│   └── footer.php          # Shared footer
├── assets/                 # Images, logos, journals, books
├── files/                  # Downloadable templates and proposals
├── logs/
│   └── contact_log.txt     # Server-side backup log of all form submissions
├── style/
│   ├── footer&nav.css      # Shared nav and footer styles
│   ├── index.css
│   ├── about.css
│   └── ...                 # Per-page stylesheets
├── js/
│   ├── nav.js
│   ├── index.js
│   ├── abstract.js
│   └── ...
└── .htaccess
```

---

## ✨ Key Improvements Over the HTML Version

**PHP Includes — No more copy-pasting**

The biggest improvement over the HTML version. The nav, header, and footer were duplicated across all 15 HTML files — any change meant editing every single file. In the PHP version they are extracted into `includes/`:

```php
// Every page now starts like this — clean and maintainable
<?php
$pageTitle = "Andromeda Publisher — Books";
$pageCSS   = '<link rel="stylesheet" href="style/books.css" />';
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

<!-- page content here -->

<?php require_once 'includes/footer.php'; ?>
```

**Dynamic `<head>` injection**

`header.php` accepts variables set by each page before including it — `$pageTitle`, `$metaDesc`, `$pageCSS` — so every page gets its own title and meta description for SEO while sharing the same base HTML structure.

**Working contact form with smart email routing**

`contact_handler.php` is a full server-side form processor:

- Input sanitization with `strip_tags()` and `trim()`
- Full validation with proper HTTP status codes (422 for validation errors, 405 for wrong method)
- **Smart email routing** based on subject — journal inquiries route to the specific journal email (`awl@andromedapublisher.org`, `jais@andromedapublisher.org`, etc.), book inquiries go to `books@andromedapublisher.org`, everything else goes to `executive_director@andromedapublisher.org`
- Returns JSON responses consumed by the frontend JavaScript
- Saves a timestamped backup of every submission to `logs/contact_log.txt` on the server

**Responsive across all screen sizes**

Fully responsive layout — mobile, tablet, and desktop:

- Burger menu with full-screen overlay on mobile
- Hide-on-scroll header behavior
- Dropdown menus for Journals and Academic Services on desktop
- Active link detection based on current URL

---

## 🛠 Tech Stack

- PHP 8
- HTML5 / CSS3
- Vanilla JavaScript (ES6+)
- Apache / cPanel shared hosting
- Font Awesome 6
- Google Fonts — Poppins & DM Sans

---

## ⚙️ How It Works

Each page sets its own variables then pulls in the shared includes:

```php
<?php
$pageTitle = "Andromeda Publisher — Journals";
$metaDesc  = "Browse all open access journals published by Andromeda.";
$pageCSS   = '<link rel="stylesheet" href="style/journals.css" />';
require_once 'includes/header.php';  // renders <head> with dynamic title/meta/css
require_once 'includes/nav.php';     // renders nav — same on every page
?>

<!-- page-specific HTML here -->

<?php require_once 'includes/footer.php'; ?>
```

The contact form submits via JavaScript `fetch()` to `contact_handler.php` which processes, validates, routes, logs, and responds with JSON — the frontend then shows a success or error message without reloading the page.

---

## 🔄 Evolution

| Version           | Stack               | Repo                                                                       |
| ----------------- | ------------------- | -------------------------------------------------------------------------- |
| v1 — Static       | HTML, CSS, JS       | [andromeda-html](https://github.com/EyadHany30/Andromeda-Publisher-HTML)   |
| v2 — This project | PHP, Apache         | [andromeda-php](https://github.com/EyadHany30/Andromeda-Publisher-PHP)     |
| v3 — SPA          | React, Tailwind CSS | [andromeda-react](https://github.com/EyadHany30/Andromeda-Publisher-React) |

---

## 👨‍💻 Author

**Eyad Hany Farouk**
Fullstack Developer at Andromeda Publishing and Academic Services

[![Gmail](https://img.shields.io/badge/Gmail-D14836?style=for-the-badge&logo=gmail&logoColor=white)](mailto:eyadhany30@gmail.com)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0077B5?style=for-the-badge&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/eyad-hany-a11379229/)
[![GitHub](https://img.shields.io/badge/GitHub-100000?style=for-the-badge&logo=github&logoColor=white)](https://github.com/EyadHany30)
