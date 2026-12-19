# Google Forms integration

## Weekly classes

The January–March 2027 form is linked from `/register/`. Set
`registrationOpen` on the trimester in `src/data/site.json` to open or
close registration and its timetable links together. Keep only one
trimester open, and stop accepting responses in Google Forms when closing.

The team handles capacity, waiting lists, confirmations and payments
manually. To mark a group as waitlisted, update its label in both the
`Class` and `Second class` questions in Google Forms and set
`registrationLabel` on that schedule slot in `src/data/site.json` to
the exact same label. If only one role is waitlisted, include the role
in the label. Remove the override when reverting to the original label.
This only changes the registration label and the prefilled answer; the
timetable title and registration link stay the same. Verify the
`entry.*` IDs and both prefilled class choices after editing the form.

The bank details in the registration view must match the payment
instructions from the team. The optional EPC QR uses the same
amount as the site summary, not the submitted Google Forms response.

### Public Google Form changes for the payment workflow

Apply these in the Google Forms editor before publishing the site changes.
Keep the current questions and response sheet unchanged. Only rename
class choices when needed, as described above.

Add this to the form description before the questions:

> To change your classes, role or registration option, go back to
> https://conexao.be/register/ before submitting.

Replace the existing payment note in the final section with:

> You can pay once you submit the form. If any of your selected classes is
> marked WAITING LIST for your dance role, please do not pay yet. We will
> contact you if a place becomes available. Your place is confirmed once
> we receive your payment.

Under **Settings > Presentation > Confirmation message**, use:

> Thanks for registering! We’re looking forward to dancing with you.
>
> If any of your selected classes is marked WAITING LIST for your dance
> role, please do not pay yet. We will contact you if a place becomes
> available.
>
> Otherwise, please make your bank transfer. See the bank details at
> https://conexao.be/register/#payment.
>
> Your place is confirmed once we receive your payment.

## Free initiations and trial classes

On `/try-forro/`, the dates come from the programme. The Google Form's
exact labels and checkbox field ID live in `src/View/Pages/TryForro.php`.
Update both when the form's options change. A session is selectable only
when its date, venue and time match a configured option.

The site preselects dates but does not submit the registration. The
form loads on request on desktop; mobile and no-JavaScript browsers
open the same selection directly in Google Forms. Remove expired options
from Google Forms too, since its public link works independently of the site.

## Workshop registration reference

The Camila Alves event used workshop and role selectors, a price summary, and
a prefilled Google Form. The complete implementation is preserved in commit
`463e83c24872d9a12cb218e4ad806fecf432ecc1`.

Retrieve the relevant versions without restoring the whole site:

```sh
git show 463e83c24872d9a12cb218e4ad806fecf432ecc1:docs/events/2026-10-camila-alves/index.html
git show 463e83c24872d9a12cb218e4ad806fecf432ecc1:src/scripts/event-registration.js
git show 463e83c24872d9a12cb218e4ad806fecf432ecc1:src/styles/site.scss
git show 463e83c24872d9a12cb218e4ad806fecf432ecc1:scripts/check-event-registration.js
git show 463e83c24872d9a12cb218e4ad806fecf432ecc1:package.json
```

## How it worked

- Each workshop had radio choices for `Not attending`, `Leader`, `Follower`,
  and `Either`, matching one row of the Google Form's required role grid.
- Google Forms field identifiers were used as input names. For a new form,
  obtain and verify its prefilled link: do not reuse the old `entry.*` identifiers
  or assume its answer values are unchanged.
- The form's `data-prices` mapped workshop counts to package prices. JavaScript
  ignored `Not attending` choices, updated an accessible live summary, and
  disabled continuation until at least one workshop was selected.
- At widths of at least `42rem`, continuation loaded the embedded Google Form
  with the selection in its query parameters and scrolled to registration.
  Changing a selection afterwards required continuing again to update the form.
- On narrower screens, the native GET form opened the prefilled form in another
  tab. Without JavaScript, that same external form remained accessible.
- Selecting workshops did not submit a registration or reserve a place.

Keep the Google Form focused on email, first and last name, optional city,
optional photo/video preference, and the required attendance-and-role grid.
Keep the event description and newsletter subscriptions outside it. The
confirmation used was: "Thank you. We have received your registration request.
Your place is not confirmed yet; we will contact you by email."

## Reusing it

Adapt the archived markup, script, scoped SCSS, build entry, and browser test
together. Verify field mappings, prices, empty selection, mixed roles, changed
selection, mobile navigation, desktop embedding, and keyboard access against
the new Google Form before publishing.

## After an event

Keep its dated URL, programme, images, metadata, and calendar history. Add it
to the past-events list, remove registration controls, and clear `featuredEvent`
if it was featured. Run the build to update promotions and communication links.
Disable responses in Google Forms as well: old shared links remain usable
otherwise. Git preserves the interactive implementation; no dormant form or
registration assets need to remain published.
