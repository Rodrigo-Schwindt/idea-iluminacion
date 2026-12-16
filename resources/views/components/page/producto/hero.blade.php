@if($category && $category->category_banner)
<section class="prod-hero-section">
    <img
        src="{{ asset($category->category_banner) }}"
        alt="{{ $category->category_title }}"
        class="prod-hero-img"
    >

    <div class="prod-hero-content">
        @if($category->category_title)
            <h1 class="prod-hero-title font-montserrat">{{ $category->category_title }}</h1>
        @endif

        @if($category->category_description)
            <div class="prod-hero-desc note-editable font-montserrat">
                {!! $category->category_description !!}
            </div>
        @endif

        <a href="#ver-codigos" onclick="event.preventDefault(); const el = document.getElementById('ver-codigos'); window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });" class="prod-hero-btn font-montserrat">
            Ver códigos
        </a>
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

.prod-hero-section {
    position: relative;
    width: 100%;
    max-width: 100%;
    height: calc(100vh - 110px);
    height: calc(100dvh - 110px);
    min-height: 480px;
    margin: 0;
    padding: 0 !important;
    overflow: hidden;
    background: #111;
}

.prod-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}

.prod-hero-section::after {
    content: '';
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.72) 0%, rgba(0, 0, 0, 0.32) 38%, rgba(0, 0, 0, 0) 68%);
}

.prod-hero-content {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 2;
    padding: 0 60px 56px;
    color: #fff;
}

.prod-hero-title {
    font-size: clamp(40px, 6.2vw, 96px);
    font-weight: 400;
    line-height: 1.02;
    letter-spacing: -0.02em;
    color: #fff;
    margin: 0 0 14px;
}

.prod-hero-desc {
    max-width: 560px;
}

.prod-hero-desc,
.prod-hero-desc p,
.prod-hero-desc p span,
.prod-hero-desc div,
.prod-hero-desc span {
    color: #fff !important;
    font-size: 15px !important;
    line-height: 24px !important;
    margin: 0 !important;
}

.prod-hero-desc p + p {
    margin-top: 8px !important;
}

.prod-hero-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: 28px;
    padding: 12px 32px;
    border: 1px solid #fff;
    border-radius: 999px;
    background: transparent;
    color: #fff;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}

.prod-hero-btn:hover {
    background: #fff;
    color: #111;
}

@media (max-width: 1199px) {
    .prod-hero-content {
        padding: 0 32px 44px;
    }
}

@media (max-width: 767px) {
    .prod-hero-section {
        min-height: 420px;
    }

    .prod-hero-content {
        padding: 0 20px 36px;
    }

    .prod-hero-title {
        font-size: clamp(34px, 11vw, 52px);
        margin-bottom: 10px;
    }

    .prod-hero-desc,
    .prod-hero-desc p,
    .prod-hero-desc p span,
    .prod-hero-desc div,
    .prod-hero-desc span {
        font-size: 14px !important;
        line-height: 22px !important;
    }

    .prod-hero-btn {
        margin-top: 22px;
        padding: 11px 28px;
    }
}
</style>
