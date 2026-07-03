@extends('layouts.app')
@section('content')
<div class="modern-main-content">
    <div class="content-header">
        <h1 class="page-title">Asignación de Proyectos</h1>
        <p class="page-subtitle">Gestiona la asignación de proyectos a clientes</p>
    </div>

    <div class="form-section-card">
        <div class="card-header-section">
            <h3 class="section-title">Banner "Mis Proyectos"</h3>
        </div>
        <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section_id" value="44">
            <input type="hidden" name="id" value="{{ $banner->id }}">

            <div class="row">
                <div class="col-sm-12 col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label">Título</label>
                        <input type="text" name="title1" class="form-input-modern" value="{{ $banner->title1 }}" placeholder="Título del banner">
                    </div>
                    <div class="form-group-modern">
                        <label class="form-label">Contenido</label>
                        <textarea name="content1" id="summernote1" cols="30" rows="5">{{ $banner->content1 }}</textarea>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label">Texto del botón</label>
                        <input type="text" name="content2" class="form-input-modern" value="{{ $banner->content2 }}" placeholder="Ej: Subir proyecto">
                    </div>
                    <div class="form-group-modern">
                        <label class="form-label">Link del botón</label>
                        <input type="text" name="content3" class="form-input-modern" value="{{ $banner->content3 }}" placeholder="Ej: https://...">
                    </div>
                    <div class="form-group-modern">
                        <label class="form-label">Imagen</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="img1" class="file-input" id="fileBanner" accept="image/*">
                            <label for="fileBanner" class="file-label">
                                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <span class="file-text">Seleccionar imagen</span>
                            </label>
                        </div>
                    </div>
                    @if ($banner->img1)
                    <div class="image-preview-card">
                        <img src="{{ asset($banner->img1) }}" class="preview-img-banner" alt="Banner Mis Proyectos">
                    </div>
                    @endif
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save-modern">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Guardar banner
                </button>
            </div>
        </form>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3 class="table-title">Proyectos ({{ $proyectos->count() }})</h3>
        </div>

        <div class="table-wrapper">
            <table id="tableProyectos" class="modern-table">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Imagen</th>
                        <th>Proyecto</th>
                        <th>Clientes Asignados</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proyectos as $proyecto)
                    <tr>
                        <td>{{ $proyecto->order ?? '-' }}</td>
                        <td>
                            @if($proyecto->img1)
                            <div style="width:80px;max-width:120px">
                                <img src="{{ asset($proyecto->img1) }}" class="preview-img" alt="{{ $proyecto->content1 }}">
                            </div>
                            @else
                            <div style="width:80px;height:60px;background:#f3f3f3;border-radius:8px;"></div>
                            @endif
                        </td>
                        <td><strong>{{ str($proyecto->content1)->stripTags() }}</strong></td>
                        <td>
                            @if($proyecto->clientes->count() > 0)
                                <span class="letra-badge">{{ $proyecto->clientes->count() }}</span>
                                <small class="d-block mt-1 text-muted">
                                    {{ $proyecto->clientes->pluck('nombre')->take(3)->join(', ') }}
                                    @if($proyecto->clientes->count() > 3)
                                        ...
                                    @endif
                                </small>
                            @else
                                <span class="text-muted">Sin clientes asignados</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.asignacion-proyectos.edit', $proyecto->id) }}" class="btn-primary-modern btn-action-edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                Asignar
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <p class="text-muted">No hay proyectos disponibles</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />
<style>
:root { --primary-color: #BC6935; --text-secondary: #6b6b6b; --border-color: #e5e7eb; --surface-light: #ffffff; }
.modern-main-content { margin-left: 280px; padding: 100px 32px 32px; min-height:100vh; background:#f5f5f5; }
.content-header { margin-bottom: 32px; }
.page-title { font-size: 32px; font-weight:700; color:#1a1a1a; margin-bottom:8px; }
.page-subtitle { color:var(--text-secondary); }
.table-card { background:var(--surface-light);border:1px solid var(--border-color);border-radius:12px;padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.05); }
.table-title { font-size:18px;font-weight:600;margin:0;color:#1a1a1a }
.table-wrapper { overflow-x:auto }
.modern-table { width:100%; border-collapse:separate; }
.modern-table thead th { background: #f5f5f5; color:var(--text-secondary); font-weight:600; font-size:12px; text-transform:uppercase; padding:14px 16px; border-bottom:2px solid var(--border-color); text-align:left }
.modern-table tbody td { padding:16px; border-bottom:1px solid var(--border-color); color:#1a1a1a; font-size:14px; vertical-align:middle }
.preview-img { width:100%; height:80px; object-fit:cover; border-radius:8px }
.btn-primary-modern { display:inline-flex; align-items:center; gap:10px; padding:8px 12px; background:var(--primary-color); color:#fff; border-radius:8px; text-decoration:none }
.letra-badge { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; background:rgba(188,105,53,0.1); color:var(--primary-color); border-radius:6px; font-weight:700 }
.form-section-card { background:var(--surface-light); border:1px solid var(--border-color); border-radius:12px; padding:24px; margin-bottom:24px; box-shadow:0 1px 3px rgba(0,0,0,0.05); }
.form-section-card:hover { border-color:rgba(188,105,53,0.4); box-shadow:0 4px 12px rgba(0,0,0,0.08); }
.card-header-section { margin-bottom:24px; padding-bottom:16px; border-bottom:1px solid var(--border-color); }
.section-title { font-size:18px; font-weight:600; color:#1a1a1a; margin:0; display:flex; align-items:center; }
.section-title::before { content:''; width:4px; height:20px; background:var(--primary-color); border-radius:2px; margin-right:12px; }
.form-group-modern { margin-bottom:24px; }
.form-label { display:block; font-size:12px; font-weight:500; color:var(--text-secondary); margin-bottom:8px; text-transform:uppercase; letter-spacing:0.5px; }
.form-input-modern { width:100%; padding:10px 14px; background:var(--surface-light); border:1px solid var(--border-color); border-radius:8px; font-size:14px; color:#1a1a1a; transition:all 0.3s ease; }
.form-input-modern:focus { outline:none; border-color:var(--primary-color); box-shadow:0 0 0 3px rgba(188,105,53,0.1); }
.form-actions { display:flex; justify-content:flex-end; gap:12px; margin-top:24px; }
.btn-save-modern { display:inline-flex; align-items:center; gap:10px; padding:12px 24px; background:var(--primary-color); color:#fff; border:none; border-radius:10px; font-size:14px; font-weight:600; cursor:pointer; transition:all 0.3s ease; box-shadow:0 2px 8px rgba(188,105,53,0.2); }
.btn-save-modern:hover { background:#a35729; box-shadow:0 4px 12px rgba(188,105,53,0.3); transform:translateY(-1px); }
.btn-icon { width:18px; height:18px; stroke-width:2; }
.file-upload-wrapper { position:relative; margin-bottom:16px; }
.file-input { position:absolute; opacity:0; width:0; height:0; }
.file-label { display:flex; align-items:center; justify-content:center; gap:12px; padding:16px 24px; background:rgba(188,105,53,0.1); border:2px dashed rgba(188,105,53,0.3); border-radius:10px; cursor:pointer; transition:all 0.3s ease; color:var(--text-secondary); }
.file-label:hover { background:rgba(188,105,53,0.15); border-color:var(--primary-color); color:var(--primary-color); }
.upload-icon { width:24px; height:24px; stroke-width:2; }
.file-text { font-size:14px; font-weight:500; }
.image-preview-card { background:#f5f5f5; border:1px solid var(--border-color); border-radius:10px; padding:8px; overflow:hidden; }
.preview-img-banner { width:100%; height:200px; object-fit:cover; border-radius:8px; }
.note-editor { border:1px solid var(--border-color) !important; border-radius:10px !important; overflow:hidden; }
.note-toolbar { background:#f5f5f5 !important; border-bottom:1px solid var(--border-color) !important; }
.note-editable { background:var(--surface-light) !important; color:#1a1a1a !important; min-height:150px; }
@media (max-width:768px){ .modern-main-content { margin-left:0; padding:90px 16px 16px } .btn-save-modern { width:100%; justify-content:center; } }
</style>
@endpush

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    $('#tableProyectos').DataTable({ language: { url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json' }, pageLength:25 });
    $('#summernote1').summernote({ height: 200 });

    document.querySelectorAll('.file-input').forEach(function(input) {
        input.addEventListener('change', function() {
            const fileName = this.value.split('\\').pop();
            if (fileName) {
                this.closest('.file-upload-wrapper').querySelector('.file-text').textContent = fileName;
            }
        });
    });
});
</script>
@endpush