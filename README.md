# StallSpot

StallSpot is a marketplace for event stands in Ontario. Organizers publish events with stands, and vendors apply for the stand they want.

**Live site:** [https://rich-darkgoldenrod-reindeer-95.hostingersite.com/](https://rich-darkgoldenrod-reindeer-95.hostingersite.com/)

<!-- TODO: replace the placeholder images with real screenshots -->

![Home page](docs/screenshots/home.png)

## Who uses it

### Organizers

- Create events with dates, address, category, a featured image and a venue map image.
- Add stands to each event, with a label, size and description.
- Review vendor applications, then approve or reject them. A stand has at most one approved vendor.

![Organizer dashboard](docs/screenshots/dashboard-index.png)

### Vendors

- Browse upcoming events, filter by category and city, and search by name or description.
- Apply for an open stand with a short message.
- Track applications, and edit or delete them while they are pending.

![Event page](docs/screenshots/event-show.png)

Guests can browse events without an account.

## Tech stack

- **Backend:** PHP 8.5, Laravel 13, SQLite
- **Frontend:** React 19, TypeScript, Inertia 3, Tailwind CSS 4, shadcn/ui (Base UI)
- **Tooling:** Laravel Sail (Docker), Vite+, Wayfinder
- **Quality:** Pest 5 (with Playwright browser tests), PHPStan (Larastan), Pint

## Running locally

### Requirements

- [Git](https://git-scm.com/)
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (or Docker Engine with Compose), running

PHP, Composer and Node are not needed on your machine. On Windows, run these commands inside WSL2.

### Setup

1. Clone the repository and create your environment file:

    ```bash
    git clone https://github.com/miguelcaballero95/capstone-project.git
    cd capstone-project
    cp .env.example .env
    ```

2. In `.env`, set the app URL. Uploaded images are linked from this address.

    ```ini
    APP_NAME=StallSpot
    APP_URL=http://localhost
    ```

3. Install the PHP dependencies with a temporary Composer container. This is needed once, because `compose.yaml` builds the app image from files in `vendor/`.

    ```bash
    docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html composer:2 composer install --ignore-platform-reqs
    ```

4. Start the containers. The first build takes several minutes.

    ```bash
    vendor/bin/sail up -d
    ```

5. Set up the application and the database:

    ```bash
    vendor/bin/sail artisan key:generate
    vendor/bin/sail artisan migrate --seed
    vendor/bin/sail artisan storage:link
    vendor/bin/sail npm install
    ```

6. Start the Vite dev server and leave it running:

    ```bash
    vendor/bin/sail npm run dev
    ```

Open [http://localhost](http://localhost).

To skip the dev server, run `vendor/bin/sail npm run build` once instead of step 6.

### Demo accounts

The seeder creates these users. All use the password `Password!1`.

| Role      | Email                    |
| --------- | ------------------------ |
| Organizer | `organizer1@example.com` |
| Organizer | `organizer2@example.com` |
| Vendor    | `vendor1@example.com`    |
| Vendor    | `vendor2@example.com`    |

Emails are not sent locally. They are written to `storage/logs/laravel.log`, including password reset links.

### Daily use

```bash
vendor/bin/sail up -d          # start
vendor/bin/sail npm run dev    # frontend with hot reload
vendor/bin/sail stop           # stop
```

To type `sail` instead of `vendor/bin/sail`, add this alias to your shell profile:

```bash
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
```

If port 80 or 5173 is already in use, add `APP_PORT` or `VITE_PORT` to `.env` (for example `APP_PORT=8080`), update `APP_URL` to match, and run `vendor/bin/sail up -d` again.

## Tests

Build the frontend first, and install Chromium for the browser tests:

```bash
vendor/bin/sail npm run build
vendor/bin/sail npx playwright install chromium
```

Run the tests:

```bash
vendor/bin/sail artisan test                                    # all suites
vendor/bin/sail artisan test --testsuite=Feature                # Unit, Feature or Browser
vendor/bin/sail artisan test tests/Feature/EventCreateTest.php  # one file
vendor/bin/sail artisan test --filter="loads the home page"     # one test by name
```

Tests use an in-memory SQLite database, so your local data is not touched.

### Lint and type checks

```bash
vendor/bin/sail composer ci:check     # everything CI runs, including tests
vendor/bin/sail composer lint         # format PHP (Pint)
vendor/bin/sail composer types:check  # PHPStan
vendor/bin/sail npm run check:fix     # lint and format the frontend
vendor/bin/sail npm run types:check   # TypeScript
```
