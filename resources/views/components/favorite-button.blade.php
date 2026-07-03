@props(['type', 'id', 'size' => '20px'])

@auth('cliente')
<button class="btn btn-link p-0 favorite-btn" 
    data-type="{{ $type }}" 
    data-id="{{ $id }}"
    style="border: none; background: none;">
    <i class="fa-regular fa-heart" style="font-size: {{ $size }}; color: #BC6935;"></i>
</button>
@endauth

@guest('cliente')
<a href="{{ route('login.cliente') }}" class="btn btn-link p-0" style="border: none; background: none;">
    <i class="fa-regular fa-heart" style="font-size: {{ $size }}; color: #BC6935;"></i>
</a>
@endguest

@push('scripts')
@once
<!-- Modal de carpetas -->
<div class="modal fade" id="foldersModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Guardar en carpeta</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-outline-primary btn-block" id="createNewFolder">
                        <i class="fa-solid fa-plus"></i> Crear nueva carpeta
                    </button>
                </div>
                
                <div id="newFolderForm" style="display: none;" class="mb-3">
                    <input type="text" class="form-control mb-2" id="newFolderName" placeholder="Nombre de la carpeta">
                    <textarea class="form-control mb-2" id="newFolderDescription" rows="2" placeholder="Descripción (opcional)"></textarea>
                    <button type="button" class="btn btn-primary btn-sm" id="saveNewFolder">Guardar</button>
                    <button type="button" class="btn btn-secondary btn-sm" id="cancelNewFolder">Cancelar</button>
                </div>

                <hr>
                
                <div id="foldersList"></div>
            </div>
        </div>
    </div>
</div>

<script>
let currentItemType = null;
let currentItemId = null;

$(document).ready(function() {
    // Click en botón de favorito
    $(document).on('click', '.favorite-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        currentItemType = $(this).data('type');
        currentItemId = $(this).data('id');
        
        loadUserFolders();
        $('#foldersModal').modal('show');
    });

    // Mostrar formulario de nueva carpeta
    $('#createNewFolder').click(function() {
        $('#newFolderForm').slideDown();
        $('#newFolderName').focus();
    });

    // Cancelar nueva carpeta
    $('#cancelNewFolder').click(function() {
        $('#newFolderForm').slideUp();
        $('#newFolderName').val('');
        $('#newFolderDescription').val('');
    });

    // Guardar nueva carpeta
    $('#saveNewFolder').click(function() {
        const name = $('#newFolderName').val().trim();
        
        if (!name) {
            alert('Ingresa un nombre para la carpeta');
            return;
        }

        $.ajax({
            url: '/folders',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name,
                description: $('#newFolderDescription').val()
            },
            success: function(response) {
                $('#newFolderForm').slideUp();
                $('#newFolderName').val('');
                $('#newFolderDescription').val('');
                
                // Agregar item a la carpeta recién creada
                addItemToFolder(response.folder.id);
            },
            error: function() {
                alert('Error al crear la carpeta');
            }
        });
    });

    // Click en una carpeta existente
    $(document).on('click', '.folder-item', function() {
        const folderId = $(this).data('folder-id');
        addItemToFolder(folderId);
    });
});

function loadUserFolders() {
    $.ajax({
        url: '/api/user-folders',
        method: 'GET',
        success: function(folders) {
            renderFoldersList(folders);
        }
    });
}

function renderFoldersList(folders) {
    const container = $('#foldersList');
    container.empty();
    
    if (folders.length === 0) {
        container.append('<p class="text-muted text-center">No tienes carpetas aún</p>');
        return;
    }

    folders.forEach(folder => {
        const itemCount = (folder.products_count || 0) + (folder.contents_count || 0) + (folder.inspirations_count || 0);
        
        container.append(`
            <div class="folder-item d-flex justify-content-between align-items-center p-3 mb-2" 
                 data-folder-id="${folder.id}"
                 style="border: 1px solid #ddd; border-radius: 4px; cursor: pointer;">
                <div>
                    <i class="fa-solid fa-folder" style="color: #BC6935; margin-right: 10px;"></i>
                    <strong>${folder.name}</strong>
                    <small class="text-muted d-block">${itemCount} items</small>
                </div>
                <i class="fa-solid fa-chevron-right"></i>
            </div>
        `);
    });
}

function addItemToFolder(folderId) {
    $.ajax({
        url: `/folders/${folderId}/items`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            item_type: currentItemType,
            item_id: currentItemId
        },
        success: function(response) {
            $('#foldersModal').modal('hide');
            
            // Cambiar icono a corazón lleno
            $(`.favorite-btn[data-type="${currentItemType}"][data-id="${currentItemId}"] i`)
                .removeClass('fa-regular')
                .addClass('fa-solid');
            
            // Mostrar mensaje de éxito
            showSuccessMessage('Guardado en favoritos');
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                alert(xhr.responseJSON.message);
            } else {
                alert('Error al guardar el item');
            }
        }
    });
}

function showSuccessMessage(message) {
    const toast = $(`
        <div class="alert alert-success" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
            ${message}
        </div>
    `);
    
    $('body').append(toast);
    
    setTimeout(() => {
        toast.fadeOut(() => toast.remove());
    }, 3000);
}
</script>
@endonce
@endpush