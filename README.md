# Eventre — Event & Festival Website

> **Course project:** I built this in 2025 as a course project while learning web development. It is for learning and reference only. Do not use it in production.

Eventre is an event website for a music festival. It has a landing page, speakers/artists, event, news, and contact pages. Built in 2025 as a course project. This one is a work in progress.

## Pages

- `index.php` — landing page (festival intro, countdown, gallery, ticket pricing, registration form)
- `speakers.php` — speakers/artists
- `event.php` — event details
- `news.php` / `news-view.php` — news list and single news
- `contact.php` — contact page

## Tech stack

- PHP
- MySQL (planned for the news section)
- HTML, CSS, JavaScript, jQuery
- Bootstrap, Slick, Magnific Popup, Isotope, SyoTimer, Themefisher fonts

## Project structure

- `header.php`, `footer.php` — shared layout
- `db.php` — database connection (database name `event`)
- `css/`, `js/`, `images/`, `plugins/`, `uploads/` — assets

## Status

- Layout pages are mostly finished, with some placeholder ("lorem ipsum") content.
- Forms point to `#` and are not connected to a handler.
- The news section is prepared for a `news` table, but the query is commented out.
- The admin dashboard and ticket booking were planned, but not built.
- This repo has no `.sql` file. You need to create the `event` database yourself.

## Setup

1. Copy the folder into `htdocs` (XAMPP) or `public_html`.
2. Create a MySQL database named `event` and edit `db.php`.
3. Add your own Google Maps API key in `footer.php` where it says `YOUR_GOOGLE_MAPS_API_KEY`.
4. Open `index.php` in your browser.

## Notes

- This is a course project from 2025. Keep it as a reference; do not deploy it as-is.
- The Google Maps key that came with the original theme was removed before publishing.
