@extends('layouts.app')

@section('title', 'ویرایش فرم')

@section('content')
<div class="panel">
  <div class="panel-header">
    <h1 class="panel-title">ویرایش فرم: {{ $form->title }}</h1>
    <div class="actions-row">
      <a href="{{ route('dashboard.forms.show', $form) }}" class="btn btn-outline">پیش‌نمایش</a>
      <label class="btn btn-outline cursor-pointer">
        <input type="checkbox" id="toggle-active" @checked($form->is_active) class="me-1"> فعال
      </label>
    </div>
  </div>

  <form action="{{ route('dashboard.forms.update', $form) }}" method="POST" id="form-edit" novalidate>
    @csrf @method('PUT')

    @if($errors->any())
      <div class="alert alert-danger" role="alert">
        <ul class="error-list">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="form-group">
      <label for="title" class="form-label">عنوان</label>
      <input type="text" id="title" name="title" class="form-input" value="{{ old('title', $form->title) }}">
    </div>

    <div class="form-group">
      <label for="description" class="form-label">توضیحات</label>
      <textarea id="description" name="description" class="form-input" rows="3">{{ old('description', $form->description) }}</textarea>
    </div>

    <input type="hidden" name="is_active" id="is-active-input" value="{{ $form->is_active ? 1 : 0 }}">

    <h2 class="panel-title">سوال‌ها</h2>
    <div class="question-list" id="question-list">
      @foreach($form->questions as $q)
        <div class="question-item" data-qid="{{ $q->id }}">
          <div class="question-item-header">
            <span class="question-item-title">{{ $q->text }}</span>
            <div class="actions-row">
              <button type="button" class="btn-icon" data-remove-q data-qid="{{ $q->id }}" aria-label="حذف سؤال" title="حذف">✕</button>
            </div>
          </div>
          <p class="question-number">نوع: {{ $q->type }} @if($q->is_required)<span class="badge badge-warning">اجباری</span>@endif</p>
          @if($q->options)
            <div class="options-inline">
              @foreach($q->options as $opt)
                <span class="option-tag">{{ $opt }}</span>
              @endforeach
            </div>
          @endif
        </div>
      @endforeach
    </div>

  </form>
</div>

{{-- Modal for adding a question --}}
<div class="modal-overlay" id="question-modal" aria-modal="true" role="dialog"
     data-base-url="{{ url('dashboard') }}"
     data-csrf-token="{{ csrf_token() }}"
     data-form-id="{{ $form->id }}">
  <div class="modal-box">
    <button type="button" class="modal-close" id="modal-close" data-close-modal aria-label="بستن">✕</button>
    <h2 class="panel-title" id="modal-title">سؤال جدید</h2>
    <form id="question-form">
      <div class="modal-body">
        <input type="hidden" id="qid" name="qid">
        <div class="form-group">
          <label class="form-label">متن سؤال</label>
          <input type="text" id="qtext" name="text" class="form-input" required>
        </div>
        <div class="form-group">
          <label class="form-label">نوع</label>
          <select id="qtype" name="type" class="form-input">
            <option value="text">متن کوتاه</option>
            <option value="textarea">متن بلند</option>
            <option value="number">عدد</option>
            <option value="date">تاریخ</option>
            <option value="email">ایمیل</option>
            <option value="radio">تکانتخابی</option>
            <option value="checkbox">چندانتخابی</option>
            <option value="select">میانبر</option>
            <option value="star">ستاره</option>
            <option value="time">زمان</option>
            <option value="priority_rearrange">اولویت</option>
          </select>
        </div>
        <div class="form-group" id="options-group" style="display:none">
          <label class="form-label">گزینه‌ها (هر خط یک گزینه)</label>
          <textarea id="qoptions" name="options" class="form-input" rows="3"></textarea>
        </div>
        <div class="form-group">
          <label class="option-label">
            <input type="checkbox" id="qrequired" name="is_required" value="1">
            <span>اجباری</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">افزودن</button>
        <button type="button" class="btn btn-outline" data-close-modal>لغو</button>
      </div>
    </form>
  </div>
</div>

<div class="actions-row mt-5">
  <button type="button" data-add-question class="btn btn-primary">سوال جدید</button>
  <button type="submit" form="form-edit" class="btn btn-primary">ذخیره</button>
</div>

@push('scripts')
<script src="{{ asset("js/theme.js") }}" defer></script>
<script src="{{ asset("js/confirm.js") }}" defer></script>
<script src="{{ asset("js/fill-rearrange.js") }}" defer></script>
<script src="{{ asset("js/question-modal.js") }}" defer></script>
@endpush