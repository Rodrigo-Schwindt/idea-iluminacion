<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    @php $gtmId = in_array(request()->getHost(), ['localhost', '127.0.0.1'], true) ? null : 'GTM-T7DCC9JR'; @endphp
    @if($gtmId)
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','{{ $gtmId }}');</script>
    @endif
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $seoTitulo = trim($__env->yieldContent('title'));
        $seoDescripcion = trim($__env->yieldContent('description')) ?: 'Idea Iluminación: catálogo de luminarias LED, proyectos, inspiración y puntos de venta.';
        $seoImagen = trim($__env->yieldContent('og_image'));
        $seoTituloCompleto = $seoTitulo !== '' ? $seoTitulo . ' | Idea Iluminación' : 'Idea Iluminación';
    @endphp
    <title>{!! $seoTituloCompleto !!}</title>
    <meta name="description" content="{!! $seoDescripcion !!}">
    <link rel="canonical" href="{{ url()->current() }}">
    @if(!\App\Support\Seo::indexable() || trim($__env->yieldContent('noindex')) !== '')
    <meta name="robots" content="noindex, nofollow">
    @endif
    <meta property="og:site_name" content="Idea Iluminación">
    <meta property="og:locale" content="es_AR">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{!! $seoTituloCompleto !!}">
    <meta property="og:description" content="{!! $seoDescripcion !!}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($seoImagen !== '')
    <meta property="og:image" content="{!! $seoImagen !!}">
    @endif
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/productos/productos.css') }}">



    <link rel="stylesheet" href="{{ asset('assets/mistyle.css') }}">
    <style>
        @font-face {
            font-family: 'ITC Avant Garde';
            src: url('/font/itc_avant/ITCAvantGardeStd-Bk.woff2') format('woff2'),
                url('/font/itc_avant/ITCAvantGardeStd-Bk.woff') format('woff');
            font-weight: 350;
            font-style: normal;
            font-display: swap;
        }

        body {
            overflow-x: hidden !important;
            font-family: 'ITC Avant Garde', sans-serif !important;
        }

        img{
            object-fit: cover !important;
        }
        @media (min-width: 1536px) {
    .container {
        max-width: 1224px !important;
    }
            .card-image {
            border: none !important;
        }
}

        .contenidoblog *, h1, h2, h3, h4, h5, h6, p, li, a
        {
            font-family: 'ITC Avant Garde', sans-serif !important;
        }

        .contenidoblog *{
            font-size: 20px
        }

        .contenidoblog h3,
        .contenidoblog h4
        {
            font-weight: bold;
        }

        .w-30 {
            width: 30%
        }

        .menu {
            width: 340px;
            border-radius: 0 20px 20px 0;
            z-index: 1000;
        }

        .menu li {
            border-bottom: 1px solid #D3D3D3;
        }

        input:focus-visible,
        select:focus-visible,
        button:focus-visible,
        textarea:focus-visible {
            outline: none !important;
            box-shadow: none !important;
        }
        .modal-backdrop {
    background-color: transparent !important;
    opacity: 0 !important;
}

        .hero.letter-spacing h1,
        .hero.letter-spacing h2,
        .hero.letter-spacing h3,
        .hero.letter-spacing h4
        {
            font-weight: 100;
            letter-spacing: 30px;
        }

        .login {
            width: 410px;
            left: -352px;
            top: 55px;
            border-radius: 20px;
            z-index: 1000;
        }

        .parallax {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .bg-gray-1 {
            background-color: #D9D9D9
        }

        .text-color-gray-1 {
            color: #D9D9D9;
        }

        .text-color-gray-2 {
            color: #00000099;
        }

        .text-color-gray-3 {
            color: #757575;
        }

        .bg-gray-2 {
            background-color: #00000099
        }

        .letra {
            font-size: 40px
        }

        .border-letra {
            border-left: 1px solid #000000
        }

        .footer {
            height: 170px;
            background-color: black;
            display: flex;
            justify-content: center;
            align-items: center
        }

        .bg-dark {
            background-color: #000000 !important
        }

        .menu {
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .active {
            display: block !important;
            opacity: 1;
        }

        .imagenPegada {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
        }

        .imagenPegada img{
            height: 100%;
            object-fit: cover
        }

        .slick-dots{
            bottom: 0 !important
        }

        li button::before{
            display: none;
        }
        .slick-dots{

            justify-content: center;
            display: flex;
            text-align: center;
            margin-top: 28px;
        }

        .slick-dots button{
            height: 5px !important;
            width: 5px !important;
            border-radius: 100% !important;
            background-color: #D9D9D9 !important;
                        align-content: center;
            justify-content: center;
            display: flex;
        }

        .slick-active button {
            background-color: #BC6935 ;
            align-content: center;
            justify-content: center;
            display: flex;

        }
        .folder-products-carousel .slick-dots li.slick-active button {
  background-color: #BC6935 !important;

}

		.color-gray p,
		.color-gray li
		{
			color: #757575 !important;
		}

        .folder-list-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: solid 1px #D3D3D3;
            
        }

        .folder-list-item:hover {
            color: #BC6935;
            background: transparent !important;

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
        
    .fade-in {
        animation: fadeIn 0.3s ease-in;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


        .folder-list-item .folder-name {
            color: #000;
font-size: 15px;
font-style: normal;
font-weight: 600;
line-height: normal;
            margin: 0;
        }

        @media(max-width:992px) {
            .imagenPegada {
                position: static
            }
        }
    </style>

    @stack('css')
</head>

<body>
    @if($gtmId)
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    <div id="app">
        <div class="main-wrapper">
            @include('components.header-page')
            <div class="main-content">
                @yield('content')
            </div>
            @include('components.footer-page')
        </div>
    </div>

    <div class="modal fade " id="saveFolderModal" tabindex="-1">
        <div class="modal-dialog w-[373px]" id="modalDialog" style="max-width: 373px; position: fixed; margin: 0;">
            <div class="modal-content" style="border-radius: 12px;">
                <div class="modal-header w-full flex items-center justify-center relative" style="border-bottom: 1px solid #D3D3D3; padding: 19px;">
                    <h5 class="text-black text-center text-[15px] font-bold leading-normal" style="font-weight: 600; font-size: 18px;">Guardar</h5>
                    
                    <button type="button" class="close absolute right-5 top-1/2 -translate-y-1/2" data-dismiss="modal" style="border: none; background: none; font-size: 28px; line-height: 1;">
                        <span><img src="/Xcircle.svg" alt="xmark"></span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div>
                        <div class="input-group px-4" style="border-bottom: 1px solid #D3D3D3; padding: 19px;">
                            <span class="input-group-text" style="background: white; border: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <path d="M12.7998 12.7998L9.8998 9.8998M11.4665 6.13314C11.4665 9.07866 9.07866 11.4665 6.13314 11.4665C3.18762 11.4665 0.799805 9.07866 0.799805 6.13314C0.799805 3.18762 3.18762 0.799805 6.13314 0.799805C9.07866 0.799805 11.4665 3.18762 11.4665 6.13314Z" stroke="#B1B1B1" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <input type="text" id="searchFolderInput" class="form-control border-none placeholder:text-[#B9B9B9] placeholder:text-[15px] placeholder:font-normal placeholder:leading-normal" placeholder="Buscar Carpeta..." 
                                style="border-left: none; box-shadow: none;">
                        </div>
                    </div>
    
                    <div id="userFoldersList" style="box-shadow: inset 0 -8px 8px -3px rgba(0, 0, 0, 0.08);min-height:198px; max-height: 262px; overflow-y: auto; margin-bottom: 20px; border-bottom: 1px solid #D3D3D3;"></div>
    
                    <div id="createFolderStep1" style="transition: all 0.3s ease;">
                        <button type="button" class="btn btn-block h-full w-full pb-[36px] pl-[20px]" id="showCreateFolderBtn" 
                            style="color: #000; border: none; border-radius: 8px; display: flex; align-items: center; padding-left: 20px; padding-top:10px; gap: 15px;">
                            <div class="bg-[#D9D9D9] w-[29px] h-[29px] rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 27 27" fill="none">
                                    <g clip-path="url(#clip0_1372_988)">
                                        <path d="M20.1525 13.4348H6.71751M13.435 6.71729V20.1523" stroke="#BC6935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1372_988">
                                            <rect width="19" height="19" fill="white" transform="translate(13.435) rotate(45)"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                            <span>Crear Carpeta</span>
                        </button>
                    </div>
    
                    <div id="createFolderStep2" style="display: none; padding: 17.5px; transition: all 0.3s ease;">
                        <div class="flex items-center gap-3">
                            <div class="bg-[#D9D9D9] w-[29px] h-[29px] rounded-full flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M2.5 10.8333L6.66667 15L17.5 4.16666" stroke="#BC6935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <input type="text" id="newFolderNameInput" class="form-control flex-grow-1" placeholder="Escribir el nombre de tu Carpeta..." 
                                style="border: none; border-bottom: 1px solid #D3D3D3; border-radius: 0; padding: 8px 0; box-shadow: none; font-size: 15px;">
                        </div>
                    </div>
    
                    <div id="createFolderStep3" style="display: none; padding: 20px; transition: all 0.3s ease;">
                        <div class="flex items-center gap-3">
                            <div class="bg-[#D9D9D9] w-[29px] h-[29px] rounded-full flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <g clip-path="url(#clip0_1390_628)">
                                        <path d="M0.833008 10.0002C0.833008 10.0002 4.16634 3.3335 9.99967 3.3335C15.833 3.3335 19.1663 10.0002 19.1663 10.0002C19.1663 10.0002 15.833 16.6668 9.99967 16.6668C4.16634 16.6668 0.833008 10.0002 0.833008 10.0002Z" stroke="#BC6935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9.99967 12.5002C11.3804 12.5002 12.4997 11.3809 12.4997 10.0002C12.4997 8.61945 11.3804 7.50016 9.99967 7.50016C8.61896 7.50016 7.49967 8.61945 7.49967 10.0002C7.49967 11.3809 8.61896 12.5002 9.99967 12.5002Z" stroke="#BC6935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1390_628">
                                            <rect width="20" height="20" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                            <span style="color: #000; font-size: 15px; font-weight: 600;">¡Guardado con Éxito!</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"
        integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4=" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
	<script>
		$(document).ready(function(){
			$(".btn-menu").click(function(e){
				e.stopPropagation();
				$(".menu").toggleClass("active");
			});

            $(".icon-modal-login").click(function(e){
                e.stopPropagation();
                $(".login").toggleClass("active");
            });
        
            $(document).click(function(e){
                if (!$(e.target).closest('.menu, .btn-menu, .login').length) 
                    $(".menu, .login").removeClass("active");				
            });
		});

		document.addEventListener('DOMContentLoaded', function() {
			const scrollBtn = document.querySelector('.scroll-top-btn');
			
			window.addEventListener('scroll', function() {
				if (window.pageYOffset > 300) {
					scrollBtn.style.display = 'block';
					setTimeout(() => {
						scrollBtn.style.opacity = '1';
					}, 10);
				} else {
					scrollBtn.style.opacity = '0';
					setTimeout(() => {
							scrollBtn.style.display = 'none';
					}, 300);
				}
			});
				
			scrollBtn.addEventListener('click', function(e) {
				e.preventDefault();
				if (window.lenis) {
					window.lenis.stop();
					window.scrollTo({ top: 0, behavior: 'instant' });
					window.lenis.start();
				} else {
					window.scrollTo({ top: 0, behavior: 'instant' });
				}
			});
		});

        let currentSaveItemType = null;
        let currentSaveItemId = null;

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Favorite script loaded');
            
            document.addEventListener('click', function(e) {
    const btn = e.target.closest('.favorite-heart-btn');
    if (btn) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('Heart clicked!');
        
        currentSaveItemType = btn.getAttribute('data-type');
        currentSaveItemId = btn.getAttribute('data-id');
        
        console.log('Type:', currentSaveItemType, 'ID:', currentSaveItemId);
        
        const rect = btn.getBoundingClientRect();
        const modalDialog = document.getElementById('modalDialog');
        
        if (modalDialog) {
            const modalWidth = 373;
            const modalHeight = 500;
            const spacing = 10;
            
            let top, left;
            
            const spaceBelow = window.innerHeight - rect.bottom;
            const spaceAbove = rect.top;
            const spaceRight = window.innerWidth - rect.left;
            const spaceLeft = rect.right;
            
            if (spaceBelow >= modalHeight + spacing) {
                top = rect.bottom + spacing;
            } else if (spaceAbove >= modalHeight + spacing) {
                top = rect.top - modalHeight - spacing;
            } else {
                top = Math.max(20, (window.innerHeight - modalHeight) / 2);
            }
            
            if (spaceRight >= modalWidth + spacing) {
                left = rect.left;
            } else if (spaceLeft >= modalWidth + spacing) {
                left = rect.right - modalWidth;
            } else {
                left = Math.max(20, Math.min(rect.left, window.innerWidth - modalWidth - 20));
            }
            
            top = Math.max(20, Math.min(top, window.innerHeight - modalHeight - 20));
            left = Math.max(20, Math.min(left, window.innerWidth - modalWidth - 20));
            
            modalDialog.style.top = top + 'px';
            modalDialog.style.left = left + 'px';
        }
        
        loadUserFoldersForSave();
        $('#saveFolderModal').modal('show');
    }
});

            const searchInput = document.getElementById('searchFolderInput');
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    document.querySelectorAll('.folder-list-item').forEach(function(item) {
                        const folderName = item.querySelector('.folder-name').textContent.toLowerCase();
                        if (folderName.includes(searchTerm)) {
                            item.style.display = 'flex';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }

            const showBtn = document.getElementById('showCreateFolderBtn');
if (showBtn) {
    showBtn.addEventListener('click', function() {
        document.getElementById('createFolderStep1').style.opacity = '0';
        setTimeout(() => {
            document.getElementById('createFolderStep1').style.display = 'none';
            document.getElementById('createFolderStep2').style.display = 'block';
            setTimeout(() => {
                document.getElementById('createFolderStep2').style.opacity = '1';
                document.getElementById('newFolderNameInput').focus();
            }, 10);
        }, 300);
    });
}
const newFolderInput = document.getElementById('newFolderNameInput');
if (newFolderInput) {
    newFolderInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const name = this.value.trim();
            
            if (!name) {
                alert('Ingresa un nombre para la carpeta');
                return;
            }

            document.getElementById('createFolderStep2').style.opacity = '0';
            setTimeout(() => {
                document.getElementById('createFolderStep2').style.display = 'none';
                document.getElementById('createFolderStep3').style.display = 'block';
                setTimeout(() => {
                    document.getElementById('createFolderStep3').style.opacity = '1';
                }, 10);
            }, 300);

            fetch('/folders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    name: name,
                    description: ''
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    setTimeout(() => {
                        addItemToFolderSave(data.folder.id, true);
                    }, 1500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al crear la carpeta');
                resetCreateFolderSteps();
            });
        }
    });
}

            const cancelBtn = document.getElementById('cancelCreateFolderBtn');
            if (cancelBtn) {
                cancelBtn.addEventListener('click', function() {
                    document.getElementById('createFolderForm').style.display = 'none';
                    document.getElementById('newFolderNameInput').value = '';
                    document.getElementById('newFolderDescInput').value = '';
                });
            }

            const saveBtn = document.getElementById('saveNewFolderBtn');
            if (saveBtn) {
                saveBtn.addEventListener('click', function() {
                    const name = document.getElementById('newFolderNameInput').value.trim();
                    
                    if (!name) {
                        alert('Ingresa un nombre para la carpeta');
                        return;
                    }

                    fetch('/folders', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            name: name,
                            description: document.getElementById('newFolderDescInput').value
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            addItemToFolderSave(data.folder.id);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error al crear la carpeta');
                    });
                });
            }

            document.addEventListener('click', function(e) {
                const folderItem = e.target.closest('.folder-list-item');
                if (folderItem) {
                    const folderId = folderItem.getAttribute('data-folder-id');
                    addItemToFolderSave(folderId);
                }
            });

            checkFavoritedItems();
        });

        function loadUserFoldersForSave() {
            fetch('/api/user-folders')
                .then(response => response.json())
                .then(folders => {
                    renderSaveFoldersList(folders);
                })
                .catch(error => console.error('Error:', error));
        }

        function renderSaveFoldersList(folders) {
    const container = document.getElementById('userFoldersList');
    container.innerHTML = '';
    
    if (folders.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">No tienes carpetas aún</p>';
        return;
    }

    folders.forEach(folder => {
        let thumbnail = folder.thumbnail || '/img/folder-placeholder.png';
        
        const item = document.createElement('div');
        item.className = 'folder-list-item';
        item.setAttribute('data-folder-id', folder.id);
        item.innerHTML = `
            <img src="${thumbnail}" 
                 alt="${folder.name}"
                 onerror="this.src='/img/folder-placeholder.png'">
            <div class="folder-info">
                <p class="folder-name">${folder.name}</p>
            </div>
        `;
        
        container.appendChild(item);
    });
}

function addItemToFolderSave(folderId, isNewFolder = false) {
    fetch(`/folders/${folderId}/items`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            item_type: currentSaveItemType,
            item_id: currentSaveItemId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#saveFolderModal').modal('hide');
            
            const btn = document.querySelector(`.favorite-heart-btn[data-type="${currentSaveItemType}"][data-id="${currentSaveItemId}"]`);
            if (btn) {
                btn.querySelector('.heart-outline').style.display = 'none';
                btn.querySelector('.heart-filled').style.display = 'block';
                btn.setAttribute('data-favorited', 'true');
            }
            
            resetCreateFolderSteps();
            showToast('Guardado en favoritos');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al guardar el item');
    });
}

function resetCreateFolderSteps() {
    document.getElementById('createFolderStep1').style.display = 'block';
    document.getElementById('createFolderStep1').style.opacity = '1';
    document.getElementById('createFolderStep2').style.display = 'none';
    document.getElementById('createFolderStep2').style.opacity = '0';
    document.getElementById('createFolderStep3').style.display = 'none';
    document.getElementById('createFolderStep3').style.opacity = '0';
    document.getElementById('newFolderNameInput').value = '';
}

        function checkFavoritedItems() {
            document.querySelectorAll('.favorite-heart-btn').forEach(btn => {
                const type = btn.getAttribute('data-type');
                const id = btn.getAttribute('data-id');
                
                fetch(`/api/check-favorited/${type}/${id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.favorited) {
                            btn.querySelector('.heart-outline').style.display = 'none';
                            btn.querySelector('.heart-filled').style.display = 'block';
                            btn.setAttribute('data-favorited', 'true');
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'alert alert-success';
            toast.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);';
            toast.textContent = message;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
	</script>
    @stack('scripts')
</body>

</html>
