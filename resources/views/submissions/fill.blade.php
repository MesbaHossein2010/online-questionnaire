@extends('layouts.app')
@section('title', $form->title)
@section('header', $form->title)
@push('scripts')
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
@endpush
@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card" style="margin-bottom: 1.5rem;">
            @if($form->description)
                <p style="color:var(--text-muted); line-height: 1.8; margin-bottom: 1rem;">{{ $form->description }}</p>
            @endif
            <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; color: var(--text-muted); font-size: 0.9rem;">
                @if($form->max_time)
                    <span>⏱ محدودیت زمان: {{ $form->max_time }} دقیقه</span>
                @endif
                <span>📝 تعداد سوالات: {{ $form->questions->count() }}</span>
            </div>
        </div>

        <form method="POST" action="{{ url('/forms/' . $form->unique_link . '/submit') }}" id="submission-form" novalidate>
            @csrf

            @foreach($form->questions as $question)
                <div class="card" style="margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: flex-start; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.8rem;">
                        <h3 style="margin: 0;">{{ $question->order }}. {{ $question->text }}</h3>
                        @if($question->is_required)
                            <span style="color: var(--danger); font-size: 0.85rem; margin-top: 0.2rem;" title="الزامی">*</span>
                        @endif
                    </div>

                    {{-- Radio: Single choice --}}
                    @if($question->type === 'radio')
                        <fieldset class="form-group" style="margin: 0; padding: 0; border: none;">
                            <legend class="sr-only">{{ $question->text }}</legend>
                            @foreach($question->options as $option)
                                <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0; cursor: pointer;">
                                    <input type="radio" name="question_{{ $question->id }}" value="{{ $option }}" @if(old("question_$question->id") == $option) checked @endif {{ $question->is_required ? 'required' : '' }}>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </fieldset>

                    {{-- Checkbox: Multiple choice --}}
                    @elseif($question->type === 'checkbox')
                        <fieldset class="form-group" style="margin: 0; padding: 0; border: none;">
                            <legend class="sr-only">{{ $question->text }}</legend>
                            @foreach($question->options as $option)
                                <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0; cursor: pointer;">
                                    <input type="checkbox" name="question_{{ $question->id }}[]" value="{{ $option }}" @if(is_array(old("question_$question->id")) && in_array($option, old("question_$question->id"))) checked @endif>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </fieldset>

                    {{-- Select: Dropdown --}}
                    @elseif($question->type === 'select')
                        <div class="form-group">
                            <select name="question_{{ $question->id }}" {{ $question->is_required ? 'required' : '' }}>
                                <option value="">-- انتخاب کنید --</option>
                                @foreach($question->options as $option)
                                    <option value="{{ $option }}" @if(old("question_$question->id") == $option) selected @endif>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </div>

                    {{-- Text: Short text --}}
                    @elseif($question->type === 'text')
                        <div class="form-group">
                            <input type="text" name="question_{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }} placeholder="متن کوتاه...">
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </div>

                    {{-- Textarea: Long text --}}
                    @elseif($question->type === 'textarea')
                        <div class="form-group">
                            <textarea name="question_{{ $question->id }}" rows="4" {{ $question->is_required ? 'required' : '' }} placeholder="متن طولانی...">{{ old("question_$question->id") }}</textarea>
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </div>

                    {{-- Number: Numeric input --}}
                    @elseif($question->type === 'number')
                        <div class="form-group">
                            <input type="number" name="question_{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }} placeholder="عدد..." step="any">
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </div>

                    {{-- Email: Email input --}}
                    @elseif($question->type === 'email')
                        <div class="form-group">
                            <input type="email" name="question_{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }} placeholder="example@domain.com">
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </div>

                    {{-- Date: Date picker --}}
                    @elseif($question->type === 'date')
                        <div class="form-group">
                            <input type="date" name="question_{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }}>
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </div>

                    {{-- Time: Time picker --}}
                    @elseif($question->type === 'time')
                        <div class="form-group">
                            <input type="time" name="question_{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }}>
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </div>

                    {{-- Star: 1-5 rating --}}
                    @elseif($question->type === 'star')
                        <fieldset class="form-group" style="margin: 0; padding: 0; border: none;">
                            <legend class="sr-only">{{ $question->text }}</legend>
                            <div class="star-input" role="radiogroup" aria-label="امتیاز">
                                @for($i = 1; $i <= 5; $i++)
                                    <label style="cursor: pointer;">
                                        <input type="radio" name="question_{{ $question->id }}" value="{{ $i }}" @if(old("question_$question->id") == $i) checked @endif {{ $question->is_required ? 'required' : '' }} style="position: absolute; opacity: 0; pointer-events: none;">
                                        <span style="font-size: 1.8rem; color: var(--text-muted); transition: color 0.2s;">★</span>
                                    </label>
                                @endfor
                            </div>
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </fieldset>

                    {{-- Priority rearrange: Drag and drop --}}
                    @elseif($question->type === 'priority_rearrange')
                        <div class="form-group">
                            <ul class="rearrange-list" data-field="question_{{ $question->id }}" style="list-style: none; padding: 0; margin: 0;">
                                @foreach($question->options as $index => $option)
                                    <li data-value="{{ $option }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.6rem; background: var(--input-bg); border: 1px solid var(--input-border); border-radius: 6px; margin-bottom: 0.5rem;">
                                        <span class="drag-handle" style="cursor: grab; color: var(--text-muted); font-size: 1.2rem;">⋮⋮</span>
                                        <span class="rank" style="min-width: 1.5rem; text-align: center; color: var(--accent); font-weight: 600;">{{ $index + 1 }}</span>
                                        <input type="hidden" name="question_{{ $question->id }}[{{ $index }}]" value="{{ $option }}">
                                        <span style="flex: 1;">{{ $option }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.5rem;">موردها را با کشیدن مرتب کنید</p>
                            @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                        </div>
                    @endif
                </div>
            @endforeach

            <div style="display: flex; gap: 1rem; justify-content: flex-end; flex-wrap: wrap; margin-top: 2rem;">
                <button type="submit" class="btn" style="padding: 0.8rem 2rem; font-size: 1.05rem;">
                    ارسال پاسخ‌ها
                </button>
            </div>
        </form>

        <p style="text-align: center; margin-top: 2rem; color: var(--text-muted); font-size: 0.85rem;">
            با ارسال این فرم، شما با قوانین و مقررات موافقت می‌کنید.
        </p>
    </div>
@endsection