@props(['q', 'index', 'answers', 'readonly'])
<div class="question-card" data-qid="{{ $q->id }}" data-type="{{ $q->type }}">
  <div class="question-header">
    <div>
      <span class="question-number">سوال {{ $index + 1 }}</span>
      <p class="question-text">{{ $q->text }} @if($q->is_required)<span aria-label="اجباری">*</span>@endif</p>
    </div>
  </div>
  <div class="question-body">
    <input type="text" class="form-input" name="answers[{{ $q->id }}]" value="{{ $readonly ? ($answers->where('question_id',$q->id)->first()?->answer ?? '') : old('answers.'.$q->id) }}" placeholder="پاسخ خود را بنویسید…" @if($readonly) disabled @endif @if($q->is_required) required @endif aria-label="{{ $q->text }}">
  </div>
</div>
