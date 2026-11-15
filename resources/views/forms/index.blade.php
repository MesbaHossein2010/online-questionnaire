@extends('layouts.app')
@section('title', 'فرم‌های من')
@section('header', 'فرم‌های من')

@section('content')
    <a href="{{ route('dashboard.forms.create') }}" class="btn" style="margin-bottom:1rem;">+ ایجاد فرم جدید</a>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th scope="col">ردیف</th>
                <th scope="col">عنوان فرم</th>
                <th scope="col">لینک</th>
                <th scope="col">تعداد ارسال‌ها</th>
                <th scope="col">وضعیت</th>
                <th scope="col">عملیات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($forms as $form)
                <tr>
                    <td>{{ $form->id }}</td>
                    <td>{{ $form->title }}</td>
                    <td style="direction:ltr;text-align:left;font-size:0.8rem;">{{ $form->unique_link }}</td>
                    <td>{{ $form->submissions_count }}</td>
                    <td><span style="color:{{ $form->is_active ? '#4caf50' : '#f44336' }};">{{ $form->is_active ? 'فعال' : 'غیرفعال' }}</span></td>
                    <td>
                        <a href="{{ route('dashboard.forms.edit', ['id' => $form->id]) }}" class="btn btn-sm" aria-label="ویرایش فرم {{ $form->title }}">ویرایش</a>
                        <a href="{{ route('dashboard.forms.show', ['id' => $form->id]) }}" class="btn btn-sm" aria-label="جزئیات فرم {{ $form->title }}">جزئیات</a>
                        <a href="{{ url('/forms/' . $form->unique_link) }}" target="_blank" class="btn btn-sm" aria-label="مطالعه فرم {{ $form->title }}">مطالعه فرم</a>
                        <a href="{{ route('dashboard.forms.export', ['id' => $form->id]) }}" class="btn btn-sm" aria-label="خروجی CSV فرم {{ $form->title }}">خروجی CSV</a>
                        <form method="POST" action="{{ route('dashboard.forms.toggle', ['id' => $form->id]) }}" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm" aria-label="{{ $form->is_active ? 'غیرفعال' : 'فعال' }} کردن فرم {{ $form->title }}">{{ $form->is_active ? 'غیرفعال' : 'فعال' }}</button>
                        </form>
                        <form method="POST" action="{{ route('dashboard.forms.destroy', ['id' => $form->id]) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" data-confirm-click="این فرم حذف شود؟" aria-label="حذف فرم {{ $form->title }}">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;padding:2rem;">هیچ فرمی یافت نشد</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection