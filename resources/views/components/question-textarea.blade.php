@props(['q', 'index', 'answers', 'readonly'])
<div class="question-card" data-qid="{{ $q->id }}" data-type="{{ $q->type }}">
  <div class="question-header">
    <div>
      <span class="question-number">سوال {{ $index + 1 }}</span>
      <p class="question-text">{{ $q->text }} @if($q->is_required)<span aria-label="اجباری">*</span>@endif</p>
    </div>
  </div>
  <div class="question-body">
    <textarea class="form-input" name="answers[{{ $q->id }}]" rows="4" @if($readonly) disabled @endif @if($q->is_required) required @endif aria-label="{{ $q->text }}" placeholder="پاسخ خود را بنویسید…">{{ $readonly ? ($answers->where('question_id',$q->id)->first()?->answer ?? '') : old('answers.'.$q->id) }}</textarea>
  </div>
</div>
