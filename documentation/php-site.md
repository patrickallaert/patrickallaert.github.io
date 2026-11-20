# PHP site setup

Install Composer dependencies (`composer install --no-dev` for deployment)
and run `npm run build` when the CSS or browser scripts change. Deploy the
PHP sources, data and assets together. Only `docs/` is public. PHP reads
`src/data/site.json` directly; content updates do not need an asset build.

Include the project's `config/nginx.conf` in the vhost's `server` block.
The environment provides TLS and the PHP-FPM socket. Keep a generic internal
PHP location with `try_files $uri =404`, the standard FastCGI parameters
(including `SCRIPT_FILENAME` under the document root), and the socket.
Keep the static fallback `try_files $uri $uri/ =404`. Point the pool's
`auto_prepend_file` at the release's `bootstrap.php`; it handles canonical
redirects and loads Composer.
Validate Nginx and reload the vhost after activating PHP routes.

The canonical URLs are unchanged. Each page has one Nginx rewrite that accepts
both forms. PHP redirects slashless GET and HEAD page URLs to the trailing
slash, preserving the query string. Explicit `index.html` URLs and direct
PHP paths return 404.
Run the browser checks with `BASE_URL=https://conexao.local` for an HTTPS
vhost, or set it to the origin of an isolated test server.

## Registration rebase

Keep the bootstrap, Composer files and editorial routes from main. Append
the two exact registration rewrites from Registration, exclude their
slashless URLs from the bootstrap redirect, and extend the fixer
finder to the new POST and CLI files. Keep the database setup, controllers
and model on Registration only.

Use the common `Conexao\View\Layout` in the registration GET and POST
controllers. Move the visible page headings from the old layout into the
content views. The layout accepts a `Conexao\View\Page`: declare its title,
description, canonical path and body ID, and render the main content in
`__invoke()`. Override `renderStructuredData()` or `renderAfterFooter()` only
when needed. Pass data through constructors, not the caller's local scope.
The registration view base can extend Page and keep its existing escaping
and CSRF helpers. Remove the registration-only layout. Use a body ID of
`try-forro` for the free form and `admin` for administration; keep consent and
the promotional banner off for the admin. Preserve admin authentication
and registration's noindex response headers.
