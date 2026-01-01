# Anime-str — PHP Anime Streaming Site

A responsive PHP-based anime streaming and blog site with a lightweight admin panel. This README documents the project's features, structure, how it was built, and steps to run it locally.

**Repository Summary**
- A frontend site with pages for browsing, searching and watching videos, a blog, and user auth UI.
- A small admin area (`vault-core`) to manage shows/tasks and simple site data.
- Media directories for `thumbnails/` and `videos/` and SQL exports in `sql/`.

**Features**
- Browse homepage with featured/recent/popular sections.
- Search and listing pages (`search.php`, `all.php`, `index.php`).
- Watch page with a HTML5 video player (Plyr) and poster thumbnails (`watch.php`).
- Like / Dislike buttons implemented via AJAX (`like_dislike.php`).
- Basic login/signup pages UI (`login.php`, `signup.php`) (UI only — adapt as needed).
- Blog pages (`blog.php`, `blog-details.php`).
- Admin panel: add/update/delete shows and manage simple tasks (`vault-core/*`).
- SQL dumps available under `sql/` for importing the example database.
- SASS sources under `sass/` and compiled CSS in `css/`.

**Tech Stack & Libraries**
- Backend: PHP (plain PHP files, no framework).
- Database: MySQL / MariaDB (SQL dumps included).
- Frontend: Bootstrap, jQuery, Owl Carousel, Plyr (video player), FontAwesome.
- Build: SASS used for styles (source in `sass/`, compiled `css/style.css`).

**Important Files & Locations**
- Root pages: `index.php`, `watch.php`, `search.php`, `blog.php`, `login.php`, `signup.php`.
- DB connection: `conn.php` (edit this to configure DB credentials).
- Like/dislike endpoint: `like_dislike.php` (AJAX POST endpoint returning JSON).
- Admin panel: `vault-core/` (contains `add_shows.php`, `list_shows.php`, `update_shows.php`, etc.).
- Assets: `css/`, `js/`, `img/`, `thumbnails/`, `videos/`.

**How it was built**
- Layout and components were built with Bootstrap and custom SASS (see `sass/` for sources).
- Video playback uses Plyr (CDN referenced in `watch.php`) for a consistent cross-browser UI.
- Client-side interactivity (carousels, menus) uses jQuery plugins (Owl Carousel, SlickNav, Nice Select).
- The backend uses procedural PHP to query MySQL — prepared statements are used in some places (e.g. `watch.php`) and simple POST handlers (e.g. `like_dislike.php`).
- Admin area is a minimal PHP CRUD console under `vault-core/` that performs create/read/update/delete operations directly against the database.

**Setup / Installation (Local)**
1. Install a PHP + MySQL stack (XAMPP, WAMP, Laragon, or similar).
2. Copy the project folder into your webserver's document root (e.g., `htdocs` or `www`).
3. Create a MySQL database and import one of the SQL dumps from the `sql/` folder (use phpMyAdmin or `mysql` CLI).
4. Edit the DB credentials in `conn.php` to match your local DB (host, user, password, database).
   - Example at project root: open `conn.php` and update variables.
5. Ensure the `videos/` and `thumbnails/` folders contain your media files and are readable by the web server.
6. Open the site in your browser (e.g., `http://localhost/your-project-folder/`).

**Configuration notes**
- `conn.php` contains database connection settings used across site and admin.
- SASS sources live in `sass/`; if you change SASS, recompile to `css/style.css` (use `sass` CLI or a build tool).
- The video player in `watch.php` points to `/videos/<filename>` and `thumbnails/` for poster images — ensure those paths match your setup.

**Admin panel (vault-core)**
- Lightweight admin console for managing shows and simple tasks.
- Access by navigating to the `vault-core` folder in the browser (e.g., `/vault-core/index.php`).
- The admin uses its own `conn.php` inside `vault-core/` — ensure credentials match or centralize to a single connection file.

**Security & Maintenance Notes**
- This project is a starter/demo: sanitize and validate all inputs before deploying to production.
- Use password hashing and a proper authentication system for real user accounts (the current `login.php` is UI focused).
- Protect admin routes and add CSRF tokens for form actions.
- Consider moving DB credentials outside of webroot or use environment variables.

**Development & Contribution**
- To modify styles, update SASS files in `sass/` and recompile.
- JS assets live in `js/`; modernizing with modules or a bundler is recommended for larger changes.

**Where to look first**
- Homepage: `index.php`
- Video player & likes: `watch.php` and `like_dislike.php`
- DB connection: `conn.php` (root) and `vault-core/conn.php`
- Admin: `vault-core/`

If you want, I can:
- Run a deeper scan to list all PHP endpoints and map routes.
- Harden the login and admin flows (add real authentication + hashed passwords).
- Add a setup script to import SQL and configure `conn.php` automatically.

---
Generated on 2026-01-01 — README created to help get the project running and understood.
