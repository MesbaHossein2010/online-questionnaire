@extends('layouts.app')
@section('title', 'ویرایش فرم: ' . $form->title)
@section('header', 'ویرایش فرم')

@section('content')
    <div class="card" style="margin-bottom:1rem;">
        <h2 style="margin-bottom:1rem;">{{ $form->title }}</h2>
        <p style="color:#aaa;margin-bottom:1rem;">{{ $form->description }}</p>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;">
            <span>لینک: <strong>{{ url('/forms/' . $form->unique_link) }}</strong></span>
            <span>وضعیت: <span style="color:{{ $form->is_active ? '#4caf50' : '#f44336' }}">{{ $form->is_active ? 'فعال' : 'غیرفعال' }}</span></span>
            <span>ارسال‌ها: {{ $form->submissions()->count() }}</span>
        </div>
    </div>

    <div class="card" style="margin-bottom:1rem;">
        <h3 style="margin-bottom:1rem;">تنظیمات فرم</h3>
        <form method="POST" action="{{ route('dashboard.forms.update', ['id' => $form->id]) }}">
            @csrf
            <div class="form-group" style="max-width:400px;">
                <label>عنوان</label>
                <input type="text" name="title" value="{{ $form->title }}" required>
            </div>
            <div class="form-group" style="max-width:600px;">
                <label>توضیحات</label>
                <textarea name="description" rows="3">{{ $form->description }}</textarea>
            </div>
            <div class="form-group" style="max-width:200px;">
                <label>محدودیت زمان (دقیقه)</label>
                <input type="number" name="max_time" value="{{ $form->max_time }}" min="1">
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:0.5rem;">
                    <input type="checkbox" name="is_active" value="1" {{ $form->is_active ? 'checked' : '' }}> فعال
                </label>
            </div>
            <button type="submit" class="btn">ذخیره تغییرات</button>
        </form>
    </div>

    <div class="card" style="margin-bottom:1rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h3>سوالات فرم</h3>
            <button class="btn" onclick="showAddQuestion()">+ افزودن سوال</button>
        </div>

        <div id="questions-list">
            @foreach($form->questions as $question)
                <div class="card" style="margin-bottom:0.5rem;padding:1rem;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                        <div>
                            <strong>{{ $question->order }}. {{ $question->text }}</strong>
                            <span style="margin-right:1rem;color:#aaa;font-size:0.85rem;">
                                [{{ $question->type }}] {{ $question->is_required ? 'الزامی' : 'اختیاری' }}
                            </span>
                            @if($question->options)
                                <div style="margin-top:0.5rem;color:#aaa;font-size:0.85rem;">
                                    گزینه‌ها: {{ implode('، ', $question->options) }}
                                </div>
                            @endif
                        </div>
                        <div style="display:flex;gap:0.3rem;">
                            <button class="btn btn-sm" data-id="{{ $question->id }}" data-json="{{ json_encode($question, JSON_UNESCAPED_UNICODE) }}" onclick="editQuestion(this)" aria-label="ویرایش سوال {{ $question->order }}">ویرایش</button>
                            <form method="POST" action="{{ route('dashboard.questions.destroy', ['question_id' => $question->id]) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('حذف شود؟')" aria-label="حذف سوال {{ $question->order }}">حذف</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div style="display:flex;gap:0.5rem;margin-bottom:1rem;flex-wrap:wrap;">
        <a href="{{ route('dashboard.analytics.show', ['form_id' => $form->id]) }}" class="btn">مشاهده تحلیل‌ها</a>
        <a href="{{ route('dashboard.forms.show', ['id' => $form->id]) }}" class="btn">مشاهده جزئیات</a>
        <a href="{{ route('dashboard.index') }}" class="btn btn-danger">بازگشت</a>
    </div>

    <!-- Add/Edit Question Modal -->
    <div id="question-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-card" role="document">
            <button type="button" class="modal-close" onclick="closeModal()" aria-label="بستن مودال">&times;</button>
            <h3 id="modal-title" style="margin-bottom:1rem;">افزودن سوال</h3>
            <form id="question-form">
                @csrf
                <input type="hidden" name="qid" id="qid">
                <div class="form-group">
                    <label for="qtype">نوع سوال</label>
                    <select name="type" id="qtype" required>
                        <option value="radio">تنها یک گزینه</option>
                        <option value="checkbox">چند گزینه</option>
                        <option value="text">متن کوتاه</option>
                        <option value="textarea">متن طولانی</option>
                        <option value="number">عدد</option>
                        <option value="star">ستاره (1-5)</option>
                        <option value="select">فهرست کشویی</option>
                        <option value="date">تاریخ</option>
                        <option value="time">زمان</option>
                        <option value="email">ایمیل</option>
                        <option value="priority_rearrange">اولویت‌بندی</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="qtext">متن سوال</label>
                    <textarea name="text" id="qtext" required rows="2"></textarea>
                </div>
                <div class="form-group" id="options-group" style="display:none;">
                    <label for="qoptions">گزینه‌ها (هر خط یک گزینه)</label>
                    <textarea name="options" id="qoptions" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:0.5rem;">
                        <input type="checkbox" name="is_required" id="qrequired" value="1"> الزامی
                    </label>
                </div>
                <div style="display:flex;gap:0.5rem;justify-content:flex-end;">
                    <button type="button" class="btn btn-danger" onclick="closeModal()">انصراف</button>
                    <button type="submit" class="btn">ذخیره</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const OPTION_TYPES = ['radio','checkbox','select','priority_rearrange'];
        let modalMode = 'add';
        let editingQid = null;

        function openModal() {
            document.getElementById('question-modal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function showAddQuestion() {
            document.getElementById('modal-title').textContent = 'افزودن سوال';
            document.getElementById('question-form').reset();
            document.getElementById('qid').value = '';
            document.getElementById('qoptions').value = '';
            document.getElementById('qrequired').checked = false;
            toggleOptions();
            modalMode = 'add';
            editingQid = null;
            openModal();
            document.getElementById('qtype').focus();
        }

        function editQuestion(btn) {
            const q = JSON.parse(btn.dataset.json);
            modalMode = 'edit';
            editingQid = q.id;
            document.getElementById('modal-title').textContent = 'ویرایش سوال';
            document.getElementById('qid').value = q.id;
            document.getElementById('qtype').value = q.type;
            document.getElementById('qtext').value = q.text;
            document.getElementById('qoptions').value = q.options ? q.options.join('\n') : '';
            document.getElementById('qrequired').checked = q.is_required;
            toggleOptions();
            openModal();
            document.getElementById('qtext').focus();
        }

        function toggleOptions() {
            const type = document.getElementById('qtype').value;
            document.getElementById('options-group').style.display = OPTION_TYPES.includes(type) ? 'block' : 'none';
        }

        function closeModal() {
            document.getElementById('question-modal').classList.remove('open');
            document.body.style.overflow = '';
        }

        document.getElementById('qtype').addEventListener('change', toggleOptions);

        document.getElementById('question-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const optionsText = formData.get('qoptions');
            const options = optionsText ? optionsText.split('\n').filter(s => s.trim()) : [];
            formData.delete('options');
            if (options.length) options.forEach((o, i) => formData.append('options[' + i + ']', o));

            const url = (modalMode === 'edit')
                ? `{{ url('/dashboard/questions/') }}${editingQid}/update`
                : `{{ url('/dashboard/questions/') }}{{ $form->id }}/add`;

            const res = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (res.ok) {
                closeModal();
                location.reload();
            } else {
                alert('خطا در ذخیره سوال');
            }
        });

        document.getElementById('question-modal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && document.getElementById('question-modal').classList.contains('open')) {
                closeModal();
                document.getElementById('qtype').focus();
            }
        });
    </script>
@endsection