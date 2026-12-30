@extends('layouts.apppage')
@section('title', 'Blog')

@section('content')
<div id="tabs" class="my-5">
    <div class="px-[26px] mx-auto mb-5 px-4 lg:px-0">
        <ul class="nav nav-tabs d-flex align-items-center justify-content-between border-0" role="tablist" style="gap: 24px;">
            <li class="nav-item flex-fill">
                <a class="nav-link active" data-tab="tabs-1" href="#tabs-1" role="tab">Notas</a>
            </li>
            <li class="nav-item flex-fill">
                <a class="nav-link" data-tab="tabs-2" href="#tabs-2" role="tab">Agenda</a>
            </li>
            <li class="nav-item flex-fill">
                <a class="nav-link" data-tab="tabs-3" href="#tabs-3" role="tab">Videos</a>
            </li>
            <li class="nav-item flex-fill">
                <a class="nav-link" data-tab="tabs-4" href="#tabs-4" role="tab">Academia</a>
            </li>
        </ul>
    </div>

    <div>
        <div class="tab-pane active" id="tabs-1">
            @include('components.page.blog.nota')
        </div>
        <div class="tab-pane" id="tabs-2">
            @include('components.page.blog.agenda')
        </div>
        <div class="tab-pane" id="tabs-3">
            @include('components.page.blog.videos')
        </div>
        <div class="tab-pane" id="tabs-4">
            @include('components.page.blog.academia')
            @include('components.page.blog.glosario')
        </div>
    </div>
</div>

<div class="modal fade" id="ModalNota" tabindex="-1" aria-labelledby="ModalNotaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable nota-modal-dialog">
        <div class="modal-content">
            <div class="text-end">
                <button type="button" class="btn d-inline-block me-3 mt-3" data-bs-dismiss="modal">x</button>
            </div>
            <div class="modal-body">
                <div class="modal-header flex-column border-0">
                    <div class="bg-gray-1 mt-4 py-4 px-5 text-center w-100">
                        <h2 class="modal-title fs-5" id="tituloModal" style="font-size: 40px !important; line-height: 40px;"></h2>
                    </div>
                </div>
                <div class="mx-auto" id="contentModal" style="width: 90%;">
                    parrafo
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .nota-modal-dialog {
        min-width: 800px;
    }

    @media (max-width: 850px) {
        .nota-modal-dialog {
            min-width: unset;
            width: 95vw;
            margin: 0.5rem auto;
        }

        #tituloModal {
            font-size: 24px !important;
            line-height: 1.3 !important;
        }

        #ModalNota .bg-gray-1 {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        #ModalNota #contentModal {
            width: 100% !important;
        }
    }

    .nav-tabs {
        border-bottom: 2px solid #e0e0e0;
        display: flex;
        padding: 0;
        margin: 0;
    }

    .nav-item {
        list-style: none;
    }

    .nav-tabs .nav-link {
        width: 100%;
        height: 73px;
        border-radius: 5px;
        background: #F7F7F7;
        color: #757575;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        display: flex;
        justify-content: center;
        align-items: center;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .nav-tabs .nav-link:hover {
        border-color: transparent;
        color: #BC6935;
        background: #efefef;
    }

    .nav-tabs .nav-link.active {
        background: #D9D9D9 !important;
        color: #000 !important;
        font-weight: 300;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        height: 73px !important;
    }

    .tab-pane {
        display: none;
    }

    .tab-pane.active {
        display: block;
    }

    .img-muestra {
        object-fit: contain;
        width: 70px !important;
        height: 70px;
        border: 1px solid #D9D9D9;
        border-radius: 6px;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
    $(document).ready(function() {
        const tabLinks = $('.nav-tabs .nav-link');
        const tabPanes = $('.tab-pane');

        tabLinks.on('click', function(e) {
            e.preventDefault();
            const targetTab = $(this).attr('data-tab');

            tabLinks.removeClass('active');
            tabPanes.removeClass('active');

            $(this).addClass('active');
            $('#' + targetTab).addClass('active');

            history.pushState(null, null, '#' + targetTab);
        });

        const hash = window.location.hash.substring(1);
        if (hash) {
            const targetLink = $(`[data-tab="${hash}"]`);
            if (targetLink.length) {
                targetLink.trigger('click');
            }
        }
    });

    function modalContent(blog, contents) {
        let texto = ''
        const altNota = String(blog.content1 || 'Blog Idea Iluminación').replace(/"/g, '&quot;')
        if (blog.img2)
            texto += `<img alt="${altNota}" src="${blog.img2}" class="img-fluid d-block mb-5" style="object-fit:cover; height:257px;">`

        texto += `<div class="mb-3 p-4" style="background-color: #F7F7F7; border-radius:5px;">`

        contents.forEach(element => {
            texto += `<div class="mb-3 contenidoblog">`
            texto += `${element.content1}`
            if (element.img1)
                texto += `<img alt="${altNota}" src="${element.img1}" class="img-fluid d-block my-4 mx-auto" style="object-fit:cover; width: 90% !important;">`
            texto += `</div>`
        });

        texto += `</div>`
        $('#tituloModal').text(blog.content3)
        $('#contentModal').html(`${texto}`)
    }
</script>

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    'itc': ['ITC Avant Garde', 'sans-serif'],
                }
            }
        }
    }
</script>
@endpush