# PMIAB

An internal project management tool built to replace Microsoft Planner for small IT teams. Tracks projects with RAG (Red/Amber/Green) status, milestones, tasks with dependencies, risks, and an automatic activity feed.

## What it does

PMIAB gives project managers and IT directors a quick way to track project status. Projects have milestones, tasks (with blocked-by dependencies and t-shirt sizing), and a risk/issue log. Status changes are automatically recorded in an activity feed, so there is a full audit trail without anyone having to remember to update a log.

The admin dashboard is built for the "walking between meetings" glance: four RAG summary cards at the top, then only the projects that need attention, each showing the project name, owner, and why it is flagged.

There is a Sanctum-authenticated REST API with summary endpoints for AI agent consumption and PowerBI reporting. The app handles data entry; the API handles everything else.

## Prerequisites

- PHP 8.4
- Composer
- Node.js (for frontend assets)
- [Lando](https://lando.dev/) for local development
- A [Flux UI Pro](https://fluxui.dev/) licence (the project uses `livewire/flux-pro`)

## Getting started

Clone the repo and set up your environment:

```bash
git clone git@github.com:ohnotnow/pmiab.git
cd pmiab
cp .env.example .env
lando start
lando mfs
```

`lando mfs` runs `migrate:fresh` and seeds the database with demo data (six projects across RAG statuses, with milestones, tasks, risks, and activity).

Build the frontend assets:

```bash
lando npm install
lando npm run dev
```

Then visit the URL shown by `lando start`. Log in with the test user **admin2x** / **secret**.

## Useful lando commands

| Command | What it does |
|---------|-------------|
| `lando artisan` | Run artisan commands |
| `lando composer` | Run composer commands |
| `lando npm` | Run npm commands |
| `lando mfs` | Drop the database, migrate, and seed with test data |
| `lando test` | Run the test suite |
| `lando testf SomeTest` | Run a filtered test |
| `lando horizon` | Start the Horizon queue dashboard |

## Running tests

```bash
lando test
```

Or directly:

```bash
php artisan test --compact
```

The test suite uses an in-memory SQLite database via `RefreshDatabase`, so no migration or seeding is needed for tests.

## API

The app exposes a Sanctum-authenticated REST API under `/api/v1/`. Read endpoints cover project listing, task and risk queries, activity feeds, and summary views (overview, at-risk, weekly changes). Write endpoints handle RAG status updates, task status changes, and adding notes or decisions to the activity feed.

Users can create and revoke their own API tokens from the **Settings** page in the app. Admins can see and revoke all tokens.

Alternatively, generate a token via `php artisan tinker`:

```php
$user = User::where('username', 'admin2x')->first();
$user->createToken('api')->plainTextToken;
```

Then use the token in the `Authorization: Bearer <token>` header. Tokens inherit the user's account permissions — there are no fine-grained scopes.

## Contributing

Clone the repo, run `lando start` and `lando mfs` to get a working environment, then run the tests with `lando test` to make sure everything passes before making changes.

## Licence

This project is open-sourced under the [MIT licence](LICENSE).
