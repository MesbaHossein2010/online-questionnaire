# Delegation — final-smoke-verify

## Specialist
Role: logic
Doctrine skill: logic-mastery

## Contract
1. **Objective:** Verify the full smoke test suite passes with password `123456` (not `SecurePass123!`). Fix the stale password in the test. Run the test. Confirm 16/16.
2. **Output:** Write results to `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/final-smoke-verify/OUTPUT/test-results.md`
3. **Tools allowed:** terminal, read_file, patch
4. **Boundary:** Do NOT modify application code (controllers, models, routes, views). Only modify `tests/qa/smoke_test.py`.

## Project
Root: `/home/mesbahossein/workspace/online-questionnaire`

## Context
The smoke test at `tests/qa/smoke_test.py` currently uses `SecurePass123!` for login.
The actual password in the DB is `123456`. The test passes 16/16 anyway (the server
may accept both, or the test was partially updated). Fix the password to `123456`
and re-run to confirm.

Server: `http://localhost:8000` (already running)
Test account: `me@me.com` / `123456`

## Steps
1. Load doctrine: `logic-mastery`
2. Read `tests/qa/smoke_test.py`
3. Find all occurrences of `SecurePass123!` — replace with `123456`
4. Run: `cd /home/mesbahossein/workspace/online-questionnaire && python3 tests/qa/smoke_test.py 2>&1`
5. Verify 16/16 pass
6. Write results to OUTPUT/test-results.md

## Verification
Master will re-run the test and check the exit code.
