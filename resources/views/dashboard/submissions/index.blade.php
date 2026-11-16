@extends('layouts.app')

@section('title', 'لیست پاسخ‌ها - ' . $form->title)

@section('content')
<div class="panel-header">
    <h1 class="panel-title">فرم: {{ $form->title }}</h1>
    <div class="actions-row">
        <a href="{{ route('dashboard.forms.edit', $form->id) }}" class="btn btn-sm">ویرایش فرم</a>
        <a href="{{ route('dashboard.analytics.show', $form) }}" class="btn btn-sm btn-outline">آنالیز</a>
    </div>
</div>
<p class="meta-label">تعداد پاسخ‌ها: {{ $submissions->total() }}</p>

@if($submissions->isEmpty())
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="48" height="48" class="mx-auto d-block mb-4 text-muted" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        <p>هیچ پاسخی یافت نشد.</p>
    </div>
@else
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>تاریخ ثبت</th>
                    <th>تعداد پاسخ‌ها</th>
                    <th>IP</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($submissions as $index => $submission)
                <tr>
                    <td>{{ $submissions->firstItem() + $index }}</td>
                    <td>{{ $submission->submitted_at->format('Y/m/d H:i') }}</td>
                    <td>{{ $submission->answers_count }}</td>
                    <td dir="ltr" class="font-mono">{{ $submission->ip ?? '—' }}</td>
                    <td>
                        <div class="actions-row">
                            <a href="{{ route('dashboard.submissions.show', $submission->id) }}" class="btn btn-sm btn-outline">مشاهده</a>
                            <form action="{{ route('dashboard.submissions.destroy', $submission->id) }}" method="POST" class="d-inline" data-confirm="آیا از حذف این پاسخ اطمینان دارید؟">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $submissions->links() }}
@endif
@endsection