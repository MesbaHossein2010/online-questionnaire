@php $showProgress = true; @endphp
@extends('layouts.public')
@section('title', $form->title)
@push('scripts')
<script src="{{ asset('js/public-form.js') }}"></script>
@endpush
@php
    $idx = 0;
    $questionCount = $form->questions->count();
@endphp
@section('content')
<div data-unique-link="{{ $form->unique_link }}" id="public-fill-data"></div>

<div class="progress-bar-container" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="پیشرفت فرم">
    <div class="progress-bar" style="width:0%"></div>
</div>
<div style="text-align:center;margin-bottom:1rem;font-size:0.9rem;color:var(--text-muted);">
    <span id="progress-text"></span>
</div>

<div class="form-header">
    <h1 class="form-title">{{ $form->title }}</h1>
    @if($form->description)
        <p class="form-description">{{ $form->description }}</p>
    @endif
    <div class="form-meta">
        @if($form->max_time)
            <span class="meta-badge">⏱ {{ $form->max_time }} دقیقه</span>
        @endif
        <span class="meta-badge">📝 {{ $questionCount }} سوال</span>
    </div>
</div>

<form method="POST" action="{{ url('/forms/' . $form->unique_link . '/submit') }}" id="submission-form" data-unique-link="{{ $form->unique_link }}" novalidate>
    @csrf

    @foreach($form->questions as $question)
    <div class="question-slide @if($idx === 0) active @endif" data-qid="{{ $question->id }}">
        <div class="question-card">
            <div class="question-label">
                <span class="question-number">سوال {{ $question->order }}</span>
                <span class="question-text">{{ $question->text }}</span>
                @if($question->is_required)
                    <span class="required-indicator" title="الزامی">*</span>
                @endif
            </div>

            {{-- Radio --}}
            @if($question->type === 'radio')
                <fieldset class="form-field" style="margin:0;padding:0;border:none;" role="radiogroup" aria-label="{{ $question->text }}">
                    <div class="option-group">
                        @foreach($question->options as $option)
                        <label class="option-label">
                            <input type="radio" name="question_{{ $question->id }}" value="{{ $option }}" @if(old("question_$question->id") == $option) checked @endif {{ $question->is_required ? 'required' : '' }}>
                            <span>{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </fieldset>

            {{-- Checkbox --}}
            @elseif($question->type === 'checkbox')
                <fieldset class="form-field" style="margin:0;padding:0;border:none;" role="group" aria-label="{{ $question->text }}">
                    <div class="option-group">
                        @foreach($question->options as $option)
                        <label class="option-label">
                            <input type="checkbox" name="question_{{ $question->id }}[]" value="{{ $option }}" @if(is_array(old("question_$question->id")) && in_array($option, old("question_$question->id"))) checked @endif>
                            <span>{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </fieldset>

            {{-- Select --}}
            @elseif($question->type === 'select')
                <div class="form-field">
                    <label class="sr-only" for="q{{ $question->id }}">{{ $question->text }}</label>
                    <select name="question_{{ $question->id }}" id="q{{ $question->id }}" {{ $question->is_required ? 'required' : '' }}>
                        <option value="">-- انتخاب کنید --</option>
                        @foreach($question->options as $option)
                            <option value="{{ $option }}" @if(old("question_$question->id") == $option) selected @endif>{{ $option }}</option>
                        @endforeach
                    </select>
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </div>

            {{-- Text --}}
            @elseif($question->type === 'text')
                <div class="form-field">
                    <label class="sr-only" for="q{{ $question->id }}">{{ $question->text }}</label>
                    <input type="text" name="question_{{ $question->id }}" id="q{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }} placeholder="پاسخ خود را وارد کنید...">
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </div>

            {{-- Textarea --}}
            @elseif($question->type === 'textarea')
                <div class="form-field">
                    <label class="sr-only" for="q{{ $question->id }}">{{ $question->text }}</label>
                    <textarea name="question_{{ $question->id }}" id="q{{ $question->id }}" rows="4" {{ $question->is_required ? 'required' : '' }} placeholder="پاسخ خود را بنویسید...">{{ old("question_$question->id") }}</textarea>
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </div>

            {{-- Number --}}
            @elseif($question->type === 'number')
                <div class="form-field">
                    <label class="sr-only" for="q{{ $question->id }}">{{ $question->text }}</label>
                    <input type="number" name="question_{{ $question->id }}" id="q{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }} placeholder="عدد را وارد کنید..." step="any">
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </div>

            {{-- Email --}}
            @elseif($question->type === 'email')
                <div class="form-field">
                    <label class="sr-only" for="q{{ $question->id }}">{{ $question->text }}</label>
                    <input type="email" name="question_{{ $question->id }}" id="q{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }} placeholder="example@domain.com" dir="ltr" style="text-align:left;">
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </div>

            {{-- Date --}}
            @elseif($question->type === 'date')
                <div class="form-field">
                    <label class="sr-only" for="q{{ $question->id }}">{{ $question->text }}</label>
                    <input type="date" name="question_{{ $question->id }}" id="q{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }}>
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </div>

            {{-- Time --}}
            @elseif($question->type === 'time')
                <div class="form-field">
                    <label class="sr-only" for="q{{ $question->id }}">{{ $question->text }}</label>
                    <input type="time" name="question_{{ $question->id }}" id="q{{ $question->id }}" value="{{ old("question_$question->id") }}" {{ $question->is_required ? 'required' : '' }}>
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </div>

            {{-- Star --}}
            @elseif($question->type === 'star')
                <fieldset class="form-field" style="margin:0;padding:0;border:none;" role="radiogroup" aria-label="{{ $question->text }}">
                    <div class="star-rating">
                        @for($i = 1; $i <= 5; $i++)
                        <label aria-label="{{ $i }} از ۵">
                            <input type="radio" name="question_{{ $question->id }}" value="{{ $i }}" @if(old("question_$question->id") == $i) checked @endif {{ $question->is_required ? 'required' : '' }}>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                        </label>
                        @endfor
                    </div>
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </fieldset>

            {{-- Priority rearrange --}}
            @elseif($question->type === 'priority_rearrange')
                <div class="form-field">
                    <ul class="rearrange-list" data-field="question_{{ $question->id }}">
                        @foreach($question->options as $i => $option)
                        <li class="rearrange-item" data-value="{{ $option }}">
                            <span class="drag-handle" aria-hidden="true">⋮⋮</span>
                            <span class="rearrange-rank">{{ $i + 1 }}</span>
                            <input type="hidden" name="question_{{ $question->id }}[{{ $i }}]" value="{{ $option }}">
                            <span class="rearrange-text">{{ $option }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <p style="color:var(--text-muted);font-size:0.85rem;margin-top:0.75rem;">موردها را با کشیدن مرتب کنید</p>
                    @error("question_$question->id")<div class="field-error" role="alert">{{ $message }}</div>@enderror
                </div>
            @endif
        </div>
    </div>
    @php $idx++; @endphp
    @endforeach

    <div class="form-navigation">
        <button type="button" id="q-prev" class="btn btn-secondary">قبلی</button>
        <button type="button" id="q-next" class="btn btn-primary">بعدی</button>
        <button type="submit" id="q-submit" class="btn btn-primary" style="display:none;">ارسال پاسخ‌ها</button>
    </div>
</form>
@endsection