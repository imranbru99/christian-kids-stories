# Storyseed

Storyseed holds a children's Bible story, the moral told at the end, the age it fits, and the Sunday it was told.

![List in Storyseed](docs/screenshots/list.svg)

![Form in Storyseed](docs/screenshots/form.svg)

![Pocket view of Storyseed](docs/screenshots/pocket.svg)

Storyseed is a Christianity desk for **Christian Kids Stories**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Stories** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Storyseed, that week is not a banner. You open **Stories** and write **Story** while the date is still true. Storyseed holds a children's Bible story, the moral told at the end, the age it fits, and the Sunday it was told.

## Visuals

The three pictures are this product. The list shows saved stories rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Story | `story_title` | string | written by the steward |
| Told | `told_on` | date | written by the steward |
| Moral | `moral_line` | string | written by the steward |
| Age | `age_band` | select | 3to5, 6to8, 9to12 |
| Told this month | `told` | bool | written by the steward |
| Teller | `teller` | string | written by the steward |
| Script | `script` | text | written by the steward |

**Story.** On the Stories form this is the string a steward fills for Storyseed. A saved example from the seeder looks like: Story 1.

**Told.** On the Stories form this is the date a steward fills for Storyseed. A saved example from the seeder looks like: 2026-12-02.

**Moral.** On the Stories form this is the string a steward fills for Storyseed. A saved example from the seeder looks like: Moral 1.

**Age.** On the Stories form this is the select a steward fills for Storyseed. A saved example from the seeder looks like: 3to5.

**Told this month.** On the Stories form this is the bool a steward fills for Storyseed. A saved example from the seeder looks like: yes.

**Teller.** On the Stories form this is the string a steward fills for Storyseed. A saved example from the seeder looks like: Teller 1.

**Script.** On the Stories form this is the text a steward fills for Storyseed. A saved example from the seeder looks like: Notes for script on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Story | Told | Moral | Age | Told this month | Teller | Script |
| --- | --- | --- | --- | --- | --- | --- |
| Story 1 | 2026-12-02 | Moral 1 | 3to5 | yes | Teller 1 | Notes for script on record 1. |
| Story 2 | 2026-12-03 | Moral 2 | 6to8 | no | Teller 2 | Notes for script on record 2. |
| Story 3 | 2026-12-04 | Moral 3 | 9to12 | yes | Teller 3 | Notes for script on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Stories can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts stories rows and households.
3. Open **Stories**. Edit a seeded row or create one.
4. Fill Story, Told, Moral, Age, Told this month, Teller, Script.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Storyseed does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `child_stories` when a household asks for its own copy.
- Remind stewards the day before a dated **Told** falls due.
- Let two people edit the same Storyseed row without overwriting each other’s last note.
- Keep a weekly digest that lists open stories rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

