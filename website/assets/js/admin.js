/* Dashboard editor: tabs, character counters, Google preview, unsaved-changes warning. */
(() => {
  const form = document.getElementById('editor');
  if (!form) return;
  const panels = [...form.querySelectorAll('fieldset[data-tab]')];
  const bar = form.querySelector('.tabs');
  const show = (i) => panels.forEach((p, n) => {
    p.hidden = n !== i;
    bar.children[n].setAttribute('aria-selected', String(n === i));
  });
  panels.forEach((p, i) => {
    const b = document.createElement('button');
    b.type = 'button'; b.role = 'tab'; b.textContent = p.dataset.tab;
    b.addEventListener('click', () => show(i));
    bar.appendChild(b);
  });
  show(0);

  form.querySelectorAll('[data-limit]').forEach((el) => {
    const out = document.createElement('small');
    el.after(out);
    const count = () => {
      const n = [...el.value].length, max = Number(el.dataset.limit);
      out.textContent = `${n} / ${max}` + (n > max ? ' (too long)' : '');
      out.classList.toggle('over', n > max);
    };
    el.addEventListener('input', count); count();
  });

  const cut = (s, n) => (s.length > n ? s.slice(0, n - 1) + '…' : s);
  const preview = () => {
    form.querySelector('.g-url').textContent = location.origin + form.querySelector('fieldset input[readonly]').value;
    form.querySelector('.g-title').textContent = cut(form.elements.seo_title.value, 60);
    form.querySelector('.g-desc').textContent = cut(form.elements.meta_desc.value, 160);
  };
  form.addEventListener('input', preview); preview();

  let dirty = false;
  form.addEventListener('input', () => { dirty = true; });
  form.addEventListener('submit', () => { dirty = false; });
  window.addEventListener('beforeunload', (e) => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
})();

/* Service sections: move up/down and show/hide. */
document.querySelectorAll('.sections [data-move]').forEach((b) => b.addEventListener('click', (e) => {
  e.preventDefault();
  const sec = b.closest('.sec'), dir = Number(b.dataset.move);
  const other = dir < 0 ? sec.previousElementSibling : sec.nextElementSibling;
  if (!other) return;
  sec.parentElement.insertBefore(sec, dir < 0 ? other : other.nextElementSibling);
  sec.closest('form').dispatchEvent(new Event('input'));
  b.focus();
}));
document.querySelectorAll('.sections [data-show]').forEach((box) => box.addEventListener('change', () => {
  box.closest('.sec').querySelector('input[name="body[hidden][]"]').disabled = box.checked;
}));
