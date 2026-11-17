@extends('layouts.app')

@section('title', 'پیش‌نمایش فرم')

@section('content')
<div class="public-form-card">
  @if($form->description)
    <p class="form-desc">{{ $form->description }}</p>
  @endif

  @foreach($form->questions as $idx => $q)
    @switch($q->type)
      @case('radio')
        @include('components.question-radio', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('text')
        @include('components.question-text', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('textarea')
        @include('components.question-textarea', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('number')
        @include('components.question-number', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('date')
        @include('components.question-date', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('email')
        @include('components.question-email', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('star')
        @include('components.question-star', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('time')
        @include('components.question-time', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('checkbox')
        @include('components.question-checkbox', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('select')
        @include('components.question-select', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @case('priority_rearrange')
        @include('components.question-priority-rearrange', ['q' => $q, 'index' => $idx, 'answers' => collect(), 'readonly' => true])
        @break
      @default
        <div class="question-card">
          <div class="question-header">
            <div>
              <span class="question-number">سوال {{ $idx + 1 }}</span>
              <p class="question-text">{{ $q->text }}</p>
            </div>
          </div>
        </div>
    @endswitch
  @endforeach

  <div class="actions-row mt-5 text-center">
    @if($form->is_active)
      <a href="{{ route('forms.fill', $form->unique_link) }}" class="btn btn-primary">پرش به فرم</a>
    @endif
    <a href="{{ route('dashboard.forms.edit', $form) }}" class="btn btn-outline">بازگشت و ویرایش</a>
  </div>
</div>
@endsection
