# Vendordesk

Vendordesk keeps a vendor, what they supply, and the terms in days.

![List of Vendor Manager records in Vendordesk](docs/screenshots/list.svg)

![New Vendors form in Vendordesk](docs/screenshots/form.svg)

![Pocket view of Vendordesk](docs/screenshots/pocket.svg)

Vendordesk is the Vendor Manager for a person in Chattogram. The only working list in the admin is **Vendors**. Records live in `vendor_cards`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Vendordesk when they need vendor written down before the day moves on. Vendordesk keeps a vendor, what they supply, and the terms in days. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Vendors, and add a row. Each row is one vendor manager entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Vendordesk screens, not a shared mock. The list shows saved rows. The form shows a new vendors entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Vendor, Supplies, Terms days, Active.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Vendor | `vendor` | string | free value |
| Supplies | `supplies` | string | free value |
| Terms days | `terms_days` | int | free value |
| Active | `active` | bool | free value |

- **Vendor** (`vendor`) is the string a person fills when they are working in Vendordesk. On the Vendors screen it is not optional decoration. Example: Vendor 1.
- **Supplies** (`supplies`) is the string a person fills when they are working in Vendordesk. On the Vendors screen it is not optional decoration. Example: Supplies 1.
- **Terms days** (`terms_days`) is the int a person fills when they are working in Vendordesk. On the Vendors screen it is not optional decoration. Example: 3.
- **Active** (`active`) is the bool a person fills when they are working in Vendordesk. On the Vendors screen it is not optional decoration. Example: yes.

## Sample entries

| Vendor | Supplies | Terms days | Active |
| --- | --- | --- | --- |
| Vendor 1 | Supplies 1 | 3 | yes |
| Vendor 2 | Supplies 2 | 7 | no |
| Vendor 3 | Supplies 3 | 11 | yes |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many vendors rows exist.
3. Open **Vendors**.
4. Create a row. Start with **Vendor**.
5. Fill Supplies, Terms days, Active.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Vendordesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on vendor manager.

## Later

- Export the `vendor_cards` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Supplies** falls due.
- Let two people share one Vendordesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open vendors rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

