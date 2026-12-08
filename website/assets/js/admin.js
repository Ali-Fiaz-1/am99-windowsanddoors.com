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
    form.querySelector('.g-url').textContent = location.origin + form.querySelector('[data-address]').value;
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

/* Rich text for blog posts. The server cleans whatever is sent. */
(() => {
  const area = document.querySelector('[data-rt]');
  if (!area) return;
  const source = document.querySelector('[data-rt-source]');
  const bar = document.querySelector('.rt-bar');
  const form = source.closest('form');
  // DOMParser does not run scripts or load anything while parsing.
  area.append(...new DOMParser().parseFromString(source.value, 'text/html').body.childNodes);
  area.hidden = bar.hidden = false;
  source.closest('label').hidden = true;
  const sync = () => { source.value = area.innerHTML; form.dispatchEvent(new Event('input')); };
  area.addEventListener('input', (e) => { e.stopPropagation(); sync(); });
  document.execCommand('defaultParagraphSeparator', false, 'p');

  let saved = null;
  document.addEventListener('selectionchange', () => {
    const s = getSelection();
    if (s.rangeCount && area.contains(s.anchorNode)) saved = s.getRangeAt(0).cloneRange();
  });
  const run = (cmd, value) => {
    area.focus();
    if (saved) { const s = getSelection(); s.removeAllRanges(); s.addRange(saved); }
    document.execCommand(cmd, false, value);
    sync();
  };
  const esc = (v) => v.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
  bar.querySelectorAll('[data-cmd]').forEach((b) => b.addEventListener('click', () => run(b.dataset.cmd)));
  const pick = (sel, fn) => bar.querySelector(sel).addEventListener('change', (e) => {
    e.stopPropagation();
    if (e.target.value) fn(e.target.value, e.target.selectedOptions[0].textContent);
    e.target.value = '';
  });
  pick('[data-block]', (v) => run('formatBlock', v));
  pick('[data-link]', (url, label) => {
    if (saved && !saved.collapsed) run('createLink', url);
    else run('insertHTML', `<a href="${esc(url)}">${esc(label)}</a>`);
  });
  pick('[data-image]', (src) => {
    const alt = prompt('Describe the image (leave empty only if it is purely decorative):', '');
    if (alt === null) return;
    run('insertHTML', `<p><img src="${esc(src)}" alt="${esc(alt.trim())}"></p>`);
  });
  bar.querySelector('[data-url]').addEventListener('click', () => {
    const url = prompt('Address (https://…)', 'https://');
    if (url) run('createLink', url);
  });
  bar.querySelector('[data-table]').addEventListener('click', () => run('insertHTML',
    '<table><thead><tr><th>Heading</th><th>Heading</th></tr></thead><tbody><tr><td>Text</td><td>Text</td></tr><tr><td>Text</td><td>Text</td></tr></tbody></table><p><br></p>'));
})();

/* Preview widths, confirmations and autosave. */
document.querySelectorAll('[data-size]').forEach((b) => b.addEventListener('click', () => {
  document.querySelector('.preview').className = 'preview ' + b.dataset.size;
}));
document.querySelectorAll('[data-confirm]').forEach((b) => b.addEventListener('click', (e) => {
  if (!confirm(b.dataset.confirm)) e.preventDefault();
}));
(() => {
  const form = document.getElementById('editor');
  const status = form && form.querySelector('.saved');
  if (!status) return;
  let changed = false, busy = false;
  form.addEventListener('input', (e) => { if (!['address', 'publish_at', 'target'].includes(e.target.name)) changed = true; });
  setInterval(async () => {
    if (!changed || busy) return;
    changed = false; busy = true;
    const data = new FormData(form);
    data.set('action', 'autosave');
    try {
      const res = await fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin', redirect: 'manual' });
      if (res.status !== 204) throw new Error();
      status.textContent = 'Draft autosaved ' + new Date().toLocaleTimeString();
    } catch (_) { changed = true; status.textContent = 'Autosave failed. Press Save draft.'; }
    busy = false;
  }, 20000);
})();
