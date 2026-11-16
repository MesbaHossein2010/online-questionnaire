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
      <p class="answer-display">{{ $answers->where('question_id', $q->id)->first()?->answer ?? '—' }}</p>
    @else
      @foreach(($q->options ?? []) as $i => $opt)
        <label class="option-label">
          <input type="checkbox" name="answers[{{ $q->id }}][]" value="{{ $opt }}" @checked(in_array($opt, (array)($answers->where('question_id',$q->id)->first()?->answer ?? []))) @disabled($readonly)>
          <span>{{ $opt }}</span>
        </label>
      @endforeach
    @endif
  </div>
</div>