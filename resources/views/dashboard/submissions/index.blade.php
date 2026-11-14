@extends('layouts.app')
@section('title', 'لیست پاسخ‌ها - ' . $form->title)
@section('header', 'لیست پاسخ‌ها')
@section('content')
    <div class="card" style="margin-bottom:1.5rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h3 style="margin:0;">فرم: {{ $form->title }}</h3>
            <a href="{{ route('dashboard.forms.edit', $form->id) }}" class="btn btn-sm">ویرایش فرم</a>
        </div>
        <p style="color:var(--text-muted);margin:0;">تعداد پاسخ‌ها: {{ $submissions->total() }}</p>
    </div>

    @if ($submissions->isEmpty())
        <div class="card" style="text-align:center;padding:3rem;">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:48px;height:48px;margin:0 auto 1rem;color:var(--text-muted);" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <p style="color:var(--text-muted);margin:0;">هیچ پاسخی یافت نشد.</p>
        </div>
    @else
        <div class="card">
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="background:var(--sidebar-bg);">
                            <th scope="col" style="padding:0.75rem 1rem;text-align:right;border-bottom:1px solid var(--input-border);">#</th>
                            <th scope="col" style="padding:0.75rem 1rem;text-align:right;border-bottom:1px solid var(--input-border);">تاریخ ثبت</th>
                            <th scope="col" style="padding:0.75rem 1rem;text-align:right;border-bottom:1px solid var(--input-border);">تعداد پاسخ‌ها</th>
                            <th scope="col" style="padding:0.75rem 1rem;text-align:right;border-bottom:1px solid var(--input-border);">IP</th>
                            <th scope="col" style="padding:0.75rem 1rem;text-align:right;border-bottom:1px solid var(--input-border);">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $index => $submission)
                            <tr style="border-bottom:1px solid var(--input-border);transition:background 0.2s;">
                                <td style="padding:0.75rem 1rem;text-align:right;">{{ $submissions->firstItem() + $index }}</td>
                                <td style="padding:0.75rem 1rem;text-align:right;">{{ $submission->submitted_at->format('Y/m/d H:i') }}</td>
                                <td style="padding:0.75rem 1rem;text-align:right;">{{ $submission->answers_count }}</td>
                                <td style="padding:0.75rem 1rem;text-align:right;direction:ltr;font-family:monospace;">{{ $submission->ip ?? '—' }}</td>
                                <td style="padding:0.75rem 1rem;text-align:right;">
                                    <a href="{{ route('dashboard.submissions.show', $submission->id) }}" class="btn btn-sm">مشاهده</a>
                                    <form action="{{ route('dashboard.submissions.destroy', $submission->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('آیا از حذف این پاسخ اطمینان دارید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $submissions->links() }}
        </div>
    @endif
@endsection