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
      <div class="star-rating" role="radiogroup" aria-label="{{ $q->text }}" data-qid="{{ $q->id }}">
        @for($s = 5; $s >= 1; $s--)
          <button type="button" class="star-btn" data-value="{{ $s }}" aria-label="{{ $s }} ستاره" tabindex="0">★</button>
        @endfor
        <input type="hidden" name="answers[{{ $q->id }}]" value="{{ old('answers.'.$q->id, 0) }}">
      </div>
    @endif
  </div>
  @if(!$readonly)
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var group = document.querySelector('.star-rating[data-qid="{{ $q->id }}"]');
      if (!group) return;
      var input = group.querySelector('input[type="hidden"]');
      var stars = group.querySelectorAll('.star-btn');
      function set(val) {
        stars.forEach(function (s) { s.classList.toggle('active', parseInt(s.dataset.value) <= val); });
        input.value = val;
      }
      stars.forEach(function (s) {
        s.addEventListener('click', function () { set(parseInt(s.dataset.value)); });
        s.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); set(parseInt(s.dataset.value)); }
        });
      });
      var existing = "{{ old('answers.'.$q->id, 0) }}";
      if (existing) set(parseInt(existing));
    });
  </script>
  @endif
</div>