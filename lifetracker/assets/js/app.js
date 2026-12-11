// LifeTracker – interaksi ringan tanpa library.
const csrf = document.querySelector('meta[name=csrf]')?.content;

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

const fd = (obj) => { const f = new FormData(); for (const k in obj) f.append(k, obj[k]); return f; };

// Toggle habit / tugas
document.addEventListener('change', e => {
  const t = e.target.closest('[data-toggle]');
  if (!t) return;
  t.closest('li')?.classList.toggle('done', t.checked && t.dataset.toggle === 'task_toggle');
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
