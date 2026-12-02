# Revenueline

Revenueline records money in for a date, the source, and the amount.

![List of Revenue Tracker records in Revenueline](docs/screenshots/list.svg)

![New Revenue form in Revenueline](docs/screenshots/form.svg)

![Pocket view of Revenueline](docs/screenshots/pocket.svg)

Revenueline is the Revenue Tracker for a person in Lisbon. The only working list in the admin is **Revenue**. Records live in `revenue_days`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Revenueline when they need date written down before the day moves on. Revenueline records money in for a date, the source, and the amount. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Revenue, and add a row. Each row is one revenue tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Revenueline screens, not a shared mock. The list shows saved rows. The form shows a new revenue entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Source, Amount, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `on_date` | date | free value |
| Source | `source` | string | free value |
| Amount | `amount` | decimal | free value |
| Note | `note` | text | free value |

- **Date** (`on_date`) is the date a person fills when they are working in Revenueline. On the Revenue screen it is not optional decoration. Example: 2026-12-02.
- **Source** (`source`) is the string a person fills when they are working in Revenueline. On the Revenue screen it is not optional decoration. Example: Source 1.
- **Amount** (`amount`) is the decimal a person fills when they are working in Revenueline. On the Revenue screen it is not optional decoration. Example: 18.50.
- **Note** (`note`) is the text a person fills when they are working in Revenueline. On the Revenue screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Date | Source | Amount | Note |
| --- | --- | --- | --- |
| 2026-12-02 | Source 1 | 18.50 | Notes for note on record 1. |
| 2026-12-03 | Source 2 | 36.50 | Notes for note on record 2. |
| 2026-12-04 | Source 3 | 54.50 | Notes for note on record 3. |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many revenue rows exist.
3. Open **Revenue**.
4. Create a row. Start with **Date**.
5. Fill Source, Amount, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Revenueline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on revenue tracker.

## Road ahead

- Export the `revenue_days` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Source** falls due.
- Let two people share one Revenueline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open revenue rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

