# Context — final-smoke-verify

## Current state
Laravel 11, PHP 8.5, SQLite. Persian/RTL.
Server running on localhost:8000.
Test account: me@me.com / 123456
Database seeded with 35 forms.

## The test
`tests/qa/smoke_test.py` — Playwright + requests hybrid.
- Requests: login, form create/update/delete, question CRUD, submission
- Playwright: UI submit, dashboard, submissions page, logout

## Known issue
Test uses `SecurePass123!` in one or two places. DB has `123456`.
The test passed 16/16 in the last run, but the password should be correct.

## Key files
- `tests/qa/smoke_test.py` — the test to fix and run
