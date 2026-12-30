<div class="px-[26px] mx-auto mt-[78px] max-[1199px]:px-4">
  <div id="tableros">
    <h2 class="pb-2 mb-[31px] text-black text-[36px] font-light leading-normal border-b border-[#222] max-[1199px]:text-[26px]">Mis Tableros</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[40px] max-[1199px]:gap-[20px] mb-[211px] max-[1199px]:mb-[60px] perf-anim" id="foldersContainer">
      <div class="cursor-pointer">
        <button id="crearTablero" class="w-full text-start">
          <div class="relative h-[241px] rounded-[5px] bg-[#C4C4C4] flex items-center justify-center mb-[26px] overflow-hidden group hover:bg-[#B0B0B0] transition-all">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="relative w-8 h-8 bg-[#D9D9D9] rounded-full flex items-center justify-center">
              <i class="fa-solid fa-plus text-[#BC6935]"></i>
            </div>
          </div>
          <h6 class="text-black text-[20px] font-semibold leading-normal uppercase">CREAR NUEVA CARPETA</h6>
        </button>
      </div>

      @foreach($folders as $folder)
      <div class="folder-card cursor-pointer group/card" data-folder-id="{{ $folder->id }}">
        <div class="relative h-[241px] bg-[#C4C4C4] rounded-[10px] mb-[26px] overflow-hidden ver-carpeta" 
             data-folder-id="{{ $folder->id }}"
             data-folder-images='@json($folder->getFolderImages())'>
          
          <div class="folder-images-container w-full h-full transition-transform duration-500 ease-out "></div>
          
          <div class="absolute inset-0 bg-gradient-to-b from-black/20 opacity-0 group-hover/card:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
          
          <div class="absolute top-3 right-3 z-20 opacity-0 group-hover/card:opacity-100 transition-opacity duration-300 flex gap-2">
            <button class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-gray-100 edit-folder" data-folder='@json($folder)'>
              <i class="fa-solid fa-edit text-[#BC6935] text-xs"></i>
            </button>
            <button class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-red-50 delete-folder" data-folder-id="{{ $folder->id }}">
              <i class="fa-solid fa-trash text-red-500 text-xs"></i>
            </button>
          </div>
        </div>
        
        <h6 class="text-black text-[20px] font-semibold leading-normal uppercase transition-colors duration-300 group-hover/card:text-[#BC6935]">
          {{ strtoupper($folder->name) }}
        </h6>
        @if($folder->products_count + $folder->contents_count + $folder->inspirations_count > 0)
        <div class="text-[#757575] text-[10px] font-normal leading-normal">
          {{ $folder->products_count + $folder->contents_count + $folder->inspirations_count }} imágenes
        </div>
        @endif
      </div>
      @endforeach
    </div>
  </div>

  <div id="tablero" class="hidden">
    <div class="mb-8 flex items-center justify-between gap-4">
      <button id="verTableros" class="flex items-center gap-2 text-[#BC6935] hover:text-[#9a5432] transition-colors">
        <i class="fas fa-chevron-left"></i> 
        <span class="font-semibold">Mis Tableros</span>
      </button>
      <button id="eliminarTablero" type="button" class="text-red-600 underline underline-offset-2 hover:text-red-800 transition-colors">
        Eliminar tablero
      </button>
    </div>
    
    <div class="relative mb-8 pb-2 mb-[31px]  border-b border-[#222]">
      <input type="text" id="folderTitle" class="w-full border-0  border-b border-black focus:outline-none focus:border-[#BC6935] text-black text-[36px] font-light leading-normal" 
        placeholder="Nombre de la carpeta" readonly>
      <button type="button" class="absolute right-2 bottom-3 cursor-pointer edit-folder-name w-7 h-7 hover:opacity-100 transition-opacity flex items-center justify-center" aria-label="Editar nombre de carpeta">
        <img src="{{ asset('img/Edit.png') }}" class="folder-title-edit-icon w-7 h-7" alt="Editar">
        <i class="fa-solid fa-floppy-disk folder-title-save-icon hidden text-[24px] text-[#BC6935]"></i>
      </button>
    </div>

    <div id="productsSection" class="mb-12 hidden">
      <h3 class="text-black  text-[15px] font-normal leading-normal mb-6">Productos utilizados en esta Carpeta</h3>
      <div class="folder-products-carousel" id="folderProducts"></div>
    </div>

    <div id="inspirationsSection" class="mb-12 hidden">
      <div id="folderInspirations" class="grid-wrapper"></div>
    </div>
  </div>
</div>

<div class="modal fade" id="folderModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content rounded-xl">
      <div class="modal-header border-b">
        <h5 class="modal-title font-semibold" id="folderModalTitle">Nueva Carpeta</h5>
        <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" data-folder-modal-dismiss>
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body p-6">
        <form id="folderForm">
          <input type="hidden" id="folderId">
          <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Nombre de la carpeta</label>
            <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#BC6935]" id="folderName" required>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Descripción (opcional)</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#BC6935]" id="folderDescription" rows="3"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer border-t p-4 flex gap-2 justify-end">
        <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300" data-dismiss="modal" data-bs-dismiss="modal" data-folder-modal-dismiss>Cancelar</button>
        <button type="button" class="px-4 py-2 bg-[#BC6935] text-white rounded-lg hover:bg-[#9a5432]" id="saveFolderBtn">Guardar</button>
      </div>
    </div>
  </div>
</div>

@push('css')
<link href="{{ asset('/library/lightbox2/lightbox.css') }}" rel="stylesheet" />
<style>
.insp-folder-card .insp-bottom-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 50px;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    display: flex;
    align-items: flex-end;
    padding: 0 16px 16px;
    z-index: 6;
    text-decoration: none;
    opacity: 0;
    transition: opacity 0.25s ease, background 0.25s ease;
}

.insp-folder-card:hover .insp-bottom-overlay {
    opacity: 1;
    background: rgba(0, 0, 0, 0.6);
}

.insp-folder-card .insp-bottom-overlay span {
    color: #fff;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.3;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
}

.folder-image-cell {
    overflow: hidden;
    width: 100%;
    height: 100%;
}

.folder-image-cell img {
    transition: transform 0.3s ease;
}

.folder-image-cell:hover img,
.folder-image-cell img:hover {
    transform: scale(1.1);
}

.edit-folder-name {
    border: 0;
    background: transparent;
    padding: 0;
}

@media (hover: none) {
    .insp-folder-card .insp-bottom-overlay {
        opacity: 1;
    }
}

.lb-dataContainer {
    background: transparent !important;
    border-top: none !important;
    box-sizing: border-box !important;
}

.lb-caption {
    color: #fff !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    line-height: 1.4 !important;
    text-align: left !important;
    display: block !important;
    text-shadow: 0 2px 8px rgba(0,0,0,0.9), 0 1px 3px rgba(0,0,0,0.8) !important;
}

.lb-caption a {
    color: #fff !important;
    text-decoration: none !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    text-shadow: 0 2px 8px rgba(0,0,0,0.9), 0 1px 3px rgba(0,0,0,0.8) !important;
}

.lb-caption a:hover {
    text-decoration: underline !important;
    color: #fff !important;
}

.lb-number {
    display: none !important;
}

.lightboxOverlay {
    position: fixed !important;
    width: 100% !important;
    height: 100% !important;
}

.lightbox {
    position: fixed !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    margin-top: 0 !important;
}

.lb-outerContainer {
    height: 80vh !important;
    width: fit-content !important;
    max-width: 90vw !important;
    margin: 0 auto !important;
    overflow: visible !important;
}

.lb-container {
    height: 80vh !important;
}

.lb-image {
    height: 80vh !important;
    width: auto !important;
    max-width: 90vw !important;
    border: none !important;
    display: block !important;
}

.lb-nav {
    height: 80vh !important;
}

.lb-prev,
.lb-next {
    height: 100% !important;
}
</style>
@endpush

@push('styles')
<style>
.folder-products-carousel {
    margin-bottom: 60px !important;
    position: relative;
    padding-bottom: 50px;
}

.folder-products-carousel .slick-dots {
    position: absolute !important;
    bottom: -40px !important;
    width: 100% !important;
    left: 0 !important;
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 8px;
    padding: 0 !important;
    margin: 0 !important;
    list-style: none !important;
}

.folder-products-carousel .slick-dots li {
    margin: 0 !important;
}

.folder-products-carousel .slick-dots li button {
    width: 10px !important;
    height: 10px !important;
    padding: 0 !important;
    border-radius: 50% !important;
    background-color: #D9D9D9 !important;
}

.folder-products-carousel .slick-dots li button:before {
    content: '' !important;
}

.folder-products-carousel .slick-dots li.slick-active button {
    background-color: #BC6935 !important;
}

.folder-products-carousel .slick-slide {
    padding: 0 8px;
    position: relative;
    overflow: visible !important;
}

.folder-products-carousel .slick-track {
    margin-left: 0 !important;
}

.folder-products-carousel .card-image-wrapper {
    position: relative !important;
    overflow: visible !important;
}

.folder-products-carousel .card-image {
    height: 365px;
    display: flex !important;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
}

.folder-products-carousel .card-image img.img-1 {
    display: block !important;
    opacity: 1;
}

.folder-products-carousel .card-image.has-hover:hover img.img-1 {
    display: none !important;
}

.folder-products-carousel .card-image.has-hover:hover img.img-2 {
    display: block !important;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.folder-products-carousel .card-image:not(.has-hover):hover img.img-1 {
    display: block !important;
}

.folder-products-carousel .no-image {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #999;
}

.folder-products-carousel .card-overlay {
    transition: background-color 0.3s ease !important;
}

.folder-products-carousel .favorite-heart-wrapper {
    width: 25px !important;
    height: 22px !important;
    display: block !important;
    background: none !important;
    border: none !important;
    overflow: visible !important;
}

.folder-products-carousel .favorite-heart-btn {
    position: relative;
    z-index: 100 !important;
    border: none !important;
    background: none !important;
    padding: 0 !important;
    cursor: pointer !important;
    display: block !important;
    width: 25px !important;
    height: 22px !important;
    outline: none !important;
    box-shadow: none !important;
    overflow: visible !important;
}

.folder-products-carousel .favorite-heart-btn svg {
    display: block !important;
    width: 25px !important;
    height: 22px !important;
    min-width: 25px !important;
    min-height: 22px !important;
    background: none !important;
    border: none !important;
    overflow: visible !important;
}

.folder-products-carousel .favorite-heart-btn .heart-outline {
    width: 25px !important;
    height: 22px !important;
    display: block !important;
    background: none !important;
}

.folder-products-carousel .favorite-heart-btn .heart-filled {
    width: 25px !important;
    height: 22px !important;
    display: none !important;
    background: none !important;
}

.folder-products-carousel .favorite-heart-btn[data-favorited="true"] .heart-outline {
    display: none !important;
}

.folder-products-carousel .favorite-heart-btn[data-favorited="true"] .heart-filled {
    display: block !important;
}

.grid-wrapper {
    display: grid;
    grid-gap: 25px;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    grid-auto-rows: 365px;
    grid-auto-flow: dense;
}

.grid-wrapper > div.tall {
    grid-row: span 2;
    height: calc(365px * 2 + 25px);
}

.grid-wrapper > div.wide {
    grid-column: span 2;
    height: 365px;
}

.grid-wrapper > div.big {
    grid-column: span 2;
    grid-row: span 2;
    height: calc(365px * 2 + 25px);
}

@media(max-width: 991px) {
    .grid-wrapper {
        grid-template-columns: 1fr;
        grid-auto-rows: auto;
    }
    .grid-wrapper > div {
        grid-column: span 1 !important;
        grid-row: span 1 !important;
        height: 365px !important;
    }
}

@media(min-width: 992px) {
    .grid-wrapper {
        grid-template-columns: repeat(4, 1fr);
    }
}

.grid-wrapper-single {
    max-width: 288px !important;
    grid-template-columns: 1fr !important;
}
</style>
@endpush


@push('scripts')
<script src="{{ asset('/library/lightbox2/lightbox-plus-jquery.js') }}"></script>
<script>
let productsSlick = false;
let activeFolderId = null;
let activeFolderDescription = '';

function checkMobileDotsTableros(container) {
  if ($(window).width() < 768) {
    const dots = container.find('.slick-dots li').length;
    container.find('.slick-dots').toggle(dots <= 10);
  } else {
    container.find('.slick-dots').show();
  }
}

$(document).ready(function() {
  renderFolderImages();
  
  $('#crearTablero').click(function() {
    $('#folderModalTitle').text('Nueva Carpeta');
    $('#folderId').val('');
    $('#folderName').val('');
    $('#folderDescription').val('');
    showFolderModal();
  });

  $(document).on('click', '.ver-carpeta', function(e) {
    if ($(e.target).closest('.edit-folder, .delete-folder').length) return;
    const folderId = $(this).data('folder-id');
    loadFolder(folderId);
  });

  $(document).on('click', '.edit-folder', function(e) {
    e.preventDefault();
    e.stopPropagation();
    const folder = $(this).data('folder');
    $('#folderModalTitle').text('Editar Carpeta');
    $('#folderId').val(folder.id);
    $('#folderName').val(folder.name);
    $('#folderDescription').val(folder.description || '');
    showFolderModal();
  });

  $(document).on('click', '[data-folder-modal-dismiss]', function() {
    hideFolderModal();
  });

  $('#saveFolderBtn').click(function() {
    const folderId = $('#folderId').val();
    const url = folderId ? `/folders/${folderId}` : '/folders';
    const method = folderId ? 'PUT' : 'POST';

    $.ajax({
      url: url,
      method: method,
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      data: {
        name: $('#folderName').val(),
        description: $('#folderDescription').val(),
      },
      success: function() {
        hideFolderModal();
        location.reload();
      },
      error: function() {
        alert('Error al guardar la carpeta');
      }
    });
  });

  $(document).on('click', '.delete-folder', function(e) {
    e.preventDefault();
    e.stopPropagation();
    if (!confirm('¿Estás seguro de eliminar esta carpeta?')) return;
    const folderId = $(this).data('folder-id');
    deleteFolder(folderId, function() {
      $(`.folder-card[data-folder-id="${folderId}"]`).fadeOut(300, function() {
        $(this).remove();
      });
    });
  });

  $('#verTableros').click(function() {
    $('#tableros').removeClass('hidden');
    $('#tablero').addClass('hidden');
    activeFolderId = null;
    activeFolderDescription = '';
    $('#folderTitle').prop('readonly', true);
    setFolderTitleEditing(false);
    if (productsSlick) {
      $('#folderProducts').slick('unslick');
      productsSlick = false;
    }
  });

  $('#eliminarTablero').click(function() {
    if (!activeFolderId) return;
    if (!confirm('¿Estás seguro de eliminar este tablero?')) return;

    const folderId = activeFolderId;
    deleteFolder(folderId, function() {
      $(`.folder-card[data-folder-id="${folderId}"]`).remove();
      $('#tablero').addClass('hidden');
      $('#tableros').removeClass('hidden');
      activeFolderId = null;
      activeFolderDescription = '';
      $('#folderTitle').prop('readonly', true);
      setFolderTitleEditing(false);

      if (productsSlick) {
        $('#folderProducts').slick('unslick');
        productsSlick = false;
      }
    });
  });

  $('.edit-folder-name').click(function() {
    if (!activeFolderId) return;

    const input = $('#folderTitle');
    if (!input.prop('readonly')) {
      saveActiveFolderName();
      return;
    }

    input.data('original-value', input.val());
    input.prop('readonly', false);
    setFolderTitleEditing(true);
    input.focus();
    input.select();
  });

  $('.edit-folder-name').on('mousedown', function(e) {
    e.preventDefault();
  });

  $('#folderTitle').on('keydown', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      saveActiveFolderName();
    }

    if (e.key === 'Escape') {
      const input = $(this);
      input.val(input.data('original-value') || input.val());
      input.prop('readonly', true);
      setFolderTitleEditing(false);
      input.blur();
    }
  });

  $('#folderTitle').on('blur', function() {
    saveActiveFolderName();
  });
});

function showFolderModal() {
  const modal = document.getElementById('folderModal');

  if (window.bootstrap && bootstrap.Modal) {
    bootstrap.Modal.getOrCreateInstance(modal).show();
    return;
  }

  if ($.fn.modal) {
    $('#folderModal').modal('show');
  }
}

function hideFolderModal() {
  const modal = document.getElementById('folderModal');

  if (window.bootstrap && bootstrap.Modal) {
    bootstrap.Modal.getOrCreateInstance(modal).hide();
    return;
  }

  if ($.fn.modal) {
    $('#folderModal').modal('hide');
  }
}

function saveActiveFolderName() {
  const input = $('#folderTitle');
  if (input.prop('readonly') || !activeFolderId) return;

  const originalName = input.data('original-value') || '';
  const newName = input.val().trim();

  if (!newName) {
    alert('El nombre del tablero no puede estar vacio');
    input.val(originalName);
    input.prop('readonly', true);
    setFolderTitleEditing(false);
    return;
  }

  if (newName === originalName) {
    input.prop('readonly', true);
    setFolderTitleEditing(false);
    return;
  }

  input.prop('readonly', true);
  setFolderTitleEditing(false);

  $.ajax({
    url: `/folders/${activeFolderId}`,
    method: 'PUT',
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    data: {
      name: newName,
      description: activeFolderDescription || '',
    },
    success: function(response) {
      input.val(newName);
      const folderCard = $(`.folder-card[data-folder-id="${activeFolderId}"]`);
      folderCard.find('h6').text(newName.toUpperCase());

      const editBtn = folderCard.find('.edit-folder');
      const folderData = editBtn.data('folder') || {};
      folderData.name = newName;
      folderData.description = activeFolderDescription || '';
      editBtn.data('folder', folderData);
      editBtn.attr('data-folder', JSON.stringify(folderData));
    },
    error: function() {
      alert('Error al actualizar el nombre del tablero');
      input.val(originalName);
    }
  });
}

function setFolderTitleEditing(isEditing) {
  $('.folder-title-edit-icon').toggleClass('hidden', isEditing);
  $('.folder-title-save-icon').toggleClass('hidden', !isEditing);
  $('.edit-folder-name').attr('aria-label', isEditing ? 'Guardar nombre de carpeta' : 'Editar nombre de carpeta');
}

function deleteFolder(folderId, onSuccess) {
  $.ajax({
    url: `/folders/${folderId}`,
    method: 'DELETE',
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    success: function() {
      if (typeof onSuccess === 'function') onSuccess();
    },
    error: function() {
      alert('Error al eliminar el tablero');
    }
  });
}

function renderFolderImages() {
  $('.ver-carpeta').each(function() {
    const images = $(this).data('folder-images') || [];
    const container = $(this).find('.folder-images-container');
    if (!images || images.length === 0) {
      container.html('<div class="w-full h-full flex items-center justify-center"><i class="fa-solid fa-folder text-[80px] text-[#BC6935]"></i></div>');
      return;
    }
    let html = '';
    if (images.length === 1) {
      html = `<div class="folder-image-cell w-full h-full"><img src="${images[0]}" alt="Imagen del tablero" class="w-full h-full object-cover"></div>`;
    } else if (images.length === 2) {
      html = `<div class="grid grid-cols-2 gap-1 h-full"><div class="folder-image-cell"><img src="${images[0]}" alt="Imagen del tablero" class="w-full h-full object-cover"></div><div class="folder-image-cell"><img src="${images[1]}" alt="Imagen del tablero" class="w-full h-full object-cover"></div></div>`;
    } else {
      html = `<div class="grid grid-cols-2 grid-rows-2 gap-1 h-full"><div class="folder-image-cell row-span-2"><img src="${images[0]}" alt="Imagen del tablero" class="w-full h-full object-cover"></div><div class="folder-image-cell"><img src="${images[1]}" alt="Imagen del tablero" class="w-full h-full object-cover"></div><div class="folder-image-cell"><img src="${images[2]}" alt="Imagen del tablero" class="w-full h-full object-cover"></div></div>`;
    }
    container.html(html);
  });
}

function loadFolder(folderId) {
  $.ajax({
    url: `/folders/${folderId}`,
    method: 'GET',
    success: function(response) {
      if (response.success && response.folder) {
        activeFolderId = response.folder.id || folderId;
        activeFolderDescription = response.folder.description || '';
        $('#tableros').addClass('hidden');
        $('#tablero').removeClass('hidden');
        $('#folderTitle').val(response.folder.name).prop('readonly', true);
        setFolderTitleEditing(false);
        renderFolderProducts(response.folder.products || []);
        renderFolderInspirations(response.folder.inspirations || []);
      }
    }
  });
}

function getHeartSvg() {
  return `
    <div class="heart-container" style="top: 15px; left: 15px;">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="18" viewBox="0 0 25 22" fill="none">
        <path d="M22.2027 2.3133C21.6281 1.73843 20.9459 1.28241 20.195 0.971273C19.4441 0.660141 18.6393 0.5 17.8265 0.5C17.0137 0.5 16.2088 0.660141 15.4579 0.971273C14.707 1.28241 14.0248 1.73843 13.4502 2.3133L12.2577 3.5058L11.0652 2.3133C9.90455 1.15265 8.33036 0.500602 6.68895 0.500602C5.04754 0.500602 3.47336 1.15265 2.3127 2.3133C1.15205 3.47396 0.5 5.04814 0.5 6.68955C0.5 8.33097 1.15205 9.90515 2.3127 11.0658L12.2577 21.0108L22.2027 11.0658C22.7776 10.4912 23.2336 9.80897 23.5447 9.05808C23.8559 8.30719 24.016 7.50235 24.016 6.68955C24.016 5.87676 23.8559 5.07192 23.5447 4.32103C23.2336 3.57014 22.7776 2.8879 22.2027 2.3133Z" fill="#BC6935" stroke="#BC6935" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>`;
}

function getInspirationHeartSvg(id) {
    return `
      <div class="position-absolute" style="top: 20px; right: 20px; z-index: 10;">
         <form action="/favoritos/toggle" method="POST" class="d-inline">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="id" value="${id}">
            <input type="hidden" name="type" value="inspiration">
            <button type="button" class="btn p-0 border-0 bg-transparent">
                <div class="w-[35px] h-[35px] bg-transparent rounded-full flex items-center justify-center">
                    <svg width="20" height="18" viewBox="0 0 25 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.2027 2.3133C21.6281 1.73843 20.9459 1.28241 20.195 0.971273C19.4441 0.660141 18.6393 0.5 17.8265 0.5C17.0137 0.5 16.2088 0.660141 15.4579 0.971273C14.707 1.28241 14.0248 1.73843 13.4502 2.3133L12.2577 3.5058L11.0652 2.3133C9.90455 1.15265 8.33036 0.500602 6.68895 0.500602C5.04754 0.500602 3.47336 1.15265 2.3127 2.3133C1.15205 3.47396 0.5 5.04814 0.5 6.68955C0.5 8.33097 1.15205 9.90515 2.3127 11.0658L12.2577 21.0108L22.2027 11.0658C22.7776 10.4912 23.2336 9.80897 23.5447 9.05808C23.8559 8.30719 24.016 7.50235 24.016 6.68955C24.016 5.87676 23.8559 5.07192 23.5447 4.32103C23.2336 3.57014 22.7776 2.8879 22.2027 2.3133Z" fill="#BC6935" stroke="#BC6935" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </button>
        </form>
      </div>
    `;
}


function renderFolderProducts(products) {
  const section = $('#productsSection');
  const container = $('#folderProducts');
  
  if (productsSlick) {
    container.slick('unslick');
    productsSlick = false;
  }

  container.empty();

  if (!products || products.length === 0) { 
    section.addClass('hidden'); 
    return; 
  }
  
  section.removeClass('hidden');
  
  products.forEach(product => {
    const imageUrl = product.pimcore_image_url || product.display_image || '/img/placeholder.png';
    const hasHover = product.inspirational_image_url ? true : false;
    const productUrl = `/producto/${product.id}`;
    
    const productCard = `
      <div>
      <div class="card-image-wrapper position-relative" style="position: relative;">
        <a href="${productUrl}" 
           class="group no-underline card-image ${hasHover ? 'has-hover' : ''}" 
           style="overflow: hidden; background: white !important;">
          
          <div class="relative h-[365px] overflow-hidden flex items-center justify-center" style="height: 365px; overflow: hidden;">
            <img src="${imageUrl}" 
                 class="img-1 block h-full w-full object-cover transition-opacity duration-300" 
                 alt="${product.name || 'Producto'}">
            
            ${hasHover ? `
              <img src="${product.inspirational_image_url}"
                   class="img-2 absolute inset-0 w-full h-full object-cover transition-opacity duration-300"
                   alt="${product.name || 'Producto'}"
                   style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
            ` : ''}
          </div>

          <div class="card-overlay" style="
              position: absolute; 
              top: 0; 
              right: 0; 
              bottom: 0; 
              left: 0; 
              border-radius: 6px; 
              background: rgba(0,0,0,0.1); 
              pointer-events: none; 
              z-index: 1;
              transition: background-color 0.3s ease;"></div>
        </a>

        <div class="favorite-heart-wrapper" style="position: absolute; top: 20px; right: 20px; z-index: 100;">
          <button class="favorite-heart-btn" data-type="product" data-id="${product.id}" onclick="handleFavoriteClick(event, 'product', ${product.id}, this)" style="border: none; background: none; padding: 0; cursor: pointer;">
            <svg class="heart-outline" xmlns="http://www.w3.org/2000/svg" width="25" height="22" viewBox="0 0 25 22" fill="none">
              <path d="M22.2027 2.3133C21.6281 1.73843 20.9459 1.28241 20.195 0.971273C19.4441 0.660141 18.6393 0.5 17.8265 0.5C17.0137 0.5 16.2088 0.660141 15.4579 0.971273C14.707 1.28241 14.0248 1.73843 13.4502 2.3133L12.2577 3.5058L11.0652 2.3133C9.90455 1.15265 8.33036 0.500602 6.68895 0.500602C5.04754 0.500602 3.47336 1.15265 2.3127 2.3133C1.15205 3.47396 0.5 5.04814 0.5 6.68955C0.5 8.33097 1.15205 9.90515 2.3127 11.0658L12.2577 21.0108L22.2027 11.0658C22.7776 10.4912 23.2336 9.80897 23.5447 9.05808C23.8559 8.30719 24.016 7.50235 24.016 6.68955C24.016 5.87676 23.8559 5.07192 23.5447 4.32103C23.2336 3.57014 22.7776 2.8879 22.2027 2.3133Z" stroke="#BC6935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <svg class="heart-filled" xmlns="http://www.w3.org/2000/svg" width="25" height="22" viewBox="0 0 25 22" fill="none" style="display: none;">
              <path d="M22.2027 2.3133C21.6281 1.73843 20.9459 1.28241 20.195 0.971273C19.4441 0.660141 18.6393 0.5 17.8265 0.5C17.0137 0.5 16.2088 0.660141 15.4579 0.971273C14.707 1.28241 14.0248 1.73843 13.4502 2.3133L12.2577 3.5058L11.0652 2.3133C9.90455 1.15265 8.33036 0.500602 6.68895 0.500602C5.04754 0.500602 3.47336 1.15265 2.3127 2.3133C1.15205 3.47396 0.5 5.04814 0.5 6.68955C0.5 8.33097 1.15205 9.90515 2.3127 11.0658L12.2577 21.0108L22.2027 11.0658C22.7776 10.4912 23.2336 9.80897 23.5447 9.05808C23.8559 8.30719 24.016 7.50235 24.016 6.68955C24.016 5.87676 23.8559 5.07192 23.5447 4.32103C23.2336 3.57014 22.7776 2.8879 22.2027 2.3133Z" fill="#BC6935" stroke="#BC6935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
      </div>
      <p style="margin-top: 16px; font-size: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${product.custom_title || product.name || ''}</p>
      </div>
    `;

    container.append(productCard);
  });

  container.on('init', function() {
    checkMobileDotsTableros(container);
  }).slick({
    slidesToShow: 4,
    slidesToScroll: 4,
    dots: true,
    arrows: true,
    infinite: false,
    responsive: [
      { breakpoint: 1200, settings: { slidesToShow: 3, slidesToScroll: 3 } },
      { breakpoint: 992, settings: { slidesToShow: 2, slidesToScroll: 2 } },
      { breakpoint: 768, settings: { slidesToShow: 1, slidesToScroll: 1 } }
    ]
  });
  productsSlick = true;

  if (typeof checkFavoritedItems === 'function') {
    checkFavoritedItems();
  }
}

function renderFolderInspirations(inspirations) {
  const container = $('#folderInspirations');
  const section = $('#inspirationsSection');
  container.empty();
  container.removeClass('masonry-grid').addClass('grid-wrapper');
  
  if (!inspirations || inspirations.length === 0) { section.addClass('hidden'); return; }
  section.removeClass('hidden');

  const config = {
      'simple': 'col-span-1 row-span-1', 
      'tall':   'col-span-1 row-span-2', 
      'wide':   'col-span-2 row-span-1',
  };
  
  let classesPattern = ['simple', 'tall', 'simple', 'wide', 'simple', 'simple', 'tall', 'wide'];
  let isSingleItem = inspirations.length < 2;

  if (isSingleItem) {
      classesPattern = ['simple'];
  }

  inspirations.forEach((ins, i) => {
    const currentKey = classesPattern[i % classesPattern.length];
    const gridClass = config[currentKey];

    const imagePath = ins.image.startsWith('http') ? ins.image : (ins.image.startsWith('/') ? ins.image : '/' + ins.image);
    const maxWidthStyle = isSingleItem ? 'max-width: 288px;' : '';
    const safeName = (ins.producto_padre_nombre || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const overlayHtml = ins.producto_padre_id
      ? `<a href="/producto/${ins.producto_padre_id}" class="insp-bottom-overlay"><span>${safeName}</span></a>`
      : '';

    const $card = $(`
      <div class="insp-folder-card position-relative d-block w-full h-full overflow-hidden ${gridClass}" style="${maxWidthStyle}">
        ${getInspirationHeartSvg(ins.id)}
        <a href="${imagePath}"
           data-lightbox="inspiraciones"
           class="d-block w-full h-full">
          <img src="${imagePath}"
               class="w-full h-full object-cover transition-transform duration-700"
               alt="Inspiración" />
          <div class="absolute inset-0 bg-black/5 hover:bg-black/0 transition-colors pointer-events-none"></div>
        </a>
        ${overlayHtml}
      </div>
    `);

    if (ins.producto_padre_id) {
      $card.find('a[data-lightbox]').attr('data-title', `<a href='/producto/${ins.producto_padre_id}'>${safeName}</a>`);
    }

    container.append($card);
  });
}

lightbox.option({ 'resizeDuration': 200, 'wrapAround': true });

function fixLightboxWidth() {
  var lbImg = document.querySelector('.lb-image');
  var lbOuter = document.querySelector('.lb-outerContainer');
  var lbData = document.querySelector('.lb-dataContainer');
  if (!lbImg || !lbOuter) return;

  var targetH = Math.floor(window.innerHeight * 0.8);
  var maxW = Math.floor(window.innerWidth * 0.9);
  var w;

  if (lbImg.naturalWidth && lbImg.naturalHeight) {
    w = Math.min(Math.floor(targetH * (lbImg.naturalWidth / lbImg.naturalHeight)), maxW);
  } else {
    w = maxW;
  }

  lbOuter.style.setProperty('width', w + 'px', 'important');
  if (lbData) {
    lbData.style.setProperty('box-sizing', 'border-box', 'important');
    lbData.style.setProperty('width', w + 'px', 'important');
  }
}

var lbBodyObserver = new MutationObserver(function(mutations, obs) {
  var lbImg = document.querySelector('.lb-image');
  if (!lbImg) return;
  obs.disconnect();
  new MutationObserver(function(mutations) {
    mutations.forEach(function(m) {
      if (m.attributeName === 'src') {
        if (m.target.complete && m.target.naturalWidth) {
          fixLightboxWidth();
        } else {
          m.target.addEventListener('load', fixLightboxWidth, { once: true });
        }
      }
    });
  }).observe(lbImg, { attributes: true, attributeFilter: ['src'] });
});
lbBodyObserver.observe(document.body, { childList: true, subtree: true });
</script>
@endpush
