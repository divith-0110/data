# Divith M — Student Portfolio and Registration Website

A simple, multi-page student portfolio and online registration demo. The interface uses basic HTML elements and straightforward CSS without unnecessary animations or effects.

## Pages and files

- `index.php` — Home page.
- `resume.php` — Resume details, with a Print / Save as PDF option.
- `biodata.php` — Bio-data page.
- `registration.php` — Online registration form.
- `submit.php` — Receives the form using HTTP POST, validates the submitted values with PHP, and displays a formatted confirmation or error page.
- `includes/header.php` — Shared page header and navigation.
- `includes/footer.php` — Shared page footer.
- `includes/functions.php` — HTML-escaping helper used by the submission page.
- `assets/style.css` — Website styling.
- `assets/script.js` — jQuery client-side form validation.
- `Dockerfile` — PHP web server configuration for Render.

## Run locally

Install PHP 8.0 or later. Open a terminal in this project folder and run:

```bash
php -S localhost:8000
```

Open <http://localhost:8000> in your browser.

## Deploy on Render

1. Push the **contents** of this folder to the root of the GitHub repository.
2. In Render, create or open the Web Service connected to that repository.
3. Select Docker as the runtime.
4. Keep the Root Directory blank when `Dockerfile` is in the repository root.
5. Set the Dockerfile Path to `./Dockerfile` and the Docker Build Context Directory to `.`.
6. Deploy the service.

## Registration form behaviour

The registration page sends the entered details to `submit.php` using the HTTP `POST` method. jQuery performs client-side checks, and PHP validates the data again on the server. The server escapes submitted values before displaying them in the confirmation page.

This is a demonstration for the assignment: it displays the submitted details but does not store them in a database or send email. jQuery is loaded from its public CDN, so client-side jQuery validation requires an internet connection. Server-side PHP validation still runs when the form is submitted.

## Resume PDF

The GitHub repository inspected for this repair did not contain the referenced `downloads/Divith_M_Resume.pdf` file. The broken download links have therefore been removed. Use the **Print / Save as PDF** button on the Resume page and select **Save as PDF** in the browser's print dialog.
