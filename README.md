# Apilog

Apilog stores a call: the path, the status code, and the time it took.

![List of API Logger records in Apilog](docs/screenshots/list.svg)

![New API log form in Apilog](docs/screenshots/form.svg)

![Pocket view of Apilog](docs/screenshots/pocket.svg)

Apilog is the API Logger for a person in Osaka. The only working list in the admin is **API log**. Records live in `api_calls`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Apilog when they need path written down before the day moves on. Apilog stores a call: the path, the status code, and the time it took. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open API log, and add a row. Each row is one api logger entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Apilog screens, not a shared mock. The list shows saved rows. The form shows a new api log entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Path, Status, Milliseconds, When.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Path | `path` | string | free value |
| Status | `status_code` | int | free value |
| Milliseconds | `ms` | int | free value |
| When | `at` | datetime | free value |

- **Path** (`path`) is the string a person fills when they are working in Apilog. On the API log screen it is not optional decoration. Example: Path 1.
- **Status** (`status_code`) is the int a person fills when they are working in Apilog. On the API log screen it is not optional decoration. Example: 3.
- **Milliseconds** (`ms`) is the int a person fills when they are working in Apilog. On the API log screen it is not optional decoration. Example: 3.
- **When** (`at`) is the datetime a person fills when they are working in Apilog. On the API log screen it is not optional decoration. Example: 2026-12-02 07:30.

## Three saved records

| Path | Status | Milliseconds | When |
| --- | --- | --- | --- |
| Path 1 | 3 | 3 | 2026-12-02 07:30 |
| Path 2 | 7 | 7 | 2026-12-03 08:30 |
| Path 3 | 11 | 11 | 2026-12-04 09:30 |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many api log rows exist.
3. Open **API log**.
4. Create a row. Start with **Path**.
5. Fill Status, Milliseconds, When.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Apilog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on api logger.

## What ships next

- Export the `api_calls` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Status** falls due.
- Let two people share one Apilog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open api log rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

