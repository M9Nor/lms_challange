<!-- PR title must follow the commit convention: feat(LMS-xx): short description -->
<!-- It becomes the single commit on develop (squash merge). -->

## Summary
Jira: LMS-xx — <task title>

## Changes
-

## Test evidence
| Command | Result |
|---|---|
| `php artisan test` | |
| `vendor/bin/pint --test` | |
| `npm run build` | |

## Checklist
- [ ] Branch and commits use the Jira key (`feature/LMS-xx-...`)
- [ ] Acceptance criteria in the Jira task are met (or the gaps are listed below)
- [ ] Tests cover the failure cases too (wrong role, another user's ID, invalid input)
- [ ] No `.env`, secrets or real personal data
- [ ] Jira task moved to **Code Review** with a link to this PR

## Notes for reviewer
- What was not tested and why, risks (migrations, security), UI screenshots
