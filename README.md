# Plate

Plate logs a meal with protein, plants, and whether it was cooked at home.

![List of Nutrition Log records in Plate](docs/screenshots/list.svg)

![New Plate form in Plate](docs/screenshots/form.svg)

![Pocket view of Plate](docs/screenshots/pocket.svg)

Plate is the Nutrition Log for a person in Porto. The only working list in the admin is **Plate**. Records live in `plate_logs`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Plate when they need meal written down before the day moves on. Plate logs a meal with protein, plants, and whether it was cooked at home. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Plate, and add a row. Each row is one nutrition log entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Plate screens, not a shared mock. The list shows saved rows. The form shows a new plate entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Meal, Protein, Had plants, Cooked at home.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Meal | `meal` | string | free value |
| Protein | `protein` | string | free value |
| Had plants | `plants` | bool | free value |
| Cooked at home | `home_cooked` | bool | free value |
| Note | `note` | text | free value |

- **Meal** (`meal`) is the string a person fills when they are working in Plate. On the Plate screen it is not optional decoration. Example: Meal 1.
- **Protein** (`protein`) is the string a person fills when they are working in Plate. On the Plate screen it is not optional decoration. Example: Protein 1.
- **Had plants** (`plants`) is the bool a person fills when they are working in Plate. On the Plate screen it is not optional decoration. Example: yes.
- **Cooked at home** (`home_cooked`) is the bool a person fills when they are working in Plate. On the Plate screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Plate. On the Plate screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Meal | Protein | Had plants | Cooked at home | Note |
| --- | --- | --- | --- | --- |
| Meal 1 | Protein 1 | yes | yes | Notes for note on record 1. |
| Meal 2 | Protein 2 | no | no | Notes for note on record 2. |
| Meal 3 | Protein 3 | yes | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many plate rows exist.
3. Open **Plate**.
4. Create a row. Start with **Meal**.
5. Fill Protein, Had plants, Cooked at home, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Plate does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on nutrition log.

## What ships next

- Export the `plate_logs` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Protein** falls due.
- Let two people share one Plate login without overwriting each other's last edit.
- Add a quiet weekly email that lists open plate rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

