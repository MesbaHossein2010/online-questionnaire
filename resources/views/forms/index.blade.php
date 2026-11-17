@extends('layouts.app')

@section('title', 'لیست فرم‌ها')

@section('content')
<div class="panel">
  <div class="panel-header">
    <h1 class="panel-title">فرم‌های شما</h1>
    <a href="{{ route('dashboard.forms.create') }}" class="btn btn-primary">فرم جدید</a>
  </div>

  @if($forms->isEmpty())
    <div class="empty-state">
      <p>هنوز فرم‌سازی نشده. اولین فرم خود را بسازید.</p>
    </div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>عنوان</th>
            <th>اسلگ</th>
            <th>وضعیت</th>
            <th>پاسخ‌ها</th>
            <th>تاریخ ساخت</th>
            <th>عملیات</th>
          </tr>
        </thead>
        <tbody>
          @foreach($forms as $form)
            <tr>
              <td>{{ $form->title }}</td>
              <td><code>{{ $form->unique_link }}</code></td>
              <td>
                <span class="badge @if($form->is_active) badge-success @else badge-danger @endif">
                  <span class="status-dot @if($form->is_active) status-dot-open @else status-dot-closed @endif" aria-hidden="true"></span>
                  @if($form->is_active) فعال @else غیرفعال @endif
                </span>
              </td>
              <td>{{ $form->submissions_count ?? 0 }}</td>
              <td>{{ $form->created_at->format('Y/m/d H:i') }}</td>
              <td>
                <div class="actions-row">
                  <a href="{{ route('dashboard.forms.show', $form) }}" class="btn btn-sm btn-outline">نمایش</a>
                  <a href="{{ route('dashboard.forms.edit', $form) }}" class="btn btn-sm btn-outline">ویرایش</a>
                  <a href="{{ route('dashboard.submissions', $form) }}" class="btn btn-sm btn-outline">پاسخ‌ها</a>
                  <form action="{{ route('dashboard.forms.destroy', $form) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline btn-danger" onclick="return confirm('حذف شود؟')">حذف</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{ $forms->links() }}
  @endif
</div>
@endsection