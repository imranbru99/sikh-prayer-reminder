# Nitnembell

Nitnembell marks Japji, Rehras, or Sohila for one day, and whether you finished the banis you had set.

![List in Nitnembell](docs/screenshots/list.svg)

![Form in Nitnembell](docs/screenshots/form.svg)

![Pocket view of Nitnembell](docs/screenshots/pocket.svg)

Nitnembell is a Sikhism desk for **Sikh Prayer Reminder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Nitnem** and **Families**.

## December 2026

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Nitnembell, that week is not a banner. You open **Nitnem** and write **Bani** while the date is still true. Nitnembell marks Japji, Rehras, or Sohila for one day, and whether you finished the banis you had set.

## How it looks

The three pictures are this product. The list shows saved nitnem rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Bani | `bani_label` | string | written by the steward |
| Day | `kept_on` | date | written by the steward |
| Bani | `bani_name` | select | japji, jaap, tav_prasad, rehras, sohila, anand |
| Finished | `finished` | bool | written by the steward |
| Place | `place_name` | string | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Bani.** On the Nitnem form this is the string a steward fills for Nitnembell. A saved example from the seeder looks like: Bani 1.

**Day.** On the Nitnem form this is the date a steward fills for Nitnembell. A saved example from the seeder looks like: 2026-12-02.

**Bani.** On the Nitnem form this is the select a steward fills for Nitnembell. A saved example from the seeder looks like: japji.

**Finished.** On the Nitnem form this is the bool a steward fills for Nitnembell. A saved example from the seeder looks like: yes.

**Place.** On the Nitnem form this is the string a steward fills for Nitnembell. A saved example from the seeder looks like: Place 1.

**Minutes.** On the Nitnem form this is the int a steward fills for Nitnembell. A saved example from the seeder looks like: 3.

**Note.** On the Nitnem form this is the text a steward fills for Nitnembell. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Bani | Day | Bani | Finished | Place | Minutes | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Bani 1 | 2026-12-02 | japji | yes | Place 1 | 3 | Notes for note on record 1. |
| Bani 2 | 2026-12-03 | jaap | no | Place 2 | 7 | Notes for note on record 2. |
| Bani 3 | 2026-12-04 | tav prasad | yes | Place 3 | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Nitnem can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts nitnem rows and families.
3. Open **Nitnem**. Edit a seeded row or create one.
4. Fill Bani, Day, Bani, Finished, Place, Minutes, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Nitnembell does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `nitnem_marks` when a household asks for its own copy.
- Remind stewards the day before a dated **Day** falls due.
- Let two people edit the same Nitnembell row without overwriting each other’s last note.
- Keep a weekly digest that lists open nitnem rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

