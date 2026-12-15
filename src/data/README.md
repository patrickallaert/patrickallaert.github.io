# Site Data

`site.json` is the single source of structured programme data. Keep it
editorial: only store information that changes between trimesters or values
that cannot be derived safely.

## Data Model

- `trimesters` contains every programme to publish, in display order. An `archived` trimester stays in the calendar but is omitted from the current timetables.
- `noClassDates` lists dates on which every class scheduled that day is cancelled.
- `schedule` contains the recurring class slots for a trimester. `rotatingTeachers` lists teachers who rotate without assigning dates. `helpers` lists the alternative helpers for a slot, without assigning dates.
- `events` contains only the information needed by the calendar, shared programme pages, or featured-event promotion. Event-page content is edited directly in `docs/`.
- `freeIntros` feeds the calendar and the upcoming free-session list. An `event` reuses a recurring event; a `course` identifies a free trial, which is merged with the regular class when the date and group match. `followedBy` points to a social; an event's `timeOverrides` supplies its exceptional hours by date.
- `featuredEvent` identifies the entry in `events` promoted across the site. The shared PHP layout renders the banner, and Home and Events render their promotional blocks from the same selection. Set it to `null` to remove all promotion without an asset build. Promotional links always lead to the event page, never directly to its registration form.
- `venues`, `teachers`, and `courses` provide shared labels and course-specific display options.

## Derived By The Generator

- Venue links are derived from venue IDs: `brochet` becomes `/venues/#brochet`.
- Teacher links are derived from teacher IDs: `simon` becomes `/about/#simon`.
- Standard course links are derived from course IDs: `level-2` becomes `/levels/#level-2`.
- Guest-event links are derived from their event IDs: `2026-10-camila-alves` becomes `/events/2026-10-camila-alves/`. Calendar occurrences link to that page's `#programme` section.
- `level-N` and `roots-N` titles and CSS classes are inferred from their IDs.
- Day names and the weekday for each no-class date are derived automatically.
- Session duration classes are generated from the schedule.
- Weekly calendar occurrences are derived from `recurrence`, whose `starts` value is the first occurrence. `interval` changes the number of weeks between occurrences, `skipFirstOfMonth` omits the first occurrence of every month, and `excludedDates` removes individual exceptions. One-off or irregular occurrences use `dates`. A regular class offered as a free trial belongs to both classes and initiations without being duplicated; standalone trials only belong to initiations.

## Generated HTML Blocks

- `scripts/build-classes.js` replaces the `class-schedules` block in `docs/classes/index.html`.
- `scripts/build-levels.js` replaces the `course-sessions:<course-id>` blocks in `docs/levels/index.html`.
- `scripts/build-venues.js` replaces the `venue-sessions:<venue-id>` blocks in `docs/venues/index.html`.
- `scripts/build-calendar.js` writes all individual class and event occurrences into the calendar block in `docs/events/index.html`.
- `scripts/build-links.js` creates the communication link list and its downloadable SVG and PNG QR codes. Upcoming guest events are derived from `site.json`; stable destinations are kept in the script so they do not enlarge programme data.

For the MVP, `docs/` is both the GitHub Pages publication directory and the
directly edited HTML source. Do not create a separate `site/` directory. Edit
HTML outside generated markers by hand; edit generated content through
`site.json` and rerun `npm run build`.

The registration status and external form link in `docs/register/index.html`
are edited directly when registrations open or close.
See [Class registration modes](../../documentation/class-registration.md) for
the reusable HTML blocks and switching checklist.

Temporary notices are edited directly in `docs/` and use the generic `notice`
class. They are not part of the programme data or propagated automatically.

The unlisted `/links/` page is generated for the communication team. Keep it
out of navigation and `sitemap.xml`; its QR codes always use production URLs.

Guest-event pages, prices, registration forms, social summaries, and archive
cards are edited directly in `docs/events/`. Keep only their calendar or
featured-event metadata in `site.json`. Every guest-event page with workshops
must expose its programme as `<section id="programme">`.

The `/try-forro/` view reads upcoming dates from `freeIntros`. Edit the
editorial copy and registration instructions in `src/View/Pages/TryForro.php`.
