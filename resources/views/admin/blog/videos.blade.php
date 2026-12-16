@extends('layouts.app')

@section('content')
<div class="modern-main-content">
    <div class="content-header">
        <div class="row align-items-end">
            <div class="col-md-8">
                <h2 class="page-title">Gestión de Videos</h2>
                <p class="page-subtitle">Configura el contenido general y la lista de videos de la sección</p>
            </div>
            <div class="col-md-4 text-right">
                <button type="button" class="btn-primary-modern crear-content" data-toggle="modal" data-target="#modalContent">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                    Nuevo Video
                </button>
            </div>
        </div>
    </div>

    <div class="form-section-card">
        <div class="card-header-section">
            <h3 class="section-title">Contenido Principal</h3>
        </div>
        <form action="{{ route('admin.content.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section_id" value="24">
            <input type="hidden" name="id" value="{{$section1->id}}">
            <div class="row">
                <div class="col-sm-12 col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label">Título</label>
                        <input type="text" name="title1" value="{{$section1->title1}}" class="form-control-modern" placeholder="Título del banner">
                    </div>
                    <div class="form-group-modern">
                        <label class="form-label">Texto de Cabecera</label>
                        <textarea name="content1" id="summernote1" class="summernote">{{$section1->content1}}</textarea>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label">Imagen de Fondo / Portada</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="img1" class="file-input" id="file_main" accept="image/*">
                            <label for="file_main" class="file-label">
                                <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <span class="file-text">Cambiar imagen</span>
                            </label>
                        </div>
                        @if ($section1->img1)
                        <div class="image-preview-card">
                            <img src="{{ asset($section1->img1) }}" class="preview-img">
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary-modern">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                    </svg>
                    Actualizar Sección
                </button>
            </div>
        </form>
    </div>

    <div class="form-section-card p-0 overflow-hidden">
        <div class="modern-table-wrapper p-4">
            <table id="table" class="modern-table">
                <thead>
                    <tr>
                        <th width="80">Orden</th>
                        <th>Video</th>
                        <th>Título</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($section2s as $item)
                    <tr>
                        <td><span class="modern-badge neutral">#{{$item->order}}</span></td>
                        <td>
                            <div class="video-preview-wrapper">
                                @if ($item->img2)
                                <img src="{{ \App\Support\Media::url($item->img2) }}" alt="{{ $item->content1 }}" style="width:100%;height:100%;object-fit:cover;">
                                @elseif ($item->img1)
                                <video src="{{ \App\Support\Media::url($item->img1) }}#t=0.1" muted playsinline preload="metadata"></video>
                                @endif
                                <div class="play-overlay"><i class="fas fa-play"></i></div>
                            </div>
                            @unless ($item->img1)
                            <span class="modern-badge danger">Sin video cargado</span>
                            @endunless
                        </td>
                        <td><h5 class="row-title">{{$item->content1}}</h5></td>
                        <td class="text-right">
                            <button type="button" class="btn-icon-only editar-content" data-content="{{$item}}" data-toggle="modal" data-target="#modalContent">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            </button>
                            <a href="{{ route('admin.content.delete', ['content'=>$item]) }}" class="btn-icon-only text-danger">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade modern-modal" id="modalContent" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="{{ route('admin.content.store') }}" id="formcontent" method="post" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="modalContentLabel">Gestionar Video</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="section_id" value="25">
                <input type="hidden" name="id" id="idContent" value="">
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">Orden</label>
                            <input type="text" id="order" name="order" class="form-control-modern">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group-modern">
                            <label class="form-label">Título</label>
                            <input type="text" id="content1" name="content1" class="form-control-modern">
                        </div>
                    </div>
                </div>

                <div class="form-group-modern">
                    <label class="form-label">Archivo de Video</label>
                    <div class="file-upload-wrapper">
                        <input type="file" name="img1" class="file-input" id="video_file" accept="video/*,.mp4,.m4v,.mov,.qt,.webm,.ogv,.ogg,.avi,.mkv,.flv,.f4v,.wmv,.asf,.mpg,.mpeg,.mpe,.m2v,.ts,.mts,.m2ts,.3gp,.3g2,.divx,.vob,.rm,.rmvb,.mxf,.dv,.swf">
                        <label for="video_file" class="file-label">
                            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            <span class="file-text">Seleccionar Video</span>
                        </label>
                    </div>
                    <small class="file-hint">MP4, MOV, WEBM, OGV, AVI, MKV, FLV, WMV, MPEG, 3GP y más. Tamaño máximo: 50 MB.</small>
                </div>

                <div class="form-group-modern">
                    <label class="form-label">Portada Personalizada (opcional)</label>
                    <div class="file-upload-wrapper">
                        <input type="file" name="img2" class="file-input" id="cover_file" accept="image/*">
                        <label for="cover_file" class="file-label">
                            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            <span class="file-text">Seleccionar Imagen</span>
                        </label>
                    </div>
                    <div id="cover_preview_wrap" style="display:none; margin-top:12px; border-radius:8px; overflow:hidden; border:1px solid var(--border-color);">
                        <img id="cover_preview_img" src="" alt="Portada del video" style="width:100%; height:140px; object-fit:cover;">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary-modern" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn-primary-modern">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />
<style>
:root {
    --primary-color: #BC6935;
    --primary-hover: #a35729;
    --bg-light: #f5f5f5;
    --surface-light: #ffffff;
    --text-primary: #1a1a1a;
    --text-secondary: #6b6b6b;
    --border-color: #e5e7eb;
}

.modern-main-content { margin-left: 280px; padding: 100px 32px 32px; min-height: 100vh; background: var(--bg-light); }
.content-header { margin-bottom: 32px; }
.page-title { font-size: 32px; font-weight: 700; color: var(--text-primary); letter-spacing: -0.5px; }
.page-subtitle { color: var(--text-secondary); font-size: 15px; }

.form-section-card { background: var(--surface-light); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
.card-header-section { margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--border-color); }
.section-title { font-size: 18px; font-weight: 600; color: var(--text-primary); display: flex; align-items: center; }
.section-title::before { content: ''; width: 4px; height: 20px; background: var(--primary-color); border-radius: 2px; margin-right: 12px; }

.form-group-modern { margin-bottom: 24px; }
.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
.form-control-modern { width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; transition: all 0.2s; }
.form-control-modern:focus { border-color: var(--primary-color); outline: none; box-shadow: 0 0 0 3px rgba(188, 105, 53, 0.1); }

.file-upload-wrapper { position: relative; }
.file-input { position: absolute; opacity: 0; width: 0; }
.file-label { display: flex; align-items: center; justify-content: center; gap: 12px; padding: 16px; background: rgba(188, 105, 53, 0.05); border: 2px dashed rgba(188, 105, 53, 0.2); border-radius: 10px; cursor: pointer; color: var(--text-secondary); transition: all 0.3s; }
.file-label:hover { border-color: var(--primary-color); color: var(--primary-color); background: rgba(188, 105, 53, 0.1); }
.upload-icon { width: 20px; height: 20px; stroke-width: 2; }

.file-hint { display: block; margin-top: 8px; font-size: 12px; color: var(--text-secondary); }
.image-preview-card { margin-top: 16px; border-radius: 10px; overflow: hidden; border: 1px solid var(--border-color); }
.preview-img { width: 100%; height: 200px; object-fit: cover; }

.btn-primary-modern { display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; background: var(--primary-color); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; transition: all 0.3s; box-shadow: 0 4px 12px rgba(188, 105, 53, 0.2); cursor: pointer; }
.btn-primary-modern:hover { background: var(--primary-hover); transform: translateY(-2px); }
.btn-secondary-modern { padding: 12px 24px; background: #fff; border: 1px solid var(--border-color); border-radius: 10px; font-weight: 600; cursor: pointer; }
.btn-icon { width: 18px; height: 18px; stroke-width: 2; }

.modern-table { width: 100%; border-collapse: separate; border-spacing: 0; }
.modern-table th { padding: 16px 24px; background: #fafafa; font-size: 12px; font-weight: 600; text-transform: uppercase; color: var(--text-secondary); border-bottom: 1px solid var(--border-color); }
.modern-table td { padding: 16px 24px; vertical-align: middle; border-bottom: 1px solid var(--border-color); }
.row-title { font-size: 15px; font-weight: 600; margin: 0; }

.video-preview-wrapper { width: 120px; height: 70px; border-radius: 8px; overflow: hidden; position: relative; background: #000; }
.video-preview-wrapper video { width: 100%; height: 100%; object-fit: cover; opacity: 0.8; }
.play-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; }

.btn-icon-only { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; color: var(--text-secondary); border: none; background: transparent; transition: all 0.2s; cursor: pointer; }
.btn-icon-only:hover { background: rgba(188, 105, 53, 0.1); color: var(--primary-color); }
.btn-icon-only svg { width: 18px; height: 18px; stroke-width: 2; }

.modern-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.modern-badge.neutral { background: #f3f4f6; color: var(--text-secondary); }
.modern-badge.danger { display: inline-block; margin-top: 6px; background: #fee2e2; color: #b91c1c; }

.modern-modal .modal-content { border: none; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
.modern-modal .modal-header { border-bottom: 1px solid var(--border-color); padding: 24px; }
.modern-modal .modal-footer { border-top: 1px solid var(--border-color); padding: 20px 24px; }

.dt-container { padding: 20px 0; }
.dt-search input { border: 1px solid var(--border-color) !important; border-radius: 8px !important; padding: 8px 12px !important; }

@media (max-width: 768px) { .modern-main-content { margin-left: 0; padding: 90px 16px 16px; } }
</style>
@endpush

@push('scripts')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script>
$(document).ready(function() {
    $('#summernote1').summernote({
        height: 150,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
        ]
    });

    $('#table').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/2.3.5/i18n/es-ES.json' },
        pageLength: 10,
        layout: { topStart: 'search', topEnd: null }
    });

    $('.editar-content').click(function(e){
        const content = $(this).data('content');
        $('#idContent').val(content.id);
        $('#order').val(content.order);
        $('#content1').val(content.content1);
        $('#modalContentLabel').text('Editar Video');
        if (content.img2) {
            $('#cover_preview_img').attr('src', '/'+content.img2);
            $('#cover_preview_wrap').show();
        } else {
            $('#cover_preview_img').attr('src', '');
            $('#cover_preview_wrap').hide();
        }
    });

    $('.crear-content').click(function(){
        $('#formcontent')[0].reset();
        $('#idContent').val('');
        $('#modalContentLabel').text('Nuevo Video');
        $('#cover_preview_img').attr('src', '');
        $('#cover_preview_wrap').hide();
    });

    const MAX_UPLOAD_BYTES = 50 * 1024 * 1024;

    $('.file-input').on('change', function() {
        const input = this;
        const file = input.files && input.files[0];

        if (file && file.size > MAX_UPLOAD_BYTES) {
            alert('El archivo "' + file.name + '" pesa ' + (file.size / 1048576).toFixed(1) + ' MB y supera el máximo permitido de 50 MB.');
            $(input).val('');
            $(input).siblings('.file-label').find('.file-text').text($(input).attr('id') === 'video_file' ? 'Seleccionar Video' : 'Seleccionar Imagen');
            $(input).trigger('upload:rejected');
            return;
        }

        const fileName = $(input).val().split('\\').pop();
        if (fileName) $(input).siblings('.file-label').find('.file-text').text(fileName);
    });

    $('#cover_file').on('upload:rejected', function() {
        $('#cover_preview_img').attr('src', '');
        $('#cover_preview_wrap').hide();
    });

    $('#cover_file').on('change', function() {
        const file = this.files[0];
        if (file && file.size <= MAX_UPLOAD_BYTES) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#cover_preview_img').attr('src', e.target.result);
                $('#cover_preview_wrap').show();
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush