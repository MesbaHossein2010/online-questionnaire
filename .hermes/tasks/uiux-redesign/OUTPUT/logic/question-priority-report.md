# question-priority.blade.php Analysis Report

## Recommendation: DELETE

## Rationale

The `resources/views/components/question-priority.blade.php` component is **dead code** and should be deleted:

1. **Zero Blade references** - Not included in any Blade template. The form submission view (`resources/views/submissions/fill.blade.php` lines 52-62) includes components for: radio, text, textarea, number, email, date, time, star, checkbox, select — **but not question-priority**.

2. **No "priority_rearrange" type in form editor** - `resources/views/forms/edit.blade.php` line 94 only has `<option value="priority">اولویت</option>` — no `priority_rearrange` option exists.

3. **Different implementation pattern** - The actual priority/rearrange feature uses:
   - Drag-and-drop with `.rearrange-list` class (handled by `public-form.js` lines 112-149)
   - Click-based swapping in `fill-rearrange.js`
   - Not the radio-button pattern (`.priority-btn`) used in the dead component

4. **Component uses incompatible pattern** - The dead component implements radio buttons with inline JavaScript for single-selection priority, while the live implementation uses sortable lists with hidden inputs for ranking.

5. **No controller/model references** - No PHP code references this component or a "priority" question type that would use it.

## Conclusion

Delete the file. It's an abandoned stub that was never integrated. The actual priority functionality (if needed) would require a new component matching the drag-and-drop pattern used in `public-form.js`.