# Sitprogress

Sitprogress is the long log of sits: the week, the total minutes, and the hindrance that showed up most.

![List in Sitprogress](docs/screenshots/list.svg)

![Form in Sitprogress](docs/screenshots/form.svg)

![Pocket view of Sitprogress](docs/screenshots/pocket.svg)

Sitprogress is a Buddhism desk for **Meditation Progress**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Progress** and **Circle**.

## The work this week

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Sitprogress, that week is not a banner. You open **Progress** and write **Week** while the date is still true. Sitprogress is the long log of sits: the week, the total minutes, and the hindrance that showed up most.

## Screens

The three pictures are this product. The list shows saved progress rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week | `week_label` | string | written by the steward |
| Week of | `week_of` | date | written by the steward |
| Minutes | `total_minutes` | int | written by the steward |
| Sits | `sits` | int | written by the steward |
| Hindrance | `hindrance` | select | desire, aversion, sloth, restlessness, doubt, none |
| Retreat week | `retreat_week` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Week.** On the Progress form this is the string a steward fills for Sitprogress. A saved example from the seeder looks like: Week 1.

**Week of.** On the Progress form this is the date a steward fills for Sitprogress. A saved example from the seeder looks like: 2026-12-02.

**Minutes.** On the Progress form this is the int a steward fills for Sitprogress. A saved example from the seeder looks like: 3.

**Sits.** On the Progress form this is the int a steward fills for Sitprogress. A saved example from the seeder looks like: 3.

**Hindrance.** On the Progress form this is the select a steward fills for Sitprogress. A saved example from the seeder looks like: desire.

**Retreat week.** On the Progress form this is the bool a steward fills for Sitprogress. A saved example from the seeder looks like: yes.

**Note.** On the Progress form this is the text a steward fills for Sitprogress. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Week | Week of | Minutes | Sits | Hindrance | Retreat week | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Week 1 | 2026-12-02 | 3 | 3 | desire | yes | Notes for note on record 1. |
| Week 2 | 2026-12-03 | 7 | 7 | aversion | no | Notes for note on record 2. |
| Week 3 | 2026-12-04 | 11 | 11 | sloth | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Progress can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts progress rows and circle.
3. Open **Progress**. Edit a seeded row or create one.
4. Fill Week, Week of, Minutes, Sits, Hindrance, Retreat week, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Sitprogress does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `sit_logs` when a household asks for its own copy.
- Remind stewards the day before a dated **Week of** falls due.
- Let two people edit the same Sitprogress row without overwriting each other’s last note.
- Keep a weekly digest that lists open progress rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

