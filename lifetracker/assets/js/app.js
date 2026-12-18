// LifeTracker – interaksi ringan tanpa library.
const csrf = document.querySelector('meta[name=csrf]')?.content;

// Tema tampilan, disimpan pada perangkat ini.
const themeToggle = document.querySelector('[data-theme-toggle]');
const savedTheme = localStorage.getItem('lifetracker-theme');
if (savedTheme === 'light' || savedTheme === 'dark') document.documentElement.dataset.theme = savedTheme;

function updateThemeButton() {
  if (!themeToggle) return;
  const isDark = document.documentElement.dataset.theme === 'dark'
    || (!document.documentElement.dataset.theme && matchMedia('(prefers-color-scheme: dark)').matches);
  themeToggle.innerHTML = `<span aria-hidden="true">${isDark ? '☀' : '☾'}</span>`;
  themeToggle.setAttribute('aria-label', `Aktifkan tema ${isDark ? 'terang' : 'gelap'}`);
  themeToggle.title = `Aktifkan tema ${isDark ? 'terang' : 'gelap'}`;
}

updateThemeButton();
themeToggle?.addEventListener('click', () => {
  const isDark = document.documentElement.dataset.theme === 'dark'
    || (!document.documentElement.dataset.theme && matchMedia('(prefers-color-scheme: dark)').matches);
  const theme = isDark ? 'light' : 'dark';
  document.documentElement.dataset.theme = theme;
  localStorage.setItem('lifetracker-theme', theme);
  updateThemeButton();
});

// Timer fokus tetap berjalan saat halaman ditutup atau dibuka kembali.
const focusDial = document.querySelector('[data-focus-dial]');
if (focusDial) {
  const focusTime = document.querySelector('[data-focus-time]');
  const focusMode = document.querySelector('[data-focus-mode]');
  const focusMessage = document.querySelector('[data-focus-message]');
  const focusSessions = document.querySelector('[data-focus-sessions]');
  const toggleButton = document.querySelector('[data-focus-toggle]');
  const storageKey = 'lifetracker-focus';
  const durations = { focus: 25 * 60, break: 5 * 60 };
  const today = new Date().toLocaleDateString('sv-SE');
  let state;

  try {
    const saved = JSON.parse(localStorage.getItem(storageKey) || 'null');
    state = saved && ['focus', 'break'].includes(saved.mode)
      ? {
          mode: saved.mode,
          remaining: Number.isFinite(saved.remaining) ? Math.min(durations[saved.mode], Math.max(0, saved.remaining)) : durations[saved.mode],
          endAt: Number.isFinite(saved.endAt) ? saved.endAt : null,
          running: saved.running === true && Number.isFinite(saved.endAt),
          sessions: Number.isSafeInteger(saved.sessions) && saved.sessions >= 0 ? saved.sessions : 0,
          date: typeof saved.date === 'string' ? saved.date : today
        }
      : { mode: 'focus', remaining: durations.focus, endAt: null, running: false, sessions: 0, date: today };
  } catch {
    state = { mode: 'focus', remaining: durations.focus, endAt: null, running: false, sessions: 0, date: today };
  }
  if (state.date !== today) {
    state.sessions = 0;
    state.date = today;
  }

  function saveFocus() {
    localStorage.setItem(storageKey, JSON.stringify(state));
  }

  function completeFocus() {
    if (state.mode === 'focus') state.sessions += 1;
    state.running = false;
    state.endAt = null;
    state.mode = state.mode === 'focus' ? 'break' : 'focus';
    state.remaining = durations[state.mode];
    focusMessage.textContent = state.mode === 'break'
      ? 'Sesi fokus selesai. Waktunya istirahat sejenak!'
      : 'Istirahat selesai. Siap kembali fokus?';
    saveFocus();
  }

  function renderFocus() {
    const remaining = state.running ? Math.max(0, Math.ceil((state.endAt - Date.now()) / 1000)) : state.remaining;
    if (state.running && remaining === 0) completeFocus();
    const seconds = state.running ? Math.max(0, Math.ceil((state.endAt - Date.now()) / 1000)) : state.remaining;
    focusTime.textContent = `${String(Math.floor(seconds / 60)).padStart(2, '0')}:${String(seconds % 60).padStart(2, '0')}`;
    focusMode.textContent = state.mode === 'focus' ? 'Waktu fokus' : 'Waktu istirahat';
    focusSessions.textContent = state.sessions;
    focusDial.style.setProperty('--focus-progress', `${((durations[state.mode] - seconds) / durations[state.mode]) * 100}%`);
    toggleButton.textContent = state.running ? 'Jeda sebentar' : 'Mulai fokus';
    toggleButton.setAttribute('aria-label', state.running ? 'Jeda timer fokus' : 'Mulai timer fokus');
    document.querySelectorAll('[data-focus-set]').forEach(button => {
      const active = button.dataset.focusSet === state.mode;
      button.classList.toggle('active', active);
      button.setAttribute('aria-pressed', String(active));
    });
  }

  if (state.running && state.endAt <= Date.now()) completeFocus();
  renderFocus();
  window.setInterval(renderFocus, 1000);

  document.querySelectorAll('[data-focus-set]').forEach(button => button.addEventListener('click', () => {
    state.mode = button.dataset.focusSet;
    state.remaining = durations[state.mode];
    state.running = false;
    state.endAt = null;
    focusMessage.textContent = state.mode === 'focus'
      ? 'Satu langkah kecil. Fokus pada satu hal.'
      : 'Tarik napas, regangkan badan, lalu kembali.';
    saveFocus();
    renderFocus();
  }));

  toggleButton.addEventListener('click', () => {
    if (state.running) {
      state.remaining = Math.max(0, Math.ceil((state.endAt - Date.now()) / 1000));
      state.running = false;
      state.endAt = null;
    } else {
      state.running = true;
      state.endAt = Date.now() + state.remaining * 1000;
    }
    focusMessage.textContent = state.running ? 'Tarik napas. Kamu sedang melakukannya dengan baik.' : 'Timer dijeda. Lanjutkan kapan saja.';
    saveFocus();
    renderFocus();
  });

  document.querySelector('[data-focus-reset]').addEventListener('click', () => {
    state.running = false;
    state.endAt = null;
    state.remaining = durations[state.mode];
    focusMessage.textContent = 'Satu langkah kecil. Fokus pada satu hal.';
    saveFocus();
    renderFocus();
  });
}

async function api(data) {
  data.append('csrf', csrf);
  const res = await fetch('api.php', { method: 'POST', body: data });
  const json = await res.json().catch(() => ({ ok: false, msg: 'Server tidak merespons.' }));
  if (!json.ok) { alert(json.msg); return null; }
  if (json.reload) return location.reload();
  updateSummary(json);
  return json;
}

function updateSummary({ pct, streak, expense }) {
  document.querySelectorAll('[data-sum=pct]').forEach(el => el.textContent = pct + '%');
  document.querySelectorAll('[data-sum=streak]').forEach(el => el.textContent = streak);
  document.querySelectorAll('[data-sum=expense]').forEach(el => el.textContent = expense);
  document.querySelector('.ring')?.style.setProperty('--p', pct);
  const today = document.querySelector('.bar.today i');
  if (today) today.style.height = Math.max(pct, 3) + '%';
}

function updateTaskFilters() {
  document.querySelectorAll('[data-task-list]').forEach(list => {
    const panel = list.closest('.panel');
    const search = panel.querySelector('[data-task-search]');
    if (!search) return;

    const query = search.value.trim().toLocaleLowerCase('id-ID');
    const activeFilter = panel.querySelector('[data-task-filter].active')?.dataset.taskFilter ?? 'all';
    const items = [...list.querySelectorAll('[data-task-item]')];
    let visibleCount = 0;

    items.forEach(item => {
      const isDone = item.dataset.taskDone === 'true';
      const matchesFilter = activeFilter === 'all'
        || (activeFilter === 'done' && isDone)
        || (activeFilter === 'pending' && !isDone);
      const matchesSearch = item.textContent.toLocaleLowerCase('id-ID').includes(query);
      item.hidden = !matchesFilter || !matchesSearch;
      if (!item.hidden) visibleCount += 1;
    });

    const emptyMessage = panel.querySelector('[data-task-empty-results]');
    if (emptyMessage) emptyMessage.hidden = visibleCount > 0;

    const countLabel = panel.querySelector('[data-task-count]');
    if (countLabel) countLabel.textContent = `${visibleCount} dari ${items.length} tugas ditampilkan`;

    panel.querySelectorAll('[data-task-filter-count]').forEach(count => {
      const filter = count.dataset.taskFilterCount;
      const filteredCount = items.filter(item => {
        const isDone = item.dataset.taskDone === 'true';
        return filter === 'all' || (filter === 'done' && isDone) || (filter === 'pending' && !isDone);
      }).length;
      count.textContent = filteredCount;
    });
  });
}

updateTaskFilters();

document.addEventListener('input', event => {
  if (event.target.matches('[data-task-search]')) updateTaskFilters();
});

document.addEventListener('click', event => {
  const filter = event.target.closest('[data-task-filter]');
  if (!filter) return;
  const panel = filter.closest('.panel');
  panel.querySelectorAll('[data-task-filter]').forEach(button => {
    const active = button === filter;
    button.classList.toggle('active', active);
    button.setAttribute('aria-pressed', String(active));
  });
  updateTaskFilters();
});

document.addEventListener('keydown', event => {
  const target = event.target;
  const isEditing = target.isContentEditable || ['INPUT', 'SELECT', 'TEXTAREA'].includes(target.tagName);
  if (event.key === '/' && !isEditing && !event.ctrlKey && !event.metaKey && !event.altKey) {
    const search = document.querySelector('[data-task-search]');
    if (search) {
      event.preventDefault();
      search.focus();
    }
  } else if (event.key === 'Escape' && target.matches('[data-task-search]')) {
    target.value = '';
    updateTaskFilters();
    target.blur();
  }
});

const fd = (obj) => { const f = new FormData(); for (const k in obj) f.append(k, obj[k]); return f; };

// Toggle habit / tugas
document.addEventListener('change', e => {
  const t = e.target.closest('[data-toggle]');
  if (!t) return;
  t.closest('li')?.classList.toggle('done', t.checked && t.dataset.toggle === 'task_toggle');
  const taskItem = t.closest('[data-task-item]');
  if (taskItem) {
    taskItem.dataset.taskDone = String(t.checked);
    updateTaskFilters();
  }
  api(fd({ action: t.dataset.toggle, id: t.value }));
});

// Hapus item
document.addEventListener('click', e => {
  const b = e.target.closest('[data-del]');
  if (b && confirm('Hapus item ini?')) api(fd({ action: b.dataset.del, id: b.value }));
});

// Form tambah (AJAX)
document.querySelectorAll('form[data-action]').forEach(f => f.addEventListener('submit', e => {
  e.preventDefault();
  const data = new FormData(f); data.append('action', f.dataset.action);
  api(data);
}));

// Format nominal rupiah saat mengetik
document.querySelectorAll('input[name=amount]').forEach(i => i.addEventListener('input', () => {
  const n = i.value.replace(/\D/g, '');
  i.value = n ? Number(n).toLocaleString('id-ID') : '';
}));

// Validasi form dasar di sisi klien
const rules = {
  valueMissing: 'Kolom ini wajib diisi.',
  typeMismatch: 'Format email belum benar.',
  tooShort: el => `Minimal ${el.minLength} karakter.`,
};
document.querySelectorAll('form[data-validate]').forEach(form => form.addEventListener('submit', e => {
  let firstBad = null;
  form.querySelectorAll('.field-err').forEach(x => x.remove());
  form.querySelectorAll('input').forEach(el => {
    el.classList.remove('invalid');
    let msg = '';
    for (const k in rules) if (el.validity[k]) { msg = typeof rules[k] === 'function' ? rules[k](el) : rules[k]; break; }
    if (!msg && el.dataset.match && el.value !== form.elements[el.dataset.match].value) msg = 'Kata sandi tidak sama.';
    if (msg) {
      el.classList.add('invalid');
      el.insertAdjacentHTML('afterend', `<span class="field-err">${msg}</span>`);
      firstBad ??= el;
    }
  });
  if (firstBad) { e.preventDefault(); firstBad.focus(); }
}));

// Pratinjau foto profil
document.querySelectorAll('input[data-preview]').forEach(i => i.addEventListener('change', () => {
  const file = i.files[0]; if (!file) return;
  document.getElementById(i.dataset.preview).innerHTML = `<img src="${URL.createObjectURL(file)}" alt="">`;
}));
