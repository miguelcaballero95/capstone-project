# StallSpot design direction: Night Market

Single source of truth for the redesign. Nothing here is implemented yet. Implementation changes `resources/css/app.css`, `vite.config.ts` (fonts), the layouts and the pages, in that order.

## 1. What StallSpot is (and how the site says it)

StallSpot is where **market organizers in Ontario list events and stands**, and **vendors apply for a stand**. Organizers approve or reject. That is the whole product.

A first-time visitor must get this in under 5 seconds from the home hero alone:

- **H1**: `Find a stand at Ontario's markets. Fill the stands at yours.`
- **Subhead**: `Organizers list an event and its stands. Vendors apply with a message. Organizers approve or reject, and vendors see the result.`
- **CTAs**: `Create an account` (primary, `/register`), `Log in` (text link).

Tagline kept from the current site: `Find your spot. Fill your fair.` (footer only).

## 2. Feature inventory

Copy may only describe what is in this list. Source: `routes/web.php`, controllers, policies.

### Guest
- Create an account as organizer or vendor: first name, last name, business name, email, password (min 8, mixed case, number, symbol).
- Log in. Request a password reset link by email. Set a new password.
- Browse, filter and search upcoming events, and open an event: everything a vendor sees except the stands and the organizer email. The page asks them to log in or create an account to see stands and apply, and brings them back to the event afterwards.

### Organizer
- Create an event: name, address, city, start and end date, category, description, featured image, venue map image (static image upload, max 2 MB each).
- Add any number of stands to an event: label, size, description.
- See upcoming events in a table. See past events on a separate page.
- See a "Finish setting up your event" checklist listing missing details.
- Edit an event: all fields, add/edit/remove stands, replace/remove images.
- Delete an event on a confirmation page that shows how many stands and applications go with it, lists approved vendors with their email, and asks to type the event name when there are any. Vendors are not notified.
- On the event page, see per stand: pending count, approved count, and a link to review.
- See all applications for their events, filter by status, open one (business name, email, message, submitted date), and **approve or reject** it while it is pending. Approving rejects the other pending applications for that stand, and a stand has one approved vendor at most.
- Browse events and open any event, including stands, without applying.
- Edit profile (in the dashboard, `/dashboard/profile`): first name, last name, email, business name, description.

### Vendor
- Browse upcoming events: filter by category and city, search by name or description.
- Open an event: dates, address, city, category, organizer business name and email, featured image, venue map image, stand list. A stand with an approved vendor shows as taken.
- Apply for a stand with a message (max 1,000 characters). One application per stand. A taken stand can't be applied for; the apply page leads back to the event.
- See their applications, filter by status (pending, approved, rejected).
- While pending: edit the message or delete the application.
- Edit profile.

### Fixed vocabularies
- **Categories**: Food & Beverage, Arts & Crafts, Music & Entertainment, Clothing & Accessories, Home & Decor, Health & Beauty, Other.
- **Cities**: Toronto, Ottawa, Mississauga, Brampton, Hamilton, London, Markham, Vaughan, Kitchener, Windsor, Oakville, Waterloo, Burlington, Niagara Falls, Other.
- **Application statuses**: pending, approved, rejected.

### Never claim
Interactive or clickable floor maps, booth selection on a map, payments or fees, a free plan or any pricing, messaging between users, notifications, reviews or ratings, analytics, user counts ("hundreds of organizers"), "secure processing", "instant setup in 5 minutes". The venue map is **a picture the organizer uploads**; call it "venue map", never "interactive map".

## 3. Principles

1. **Say the real thing.** Every sentence maps to section 2.
2. **One loud thing per screen.** Tomato on dark pages, pine on light pages. Everything else is quiet.
3. **Borders before shadows.** Structure comes from lines and spacing.
4. **Left-aligned.** No centered hero, no centered card grids. Centered text only inside empty states and the 404.
5. **Status is information.** A stand or application state is always shown with text plus color, never color alone.
6. **Brand-derived color.** Palette comes from the logo (pine, tomato, cream, marigold). No blue, no purple, no gradients, no glass blur, no emoji.

## 4. Color

Implemented as shadcn CSS variables in `resources/css/app.css`. Light values go in `:root`, dark values in `.dark`. All contrast ratios below were computed (WCAG 2.x).

### 4.1 Light (app pages)

| Token | Value | Role |
|---|---|---|
| `--background` | `#F7F8F6` | Page |
| `--foreground` | `#13231F` | Text (15.3:1 on page) |
| `--card` / `--popover` | `#FFFFFF` | Surfaces |
| `--card-foreground` / `--popover-foreground` | `#13231F` | |
| `--primary` | `#0B5B4C` | Buttons, links (7.5:1 on page) |
| `--primary-foreground` | `#FFFFFF` | Text on primary (8.0:1) |
| `--secondary` / `--muted` / `--accent` | `#EEF1EF` | Quiet fills, hover rows |
| `--secondary-foreground` / `--accent-foreground` | `#13231F` | |
| `--muted-foreground` | `#5D6E68` | Secondary text (5.1:1 page, 5.4:1 card) |
| `--border` | `#DDE3E0` | Decorative dividers, card outlines |
| `--input` | `#7C8B85` | Input and select borders (3.35:1 on page, meets 3:1 for controls) |
| `--ring` | `#0B5B4C` | Focus ring |
| `--destructive` | `#B42318` | Delete, errors (6.6:1 on white) |
| `--success` / `--success-foreground` / `--success-surface` | `#1F7A4D` / `#1F7A4D` / `#E6F4EC` | Approved |
| `--warning` / `--warning-foreground` / `--warning-surface` | `#85580A` / `#85580A` / `#FFF4DA` | Pending (5.65:1) |

Tomato is **not used** in the light UI so it is never confused with the destructive red.

### 4.2 Dark (home and auth always, app by user choice)

| Token | Value | Role |
|---|---|---|
| `--background` | `#0D241F` | Page ("Pine Night") |
| `--foreground` | `#F1EEE6` | Text ("Chalk", 14.1:1) |
| `--card` / `--popover` | `#163A32` | Surfaces ("Canopy"; text 10.8:1) |
| `--card-foreground` / `--popover-foreground` | `#F1EEE6` | |
| `--primary` | `#FF5A36` | Buttons ("Tomato") |
| `--primary-foreground` | `#0D241F` | Text on primary (**5.25:1**) |
| `--secondary` / `--muted` / `--accent` | `#1C4A40` | Quiet fills |
| `--secondary-foreground` / `--accent-foreground` | `#F1EEE6` | |
| `--muted-foreground` | `#A9BDB5` | Secondary text ("Moss": 8.3:1 page, 6.3:1 card) |
| `--border` | `#24493F` | Decorative dividers ("Vine") |
| `--input` | `#6E8E83` | Input borders (4.6:1 page, 3.5:1 card) |
| `--ring` | `#FFB41F` | Focus ring ("Marigold", 7.0:1 on card) |
| `--destructive` | `#FF8A75` | Errors (7.1:1 on page) |
| `--success` / `--warning` | `#6FD19A` / `#FFB41F` | Status text |

The dark set is also the app's dark mode (see 4.4), so every value above must work on the app's tables and forms too. Marigold is a highlight only (focus ring, a pending dot, the spark in poster art). It is never a button fill.

### 4.3 Rules
- **Never put white text on tomato.** It is 3.1:1. Use `#0D241F` (5.25:1).
- Tomato as text on Pine Night passes (5.25:1) and is allowed for links on dark pages.
- Pine on pine-dark is not used. On dark pages, links are Tomato or Chalk with underline.
- Sidebar tokens (`--sidebar*`) map to the card/border/primary values of the same mode. No separate palette.
- Chart tokens are not used. Remove or leave the grayscale defaults.
- `--radius` (unchanged, 0.625rem) stays the single source for corner radius (see 7).

### 4.4 Dark-only pages and the app theme setting
Home and `auth/*` are always dark. Implementation: `layouts/auth-layout.tsx` and the home page root wrap their content in an element with class `dark`. This works with the existing `@custom-variant dark (&:is(.dark *))`, so no page-level colors are hardcoded. App pages follow the user's theme setting: `Light`, `Dark` or `System` (default, follows the OS). It lives in `localStorage` under `appearance` (no database), is applied as the `dark` class on `<html>` by an inline script in `app.blade.php` before first paint, and is changed through `hooks/use-appearance.ts` (the profile menu in the site header, or the `Dark mode` switch in the dashboard sidebar). Home and `auth/*` stay dark whatever the setting is. **Rule: components never use raw hex or `slate-*`/`blue-*`/`emerald-*` Tailwind colors. Only token utilities (`bg-card`, `text-muted-foreground`, `text-success`, and so on).**

## 5. Typography

Loaded from Bunny Fonts through the existing `bunny()` helper in `vite.config.ts` (replace Instrument Sans). Both families confirmed available on fonts.bunny.net.

| Role | Family | Weights | Used for |
|---|---|---|---|
| Display | **Bricolage Grotesque** | 600, 700 | H1, H2, event names, big numbers |
| Text | **Hanken Grotesk** | 400, 500, 600 | Everything else |

Why: Bricolage's soft, slightly uneven terminals echo the rounded StallSpot wordmark and give the headlines a hand-lettered market feel without being decorative. Hanken is plain and legible for forms and tables, and its tabular figures keep dates and stand counts aligned.

`--font-heading` = Bricolage, `--font-sans` = Hanken (set in `@theme`). Headings use `font-heading`.

### Scale (rem, base 16)
| Step | Size / line-height | Family, weight | Use |
|---|---|---|---|
| display | 4.75rem (76) / 1.0, tracking -0.03em | Bricolage 700 | Home H1, large screens only |
| h1 | 2.5rem (40) / 1.1, -0.02em | Bricolage 700 | Page titles |
| h2 | 1.5625rem (25) / 1.2, -0.01em | Bricolage 600 | Section titles |
| h3 | 1.25rem (20) / 1.3 | Bricolage 600 | Card and stand titles |
| body | 1rem (16) / 1.6 | Hanken 400 | Default |
| small | 0.875rem (14) / 1.5 | Hanken 400/500 | Table cells, helper text, labels |
| caption | 0.75rem (12) / 1.4 | Hanken 500 | Status chips, counts |

Home H1 scales down: 2.5rem on mobile, 3.5rem on md, 4rem on lg, 4.5rem on xl (`text-balance`; 4.75rem wrapped to five lines in the half-width hero column).

### Rules
- Sentence case everywhere. **No all-caps, no tracked-out uppercase labels, no eyebrows above headings.**
- Max line length 68ch for body copy (`max-w-prose`).
- Dates, counts and sizes use `tabular-nums`.
- Form labels are 14px / 500, above the field, never placeholder-only.
- No single highlighted word in a headline (no gradient text, no accent-colored word).

## 6. Layout and spacing

- Spacing base is 4px (Tailwind default). Common steps: 8, 12, 16, 24, 32, 48, 64, 96.
- Container: max 1200px, 24px side padding mobile, 32px from md. Replaces the current `container` utility.
- Section rhythm on home: 96px between sections desktop, 64px mobile.
- Everything is **left-aligned**. Text columns never exceed 68ch.
- Detail pages (event, application): 360px sidebar + fluid content from lg, stacked below. Keeps the current `EventSidebar` structure.
- Lists of records (events for organizers, applications) are tables. The public events list is a card grid, 1 column below md and 3 from md, 9 per page. No 2-column step, since it would leave one card alone.
- Breakpoints: Tailwind defaults. Design mobile first; every page must work at 360px.

## 7. Shape, borders, elevation

- Radius hierarchy (keep `--radius: 0.625rem`, so the existing scale gives md = 8px, lg = 10px, xl = 14px): inputs and buttons 8px (`rounded-md`), cards and tables 10px (`rounded-lg`), event images and posters 14px (`rounded-xl`). **Full pills only for status chips.**
- Cards: 1px `--border`, no shadow. One shadow token only, for popovers and dropdowns: `0 8px 24px -8px rgb(0 0 0 / 0.25)`.
- No glass, no blur, no gradients, no colored glow.
- Dividers are 1px `--border`.

## 8. Components

Keep shadcn (`resources/js/components/ui/*`). Do not hand-edit them for style; theme through tokens. Add variants through `cva` only where noted. Preserve every existing `data-test` attribute.

- **Button**: default = primary (tomato on dark pages, pine on light), 44px high on forms, 36px in tables. Secondary = `--secondary` fill. Destructive = outline in `--destructive`, filled only in the final confirm step. Label is a verb: `Create account`, `Log in`, `Send reset link`, `Create event`, `Save changes`, `Apply for this stand`, `Approve`, `Reject`, `Delete event`. **No trailing arrows.** Replaces the `.btn-primary` class in `app.css`, which should be removed.
- **Input, Textarea, Select, Calendar**: 8px radius (`rounded-md`), `--input` border, label above, helper text 14px muted, error text 14px `--destructive` with an icon. Focus: 2px `--ring` outline with 2px offset.
- **Status chip** (`application-status.tsx`): pill, 12px/500, dot + text. Pending = warning tokens, Approved = success tokens, Rejected = destructive tokens. Text is always shown.
- **Stand card**: title (h3) with size on the right in muted text with `tabular-nums`, description, then one state row. Organizers see stands as a table instead (see Dashboard). States: *Open* (`Apply for this stand`), *Taken* (approved vendor exists; label `Taken`, muted card, no apply button), *Applied* (the viewing vendor's status chip and `View application`, replacing the other states). Organizers see `Open` in place of the button. No icons inside chips beyond the status dot.
- **Event card** (public list): 16:10 image (placeholder = flat `--muted` with the event's category in text, not an icon), name (h3), dates + city on one line with a comma, category as plain muted text (only when there is an image), no hover lift. The whole card is one link.
- **Tables** (organizer events, applications): no zebra, 1px row dividers, row height 56px, header 14px/600 muted, right-align numbers. The row is a link to its record. On mobile, collapse to stacked rows.
- **Alerts** (`SuccessAlert`): left 3px bar in the status color, text on `--success-surface`, dismissible. Flash text keeps the controller's wording.
- **Empty states**: left-aligned, one sentence of what is missing, one action. See copy in 10.
- **Header** (`site-header.tsx`): 64px, `--card` with bottom border. Logo left (the existing landscape logo, 40px high), links right-aligned beside the profile menu (16px/500): `Events`, `Applications` for vendors; `Events`, `Dashboard` for organizers, whose `Profile` item opens `/dashboard/profile`. Guests get `Events`, `Log in` and `Create account`, with no profile menu. The current page has a 2px pine underline. The profile menu is at the far right with a `Theme` radio group (Light, Dark, System; Sun, Moon, Monitor icons). The mobile menu has the same three options above `Log out`. Fix: header is currently not marking the current page.
- **Missing-details checklist**: warning surface, list of missing items, each with an `Edit event` link. Same shape as today, token colors.
- **Home poster** (home only): typographic event poster built in CSS, 14px radius, flat brand fill (Canopy, Tomato, Chalk, Marigold), headline in Bricolage, one data line in Hanken. See 9.

### Iconography
Lucide only, 1.5 stroke, 16 or 20px. Icons accompany a label and never stand alone except the profile menu and the mobile menu toggle (both with `aria-label`). No icons in colored squares. No emoji.

## 9. Home page

Dark only. Left-aligned. One screen of purpose, then the details.

```
[logo]                                        Log in   [Create account]

Find a stand at Ontario's        ┌────────┐  ┌──────────┐
markets. Fill the stands         │ poster │  │  poster  │   ┌─────┐
at yours.                        └────────┘  └──────────┘   │     │
                                      ┌────────────┐ ┌───┐  └─────┘
Organizers list an event and          │   poster   │ │   │
its stands. Vendors apply ...         └────────────┘ └───┘
[Create account]  Log in
```

1. **Hero**: copy in section 1. Right side: a loose collage of 6 to 8 typographic posters at slight offsets, cropped by the viewport edge (the reference's feel, made from our own subject). Poster content is illustrative of real data shapes, e.g. `Waterloo Makers Fair`, `Arts & Crafts`, `Jun 14`, `6 of 12 stands open`. Posters are `aria-hidden` and non-interactive. **Motion**: the single orchestrated moment on the site. Posters fade in with a 60ms stagger on load, once. Respect `prefers-reduced-motion`.
2. **How it works** (a true sequence, so numbered 1 to 4, plain numerals, no big ghost numbers):
   1. `Organizers list an event.` Add dates, address, category, images and a venue map, then add each stand with a label and size.
   2. `Vendors find it.` Filter upcoming events by category and city, or search by name.
   3. `Vendors apply for a stand.` Send a short message with the application.
   4. `Organizers decide.` Approve or reject each application. Vendors see the status, and can edit or delete while it is pending.
3. **For organizers / For vendors**: two columns of different length and weight (not twin cards). Plain lists, a 1px divider between columns.
   - Organizers: `Publish an event with its stands`, `See pending and approved applications per stand`, `Review every application in one list and filter by status`, `Edit or delete an event at any time` (delete shows what will be removed first), `Keep past events on their own page`.
   - Vendors: `Browse upcoming events across Ontario`, `Filter by category and city, or search`, `Apply for the exact stand you want`, `Track pending, approved and rejected applications`, `Edit or withdraw a pending application`.
4. **What's listed**: categories and cities as two plain text lists (section 2 vocabularies), under the heading `Markets across Ontario`.
5. **Closing**: `Create an account` CTA with one line: `Choose organizer or vendor when you sign up.` Footer: logo, tagline, `© year StallSpot`.

Header on home: transparent over Pine Night, `Events` link, then `Log in` text link and `Create account` button. Logged-in users see `Events` (plus `Dashboard` for organizers) and no `Create account` buttons anywhere on the page. It wraps to two rows on very narrow screens. Keep `data-test` attributes: `header-login-link`, `header-register-link`, `hero-register-link`, `cta-register-link`.

## 10. Auth pages (login, register, forgot, reset)

Dark only. Replaces the two-column blue marketing panel.

- Layout: one column, form left-aligned in a 420px column, logo above it. On lg a quiet right column holds 2 or 3 posters (same component as home) so the page isn't empty. No tagline block with eyebrow.
- Titles (h1, Bricolage): `Log in`, `Create your account`, `Reset your password`, `Choose a new password`.
- Helper line under title:
  - Login: `Use the email you signed up with.`
  - Register: `Organizers list events. Vendors apply for stands. Pick your role below.`
  - Forgot: `Enter your email and we'll send a link to reset your password.`
  - Reset: `Use at least 8 characters with upper and lower case, a number and a symbol.`
- Register role picker: two radio cards labelled `Organizer` (`I list events and stands`) and `Vendor` (`I apply for stands`), selected state = 2px tomato border plus check, not color alone.
- Buttons: `Log in`, `Create account`, `Send reset link`, `Reset password`.
- Links: `Forgot your password?`, `New here? Create an account`, `Already have an account? Log in`, `Back to log in`.
- Errors: inline under the field, state the problem and the fix: `Enter a valid email address.`, `Passwords need at least 8 characters, with upper and lower case, a number and a symbol.` Never `Oops` or apologies.
- Success (reset link sent): `Check your email. If an account exists for that address, a reset link is on its way.`

## 11. App pages (light)

Page titles are h1 Bricolage, with the primary action on the same row, right-aligned.

| Page | Title | Primary action | Notes |
|---|---|---|---|
| Events (organizer) | `My events` | `Create event` | Table: name, dates, city, stands, setup state. Link `Past events` shown only if any exist. |
| Events (public) | `Upcoming events` | none | One filter form: search, category, city, with `Search` and `Clear filters`. Result count under it, pagination under the grid. |
| Event (public) | event name | none | Sidebar: image, dates, address, city, category, organizer, venue map image. Content: stand list. Guests see `Log in or create an account to see the stands and apply.` with `Create account` and `Log in` in place of the list, and no organizer email. Organizers see the list without `Apply for this stand`. |
| Create / edit event | `Create event` / `Edit event` | `Create event` / `Save changes` | Sections: Event details, Images, Stands. Each section is one bordered block with a short description. |
| Delete event | `Delete {name}?` | `Delete event` | See Dashboard. Secondary `Cancel`. |
| Applications (vendor) | `My applications` | none | Vendors only. Status links as on the dashboard, table (event, stand, submitted, status), newest first, 10 per page. |
| Application (vendor) | `Application details` | pending: `Edit application`, `Delete application` | Status chip with one sentence on the outcome, submitted date, stand, message. Event sidebar. `Delete application` swaps in place for a confirmation. |
| Apply | `Apply for stand {label}` | `Send application` | One textarea with a live `n / 1000` counter. |
| Profile | `Profile` | `Save changes` | |

### Empty states (left-aligned, one action)
- Organizer, no events: `You haven't listed an event yet.` + `Create event`.
- Public events, no matches: `No upcoming events match these filters.` + `Clear filters`. Nothing listed at all: `There are no upcoming events right now.`
- Event, no stands: `This event has no stands yet.` Organizer sees `Add stands`; others see nothing more.
- Applications, none (vendor): `You haven't applied for a stand yet.` + `Browse events`.
- Applications, none (organizer): `No applications yet. They appear here when vendors apply for your stands.`
- Applications, none for filter: `No {status} applications.` + `Show all`.

### Flash messages
Keep the controller wording (`Event created successfully.`, `Application submitted successfully.`, ...). Button verbs match: the `Create event` button leads to `Event created successfully.`

### Dashboard (organizers, `/dashboard/*`)
Uses `layouts/dashboard-layout.tsx` instead of the site header. Colors are the `--sidebar*` tokens.
- **Sidebar** (lg and up): 256px, full height, sticky, right border, no shadow. Logo, then `Dashboard`, `Events`, `Applications`. At the bottom: `Profile`, the `Dark mode` switch, `Log out` (destructive text). Items are 44px high with a Lucide icon and label. The current page has `--sidebar-accent` fill, a 2px primary left bar and `aria-current="page"`.
- **Below lg**: 64px top bar with logo and menu button, which opens the same items above the content.
- **Dark mode switch**: shows the theme in effect and saves `light` or `dark`. `System` is chosen from the site header menu. The switch is a pill, the one exception to section 7 besides status chips.
- **Content**: fluid, max 1200px, left-aligned.
- **Dashboard** (`/dashboard`): title `Dashboard` with `Create event`, then `N applications are waiting for your decision.` (`No applications are waiting for your decision.` at zero). `Upcoming events` lists up to 5 events, soonest first, one row each, with one 16px square per stand grouped as taken (solid success), has applications (half warning) and open (input outline), a legend, and the same counts in words (`5 of 12 taken, 2 with applications`). The squares are a count, never a floor map. A row opens the event; `No stands yet` rows offer `Add stands`. `Manage events` below the list leads to `/dashboard/events`. `Waiting for your decision` lists the 5 oldest pending applications, with `All applications`. Both lists cover upcoming events only.
- **Events** (`/dashboard/events`): `My events` with `Create event`, upcoming events in the organizer table, 10 per page. Success messages show under the title. `Past events` (shown only if any exist) opens `?period=past` in the same layout.
- **Create event** (`/dashboard/events/create`): title `Create event`, then the Event details, Images and Stands sections, each a bordered block. `Cancel` and `Create event` sit below, right-aligned. Both lead back to `/dashboard/events`.
- **Event** (`/dashboard/events/{event}`): main column plus a 320px panel on the right from xl, stacked below otherwise. Main: back link, event name with `Edit event`, setup checklist, stands table (stand, size, status `Open` or `Taken`, pending count, `Review`) with a one-line summary, description. Stands waiting for a decision come first. Panel: image, dates, address, city, category, venue map image. Past events hide `Edit event` and the checklist.
- **Edit event** (`/dashboard/events/{event}/edit`): title `Edit event` with a `Delete event` button on the same row, then the same three sections as Create event, prefilled. `Cancel` and `Save changes` sit below, right-aligned. Saving stays on the page and shows the success message under the title; `Cancel` leads to `/dashboard/events`.
- **Delete event** (`/dashboard/events/{event}/delete`): `Back to event`, then title `Delete {name}?`. Reached from `Delete event` on Edit event, or on the event page for past events. With approved vendors, a warning block `N approved vendors will lose their stand.` lists stand, business name and email, followed by `They won't be notified. Contact them before you delete.` With applications but none approved: `Vendors who applied won't be notified.` Always: `This also deletes N stands, N applications and the event images.` (images only if there are any) and `This can't be undone.` With approved vendors, the filled destructive `Delete event` stays disabled until the event name is typed. `Cancel` leads back to Edit event, or to the event page for past events.
- **Applications** (`/dashboard/applications`): `Applications`, status links `All`, `Pending`, `Approved`, `Rejected` with a 2px primary underline on the current one, then a table: vendor (business name, else email), event, stand, submitted, status. The whole row opens the application. Pending first, then newest, 10 per page. `Review` on an event's stands table opens the list filtered to that stand's pending applications, shown as `Showing applications for {stand} at {event}.` with `Show all`.
- **Application** (`/dashboard/applications/{application}`): same two columns as the event page. Main: back link, vendor name with status chip, `Applied for {stand} on {date}`, the message in larger text, and, while pending, a bordered `Decision` block. `Approve` and `Reject` swap in place for a confirmation that ends `This can't be undone.`; approving also says how many other pending applications will be rejected. A taken stand hides `Approve` and says `{stand} already has an approved vendor.` Panel: vendor business name and email, stand, event.
- **Pagination**: `1-10 of 24 events` on the left, outline `Previous` and `Next` buttons on the right. Unavailable directions are disabled. Hidden when there is one page.
- **Empty states**: `You haven't listed an event yet.` + `Create event`, `You have no upcoming events.`, `You have no past events.`, `No applications yet. They appear here when vendors apply for your stands.`, `No {status} applications.` + `Show all`, `No applications for this stand.` + `Show all`.

## 12. Motion
- Only response motion in the app: popover/dropdown open, accordion, button press (`translate-y-px`), focus ring. 150ms, ease-out.
- No hover lift on cards or buttons. No scroll-reveals. No pulse dots.
- Home has the single poster entrance (section 9). `@media (prefers-reduced-motion: reduce)` disables it and all `tw-animate-css` transitions.
- Inertia progress bar color: `--primary` of the current mode (currently hardcoded `#4B5563` in `app.tsx`).

## 13. Accessibility
- All text pairs meet 4.5:1 (large text 3:1); input borders meet 3:1. Contrast values in section 4 are computed, recheck any new pair.
- Visible 2px focus ring on every interactive element; never `outline-none` without a replacement.
- Status is never color only. Chip text always present.
- Touch targets 44px minimum on mobile.
- Images: event images get `alt` = event name. Decorative posters get `aria-hidden`. The logo link gets `aria-label="StallSpot home"`.
- Tab title format stays `Page - StallSpot`. The Blade title currently ignores the Inertia title; keep that in mind when touching `app.blade.php`.
- Keep `lang`, and set `theme-color` per mode (`#0D241F` dark pages, `#F7F8F6` light pages).

## 14. Implementation order (for the later task)
1. `vite.config.ts`: swap the font to Bricolage Grotesque + Hanken Grotesk.
2. `resources/css/app.css`: new token values (4.1, 4.2), `--success`/`--warning` tokens registered in `@theme inline`, `--font-heading`, remove `.btn-primary`. `--radius` stays unchanged.
3. Layouts: `AuthLayout` (dark, single column), home wrapper (dark), `SiteHeader` (current-page state).
4. Home page and shared poster component.
5. Auth pages copy.
6. App pages, replacing hardcoded `slate/blue/emerald/amber` classes with tokens, one domain at a time (events, applications, profile).
7. Run `sail npm run check`, `sail npm run types:check`, `sail artisan test` (browser tests rely on `data-test`).

## 15. Do and don't

| Do | Don't |
|---|---|
| Describe real features from section 2 | Mention interactive maps, payments, plans, user counts |
| Left-align, 68ch max | Center hero text or card grids |
| Use tokens (`bg-card`, `text-muted-foreground`) | Use raw hex or `slate-*`, `blue-*`, `emerald-*` |
| Tomato on dark pages, pine on light pages | White text on tomato, tomato in the light UI |
| Borders and spacing for structure | Shadows on cards, glass, gradients, glow |
| Verbs on buttons, same verb in the toast | `Submit`, `Get Started`, trailing arrows |
| Sentence case | All caps, eyebrows, middle-dot meta strings |
| Text + color for status | Color-only status |
| Lucide icons next to labels | Emoji, icons in colored squares |
