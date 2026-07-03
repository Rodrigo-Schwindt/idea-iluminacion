@extends('layouts.app')

@section('content')
<div class="cc-wrap">
  <div class="cc-header">
    <div>
      <h1 class="cc-title">Colores</h1>
      <p class="cc-subtitle">Configurá el color del dot y el orden de aparición de cada color</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="cc-btn-back">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
      Volver a Productos
    </a>
  </div>

  <div id="cc-toast" class="cc-toast" style="display:none"></div>

  <div class="cc-card">
    <div class="cc-card-header">
      <span class="cc-card-count" id="cc-count">{{ $colors->count() }} colores</span>
      <span class="cc-hint">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
        Click en el número para saltar de posición · Arrastrá para ajustes finos · Click en el círculo para cambiar color
      </span>
    </div>

    <ul id="cc-list" class="cc-list">
      @foreach($colors as $i => $color)
      <li class="cc-row" data-id="{{ $color->id }}">
        <span class="cc-order-num">{{ $i + 1 }}</span>

        <span class="cc-drag-handle" title="Arrastrar">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="5" r="1" fill="currentColor"/><circle cx="15" cy="5" r="1" fill="currentColor"/>
            <circle cx="9" cy="12" r="1" fill="currentColor"/><circle cx="15" cy="12" r="1" fill="currentColor"/>
            <circle cx="9" cy="19" r="1" fill="currentColor"/><circle cx="15" cy="19" r="1" fill="currentColor"/>
          </svg>
        </span>

        <button class="cc-swatch" style="background:{{ $color->hex }}" data-id="{{ $color->id }}" title="Elegir color" type="button"></button>

        <span class="cc-name-label">{{ $color->name }}</span>

        <input type="text" class="cc-hex-input" value="{{ $color->hex }}" data-id="{{ $color->id }}" maxlength="20" placeholder="#RRGGBB" spellcheck="false">

        <button class="cc-btn-save" data-id="{{ $color->id }}" type="button">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          Guardar
        </button>
      </li>
      @endforeach
    </ul>
  </div>
</div>

<div id="cc-picker-popup" class="cc-picker-popup" style="display:none">
  <div class="cc-picker-inner">
    <canvas id="cc-sv-canvas" class="cc-sv-canvas" width="220" height="180"></canvas>
    <div id="cc-sv-cursor" class="cc-sv-cursor"></div>
    <div class="cc-hue-wrap">
      <canvas id="cc-hue-canvas" class="cc-hue-canvas" width="220" height="16"></canvas>
      <div id="cc-hue-thumb" class="cc-hue-thumb"></div>
    </div>
    <div class="cc-picker-bottom">
      <div id="cc-picker-preview" class="cc-picker-preview"></div>
      <input id="cc-picker-hex" type="text" class="cc-picker-hex-input" maxlength="7" placeholder="#RRGGBB" spellcheck="false">
      <button id="cc-picker-apply" class="cc-picker-apply" type="button">Aplicar</button>
    </div>
  </div>
</div>
@endsection

@push('css')
<style>
:root {
  --cc-primary: #BC6935;
  --cc-primary-hover: #a35729;
  --cc-bg: #f5f5f5;
  --cc-surface: #fff;
  --cc-border: #e5e7eb;
  --cc-text: #1a1a1a;
  --cc-muted: #6b6b6b;
  --cc-radius: 10px;
}
body { background: var(--cc-bg); }

.cc-wrap { max-width: 780px; margin: 0 auto; padding: 32px 20px 60px; }

.cc-header {
  display: flex; align-items: flex-start; justify-content: space-between;
  gap: 16px; margin-bottom: 28px; flex-wrap: wrap;
}
.cc-title { font-size: 1.75rem; font-weight: 700; color: var(--cc-text); margin: 0 0 4px; }
.cc-subtitle { color: var(--cc-muted); font-size: 14px; margin: 0; }

.cc-btn-back {
  display: inline-flex; align-items: center; gap: 6px;
  background: var(--cc-surface); border: 1px solid var(--cc-border); border-radius: 8px;
  padding: 9px 16px; font-size: 14px; color: var(--cc-text); text-decoration: none;
  font-weight: 500; transition: background .15s; white-space: nowrap;
}
.cc-btn-back:hover { background: #f0f0f0; color: var(--cc-text); text-decoration: none; }

.cc-toast {
  position: fixed; top: 24px; right: 24px; z-index: 9999;
  padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; color: #fff;
  box-shadow: 0 4px 16px rgba(0,0,0,.15);
}
.cc-toast.success { background: #16a34a; }
.cc-toast.error   { background: #dc2626; }

.cc-card {
  background: var(--cc-surface); border-radius: var(--cc-radius);
  border: 1px solid var(--cc-border); box-shadow: 0 1px 4px rgba(0,0,0,.07); overflow: hidden;
}
.cc-card-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 14px 20px; border-bottom: 1px solid var(--cc-border); background: #fafafa;
}
.cc-card-count { font-size: 13px; font-weight: 600; color: var(--cc-muted); }
.cc-hint { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; color: #aaa; }

.cc-list { list-style: none; margin: 0; padding: 0; }
.cc-row {
  display: flex; align-items: center; gap: 12px;
  padding: 10px 16px; border-bottom: 1px solid var(--cc-border); transition: background .1s;
}
.cc-row:last-child { border-bottom: none; }
.cc-row:hover { background: #fafafa; }
.cc-row.cc-dragging { opacity: .4; }
.cc-row.cc-drag-over { background: #fff7f0; }

.cc-drag-handle {
  color: #c8c8c8; cursor: grab; display: flex; align-items: center;
  flex-shrink: 0; padding: 2px; border-radius: 4px; transition: color .15s;
}
.cc-drag-handle:hover { color: #888; }
.cc-drag-handle:active { cursor: grabbing; }

.cc-swatch {
  width: 36px; height: 36px; border-radius: 50%;
  border: 2px solid #ddd; cursor: pointer; flex-shrink: 0;
  transition: border-color .15s, transform .15s, box-shadow .15s;
  padding: 0;
}
.cc-swatch:hover { border-color: var(--cc-primary); transform: scale(1.12); box-shadow: 0 0 0 3px rgba(188,105,53,.2); }

.cc-name-label {
  flex: 1; font-size: 14px; color: var(--cc-text); min-width: 0;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

.cc-hex-input {
  width: 108px; flex-shrink: 0; height: 36px;
  border: 1px solid var(--cc-border); border-radius: 6px;
  padding: 0 10px; font-size: 13px; font-family: monospace;
  color: var(--cc-text); background: #fff; transition: border-color .15s;
}
.cc-hex-input:focus { outline: none; border-color: var(--cc-primary); }

.cc-btn-save {
  display: inline-flex; align-items: center; gap: 5px;
  background: var(--cc-primary); color: #fff; border: none; border-radius: 6px;
  padding: 0 14px; height: 36px; font-size: 13px; font-weight: 500;
  cursor: pointer; white-space: nowrap; flex-shrink: 0; transition: background .15s;
}
.cc-btn-save:hover { background: var(--cc-primary-hover, #a35729); }

.cc-order-num {
  width: 28px; flex-shrink: 0; font-size: 12px; font-weight: 700;
  color: #999; text-align: center; font-variant-numeric: tabular-nums;
  cursor: pointer; border-radius: 4px; padding: 2px 0;
  transition: background .15s, color .15s;
  user-select: none;
}
.cc-order-num:hover {
  background: #f0f0f0; color: var(--cc-primary);
}
.cc-order-input {
  width: 34px; flex-shrink: 0; font-size: 12px; font-weight: 700;
  color: var(--cc-primary); text-align: center;
  border: 1px solid var(--cc-primary); border-radius: 4px;
  padding: 2px 0; background: #fff7f2;
  outline: none; font-variant-numeric: tabular-nums;
}
/* hide spin arrows */
.cc-order-input::-webkit-outer-spin-button,
.cc-order-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
.cc-order-input[type=number] { -moz-appearance: textfield; }

/* ── Color Picker Popup ── */
.cc-picker-popup {
  position: fixed; z-index: 10000;
  background: #fff; border-radius: 10px;
  box-shadow: 0 8px 32px rgba(0,0,0,.22), 0 2px 8px rgba(0,0,0,.12);
  padding: 14px; width: 248px;
  border: 1px solid #e0e0e0;
}
.cc-picker-inner { display: flex; flex-direction: column; gap: 10px; }

.cc-sv-canvas {
  border-radius: 6px; cursor: crosshair; display: block;
  width: 220px; height: 180px;
}

.cc-sv-cursor {
  position: absolute; width: 14px; height: 14px; border-radius: 50%;
  border: 2px solid #fff; box-shadow: 0 0 0 1px rgba(0,0,0,.4);
  pointer-events: none; transform: translate(-50%, -50%);
}

.cc-hue-wrap { position: relative; height: 16px; }
.cc-hue-canvas {
  border-radius: 8px; cursor: pointer; display: block;
  width: 220px; height: 16px;
}
.cc-hue-thumb {
  position: absolute; top: 50%; width: 16px; height: 16px; border-radius: 50%;
  border: 2px solid #fff; box-shadow: 0 0 0 1px rgba(0,0,0,.35);
  transform: translate(-50%, -50%); pointer-events: none; background: transparent;
}

.cc-picker-bottom {
  display: flex; align-items: center; gap: 8px;
}
.cc-picker-preview {
  width: 32px; height: 32px; border-radius: 6px; flex-shrink: 0;
  border: 1px solid #ddd;
}
.cc-picker-hex-input {
  flex: 1; height: 32px; border: 1px solid #ddd; border-radius: 6px;
  padding: 0 8px; font-size: 13px; font-family: monospace;
  transition: border-color .15s;
}
.cc-picker-hex-input:focus { outline: none; border-color: var(--cc-primary); }

.cc-picker-apply {
  background: var(--cc-primary); color: #fff; border: none; border-radius: 6px;
  padding: 0 12px; height: 32px; font-size: 13px; font-weight: 500;
  cursor: pointer; white-space: nowrap; transition: background .15s; flex-shrink: 0;
}
.cc-picker-apply:hover { background: #a35729; }

@media (max-width: 600px) {
  .cc-row { flex-wrap: wrap; }
  .cc-hex-input { width: 90px; }
}
</style>
@endpush

@push('scripts')
<script>
(function () {
  const csrf = document.querySelector('meta[name="csrf-token"]').content;

  /* ── Toast ── */
  function toast(msg, type) {
    const el = document.getElementById('cc-toast');
    el.textContent = msg;
    el.className = 'cc-toast ' + type;
    el.style.display = 'block';
    clearTimeout(el._t);
    el._t = setTimeout(() => { el.style.display = 'none'; }, 2600);
  }

  /* ── Color helpers ── */
  function hsvToRgb(h, s, v) {
    let r, g, b;
    const i = Math.floor(h * 6), f = h * 6 - i;
    const p = v * (1 - s), q = v * (1 - f * s), t = v * (1 - (1 - f) * s);
    switch (i % 6) {
      case 0: r=v; g=t; b=p; break; case 1: r=q; g=v; b=p; break;
      case 2: r=p; g=v; b=t; break; case 3: r=p; g=q; b=v; break;
      case 4: r=t; g=p; b=v; break; case 5: r=v; g=p; b=q; break;
    }
    return [Math.round(r*255), Math.round(g*255), Math.round(b*255)];
  }
  function rgbToHex(r, g, b) {
    return '#' + [r,g,b].map(x => x.toString(16).padStart(2,'0')).join('');
  }
  function hexToRgb(hex) {
    const m = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex.trim());
    return m ? [parseInt(m[1],16), parseInt(m[2],16), parseInt(m[3],16)] : null;
  }
  function rgbToHsv(r, g, b) {
    r/=255; g/=255; b/=255;
    const max=Math.max(r,g,b), min=Math.min(r,g,b), d=max-min;
    let h, s=max===0?0:d/max, v=max;
    if (max===min) { h=0; }
    else {
      switch(max) {
        case r: h=(g-b)/d+(g<b?6:0); break;
        case g: h=(b-r)/d+2; break;
        case b: h=(r-g)/d+4; break;
      }
      h/=6;
    }
    return [h, s, v];
  }
  function validHex(h) { return /^#[0-9A-Fa-f]{6}$/.test(h.trim()); }

  /* ── Picker state ── */
  let pickerHue = 0, pickerSat = 1, pickerVal = 1;
  let activeRowId = null;
  let activeSwatch = null;
  let activeHexInput = null;

  const popup   = document.getElementById('cc-picker-popup');
  const svCanvas = document.getElementById('cc-sv-canvas');
  const svCtx   = svCanvas.getContext('2d');
  const svCursor = document.getElementById('cc-sv-cursor');
  const hueCanvas = document.getElementById('cc-hue-canvas');
  const hueCtx  = hueCanvas.getContext('2d');
  const hueThumb = document.getElementById('cc-hue-thumb');
  const pickerHexInput = document.getElementById('cc-picker-hex');
  const pickerPreview  = document.getElementById('cc-picker-preview');

  function drawSV() {
    const W = svCanvas.width, H = svCanvas.height;
    const [hr, hg, hb] = hsvToRgb(pickerHue, 1, 1);
    const grad1 = svCtx.createLinearGradient(0, 0, W, 0);
    grad1.addColorStop(0, '#fff');
    grad1.addColorStop(1, `rgb(${hr},${hg},${hb})`);
    svCtx.fillStyle = grad1;
    svCtx.fillRect(0, 0, W, H);
    const grad2 = svCtx.createLinearGradient(0, 0, 0, H);
    grad2.addColorStop(0, 'rgba(0,0,0,0)');
    grad2.addColorStop(1, '#000');
    svCtx.fillStyle = grad2;
    svCtx.fillRect(0, 0, W, H);
  }

  function drawHue() {
    const W = hueCanvas.width, H = hueCanvas.height;
    const grad = hueCtx.createLinearGradient(0, 0, W, 0);
    for (let i = 0; i <= 360; i += 30) {
      const [r,g,b] = hsvToRgb(i/360, 1, 1);
      grad.addColorStop(i/360, `rgb(${r},${g},${b})`);
    }
    hueCtx.fillStyle = grad;
    hueCtx.fillRect(0, 0, W, H);
  }

  function updateCursors() {
    svCursor.style.left  = (pickerSat * svCanvas.width)  + 'px';
    svCursor.style.top   = ((1 - pickerVal) * svCanvas.height) + 'px';
    hueThumb.style.left  = (pickerHue * hueCanvas.width) + 'px';
  }

  function updatePreview() {
    const [r,g,b] = hsvToRgb(pickerHue, pickerSat, pickerVal);
    const hex = rgbToHex(r, g, b);
    pickerPreview.style.background = hex;
    pickerHexInput.value = hex;
  }

  function setHsvFromHex(hex) {
    const rgb = hexToRgb(hex);
    if (!rgb) return;
    [pickerHue, pickerSat, pickerVal] = rgbToHsv(...rgb);
  }

  function openPicker(swatch, hexInput, rowId) {
    activeRowId = rowId;
    activeSwatch = swatch;
    activeHexInput = hexInput;

    setHsvFromHex(hexInput.value.trim() || '#BC6935');
    drawSV();
    drawHue();
    updateCursors();
    updatePreview();

    const rect = swatch.getBoundingClientRect();
    const pw = 248, ph = 280;
    let top = rect.bottom + 8, left = rect.left;
    if (left + pw > window.innerWidth - 8) left = window.innerWidth - pw - 8;
    if (top + ph > window.innerHeight - 8) top = rect.top - ph - 8;
    popup.style.top  = top + 'px';
    popup.style.left = left + 'px';
    popup.style.display = 'block';
    pickerHexInput.focus();
  }

  function closePicker() {
    popup.style.display = 'none';
    activeRowId = null; activeSwatch = null; activeHexInput = null;
  }

  /* SV canvas interaction */
  function handleSV(e) {
    const rect = svCanvas.getBoundingClientRect();
    const scaleX = svCanvas.width  / rect.width;
    const scaleY = svCanvas.height / rect.height;
    const ex = (e.clientX || e.touches[0].clientX) - rect.left;
    const ey = (e.clientY || e.touches[0].clientY) - rect.top;
    pickerSat = Math.max(0, Math.min(1, ex * scaleX / svCanvas.width));
    pickerVal = Math.max(0, Math.min(1, 1 - ey * scaleY / svCanvas.height));
    updateCursors(); updatePreview();
  }

  function handleHue(e) {
    const rect = hueCanvas.getBoundingClientRect();
    const scaleX = hueCanvas.width / rect.width;
    const ex = (e.clientX || e.touches[0].clientX) - rect.left;
    pickerHue = Math.max(0, Math.min(1, ex * scaleX / hueCanvas.width));
    drawSV(); updateCursors(); updatePreview();
  }

  let dragSV = false, dragHue = false;
  svCanvas.addEventListener('mousedown',  e => { dragSV=true; handleSV(e); });
  svCanvas.addEventListener('touchstart', e => { dragSV=true; handleSV(e); e.preventDefault(); }, {passive:false});
  hueCanvas.addEventListener('mousedown',  e => { dragHue=true; handleHue(e); });
  hueCanvas.addEventListener('touchstart', e => { dragHue=true; handleHue(e); e.preventDefault(); }, {passive:false});
  document.addEventListener('mousemove',  e => { if (dragSV) handleSV(e); if (dragHue) handleHue(e); });
  document.addEventListener('touchmove',  e => { if (dragSV) handleSV(e); if (dragHue) handleHue(e); }, {passive:false});
  document.addEventListener('mouseup',   () => { dragSV=false; dragHue=false; });
  document.addEventListener('touchend',  () => { dragSV=false; dragHue=false; });

  pickerHexInput.addEventListener('input', () => {
    const val = pickerHexInput.value.trim();
    if (validHex(val)) {
      setHsvFromHex(val);
      drawSV(); updateCursors();
      pickerPreview.style.background = val;
    }
  });

  document.getElementById('cc-picker-apply').addEventListener('click', () => {
    const hex = pickerHexInput.value.trim();
    if (!validHex(hex)) { toast('Hex inválido', 'error'); return; }
    if (activeSwatch)   activeSwatch.style.background = hex;
    if (activeHexInput) activeHexInput.value = hex;
    closePicker();
  });

  /* Close on outside click */
  document.addEventListener('mousedown', e => {
    if (popup.style.display !== 'none' && !popup.contains(e.target) && !e.target.classList.contains('cc-swatch')) {
      closePicker();
    }
  });

  /* ── Row logic ── */
  document.querySelectorAll('.cc-row').forEach(row => {
    const id = row.dataset.id;
    const swatch   = row.querySelector('.cc-swatch');
    const hexInput = row.querySelector('.cc-hex-input');
    const saveBtn  = row.querySelector('.cc-btn-save');

    swatch.addEventListener('click', () => openPicker(swatch, hexInput, id));

    hexInput.addEventListener('input', () => {
      const val = hexInput.value.trim();
      if (validHex(val)) swatch.style.background = val;
    });

    saveBtn.addEventListener('click', () => {
      const hex = hexInput.value.trim();
      if (!validHex(hex)) { toast('Hex inválido', 'error'); hexInput.focus(); return; }
      const name = row.querySelector('.cc-name-label').textContent.trim();
      fetch(`{{ url('admin/colors') }}/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        body: JSON.stringify({ name, hex })
      })
      .then(r => r.json())
      .then(d => { d.success ? toast('Guardado', 'success') : toast(d.message || 'Error', 'error'); })
      .catch(() => toast('Error al guardar', 'error'));
    });
  });

  /* ── Shared list reference ── */
  const list = document.getElementById('cc-list');

  /* ── Click-to-jump position ── */
  function refreshNums() {
    [...list.querySelectorAll('.cc-row')].forEach((r, i) => {
      const n = r.querySelector('.cc-order-num');
      if (n) n.textContent = i + 1;
    });
  }

  function moveRowToPosition(row, targetPos) {
    const rows = [...list.querySelectorAll('.cc-row')];
    targetPos = Math.max(1, Math.min(rows.length, targetPos));
    const dest = rows[targetPos - 1];
    if (dest === row) return;
    rows.indexOf(row) < targetPos - 1 ? dest.after(row) : dest.before(row);
  }

  list.addEventListener('click', e => {
    const numEl = e.target.closest('.cc-order-num');
    if (!numEl) return;
    const row = numEl.closest('.cc-row');
    const rows = [...list.querySelectorAll('.cc-row')];
    const current = rows.indexOf(row) + 1;

    const input = document.createElement('input');
    input.type = 'number'; input.min = 1; input.max = rows.length;
    input.value = current; input.className = 'cc-order-input';
    numEl.replaceWith(input);
    input.focus(); input.select();

    let committed = false;
    function commit() {
      if (committed) return;
      committed = true;
      const val = parseInt(input.value, 10);
      const span = document.createElement('span');
      span.className = 'cc-order-num';
      input.replaceWith(span);
      if (!isNaN(val) && val !== current) {
        moveRowToPosition(row, val);
        refreshNums();
        saveOrder();
      } else {
        span.textContent = current;
      }
    }

    input.addEventListener('keydown', e => {
      if (e.key === 'Enter')  { e.preventDefault(); commit(); }
      if (e.key === 'Escape') {
        committed = true;
        const span = document.createElement('span');
        span.className = 'cc-order-num'; span.textContent = current;
        input.replaceWith(span);
      }
    });
    input.addEventListener('blur', commit);
  });

  /* ── Drag & drop reorder ── */
  let dragSrc = null;

  list.querySelectorAll('.cc-row').forEach(row => {
    row.setAttribute('draggable', 'true');
    row.addEventListener('dragstart', e => { dragSrc = row; row.classList.add('cc-dragging'); e.dataTransfer.effectAllowed = 'move'; });
    row.addEventListener('dragend', () => { row.classList.remove('cc-dragging'); list.querySelectorAll('.cc-row').forEach(r => r.classList.remove('cc-drag-over')); saveOrder(); });
    row.addEventListener('dragover', e => { e.preventDefault(); if (row !== dragSrc) { list.querySelectorAll('.cc-row').forEach(r => r.classList.remove('cc-drag-over')); row.classList.add('cc-drag-over'); } });
    row.addEventListener('drop', e => { e.preventDefault(); if (row !== dragSrc) { const items = [...list.querySelectorAll('.cc-row')]; items.indexOf(dragSrc) < items.indexOf(row) ? row.after(dragSrc) : row.before(dragSrc); } row.classList.remove('cc-drag-over'); });
  });

  function saveOrder() {
    refreshNums();
    const ids = [...list.querySelectorAll('.cc-row')].map(r => +r.dataset.id);
    fetch('{{ route("admin.colors.reorder") }}', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
      body: JSON.stringify({ ids })
    })
    .then(r => r.json())
    .then(d => { if (d.success) toast('Orden guardado', 'success'); })
    .catch(() => {});
  }

  drawHue();
})();
</script>
@endpush
