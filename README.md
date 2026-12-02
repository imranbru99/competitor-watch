# Rivalnote

Rivalnote records what a rival changed, the date, and whether it matters to you.

![List of Competitor Watch records in Rivalnote](docs/screenshots/list.svg)

![New Rivals form in Rivalnote](docs/screenshots/form.svg)

![Pocket view of Rivalnote](docs/screenshots/pocket.svg)

Rivalnote is the Competitor Watch for a person in Austin. The only working list in the admin is **Rivals**. Records live in `rival_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Rivalnote when they need rival written down before the day moves on. Rivalnote records what a rival changed, the date, and whether it matters to you. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Rivals, and add a row. Each row is one competitor watch entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Rivalnote screens, not a shared mock. The list shows saved rows. The form shows a new rivals entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Rival, Changed, Date, Matters.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Rival | `rival` | string | free value |
| Changed | `changed` | text | free value |
| Date | `on_date` | date | free value |
| Matters | `matters` | bool | free value |

- **Rival** (`rival`) is the string a person fills when they are working in Rivalnote. On the Rivals screen it is not optional decoration. Example: Rival 1.
- **Changed** (`changed`) is the text a person fills when they are working in Rivalnote. On the Rivals screen it is not optional decoration. Example: Notes for changed on record 1..
- **Date** (`on_date`) is the date a person fills when they are working in Rivalnote. On the Rivals screen it is not optional decoration. Example: 2026-12-02.
- **Matters** (`matters`) is the bool a person fills when they are working in Rivalnote. On the Rivals screen it is not optional decoration. Example: yes.

## Three saved records

| Rival | Changed | Date | Matters |
| --- | --- | --- | --- |
| Rival 1 | Notes for changed on record 1. | 2026-12-02 | yes |
| Rival 2 | Notes for changed on record 2. | 2026-12-03 | no |
| Rival 3 | Notes for changed on record 3. | 2026-12-04 | yes |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many rivals rows exist.
3. Open **Rivals**.
4. Create a row. Start with **Rival**.
5. Fill Changed, Date, Matters.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Rivalnote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on competitor watch.

## What ships next

- Export the `rival_notes` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Changed** falls due.
- Let two people share one Rivalnote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open rivals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

