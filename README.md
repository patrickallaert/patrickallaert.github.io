# Conexão Website Rebuild

Rebuild of `sarahforro.com` for `https://conexao.be/`.

## Development

Install dependencies:

```bash
npm install
```

Compile the stylesheet:

```bash
npm run build
```

Watch the stylesheet during edits:

```bash
npm run watch:css
```

Run the full local verification suite:

```bash
npm run verify
```

This runs SCSS linting, rebuilds the assets, and runs calendar and browser checks. It expects the local Nginx and PHP-FPM site to be available at `http://conexao.local/` (or the origin set in `BASE_URL`).

Run only the contrast audit:

```bash
npm run test:contrast
```

The contrast audit can be configured with environment variables:

```bash
BASE_URL=http://conexao.local PAGES=/,classes/ npm run test:contrast
```

Run the informative CSS usage audit against a local server:

```bash
BASE_URL=http://conexao.local npm run audit:css
```

It reports rules that are not encountered and declarations whose removal does
not change their computed property across the public pages at mobile, tablet,
and desktop widths. These are review candidates, not automatic failures: the
current content and Chromium cannot exercise every possible future state. Each
declaration is evaluated independently, so rerun the audit and visual checks
after every cleanup batch: two declarations may be interchangeable separately
but not removable together.

`docs/` is the Nginx document root. Edit page content and metadata in
`src/View/Pages/`, outside the document root. Edit editorial content there.
Update `src/data/site.json` for shared programme and event data. PHP reads
these data on request; no HTML build is required.

Generated assets live in `docs/assets/`:

- `docs/assets/site.css`
- `docs/assets/calendar.js` and `docs/assets/consent.js`

Regenerate them with `npm run build`.

QR codes in `docs/assets/qr/` are checked-in assets, not part of the build.
To add one for a new event, run
`npm run qr -- event-2027-01-example /events/2027-01-example/` and commit
the SVG and PNG. The link works without a QR code.

## Current structure

- `docs/GET/`: Unphramed-style PHP entry points; `docs/assets/` and other public files remain static
- `src/View/`: common layout, invokable pages and shared view components
- `src/data/`: small structured data files shared across the site
- `src/styles/`: SCSS source
- `documentation/`: product and visual brief
- `site-source/`: collected material from the current live site

## Visual design

The site uses a single visual design named Roots. Its complete SCSS source is
maintained in `src/styles/site.scss` and compiled to `docs/assets/site.css`.

Architects Daughter is used consistently for the primary editorial headings
(`h1` and `h2`). Smaller structural headings retain the Roots typography so
schedules and dense content remain easy to scan.

The optimized logo used by the site lives in `docs/assets/logos/`. Its source
is one of the official SVG variants in `Logos/SVG/`; do not edit the originals
during the web optimization process.

## SCSS conventions

Nest selectors under their nearest stable structural or component parent, and
do not repeat a page ID or class that is already implied by the surrounding
SCSS block. Use `&` for states and pseudo-classes.

Keep a semantic class when the HTML structure alone is not a sufficiently
stable styling contract. Classes describe content, roles, or states rather than
visual appearance. Do not repeat the parent context in descendant class names:
for example, use `#praticas .details`, not `.pratica-details`. When a modifier
class is necessary, use a separate class such as `.component.state`, not a BEM
name such as `.component--state`. Structural selectors such as `:first-child`
may express priority when content order is a stable part of the document.

Nesting is not a reason to increase specificity or to duplicate a component in
a later override layer. Roots is the only design: keep one definitive
declaration for each component and place responsive rules with that component
whenever cascade order permits it.

Reuse a visual token or component only when it has multiple real uses. Prefer
the shared surface, highlight, and shadow tokens over one-off differences that
are too subtle to communicate meaning. Do not add aliases for identical values
unless they represent roles that may vary independently. Keep dedicated colours
for semantic states such as course levels, calendar categories, notices, and
featured events. SCSS-only refactoring must preserve the rendered result and
pass `npm run lint:css`. No fixed nesting-depth limit is imposed; stop nesting
when the selector no longer belongs to one clear parent.

The official Conexão palette is defined by the `--brand-*` properties in
`:root`. Rotate the colours of the current featured event through the
`--featured-event-*` properties rather than editing the banner and promotional
blocks separately. Event-detail pages may override their semantic
`--event-*` properties under an event-specific content class.

Keep the official palette distinct from the functional site colours such as
`--paper`, `--surface`, `--ink`, `--gold`, and `--sage`. Course and calendar
colours are semantic: they may reference the official or functional palette,
but their names describe the information they communicate rather than a visual
shade.

## Site data model

`src/data/site.json` contains the structured information that changes with the
programme: trimesters, schedules, venues, teachers, courses, events, and
free sessions for the calendar. Every configured trimester is published in JSON order.
Class registration is maintained directly in its view, not in the programme data.
See [Class registration modes](documentation/class-registration.md) for the
open and closed HTML blocks and the checklist for switching between them.

The permanent `/try-forro/` page and its contextual links are edited directly
in the page views. Between campaigns, keep the page online with a next-dates message and
remove the old sessions and registration link. Keep past `freeIntros` entries
in the data so that the calendar retains its history.

The session layout and registration block are preserved in Git:

```sh
git show e658dcb29a49ae6660788dd1c47018d6fc27aa39:docs/try-forro/index.html
```

When new dates are confirmed, reuse the `.free-intro-sessions` articles and
`.free-intro-registration` block from that version; their styles remain in
`src/styles/site.scss`. Update dates, anchors, venues, languages, and the form
URL, add the sessions to `freeIntros` for the calendar, and update the contextual
links on Home, Classes, Events, and Register.

Level 1 trials can be announced before a full trimester is ready: give these
`freeIntros` entries an explicit `time`, `venue`, and `course: "level-1"`.
The calendar includes them in both filters and merges them with matching
scheduled classes once the trimester is added. Run `npm run test:calendar`
to check this transition. Do not reuse an old registration form for new dates.

## Current approach

PHP follows Unphramed's MVC and native routing conventions: Nginx chooses
the controller by method, and controllers render `Conexao\View\Layout`.
The editorial pages do not need a database. See [PHP site setup and the
Registration rebase](documentation/php-site.md).

The promotional banner is selected manually through `featuredEvent`. Events
without an image receive only the banner, not an empty image-based feature.
Worlds Café links to `/events/#worlds-cafe`; after 22 November 2026, set
`featuredEvent` back to `null`. Do not automatically promote
unconfirmed activities. Community gatherings have their own calendar filter.

The shared `src/scripts/consent.js` manages optional Google Analytics and YouTube
preferences through one dialog. Visitors can accept both, refuse both, or choose
each service separately. Choices are stored under `conexao-cookie-preferences`
for 180 days per origin and can be changed through `Cookie preferences` in the
footer. The same interface works on production, acceptance, and local previews;
the unlisted `/links/` page is excluded. The Legal page remains accessible
without an automatic consent prompt.

Google Analytics 4 uses measurement ID `G-4EZ01891D3`. Its tag loads only on
`conexao.be` after analytics consent, so acceptance and local visits are not sent
to the production property. YouTube is controlled independently: its inert HTML
template becomes a lazy-loaded player on the homepage when allowed, without
autoplay. Otherwise, a local preview and play button open the same preferences.
Withdrawing YouTube consent restores that preview. Keep the external YouTube
link available for visitors without JavaScript.

Maintain the dialog and footer control directly in each public HTML page, and
include the deferred consent script when adding a page. Run `npm run build:js`
after changing the script. Validate production collection in GA4 Realtime after
deploying and accepting analytics.

Edit editorial HTML in the page class's `__invoke()` method. Controllers
supply programme data; no build rewrites the page classes. The layout
renders shared metadata from the page's properties. When adding,
renaming, or removing a public page:

- update its title, description, canonical URL, Open Graph data, and social card
- add or remove its canonical URL in `docs/sitemap.xml`
- keep non-indexable pages out of the sitemap and declare `noindex` in their HTML

Special-event URLs include their year and month, for example
`/events/2026-10-camila-alves/`. When moving an existing event to this format,
keep a permanent Nginx redirect for both variants of its old URL:

```nginx
location = /events/mardio-milena {
    return 301 /events/2026-09-mardio-milena/$is_args$args;
}

location = /events/mardio-milena/ {
    return 301 /events/2026-09-mardio-milena/$is_args$args;
}
```

The previous workshop registration integration is documented in
[Event registration](documentation/event-registration.md), with its Git reference
for reuse in future events.

`docs/robots.txt`, `docs/sitemap.xml`, the homepage JSON-LD, favicons, and the
shared social image are static files maintained by hand.
