@extends('layouts.app')

@section('content')
<div class="modern-main-content">
  <div class="content-header">
    <div class="header-with-action">
      <div>
        <h1 class="page-title">Explorador de Filtros</h1>
        <p class="page-subtitle">Total de productos: <strong>{{ number_format($totalProducts) }}</strong></p>
      </div>
      <a href="{{ route('admin.products.index') }}" class="btn-secondary-modern">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Volver a Productos
      </a>
    </div>
  </div>

  <div class="filter-card">
    <form action="{{ route('admin.products.index') }}" method="GET" class="filter-bar">
      <div class="filter-search-wrapper">
        <svg class="filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <circle cx="11" cy="11" r="8"></circle>
          <path d="m21 21-4.35-4.35"></path>
        </svg>
        <input type="text" name="search" class="form-input-modern filter-search"
          placeholder="Buscar por código, nombre...">
      </div>
      <button type="submit" class="btn-primary-modern">Buscar</button>
    </form>
  </div>

  <div class="filters-grid">
    @foreach($filters as $key => $filter)
    <div class="filter-item-card">
      <div class="filter-item-header">
        <span class="filter-item-label">{{ $filter['label'] }}</span>
        <span class="filter-total-badge">{{ $filter['total'] }}</span>
      </div>
      <div class="filter-values-list">
        @if(count($filter['values']) > 0)
          @foreach($filter['values'] as $value => $count)
          <div class="filter-value-row">
            <span class="filter-value-name">{{ $value }}</span>
            <span class="filter-count-pill">{{ $count }}</span>
          </div>
          @endforeach
        @else
          <div class="filter-empty">Sin datos disponibles</div>
        @endif
      </div>
      <div class="filter-item-footer">
        <button type="button" class="btn-copy-modern" onclick="copyValues('{{ $key }}')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
          </svg>
          Copiar valores
        </button>
      </div>
    </div>
    @endforeach
  </div>

  <div class="form-section-card" style="margin-top: 8px;">
    <div class="card-header-section">
      <h3 class="section-title">Exportar Datos</h3>
      <button type="button" class="btn-success-modern" onclick="downloadJSON()">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
          <polyline points="7 10 12 15 17 10"></polyline>
          <line x1="12" y1="15" x2="12" y2="3"></line>
        </svg>
        Descargar JSON
      </button>
    </div>
    <pre id="json-data" class="data-pre">{{ json_encode($filters, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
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
    padding: 12px 24px;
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
    box-shadow: 0 4px 12px rgba(188, 105, 53, 0.3);
    transform: translateY(-1px);
    color: white;
}

.btn-secondary-modern {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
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
    border-color: var(--text-muted);
}

.btn-success-modern {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(22, 163, 74, 0.2);
}

.btn-success-modern:hover {
    background: #15803d;
    transform: translateY(-1px);
    color: white;
}

.btn-icon {
    width: 18px;
    height: 18px;
    stroke-width: 2;
}

.filter-card {
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px 24px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-sm);
}

.filter-bar {
    display: flex;
    gap: 12px;
    align-items: center;
}

.filter-search-wrapper {
    position: relative;
    flex: 1;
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
    padding: 12px 16px;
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

.filters-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 24px;
}

.filter-item-card {
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
    transition: box-shadow 0.3s ease, transform 0.2s ease;
}

.filter-item-card:hover {
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    transform: translateY(-2px);
}

.filter-item-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    background: linear-gradient(135deg, rgba(188, 105, 53, 0.06) 0%, transparent 100%);
    border-bottom: 1px solid var(--border-color);
}

.filter-item-label {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
}

.filter-total-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 24px;
    padding: 0 8px;
    background: var(--primary-color);
    color: white;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.filter-values-list {
    flex: 1;
    max-height: 320px;
    overflow-y: auto;
    padding: 8px 0;
}

.filter-values-list::-webkit-scrollbar { width: 6px; }
.filter-values-list::-webkit-scrollbar-track { background: transparent; }
.filter-values-list::-webkit-scrollbar-thumb {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 3px;
}
.filter-values-list::-webkit-scrollbar-thumb:hover { background: rgba(0, 0, 0, 0.2); }

.filter-value-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 20px;
    transition: background 0.2s ease;
    border-bottom: 1px solid rgba(0, 0, 0, 0.03);
}

.filter-value-row:last-child { border-bottom: none; }

.filter-value-row:hover { background: rgba(0, 0, 0, 0.02); }

.filter-value-name {
    font-size: 13px;
    color: var(--text-primary);
    font-weight: 500;
    flex: 1;
    margin-right: 8px;
    word-break: break-all;
}

.filter-count-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 22px;
    padding: 0 8px;
    background: rgba(188, 105, 53, 0.1);
    color: var(--primary-color);
    border-radius: 11px;
    font-size: 12px;
    font-weight: 600;
    flex-shrink: 0;
}

.filter-empty {
    padding: 24px 20px;
    text-align: center;
    font-size: 13px;
    color: var(--text-muted);
}

.filter-item-footer {
    padding: 12px 16px;
    border-top: 1px solid var(--border-color);
    background: var(--bg-light);
}

.btn-copy-modern {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    justify-content: center;
    padding: 8px 16px;
    background: var(--surface-light);
    color: var(--text-secondary);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-copy-modern svg {
    width: 15px;
    height: 15px;
    stroke-width: 2;
}

.btn-copy-modern:hover {
    background: rgba(188, 105, 53, 0.08);
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.form-section-card {
    background: var(--surface-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-sm);
}

.card-header-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border-color);
}

.section-title {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
    display: flex;
    align-items: center;
}

.section-title::before {
    content: '';
    width: 4px;
    height: 20px;
    background: var(--primary-color);
    border-radius: 2px;
    margin-right: 12px;
}

.data-pre {
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 20px;
    font-size: 12px;
    line-height: 1.6;
    max-height: 320px;
    overflow-y: auto;
    color: var(--text-primary);
    margin: 0;
}

@media (max-width: 1024px) {
    .filters-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .modern-main-content { margin-left: 0; padding: 90px 16px 16px; }
    .page-title { font-size: 24px; }
    .header-with-action { flex-direction: column; align-items: stretch; }
    .filters-grid { grid-template-columns: 1fr; }
    .filter-bar { flex-direction: column; }
}
</style>
@endpush

@push('scripts')
<script>
const filtersData = @json($filters);

function copyValues(key) {
    const filter = filtersData[key];
    const values = Object.keys(filter.values);
    const text = values.join('\n');
    navigator.clipboard.writeText(text).then(() => {
        alert('Valores copiados:\n\n' + values.slice(0, 5).join('\n') + (values.length > 5 ? '\n...' : ''));
    });
}

function downloadJSON() {
    const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(filtersData, null, 2));
    const a = document.createElement('a');
    a.setAttribute("href", dataStr);
    a.setAttribute("download", "product-filters.json");
    document.body.appendChild(a);
    a.click();
    a.remove();
}
</script>
@endpush
