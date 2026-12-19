# universities.educationdunia.com: new frontend

This is a copy of university.educationdunia.com. The backend is unchanged: same Laravel app, controllers, routes, models, helpers, admin panel and database. Only the public theme views and their assets were replaced.

## What changed

Theme: `themes/default/`

| Area | Files |
|---|---|
| New stylesheet | `public/assets/css/ud.css` |
| New script | `public/assets/js/ud.js` |
| Layout | `resources/views/frontend/layout/` (master, header, menu-items, footer, footer_subscribe_form) |
| Pages | `resources/views/frontend/pages/` (home, blogs, blog_details, page, contact) |
| Partials | `resources/views/frontend/includes/` (card styles s_one…s_five, sections, comments, share, popup, cookie bar, search, lead-form, page-header, pagination, post-meta, post-cats, privacy-check, ud-helpers) |
| Widgets | `resources/views/frontend/widgets/` |
| 404 | `resources/views/errors/404.blade.php` |
| `.htaccess` | The 4 same-site 301 redirects now use relative paths, so they stay on the new domain. |

The old CSS, JS and images are still in `public/assets/`. The new views don't load them.

## Kept from the old frontend

- Every route, form field name, AJAX endpoint and element ID used by comments, password-protected posts, the newsletter, language switch and dark mode.
- Admin theme options: home page sections and their order, sidebar widgets, blog list layout, columns and card style, single-post toggles, footer, GDPR bar, website popup (it still reopens every 15 seconds), custom header and footer scripts, and AdSense and custom ads.
- The admission enquiry iframe (form.distanceeducationportal.com) and its UTM and referer parameters. It appears in the article (moved below the intro), in the sidebar (via the Featured Blogs widget, as before) and on the contact page. The old site showed it a third time in the share block. That copy was removed.

## No longer applied

The admin options for theme colour, typography and Google fonts. The new design sets its own palette (ink blue `#172463` with marigold `#F2B01E`) and fonts (Anybody and Public Sans). The admin still saves these values, but the new views don't read them.

## Deploy

1. Upload this folder to the new domain's document root, the same way the old site is hosted.
2. In `.env`, set `APP_URL=https://universities.educationdunia.com`. Point it at the same database, or at a copy.
3. Run `php artisan view:clear` and `php artisan cache:clear`. The home sections are cached forever.
4. If posts embed absolute links to `university.educationdunia.com`, update them or add redirects.
