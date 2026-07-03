@if($category && $category->category_banner)
<section class="prod-hero-section relative w-full bg-[#C5C5C5] overflow-hidden min-h-[420px] xl:h-auto">
    <div class="flex h-full">
<div class="absolute inset-0 z-[3] flex items-center xl:static xl:z-auto xl:w-1/2 xl:h-full">
   <div class="w-full px-6 xl:px-0 lg:mt-[60px] min-[1420px]:mt-[160px]">
        <div class="prod-hero-inner flex flex-col min-h-[240px] lg:min-h-[280px] w-full  xl:ml-auto xl:mr-0 xl:pr-[40px] xl:pl-[73px]">
            
            @if($category->category_title)
                <h1 class="prod-hero-title font-montserrat max-[1275px]:text-white text-[28px] xl:text-[40px] 2xl:text-[48px] font-semibold mb-3 xl:mb-[24px] min-[1276px]:text-black">
                    {{ $category->category_title }}
                </h1>
            @endif

            @if($category->category_description)
            <div class="note-editable">
                <div class="font-montserrat leading-[26px] max-[500px]:max-w-[360px] mb-[32px] text-black xl:text-[#111] max-w-[480px] w-full break-words">
                    {!! $category->category_description !!}
                </div>
            </div>
            @endif

            <div class="flex-col items-end mt-auto mb-4">
                <a href="#ver-codigos" onclick="event.preventDefault(); const el = document.getElementById('ver-codigos'); window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });" class=" items-center justify-center bg-[#5A5A5A] hover:bg-[#3F3F3F] text-white font-montserrat text-[14px] font-medium px-[28px] py-[12px] rounded-full transition no-underline">
                    Ver códigos
                </a>
            </div>
        </div>
    </div>
</div>

        <div class="prod-hero-img-col absolute inset-0 z-[1] xl:static xl:z-auto xl:w-1/2 xl:h-full">
            <img
                src="{{ asset($category->category_banner) }}"
                alt="{{ $category->category_title }}"
                class="w-full h-full object-cover object-center"
            >
        </div>
    </div>
</section>
@endif

<style>
.note-editable h1, .note-editable h1 span { font-size: 48px !important; margin: 0.67em 0 !important; line-height: 1.2 !important; }
.note-editable h2, .note-editable h2 span { font-size: 40px !important; margin: 0.75em 0 !important; line-height: 1.2 !important; }
.note-editable h3, .note-editable h3 span { font-size: 32px !important; margin: 0.83em 0 !important; line-height: 1.3 !important; }
.note-editable h4, .note-editable h4 span { font-size: 28px !important; margin: 1em 0 !important; line-height: 1.3 !important; }
.note-editable h5, .note-editable h5 span { font-size: 24px !important; margin: 1.2em 0 !important; line-height: 1.4 !important; }
.note-editable h6, .note-editable h6 span { font-size: 16px !important; margin: 1.4em 0 !important; line-height: 1.4 !important; }
.note-editable p, .note-editable p span { font-size: 16px !important; margin-bottom: 1rem !important; }

@media (max-width: 1279px) {
    .prod-hero-section::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 2;
        pointer-events: none;
    }
    .prod-hero-inner .note-editable,
    .prod-hero-inner .note-editable p,
    .prod-hero-inner .note-editable p span,
    .prod-hero-inner .note-editable div {
        color: #fff !important;
    }
}
</style>
