# Student Registration Form — Programming Assignment 2

A responsive online student registration form built with **HTML, CSS, JavaScript, jQuery and PHP**.

## Features

- Student details form: name, email, phone, date of birth, gender, course and address.
- Required-field, email, phone-number and date validation in the browser and on the PHP server.
- jQuery AJAX submits the form to `submit.php` without reloading the page.
- PHP validates the submitted information and returns JSON.
- Every registration is saved in an SQL database (PostgreSQL online, SQLite locally).
- Submitted information is displayed in a formatted success panel.
- User-entered values are inserted using jQuery `.text()` to avoid treating them as HTML.
- Responsive layout for mobile and desktop screens.

## Requirements

- PHP 7.4+ (PHP 8+ recommended)
- A web browser
- Internet connection to load the jQuery CDN and Google Fonts (the form's core PHP processing runs locally).

## Run locally on macOS / Windows / Linux

1. Install PHP if it is not already installed.
2. Extract this ZIP file.
3. Open Terminal / Command Prompt and change directory into the extracted `student_registration_assignment` folder.
4. Start PHP's built-in development server:

   ```bash
   php -S localhost:8000
   ```

5. Open **http://localhost:8000** in your browser.
6. Fill in the form and click **Submit application**. The submitted details should appear below the form.

> Do not open `index.php` by double-clicking it. PHP must run through a PHP-enabled server.

## Host it online

Upload the complete folder contents to a PHP-enabled hosting provider (for example, a shared hosting account that supports PHP). Keep the `assets` folder and `submit.php` in the same project directory as `index.php`.

After uploading, open the public URL supplied by your hosting provider and test a registration. Hosting setup, account creation and domain configuration depend on the provider and are not included in this ZIP.

## Database

Registrations are stored in a table named `registrations` (`db.php` creates it automatically on first use).

| Where it runs | Database used |
|---|---|
| Locally (`php -S localhost:8000`) | SQLite file at `data/registrations.sqlite` (ignored by git) |
| Online (Vercel / Render) | PostgreSQL, read from the `DATABASE_URL` environment variable |

To connect the online sites to a PostgreSQL database:

1. Create a free PostgreSQL database (for example Neon, from Vercel → **Storage** → **Create Database**, or directly at neon.com).
2. Copy its connection string, which looks like `postgres://user:password@host/dbname?sslmode=require`.
3. Add it as an environment variable named `DATABASE_URL` in the Vercel project settings and in the Render service's **Environment** tab.
4. Redeploy. Use the same `DATABASE_URL` on both so all registrations end up in one place.

### Viewing registrants

Open **`/registrations.php`** on the site (for example `http://localhost:8000/registrations.php`) to see every registered student in a table, with a **Download CSV** button.

The page is password protected. Set an `ADMIN_PASSWORD` environment variable on Vercel and Render (and redeploy). Until it is set, the page stays locked. To try it locally:

```bash
ADMIN_PASSWORD=choose-a-password php -S localhost:8000
```

You can also view the stored data in the database provider's table viewer or SQL editor:

```sql
SELECT * FROM registrations ORDER BY registered_at DESC;
```

## Project structure

```text
student_registration_assignment/
├── index.php
├── submit.php
├── db.php
├── registrations.php
├── README.md
└── assets/
    ├── style.css
    └── script.js
```

## How the technologies are used

| Technology | Purpose |
|---|---|
| HTML | Creates the registration form and result section. |
| CSS | Styles the page, form fields, buttons and submitted details. |
| JavaScript | Performs browser-side interaction and phone input filtering. |
| jQuery | Handles form submission, AJAX communication and displaying the result. |
| PHP | Receives, validates and processes the submitted form data. |

## Important note

This is an academic demonstration. Submitted data is validated, saved to the database and displayed in the browser. Add appropriate privacy and security controls before using it to collect real personal data.
