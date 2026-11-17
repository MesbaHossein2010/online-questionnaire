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
    <div class="progress-bar w-0"></div>
</div>
<div class="text-center mb-4 text-sm text-muted">
    <span id="progress-text" class="d-inline"></span>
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
        @php
            $q = new \stdClass();
            $q->id = $question->id;
            $q->text = $question->text;
            $q->type = $question->type;
            $q->is_required = $question->is_required;
            $q->options = $question->options;
        @endphp

        <div class="question-slide @if($idx === 0) active @endif" data-qid="{{ $question->id }}">
            @switch($question->type)
                @case('radio')
                    @include('components.question-radio', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('text')
                    @include('components.question-text', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('textarea')
                    @include('components.question-textarea', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('number')
                    @include('components.question-number', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('email')
                    @include('components.question-email', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('date')
                    @include('components.question-date', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('time')
                    @include('components.question-time', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('star')
                    @include('components.question-star', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('checkbox')
                    @include('components.question-checkbox', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('select')
                    @include('components.question-select', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
                @case('priority_rearrange')
                    @include('components.question-priority-rearrange', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => false])
                    @break
            @endswitch
        </div>
        @php $idx++; @endphp
    @endforeach

    <div class="form-navigation">
        <button type="button" id="q-prev" class="btn btn-secondary">قبلی</button>
        <button type="button" id="q-next" class="btn btn-primary">بعدی</button>
        <button type="submit" id="q-submit" class="btn btn-primary d-none">ارسال پاسخ‌ها</button>
    </div>
</form>
@endsection