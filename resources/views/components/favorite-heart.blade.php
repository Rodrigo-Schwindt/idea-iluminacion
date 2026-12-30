@props(['type', 'id', 'class' => ''])

@auth('cliente')
<button class="favorite-heart-btn {{ $class }}" 
    data-type="{{ $type }}" 
    data-id="{{ $id }}"
    data-favorited="false"
    onclick="handleFavoriteClick(event, '{{ $type }}', {{ $id }}, this)"
    style="border: none; background: none; padding: 0; cursor: pointer;">
    <svg class="heart-outline" xmlns="http://www.w3.org/2000/svg" width="25" height="22" viewBox="0 0 25 22" fill="none">
        <path d="M22.2027 2.3133C21.6281 1.73843 20.9459 1.28241 20.195 0.971273C19.4441 0.660141 18.6393 0.5 17.8265 0.5C17.0137 0.5 16.2088 0.660141 15.4579 0.971273C14.707 1.28241 14.0248 1.73843 13.4502 2.3133L12.2577 3.5058L11.0652 2.3133C9.90455 1.15265 8.33036 0.500602 6.68895 0.500602C5.04754 0.500602 3.47336 1.15265 2.3127 2.3133C1.15205 3.47396 0.5 5.04814 0.5 6.68955C0.5 8.33097 1.15205 9.90515 2.3127 11.0658L12.2577 21.0108L22.2027 11.0658C22.7776 10.4912 23.2336 9.80897 23.5447 9.05808C23.8559 8.30719 24.016 7.50235 24.016 6.68955C24.016 5.87676 23.8559 5.07192 23.5447 4.32103C23.2336 3.57014 22.7776 2.8879 22.2027 2.3133Z" stroke="#BC6935" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <svg class="heart-filled" xmlns="http://www.w3.org/2000/svg" width="25" height="22" viewBox="0 0 25 22" fill="none" style="display: none;">
        <path d="M22.2027 2.3133C21.6281 1.73843 20.9459 1.28241 20.195 0.971273C19.4441 0.660141 18.6393 0.5 17.8265 0.5C17.0137 0.5 16.2088 0.660141 15.4579 0.971273C14.707 1.28241 14.0248 1.73843 13.4502 2.3133L12.2577 3.5058L11.0652 2.3133C9.90455 1.15265 8.33036 0.500602 6.68895 0.500602C5.04754 0.500602 3.47336 1.15265 2.3127 2.3133C1.15205 3.47396 0.5 5.04814 0.5 6.68955C0.5 8.33097 1.15205 9.90515 2.3127 11.0658L12.2577 21.0108L22.2027 11.0658C22.7776 10.4912 23.2336 9.80897 23.5447 9.05808C23.8559 8.30719 24.016 7.50235 24.016 6.68955C24.016 5.87676 23.8559 5.07192 23.5447 4.32103C23.2336 3.57014 22.7776 2.8879 22.2027 2.3133Z" fill="#BC6935" stroke="#BC6935" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>
@endauth

@guest('cliente')
<button onclick="openLoginModal(event)" style="border: none; background: none; padding: 0; cursor: pointer;" class="{{ $class }}">
    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="22" viewBox="0 0 25 22" fill="none">
        <path d="M22.2027 2.3133C21.6281 1.73843 20.9459 1.28241 20.195 0.971273C19.4441 0.660141 18.6393 0.5 17.8265 0.5C17.0137 0.5 16.2088 0.660141 15.4579 0.971273C14.707 1.28241 14.0248 1.73843 13.4502 2.3133L12.2577 3.5058L11.0652 2.3133C9.90455 1.15265 8.33036 0.500602 6.68895 0.500602C5.04754 0.500602 3.47336 1.15265 2.3127 2.3133C1.15205 3.47396 0.5 5.04814 0.5 6.68955C0.5 8.33097 1.15205 9.90515 2.3127 11.0658L12.2577 21.0108L22.2027 11.0658C22.7776 10.4912 23.2336 9.80897 23.5447 9.05808C23.8559 8.30719 24.016 7.50235 24.016 6.68955C24.016 5.87676 23.8559 5.07192 23.5447 4.32103C23.2336 3.57014 22.7776 2.8879 22.2027 2.3133Z" stroke="#BC6935" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>
@once
<div id="loginModalOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:40; justify-content:center; align-items:center;">
    <form action="{{ route('login.cliente') }}" method="POST" class="py-[37px] px-[53px] bg-white text-center z-50; position-relative w-[392px]" style="border-radius:16px; z-index:50; box-shadow:0 8px 32px rgba(0,0,0,0.2);">
        @csrf
        <div class="mb-4 w-full flex justify-center">
            <img src="{{ $siteLogo ? asset($siteLogo) : asset('img/3a7a700cd6b2f213a810aa0b5405f76119e8049f.png') }}" alt="logo" class="brightness-0 h-auto max-h-[60px] w-[71px] object-contain">
        </div>
        <span onclick="closeLoginModal()" class="btn position-absolute" style="top: 10px; right:10px; cursor:pointer;">
            <img alt="Favoritos" src="{{ asset('img/1686ca1b9013aa2f9daa9a36c5c331d2b089b244.png') }}" class="img-fluid mx-auto d-block" style="width: 22px; height:23px">
        </span>
        <h3 class="mb-3 text-black text-center text-[22px] font-semibold leading-normal">Iniciar sesión</h3>
        <div class="position-relative mb-3" style="border-bottom: 1px solid #222 !important; width: 100%; margin: auto;">
            <i class="position-absolute" style="left: 0px; top: 50%; transform: translateY(-50%); color:#333;"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 13 13" fill="none">
<path d="M11.9173 3.24984C11.9173 2.654 11.4298 2.1665 10.834 2.1665H2.16732C1.57148 2.1665 1.08398 2.654 1.08398 3.24984M11.9173 3.24984V9.74984C11.9173 10.3457 11.4298 10.8332 10.834 10.8332H2.16732C1.57148 10.8332 1.08398 10.3457 1.08398 9.74984V3.24984M11.9173 3.24984L6.50065 7.0415L1.08398 3.24984" stroke="#757575" stroke-linecap="round" stroke-linejoin="round"/>
</svg></i>
            <input type="email" name="email" class="border-0 p-2 ps-1 autofill:shadow-[inset_0_0_0px_1000px_white] placeholder:text-[#757575]" placeholder="E-mail" style="width:80%">
        </div>
        <div class="position-relative mb-3" style="border-bottom: 1px solid #222 !important; width: 100%; margin: auto;">
            <i class="position-absolute" style="left: 0px; top: 50%; transform: translateY(-50%); color:#333;"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 14" fill="none">
  <path d="M4.08333 6.4165V4.08317C4.08333 3.30962 4.39062 2.56776 4.93761 2.02078C5.48459 1.47379 6.22645 1.1665 7 1.1665C7.77355 1.1665 8.51541 1.47379 9.06239 2.02078C9.60938 2.56776 9.91667 3.30962 9.91667 4.08317V6.4165M2.91667 6.4165H11.0833C11.7277 6.4165 12.25 6.93884 12.25 7.58317V11.6665C12.25 12.3108 11.7277 12.8332 11.0833 12.8332H2.91667C2.27233 12.8332 1.75 12.3108 1.75 11.6665V7.58317C1.75 6.93884 2.27233 6.4165 2.91667 6.4165Z" stroke="#757575" stroke-linecap="round" stroke-linejoin="round"/>
</svg></i>
            <input type="password" name="contrasena" class="border-0 p-2 ps-1 autofill:shadow-[inset_0_0_0px_1000px_white] placeholder:text-[#757575]" placeholder="Contraseña" style="width:80%">
        </div>
        <button class="bg-dark text-white btn px-4 py-2 border-pill w-[141px]" style="border-radius: 20px;">Ingresar</button>
        <p class="mt-3 text-black text-center text-[12px] font-light leading-normal">¿No tienes cuenta? <strong><a href="/solicita-tu-cuenta-profesional" class="text-decoration-none text-black text-center text-[12px] font-semibold leading-normal">solicita tu cuenta profesional</a></strong></p>
    </form>
</div>

<script>
function openLoginModal(event) {
    event.preventDefault();
    event.stopPropagation();
    var overlay = document.getElementById('loginModalOverlay');
    if (overlay) {
        if (overlay.parentElement !== document.body) {
            document.body.appendChild(overlay);
        }
        overlay.style.display = 'flex';
    }
}

function closeLoginModal() {
    var overlay = document.getElementById('loginModalOverlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

document.addEventListener('click', function(e) {
    var overlay = document.getElementById('loginModalOverlay');
    if (overlay && e.target === overlay) {
        closeLoginModal();
    }
});
</script>
@endonce
@endguest

@push('modals')
@once
<div class="modal fade" id="saveFolderModal" tabindex="-1" data-backdrop="false">
    <div class="modal-dialog" id="favModalDialog" style="position: fixed; margin: 0; max-width: 400px;">
        <div class="modal-content" style="border-radius: 12px;">
            <div class="modal-header w-full flex items-center justify-center" style="border-bottom: 1px solid #e0e0e0; padding: 20px;">
                <h5 class="modal-title text-center" style="font-weight: 600; font-size: 18px;">Guardar</h5>
                <button type="button" class="close" data-dismiss="modal" style="border: none; background: none; font-size: 28px;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text" style="background: white; border-right: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                            </svg>
                        </span>
                        <input type="text" id="searchFolderInput" class="form-control" placeholder="Buscar Carpeta..." 
                            style="border-left: none; box-shadow: none;">
                    </div>
                </div>

                <div id="userFoldersList" style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                </div>

                <button type="button" class="btn btn-block" id="showCreateFolderBtn" 
                    style="background: #F5F5F5; color: #333; border: none; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    <span>Crear Carpeta</span>
                </button>

                <div id="createFolderForm" style="display: none; margin-top: 15px;">
                    <input type="text" id="newFolderNameInput" class="form-control mb-2" placeholder="Nombre de la carpeta" 
                        style="border-radius: 8px; padding: 12px;">
                    <textarea id="newFolderDescInput" class="form-control mb-2" rows="2" placeholder="Descripción (opcional)" 
                        style="border-radius: 8px; padding: 12px;"></textarea>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary flex-grow-1" id="saveNewFolderBtn" 
                            style="border-radius: 8px; background: #BC6935; border: none;">
                            Guardar
                        </button>
                        <button type="button" class="btn btn-secondary" id="cancelCreateFolderBtn" 
                            style="border-radius: 8px;">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endonce
@endpush

@push('scripts')
@once
<style>
.folder-list-item {
    display: flex;
    align-items: center;
    padding: 12px;
    margin-bottom: 8px;
    cursor: pointer;
    transition: background 0.2s;
}
.favorite-heart-btn {
    position: relative;
    z-index: 2;
}

.slick-cloned .favorite-heart-btn {
    display: none !important;
}

.card-carousel .favorite-heart-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 2;
}

.modal-backdrop {
    background-color: transparent !important;
    opacity: 0 !important;
}
.folder-list-item img {
    width: 41px;
    height: 41px;
    border-radius: 4px;
    object-fit: cover;
    margin-right: 12px;
}

.folder-list-item .folder-info {
    flex-grow: 1;
}

.folder-list-item .folder-name {
    color: #000;
    font-size: 15px;
    font-style: normal;
    font-weight: 600;
    line-height: normal;
    margin: 0;
}
</style>

<script>
let currentSaveItemType = null;
let currentSaveItemId = null;

function handleFavoriteClick(event, type, id, button) {
    event.preventDefault();
    event.stopPropagation();
    
    currentSaveItemType = type;
    currentSaveItemId = id;
    
    const rect = button.getBoundingClientRect();
    const modalDialog = document.getElementById('favModalDialog');
    
    if (modalDialog) {
        let top = rect.bottom + 10;
        let left = rect.left;
        
        if (left + 400 > window.innerWidth) {
            left = window.innerWidth - 400 - 20;
        }
        
        if (left < 20) {
            left = 20;
        }
        
        if (top + 500 > window.innerHeight) {
            top = rect.top - 510;
            if (top < 20) {
                top = 20;
            }
        }
        
        modalDialog.style.top = top + 'px';
        modalDialog.style.left = left + 'px';
    }
    
    loadUserFoldersForSave();
    $('#saveFolderModal').modal('show');
}

function loadUserFoldersForSave() {
    $.ajax({
        url: '/api/user-folders',
        method: 'GET',
        success: function(folders) {
            renderSaveFoldersList(folders);
        }
    });
}

function renderSaveFoldersList(folders) {
    const container = $('#userFoldersList');
    container.empty();
    
    if (folders.length === 0) {
        container.append('<p class="text-muted text-center">No tienes carpetas aún</p>');
        return;
    }

    folders.forEach(folder => {
        const thumbnail = folder.thumbnail || '{{ asset("img/folder-placeholder.png") }}';
        
        container.append(`
            <div class="folder-list-item" data-folder-id="${folder.id}">
                <img src="${thumbnail}" alt="${folder.name}" onerror="this.src='{{ asset("img/folder-placeholder.png") }}'">
                <div class="folder-info">
                    <p class="folder-name">${folder.name}</p>
                </div>
            </div>
        `);
    });
}

function addItemToFolderSave(folderId) {
    $.ajax({
        url: `/folders/${folderId}/items`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            item_type: currentSaveItemType,
            item_id: currentSaveItemId
        },
        success: function(response) {
            $('#saveFolderModal').modal('hide');
            
            const btn = $(`.favorite-heart-btn[data-type="${currentSaveItemType}"][data-id="${currentSaveItemId}"]`);
            btn.find('.heart-outline').hide();
            btn.find('.heart-filled').show();
            btn.data('favorited', 'true');
            
            $('#createFolderForm').hide();
            $('#newFolderNameInput').val('');
            $('#newFolderDescInput').val('');
            
            showToast('Guardado en favoritos');
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                alert(xhr.responseJSON.message || 'Este item ya está en la carpeta');
            } else {
                alert('Error al guardar el item');
            }
        }
    });
}

function checkFavoritedItems() {
    $('.favorite-heart-btn').each(function() {
        const btn = $(this);
        const type = btn.data('type');
        const id = btn.data('id');
        
        $.ajax({
            url: `/api/check-favorited/${type}/${id}`,
            method: 'GET',
            success: function(response) {
                if (response.favorited) {
                    btn.find('.heart-outline').hide();
                    btn.find('.heart-filled').show();
                    btn.data('favorited', 'true');
                }
            }
        });
    });
}

function showToast(message) {
    const toast = $(`
        <div class="alert alert-success" style="position: fixed; top: 20px; right: 20px; z-index: 9999; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
            ${message}
        </div>
    `);
    
    $('body').append(toast);
    
    setTimeout(() => {
        toast.fadeOut(() => toast.remove());
    }, 3000);
}

$(document).ready(function() {
    $('#searchFolderInput').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('.folder-list-item').each(function() {
            const folderName = $(this).find('.folder-name').text().toLowerCase();
            if (folderName.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    $('#showCreateFolderBtn').click(function() {
        $('#createFolderForm').slideDown();
        $('#newFolderNameInput').focus();
    });

    $('#cancelCreateFolderBtn').click(function() {
        $('#createFolderForm').slideUp();
        $('#newFolderNameInput').val('');
        $('#newFolderDescInput').val('');
    });

    $('#saveNewFolderBtn').click(function() {
        const name = $('#newFolderNameInput').val().trim();
        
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
                description: $('#newFolderDescInput').val()
            },
            success: function(response) {
                addItemToFolderSave(response.folder.id);
            },
            error: function() {
                alert('Error al crear la carpeta');
            }
        });
    });

    $(document).on('click', '.folder-list-item', function() {
        const folderId = $(this).data('folder-id');
        addItemToFolderSave(folderId);
    });

    checkFavoritedItems();
});
</script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          'itc': ['ITC Avant Garde', 'sans-serif'],
        },
        contrast: {
          155: '1.55',
        }
      }
    }
  }
</script>
@endonce
@endpush
