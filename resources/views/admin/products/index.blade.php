@extends('layouts.app')

@section('content')
<div class="modern-main-content">
  <div class="content-header">
     <div class="header-with-action">
      <div>
        <h1 class="page-title">Productos</h1>
        <p class="page-subtitle">Catálogo sincronizado desde Pimcore</p>
      </div>
      <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <a href="{{ route('admin.colors.index') }}" class="btn-secondary-modern" style="display:inline-flex;align-items:center;gap:6px;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4" fill="currentColor" stroke="none"/><line x1="12" y1="2" x2="12" y2="6"/><line x1="12" y1="18" x2="12" y2="22"/><line x1="2" y1="12" x2="6" y2="12"/><line x1="18" y1="12" x2="22" y2="12"/>
          </svg>
          Colores
        </a>
        <a href="{{ route('admin.products.sync') }}" class="btn-success-modern">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <polyline points="23 4 23 10 17 10"></polyline>
            <polyline points="1 20 1 14 7 14"></polyline>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
          Sincronizar con Pimcore
        </a>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="alert-modern alert-success-modern">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="18" height="18" style="flex-shrink:0">
        <polyline points="20 6 9 17 4 12"></polyline>
      </svg>
      {{ session('success') }}
    </div>
  @endif



  <div class="filter-card">
    @if($modoOrden)
      <form method="GET" action="{{ route('admin.products.index') }}">
        <input type="hidden" name="modo_orden" value="1">
        <div class="filter-search-wrapper">
          <svg class="filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
          </svg>
          <input type="text" name="search" class="form-input-modern filter-search"
            placeholder="Buscar por código o nombre..." value="{{ request('search') }}" autocomplete="off">
        </div>
      </form>
    @else
      <form method="GET" action="{{ route('admin.products.index') }}">
        <div class="filter-row-top">
          <div class="filter-search-wrapper">
            <svg class="filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="11" cy="11" r="8"></circle>
              <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" id="search-input" name="search" class="form-input-modern filter-search"
              placeholder="Buscar por código o nombre..." value="{{ request('search') }}" autocomplete="off">
          </div>
        </div>
        <div class="filter-row-bottom">
          <select name="category" class="form-input-modern filter-select">
            <option value="">Aplicación (todas)</option>
            @foreach($categories as $cat)
              <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
          <select name="family" class="form-input-modern filter-select">
            <option value="">Familia (todas)</option>
            @foreach($families as $fam)
              <option value="{{ $fam->id }}" {{ request('family') == $fam->id ? 'selected' : '' }}>{{ $fam->name }}</option>
            @endforeach
          </select>
          <select name="color" class="form-input-modern filter-select">
            <option value="">Color (todos)</option>
            @foreach($colors as $clr)
              <option value="{{ $clr }}" {{ request('color') == $clr ? 'selected' : '' }}>{{ $clr }}</option>
            @endforeach
          </select>
          <select name="use" class="form-input-modern filter-select">
            <option value="">Uso (todos)</option>
            @foreach($uses as $u)
              <option value="{{ $u }}" {{ request('use') == $u ? 'selected' : '' }}>{{ $u }}</option>
            @endforeach
          </select>
          <select name="tipo" class="form-input-modern filter-select">
            <option value="">Tipo (todos)</option>
            <option value="padre" {{ request('tipo') === 'padre' ? 'selected' : '' }}>Solo padres</option>
            <option value="variante" {{ request('tipo') === 'variante' ? 'selected' : '' }}>Solo variantes</option>
            <option value="abuelo" {{ request('tipo') === 'abuelo' ? 'selected' : '' }}>Solo abuelos</option>
          </select>
          <button type="submit" class="btn-primary-modern">Filtrar</button>
          <a href="{{ route('admin.products.index') }}" class="btn-secondary-modern">Limpiar</a>
        </div>
      </form>
    @endif
  </div>

  <div class="table-card">
      <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
    <label class="modo-orden-label" style="display:flex; align-items:center; gap:10px; cursor:pointer; font-size:14px; font-weight:500; color:var(--text-primary); user-select:none;">
      <span>Ordenamiento de Productos</span>
      <a href="{{ route('admin.products.index', $modoOrden ? [] : ['modo_orden' => 1]) }}"
         class="modo-orden-toggle {{ $modoOrden ? 'active' : '' }}"
         style="display:inline-flex; align-items:center; width:44px; height:24px; border-radius:12px; background:{{ $modoOrden ? '#BC6935' : '#d1d5db' }}; transition:background 0.2s; padding:2px; text-decoration:none; flex-shrink:0;">
        <span style="display:block; width:20px; height:20px; border-radius:50%; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,0.2); transition:transform 0.2s; transform:{{ $modoOrden ? 'translateX(20px)' : 'translateX(0)' }};"></span>
      </a>
    </label>
  
  </div>
    <div id="products-results">
      @include('admin.products._results')
    </div>
  </div>
</div>
@endsection

@push('css')
<style>
:root {
    --primary-color: #BC6935;
    --primary-hover: #a35729;
    --bg-light: #f5f5f5;
    --surface-light: #ffffff;
    --text-primary: #1a1a1a;
    --text-secondary: #6b6b6b;
    --text-muted: #9ca3af;
    --border-color: #e5e7eb;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
}

body { background: var(--bg-light); }

.modern-main-content {
    margin-left: 280px;
    padding: 100px 32px 32px;
    min-height: 100vh;
    background: var(--bg-light);
}

.content-header { margin-bottom: 32px; }

.header-with-action {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
}

.page-title {
    font-size: 32px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 8px;
    letter-spacing: -0.5px;
}

.page-subtitle {
    font-size: 15px;
    color: var(--text-secondary);
    margin: 0;
}

.btn-primary-modern {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 11px 20px;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(188, 105, 53, 0.2);
    text-decoration: none;
    white-space: nowrap;
}

.btn-primary-modern:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
    color: white;
}

.btn-secondary-modern {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    background: var(--surface-light);
    color: var(--text-secondary);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    white-space: nowrap;
}

.btn-secondary-modern:hover {
    background: var(--bg-light);
    color: var(--text-primary);
}

.btn-success-modern {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(22, 163, 74, 0.2);
    text-decoration: none;
    white-space: nowrap;
}

.btn-success-modern:hover {
    background: #15803d;
    transform: translateY(-1px);
    color: white;
}

.btn-icon { width: 18px; height: 18px; stroke-width: 2; }

.alert-modern {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 24px;
}

.alert-success-modern {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.filter-card {
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px 24px;
    margin-bottom: 20px;
    box-shadow: var(--shadow-sm);
}

.filter-row-top {
    margin-bottom: 12px;
}

.filter-row-bottom {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-search-wrapper {
    position: relative;
    width: 100%;
}

.filter-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: var(--text-muted);
    stroke-width: 2;
    pointer-events: none;
}

.filter-search { padding-left: 44px !important; }

.form-input-modern {
    width: 100%;
    padding: 11px 16px;
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    color: var(--text-primary);
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.form-input-modern:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1);
}

.filter-select {
    width: auto;
    min-width: 160px;
    flex: 1;
}

.table-card {
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-sm);
}

.table-wrapper { overflow-x: auto; }

.modern-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.modern-table thead th {
    background: var(--bg-light);
    color: var(--text-secondary);
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 16px;
    border-bottom: 2px solid var(--border-color);
    text-align: left;
    white-space: nowrap;
}

.modern-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--border-color);
    color: var(--text-primary);
    font-size: 14px;
    vertical-align: middle;
}

.modern-table tbody tr:hover { background: rgba(0, 0, 0, 0.02); }

.table-text-bold { font-weight: 600; color: var(--text-primary); }

.product-cell { display: flex; align-items: center; gap: 12px; }

.product-thumb {
    width: 44px;
    height: 44px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    flex-shrink: 0;
}

.product-thumb-empty {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg-light);
    border: 1px dashed var(--border-color);
    border-radius: 8px;
    flex-shrink: 0;
}

.product-thumb-empty svg {
    width: 18px;
    height: 18px;
    stroke: var(--text-muted);
    stroke-width: 1.5;
}

.product-info { display: flex; flex-direction: column; gap: 4px; }

.badge-custom {
    display: inline-block;
    padding: 2px 8px;
    background: rgba(59, 130, 246, 0.1);
    color: #2563eb;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 500;
    width: fit-content;
}

.text-secondary-small { font-size: 13px; color: var(--text-secondary); }

.color-cell {
    display: flex;
    align-items: center;
    gap: 8px;
}

.color-img-dot {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    flex-shrink: 0;
}

.color-img-dot svg {
    width: 13px;
    height: 13px;
    stroke-width: 2.5;
}

.dot-ok {
    background: rgba(34, 197, 94, 0.15);
    color: #16a34a;
}

.dot-warn {
    background: rgba(245, 158, 11, 0.15);
    color: #d97706;
}

.use-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
    background: rgba(156, 163, 175, 0.15);
    color: var(--text-secondary);
}

.use-badge.use-exterior {
    background: rgba(59, 130, 246, 0.1);
    color: #2563eb;
}

.use-badge.use-interior {
    background: rgba(188, 105, 53, 0.1);
    color: var(--primary-color);
}

.status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
}

.status-active { background: rgba(34, 197, 94, 0.1); color: #16a34a; }
.status-inactive { background: rgba(156, 163, 175, 0.2); color: #6b7280; }
.status-sold { background: rgba(239, 68, 68, 0.1); color: #dc2626; }

.action-buttons { display: flex; gap: 8px; }

.btn-action-edit, .btn-action-delete {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background: var(--surface-light);
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-action-edit svg, .btn-action-delete svg { width: 16px; height: 16px; stroke-width: 2; }
.btn-action-edit { color: var(--primary-color); }
.btn-action-edit:hover { background: rgba(188, 105, 53, 0.1); border-color: var(--primary-color); }
.btn-action-delete { color: #ef4444; }
.btn-action-delete:hover { background: rgba(239, 68, 68, 0.1); border-color: #ef4444; }

.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--border-color);
}

.pagination { display: flex; gap: 6px; align-items: center; list-style: none; padding: 0; margin: 0; }
.pagination li { display: flex; }

.pagination a, .pagination span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 8px;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-primary);
    background: var(--surface-light);
    text-decoration: none;
    transition: all 0.3s ease;
}

.pagination a:hover { background: var(--bg-light); border-color: var(--primary-color); color: var(--primary-color); }
.pagination .active span { background: var(--primary-color); border-color: var(--primary-color); color: white; }
.pagination .disabled span { opacity: 0.5; cursor: not-allowed; }

@media (max-width: 768px) {
    .modern-main-content { margin-left: 0; padding: 90px 16px 16px; }
    .page-title { font-size: 24px; }
    .header-with-action { flex-direction: column; align-items: stretch; }
    .btn-success-modern { justify-content: center; }
    .filter-row-bottom { flex-direction: column; }
    .filter-select { width: 100%; }
    .table-card { padding: 16px; }
}

.sort-order-input:focus {
    outline: none;
    border-color: #BC6935 !important;
    box-shadow: 0 0 0 2px rgba(188,105,53,0.15);
}

.sort-order-input.saved {
    border-color: #22c55e !important;
    transition: border-color 0.3s;
}

.sort-order-input.error {
    border-color: #ef4444 !important;
}
</style>
@endpush

@push('scripts')
<script>
var searchInput = document.querySelector('.filter-search');
if (searchInput) {
    var searchTimer;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        var input = this;
        searchTimer = setTimeout(function() {
            var form = input.closest('form');
            var params = new URLSearchParams(new FormData(form));
            fetch(form.action + '?' + params.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.text(); })
            .then(function(html) {
                document.getElementById('products-results').innerHTML = html;
                bindSortOrderInputs();
            });
        }, 250);
    });
}

function bindSortOrderInputs() {
    document.querySelectorAll('.sort-order-input').forEach(function(input) {
        if (input._bound) return;
        input._bound = true;
        input.addEventListener('blur', function() {
            var val = this.value.toUpperCase().replace(/[^A-Z]/g, '');
            this.value = val;
            var el = this;
            fetch(this.dataset.url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ sort_order: val || null })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.ok) {
                    el.classList.add('saved');
                    el.classList.remove('error');
                    setTimeout(function() {
                        var params = new URLSearchParams(window.location.search);
                        fetch(window.location.pathname + '?' + params.toString(), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        })
                        .then(function(r) { return r.text(); })
                        .then(function(html) {
                            document.getElementById('products-results').innerHTML = html;
                            bindSortOrderInputs();
                        });
                    }, 600);
                } else {
                    el.classList.add('error');
                }
            })
            .catch(function() { el.classList.add('error'); });
        });
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') this.blur();
            if (!/^[a-zA-Z]$/.test(e.key) && !['Backspace','Delete','Tab','ArrowLeft','ArrowRight','Home','End'].includes(e.key)) {
                e.preventDefault();
            }
        });
    });
}

bindSortOrderInputs();
</script>
@endpush
