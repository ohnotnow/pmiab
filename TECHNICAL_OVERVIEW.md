# PMIAB Technical Overview

Internal project management tool replacing an earlier Planner application. Used by academics, students and teaching administrators to track projects, milestones, tasks and risks. Exposes a read/write API for PowerBI reporting and external integrations.

Last updated: 2026-04-03

## Tech Stack

- **PHP 8.4 / Laravel 13** (framework)
- **Livewire 4** (reactive UI components)
- **Flux UI Pro v2** (component library, Tailwind v4 under the hood)
- **Sanctum v4** (API token auth)
- **Pest v4** (testing)
- **Larastan v3** (static analysis, PHPStan level 5)
- **Horizon v5** (queue dashboard)
- **Socialite v5** (SSO via Keycloak)
- **Lando** (local dev environment with MySQL, Redis, Mailhog, Node)

## Models and Relationships

### User
`username, email, surname, forenames, is_staff, is_admin, password`

- `ownedProjects() -> hasMany(Project, owner_id)`
- `projects() -> belongsToMany(Project)` (membership)
- `assignedTasks() -> hasMany(Task, assignee_id)`
- Uses `HasApiTokens`, `Notifiable`

### Project
`name, description, code, rag_status, status, owner_id, start_date, target_end_date, actual_end_date`

- `owner() -> belongsTo(User, owner_id)`
- `members() -> belongsToMany(User)` (pivot: `project_user`)
- `milestones() -> hasMany(Milestone)` (ordered by `sort_order`)
- `tasks() -> hasMany(Task)`
- `risks() -> hasMany(Risk)`
- `projectActivities() -> hasMany(Activity)` (latest first)
- `blockedBy() -> belongsToMany(self, project_dependencies, project_id, blocked_by_id)`
- `blocking() -> belongsToMany(self, project_dependencies, blocked_by_id, project_id)`
- Uses `RecordsActivity` trait
- Casts: `status` -> `ProjectStatus`, `rag_status` -> `RagStatus`, dates -> `date`
- Lifecycle: on status change to Completed/Cancelled, sets `actual_end_date` and queues `ProjectEndedMail`
- Scopes: `forUser(User)` -- admins see all; others see owned + member projects
- Helpers: `isOverdue()`, `isBlocked()`, `isOwnedBy(User)`, `hasMember(User)`, `statusBadgeColour()`

### Milestone
`project_id, name, description, target_date, actual_date, sort_order`

- `project() -> belongsTo(Project)`
- `tasks() -> hasMany(Task)`
- Helper: `isOverdue()` (past target, no actual date)

### Task
`project_id, milestone_id, title, description, status, assignee_id, due_date, t_shirt_size, sort_order`

- `project() -> belongsTo(Project)`
- `milestone() -> belongsTo(Milestone)`
- `assignee() -> belongsTo(User, assignee_id)`
- `blockedBy() -> belongsToMany(self, task_dependencies, task_id, blocked_by_id)`
- `blocking() -> belongsToMany(self, task_dependencies, blocked_by_id, task_id)`
- Uses `RecordsActivity` trait
- Casts: `status` -> `TaskStatus`, `t_shirt_size` -> `TShirtSize`, `due_date` -> `date`
- Scopes: `overdue()`, `forUser(User)`
- Helpers: `isOverdue()`, `isBlocked()`

### Risk
`project_id, title, description, owner_id, status, type`

- `project() -> belongsTo(Project)`
- `owner() -> belongsTo(User, owner_id)`
- Uses `RecordsActivity` trait
- Casts: `status` -> `RiskStatus`, `type` -> `RiskType`

### Activity
`subject_type, subject_id, project_id, causer_id, type, description, metadata`

- Polymorphic: `subject() -> morphTo()` (Project, Task, or Risk)
- `project() -> belongsTo(Project)` (denormalised for efficient querying)
- `causer() -> belongsTo(User, causer_id)`
- Casts: `type` -> `ActivityType`, `metadata` -> `array`
- Auto-recorded via the `RecordsActivity` trait (in `App\Concerns`) on Project, Task and Risk status changes

## Enums (`App\Enums\`)

All enums are backed strings with `label()` and `colour()` helpers (colours use Flux UI names).

| Enum | Values |
|------|--------|
| `ProjectStatus` | draft, active, on_hold, completed, cancelled |
| `RagStatus` | red, amber, green |
| `TaskStatus` | backlog, todo, in_progress, done, blocked |
| `TShirtSize` | small, medium, large, extra_large |
| `RiskStatus` | open, mitigating, closed |
| `RiskType` | risk, issue |
| `ActivityType` | status_change, note, decision, comment |

## Authorisation

`ProjectPolicy` controls access:
- `viewAny` / `create` -- any authenticated user
- `view` -- admins, owner, or member
- `update` / `delete` -- admins or owner only

## Livewire Components (`App\Livewire\`)

| Component | Purpose |
|-----------|---------|
| `Dashboard` | Landing page, project summary and user's tasks |
| `ProjectIndex` | Filterable list of projects |
| `ProjectShow` | Main project detail page with tabbed sections (overview, milestones, tasks, risks, activity). Uses flyout modals for create/edit forms. URL-tracked `$tab` property |
| `CommandPalette` | Global search/command palette |
| `UserIndex` | Admin user management |
| `UserSettings` | User settings page with API token management (create/revoke). Admins see all tokens |
| `MemberPicker` | Reusable child component for assigning project members with workload badges. Uses `#[Modelable]` for parent binding |
| `HomePage` | (Present in directory -- likely a legacy or alternate landing component) |

## Web Routes (`routes/web.php`)

| Method | URI | Component | Name |
|--------|-----|-----------|------|
| GET | `/` | Dashboard | `home` |
| GET | `/projects` | ProjectIndex | `projects.index` |
| GET | `/projects/{project}` | ProjectShow | `projects.show` |
| GET | `/settings` | UserSettings | `settings` |
| GET | `/admin/users` | UserIndex | `admin.users.index` |

## SSO Auth (`routes/sso-auth.php`)

Handled by `SSOController`. Keycloak SSO with local password fallback. Configuration lives in `config/sso.php`.

| Method | URI | Name |
|--------|-----|------|
| GET | `/login` | `login` |
| POST | `/login` | `login.local` |
| GET | `/login/sso` | `login.sso` |
| GET | `/auth/callback` | `sso.callback` |
| POST | `/logout` | `auth.logout` |
| GET | `/logged-out` | `logged_out` |

## API Routes (`routes/api.php`)

All under `auth:sanctum` middleware, `/v1` prefix. No named routes.

| Method | URI | Controller | Action |
|--------|-----|-----------|--------|
| GET | `/v1/projects` | ProjectController | index |
| GET | `/v1/projects/{project}` | ProjectController | show |
| PATCH | `/v1/projects/{project}/rag-status` | ProjectController | updateRagStatus |
| GET | `/v1/projects/{project}/tasks` | TaskController | index |
| PATCH | `/v1/tasks/{task}/status` | TaskController | updateStatus |
| GET | `/v1/projects/{project}/risks` | RiskController | index |
| GET | `/v1/projects/{project}/activity` | ActivityController | index |
| POST | `/v1/projects/{project}/activity` | ActivityController | store |
| GET | `/v1/summary/overview` | SummaryController | overview |
| GET | `/v1/summary/at-risk` | SummaryController | atRisk |
| GET | `/v1/summary/weekly-changes` | SummaryController | weeklyChanges |

API Resources: `ProjectResource`, `TaskResource`, `RiskResource`, `ActivityResource`, `UserResource`

## Mail

- `ProjectCreatedMail` -- sent when a project is created
- `ProjectEndedMail` -- queued when a project moves to Completed or Cancelled

## Database

**Migrations** (custom, beyond Laravel defaults):
`projects`, `project_user` (pivot), `project_dependencies` (pivot), `milestones`, `risks`, `tasks`, `task_dependencies` (pivot), `activities`, `personal_access_tokens`

## Testing

- **Framework**: Pest v4 with `RefreshDatabase` and in-memory SQLite
- **Location**: `tests/Feature/` and `tests/Unit/`
- **Run**: `php artisan test --compact` or `--filter=TestName`
- **Static analysis**: Larastan (PHPStan) at level 5 — run with `./vendor/bin/phpstan analyse`
- **Key test files**: ActivityTest, ApiProjectTest, CommandPaletteTest, DashboardTest, MemberPickerTest, MilestoneModelTest, ProjectDependencyTest, ProjectFormTest, ProjectIndexTest, ProjectModelTest, ProjectNotificationTest, ProjectPolicyTest, ProjectShowTest, RiskModelTest, TaskModelTest, UserManagementTest, UserModelTest, UserSettingsTest, EnumTest (unit)

## Local Development

- **Lando** with Laravel recipe (PHP 8.4, MySQL, Redis, Mailhog, Node)
- `lando mfs` -- migrate:fresh + seed with TestDataSeeder
- `lando test` -- run tests in parallel
- `lando testf <filter>` -- run filtered tests
- `lando horizon` -- start Horizon
- `lando npm` / `lando npmd` / `lando npmp` -- Node/npm commands
- **TestDataSeeder** creates 8 users, 6 projects with milestones, tasks, risks and activity

## Key Patterns

1. **RecordsActivity trait** (`App\Concerns\RecordsActivity`) -- used by Project, Task and Risk. Provides `recordActivity()` which creates a polymorphic Activity record with a denormalised `project_id`. Auto-invoked via `booted()` lifecycle hooks on status changes.
2. **Flyout modals** -- ProjectShow uses flyout modals for create/edit forms rather than separate pages.
3. **Scoped queries** -- `Project::forUser()` and `Task::forUser()` ensure users only see what they should.
4. **Enum-driven presentation** -- all enums provide `label()` for display text and `colour()` for consistent Flux UI badge/status colours.
5. **Fat models** -- business logic lives on models (e.g. `isOverdue()`, `isBlocked()`, `statusBadgeColour()`), not in service classes.
