# Settings sidebar and footer layout

## Intent

On `/settings/profile`, the settings tabs sit in a row under the page heading, and the
footer is a separate full-width band. The partner wants the tabs to become a full-height
left sidebar, with the "Settings" heading and description moved into the right content
column, and the footer arranged so it does not cut across that sidebar.

## Goals

- Settings tabs (Profile, Account, Security, Appearance) form a left column that spans
  the full height of the settings content area.
- The "Settings" heading and "Manage your profile and account settings" description
  appear in the right column, above the page content.
- Exactly one full-width footer sits at the page bottom, below the sidebar, so it never
  overlaps or covers the sidebar.
- Adopter settings keep the public shell; staff/admin settings keep the staff shell and
  staff navigation.

## Non-goals

- No route, controller, or permission changes.
- No change to Profile, Account, Security, or Appearance page contents.
- No new database columns or dependencies.

## Constraints

- `resources/js/app.ts` resolves settings pages through `SettingsShell`, which selects
  `PublicLayout` for adopters and `AppLayout` for staff/admin.
- `PublicLayout` renders `PublicHeader`, a slot, then `PublicFooter`.
- `AppLayout` renders a fixed staff sidebar, a header, and a slot. It has no footer.
- `resources/js/layouts/settings/Layout.vue` currently renders the heading above a
  flex row of tabs and content, so it is the place to restructure.

## Approaches considered

1. **Restructure `settings/Layout.vue` only (chosen).** Move the heading into the right
   column, keep the tabs in a left column that stretches (`self-stretch` / `h-full`),
   and leave the single footer in `PublicLayout`. Smallest change and keeps the existing
   shell split intact.
2. **Create a third settings layout shell.** Gives full control over header, sidebar,
   and footer but duplicates `PublicLayout`/`AppLayout` behaviour and risks
   reintroducing the adopter staff-sidebar bug.
3. **Style the existing tab row to look like a sidebar.** Does not satisfy the
   full-height requirement and leaves the footer spanning the whole page.

Approach 1 was chosen: it touches one layout file plus the footer slot wiring, and it
preserves the role-aware shell that was just fixed.

## Decisions

- The settings sidebar uses the existing `NavItem` list and active-state logic.
- The heading moves into the right column in `settings/Layout.vue`.
- `PublicFooter` is rendered once by `PublicLayout` at the page bottom for public pages,
  including adopter settings. For staff/admin, the staff sidebar remains and the settings
  sidebar is nested in the content area, without a public footer.
- Responsive behaviour is preserved: the left column stacks above the content on small
  screens.

## What is left to the builder

- Implement the layout change with tests that guard the new structure.
- Verify with `composer ci:check`, `npm run build`, and a browser check of
  `/settings/profile` for both adopter and staff.
