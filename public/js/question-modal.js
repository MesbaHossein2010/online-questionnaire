document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('question-modal');
  if (!modal) return;

  const form = document.getElementById('question-form');
  const qtype = document.getElementById('qtype');
  const qtext = document.getElementById('qtext');
  const qoptions = document.getElementById('qoptions');
  const qrequired = document.getElementById('qrequired');
  const qid = document.getElementById('qid');
  const optionsGroup = document.getElementById('options-group');
  const modalTitle = document.getElementById('modal-title');

  const OPTION_TYPES = ['radio','checkbox','select','priority_rearrange'];
  let modalMode = 'add';
  let editingQid = null;

  function toggleOptions() {
    optionsGroup.style.display = OPTION_TYPES.includes(qtype.value) ? 'block' : 'none';
  }

  function openModal() {
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.remove('open');
    document.body.style.overflow = '';
  }

  function showAddQuestion() {
    modalTitle.textContent = 'افزودن سوال';
    form.reset();
    qid.value = '';
    qoptions.value = '';
    qrequired.checked = false;
    toggleOptions();
    modalMode = 'add';
    editingQid = null;
    openModal();
    qtype.focus();
  }

  function editQuestion(btn) {
    const q = JSON.parse(btn.dataset.json);
    modalMode = 'edit';
    editingQid = q.id;
    modalTitle.textContent = 'ویرایش سوال';
    qid.value = q.id;
    qtype.value = q.type;
    qtext.value = q.text;
    qoptions.value = q.options ? q.options.join('\n') : '';
    qrequired.checked = q.is_required;
    toggleOptions();
    openModal();
    qtext.focus();
  }

  // Add question button
  const addBtn = document.querySelector('[data-add-question]');
  if (addBtn) addBtn.addEventListener('click', showAddQuestion);

  // Edit question buttons
  document.querySelectorAll('[data-edit-question]').forEach(function(btn) {
    btn.addEventListener('click', function() { editQuestion(btn); });
  });

  // Close buttons
  document.querySelectorAll('[data-close-modal]').forEach(function(btn) {
    btn.addEventListener('click', closeModal);
  });

  // Modal overlay click
  modal.addEventListener('click', function(e) {
    if (e.target === modal) closeModal();
  });

  // Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal.classList.contains('open')) {
      closeModal();
      qtype.focus();
    }
  });

  // Type change
  qtype.addEventListener('change', toggleOptions);

  // Form submit
  form.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const optionsText = formData.get('qoptions');
    const options = optionsText ? optionsText.split('\n').filter(function(s) { return s.trim(); }) : [];
    formData.delete('options');
    if (options.length) options.forEach(function(o, i) { formData.append('options[' + i + ']', o); });

    const baseUrl = document.querySelector('[data-base-url]').dataset.baseUrl;
    const csrfToken = document.querySelector('[data-csrf-token]').dataset.csrfToken;
    const formId = document.querySelector('[data-form-id]').dataset.formId;

    const url = (modalMode === 'edit')
      ? baseUrl + '/questions/' + editingQid + '/update'
      : baseUrl + '/forms/' + formId + '/questions';

    const res = await fetch(url, {
      method: 'POST',
      body: formData,
      headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' }
    });
    if (res.ok) {
      closeModal();
      location.reload();
    } else {
      alert('خطا در ذخیره سوال');
    }
  });
});
