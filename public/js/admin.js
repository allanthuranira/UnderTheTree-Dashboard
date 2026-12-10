(function () {
  'use strict';
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  // Mobile sidebar
  var t = document.querySelector('[data-side-toggle]'), side = document.getElementById('side');
  if (t && side) t.addEventListener('click', function () { side.classList.toggle('open'); });

  // Confirm destructive forms
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
  });

  // Disable upload buttons while a big file is going up
  $$('form').forEach(function (f) {
    if (!f.querySelector('input[type=file]')) return;
    f.addEventListener('submit', function (e) {
      if (e.defaultPrevented) return;
      var b = f.querySelector('button[data-busy]');
      if (b) { b.setAttribute('data-label', b.textContent); b.textContent = b.getAttribute('data-busy'); setTimeout(function () { b.disabled = true; }, 0); }
    });
  });

  // Photo preview before upload
  $$('[data-preview]').forEach(function (input) {
    var box = document.querySelector('[data-preview-box]');
    input.addEventListener('change', function () {
      if (!box) return; box.innerHTML = '';
      Array.prototype.slice.call(input.files).slice(0, 24).forEach(function (file) {
        var img = document.createElement('img'); img.src = URL.createObjectURL(file); box.appendChild(img);
      });
    });
  });

  // Video form: show the file or the link field
  $$('[data-video-form]').forEach(function (form) {
    var sel = form.querySelector('[data-source]');
    var sync = function () {
      $$('[data-show-for]', form).forEach(function (el) { el.hidden = el.getAttribute('data-show-for') !== sel.value; });
    };
    sel.addEventListener('change', sync); sync();
  });

  // Drag to reorder page sections (position numbers are rewritten on drop)
  $$('[data-sortable]').forEach(function (form) {
    var list = form.querySelector('.sections'), dragging = null;
    var renumber = function () { $$('[data-row]', list).forEach(function (row, i) { row.querySelector('[data-order]').value = i + 1; }); };
    $$('[data-row]', list).forEach(function (row) {
      row.addEventListener('dragstart', function (e) { dragging = row; row.classList.add('dragging'); e.dataTransfer.effectAllowed = 'move'; try { e.dataTransfer.setData('text/plain', ''); } catch (x) {} });
      row.addEventListener('dragend', function () { row.classList.remove('dragging'); $$('.over', list).forEach(function (o) { o.classList.remove('over'); }); renumber(); });
      row.addEventListener('dragover', function (e) {
        e.preventDefault(); if (!dragging || dragging === row) return;
        var r = row.getBoundingClientRect(), after = e.clientY > r.top + r.height / 2;
        list.insertBefore(dragging, after ? row.nextSibling : row);
      });
    });
    // inputs inside rows must stay usable: only start a drag from the handle
    $$('[data-row]', list).forEach(function (row) {
      row.draggable = false;
      var grip = row.querySelector('.grip');
      grip.addEventListener('mousedown', function () { row.draggable = true; });
      grip.addEventListener('mouseup', function () { row.draggable = false; });
      row.addEventListener('dragend', function () { row.draggable = false; });
    });
  });
})();
