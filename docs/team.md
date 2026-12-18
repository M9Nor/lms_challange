# Team and module ownership

Approved by the Product Owner on 2026-12-14. This file is the source of truth for who owns which module. For day-to-day workflow (Jira, Git, PRs, reviews) see [`docs/workflow.md`](workflow.md).
Contact details stay outside Git; only GitHub usernames are listed here.

## Owners

| Role | GitHub | Module | Requirements | Planning tasks |
|---|---|---|---|---|
| Developer 01 (D01) | `abdulmelik67` | Authentication | FR-01 | T04 register/login/logout, T05 password reset/profile |
| Developer 02 (D02) | `Ysawas` | Roles & Permissions | FR-02 | T06 roles, policies, middleware, admin users list |
| Developer 03 (D03) | `tasneemfattal` | Course Management | FR-03 | T07 course schema/model, T08 admin CRUD/status, T09 catalog/pricing |
| Developer 04 (D04) | `mabbadi128` | Sections & Lessons | FR-04 | T10 sections/ordering, T11 lessons/video, T12 protected player |
| Developer 05 (D05) | `YaserTarrab` | Enrollments & Student Progress | FR-05, FR-06 | T13 free enrollment/schema, T14 paid request/approval, T15 my courses/access, T16 completion, T17 calculation/student dashboard |
| Product Owner & Tech Lead | `M9Nor` | Oversight and engineering decisions | All | Scope, shared contracts, PR approval and merge, release gate |

## Contracts between modules

Each owner delivers these interfaces to the others. Changing one needs agreement from the affected owners and the Tech Lead.

| Owner | Delivers | Used by |
|---|---|---|
| D01 Authentication | Authenticated user, `users` table, registration always assigns Student | All |
| D02 Roles & Permissions | `roles` table, `role_id` on users, admin middleware, policy conventions, 403/404 rule | All |
| D03 Course Management | `Course` model, status (draft/published/archived), slug, price, currency | D04, D05 |
| D04 Sections & Lessons | Ordered `sections`/`lessons` relations, lesson player | D05 |
| D05 Enrollments & Progress | Active-enrollment check for a user and course, status transitions; completion action, progress percentage, student dashboard | D04 (player access), shared dashboards |

D01 and D02 both touch the `users` table: agree on the migration together before either merges (T02).

## Shared work (owners assigned in Sprint Planning)

- T01 repo/env/README (Jira LMS-13): submitted in PR #3, awaiting review. PR #3 replaced PR #1 after the branch was renamed to the Jira key.
- T02 shared schema and seed: all owners, after ERD approval.
- T03 CI, lint and build. T18 Arabic/English and RTL. T19 dashboards integration. T20 responsive, error and empty states.
- E08 QA (T21–T23) and E09 release (T24–T26).

## Rotating roles

Scrum facilitator, QA coordinator and release coordinator rotate weekly. Record each week's holders here.

| Week | Scrum facilitator | QA coordinator | Release coordinator |
|---|---|---|---|
| Sprint 1 | _TBD_ | _TBD_ | _TBD_ |
| Sprint 2 | _TBD_ | _TBD_ | _TBD_ |
