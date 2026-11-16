# Logic Subagent Brief — question-priority Component

## Objective
`resources/views/components/question-priority.blade.php` is an unused stub. Zero references in any Blade view, layout, or JS file. Determine whether to delete or fix.

## Context
- The `priority_rearrange` question type is referenced in `forms/edit.blade.php` (modal select option) and `submissions/fill.blade.php` (inline rendering with `rearrange-list` class)
- `submissions/fill.blade.php` renders priority_rearrange inline (not via the component), with its own HTML/CSS
- The component file itself is a stub — check its content
- `resources/js/question-modal.js` may reference question types

## Decision Criteria
- If `priority_rearrange` type is still needed (forms can have it), the inline rendering in `fill.blade.php` is the source of truth — the component is redundant
- If it's fully redundant, delete it
- If it's partially useful, fix it to match the `fill.blade.php` rendering pattern

## Deliverable
- Written to `.hermes/tasks/uiux-redesign/OUTPUT/logic/question-priority-report.md`
- Recommendation: DELETE or FIX with rationale
- If FIX: provide the corrected component file content

## Constraints
- Do not modify `submissions/fill.blade.php` (UI/UX subagent owns that)
- Do not modify routes, controllers, models
- Preserve 72 passing tests
