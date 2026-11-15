<script>
document.addEventListener('DOMContentLoaded', () => {
    // Priority rearrange: simple reindex on click
    document.querySelectorAll('.rearrange-list').forEach(list => {
        const field = list.dataset.field;
        const items = Array.from(list.querySelectorAll('li'));
        let selected = null;

        items.forEach((li, i) => {
            li.addEventListener('click', () => {
                if (!selected) {
                    selected = li;
                    li.style.borderColor = 'var(--accent)';
                    li.querySelector('.rank').style.color = '#fff';
                } else if (li !== selected) {
                    // Swap
                    const idxA = items.indexOf(selected);
                    const idxB = items.indexOf(li);
                    const inputA = list.parentElement.querySelector(`input[name="${field}[${idxA}]"]`);
                    const inputB = list.parentElement.querySelector(`input[name="${field}[${idxB}]"]`);
                    if (inputA && inputB) [inputA.value, inputB.value] = [inputB.value, inputA.value];
                    selected = null;
                    li.style.borderColor = '';
                }
            });
            li.addEventListener('dblclick', () => {
                // Move up one
                const idx = items.indexOf(li);
                if (idx > 0) {
                    const input = list.parentElement.querySelector(`input[name="${field}[${idx}]"]`);
                    const prevInput = list.parentElement.querySelector(`input[name="${field}[${idx - 1}]"]`);
                    if (input && prevInput) [input.value, prevInput.value] = [prevInput.value, input.value];
                }
            });
        });
    });

    // Star rating accessibility: keyboard support
    document.querySelectorAll('.star-input').forEach(container => {
        const radios = container.querySelectorAll('input[type="radio"]');
        radios.forEach((radio, idx) => {
            radio.addEventListener('focus', () => {
                radios.forEach((r, i) => {
                    const span = r.nextElementSibling;
                    if (span && i <= idx) span.style.color = '#f44336';
                    else if (span) span.style.color = 'var(--text-muted)';
                });
            });
        });
    });
});
</script>
