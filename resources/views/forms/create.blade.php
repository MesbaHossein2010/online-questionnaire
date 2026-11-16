@extends('layouts.app')

@section('title', 'فرم جدید')

@section('content')
<div class="panel">
  <h1 class="panel-title">فرم جدید</h1>

  <form action="{{ route('dashboard.forms.store') }}" method="POST" novalidate>
    @csrf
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
      <label for="title" class="form-label">عنوان <span aria-hidden="true">*</span></label>
      <input type="text" id="title" name="title" class="form-input" value="{{ old('title') }}" required>
      <p class="form-hint">نام فرم را بنویسید.</p>
    </div>

    <div class="form-group">
      <label for="description" class="form-label">توضیحات</label>
      <textarea id="description" name="description" class="form-input" rows="3">{{ old('description') }}</textarea>
    </div>

    <div class="actions-row">
      <button type="submit" class="btn btn-primary">ایجاد فرم</button>
      <a href="{{ route('dashboard.forms') }}" class="btn btn-outline">لغو</a>
    </div>
  </form>
</div>
@endsection