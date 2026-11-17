@props(['q', 'index', 'answers', 'readonly'])
<div class="question-card" data-qid="{{ $q->id }}" data-type="{{ $q->type }}">
  <div class="question-header">
    <div>
      <span class="question-number">سوال {{ $index + 1 }}</span>
      <p class="question-text">{{ $q->text }} @if($q->is_required)<span aria-label="اجباری">*</span>@endif</p>
    </div>
  </div>
  <div class="question-body">
    @if($readonly)
      <p class="answer-display">{{ json_encode($answers->where('question_id', $q->id)->first()?->answer ?? null, JSON_UNESCAPED_UNICODE) }}</p>
    @else
      <ul class="rearrange-list" data-qid="{{ $q->id }}">
        @foreach(($q->options ?? []) as $i => $opt)
          <li class="rearrange-item" draggable="{{ $readonly ? 'false' : 'true' }}">
            <span class="rearrange-rank">ف{{ $i + 1 }}</span>
            <span class="rearrange-label">{{ $opt }}</span>
            <input type="hidden" name="answers[{{ $q->id }}][{{ $i }}]" value="{{ $opt }}">
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</div>
