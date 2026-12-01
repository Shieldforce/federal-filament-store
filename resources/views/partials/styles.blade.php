{{--
    Estilo da loja. Autocontido: não depende do Tailwind do sistema onde o plugin
    está instalado. A cor de destaque vem de FederalFilamentStorePlugin::color();
    sem ela, usa a cor primária do painel (--primary-*).
--}}
@php
    $ffsPalette = config('federal-filament-store.palette');
    $ffsShades = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];
@endphp
@once
<style>
    .ffs {
        @foreach ($ffsShades as $shade)
            --ffs-{{ $shade }}: {{ $ffsPalette[$shade] ?? "var(--primary-{$shade})" }};
        @endforeach
        {{-- Com cor própria, os componentes do Filament dentro da loja (campos, toggles) seguem a mesma cor. --}}
        @if ($ffsPalette)
            @foreach ($ffsShades as $shade)
                --primary-{{ $shade }}: {{ $ffsPalette[$shade] }};
            @endforeach
        @endif
        --ffs-surface: #ffffff;
        --ffs-muted-surface: #f6f6f7;
        --ffs-border: rgba(15, 15, 20, .08);
        --ffs-text: #17171c;
        --ffs-text-soft: #5f6170;
        --ffs-shadow: 0 1px 2px rgba(15, 15, 20, .06), 0 8px 24px -12px rgba(15, 15, 20, .18);
        --ffs-shadow-hover: 0 2px 4px rgba(15, 15, 20, .06), 0 18px 40px -16px rgba(15, 15, 20, .32);
        color: var(--ffs-text);
        font-feature-settings: "tnum" 0;
    }

    .dark .ffs {
        --ffs-surface: #17171b;
        --ffs-muted-surface: #1f1f25;
        --ffs-border: rgba(255, 255, 255, .08);
        --ffs-text: #f4f4f6;
        --ffs-text-soft: #a1a3b0;
        --ffs-shadow: 0 1px 2px rgba(0, 0, 0, .4), 0 8px 24px -12px rgba(0, 0, 0, .6);
        --ffs-shadow-hover: 0 2px 4px rgba(0, 0, 0, .4), 0 18px 40px -16px rgba(0, 0, 0, .8);
    }

    .ffs *, .ffs *::before, .ffs *::after { box-sizing: border-box; }
    .ffs a { color: inherit; text-decoration: none; }
    .ffs img { display: block; max-width: 100%; }

    /* ---------- Cabeçalho (hero) ---------- */
    .ffs-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.5rem;
        padding: clamp(1.75rem, 4vw, 3.25rem);
        background:
            radial-gradient(60% 120% at 100% 0%, rgba(var(--ffs-500), .45) 0%, transparent 60%),
            radial-gradient(50% 90% at 0% 100%, rgba(var(--ffs-700), .35) 0%, transparent 60%),
            linear-gradient(135deg, #0c0c0f 0%, #1b1b22 100%);
        color: #fff;
        box-shadow: var(--ffs-shadow);
    }
    .ffs-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, .07) 1px, transparent 1px);
        background-size: 18px 18px;
        mask-image: linear-gradient(180deg, rgba(0, 0, 0, .8), transparent);
        pointer-events: none;
    }
    .ffs-hero > * { position: relative; z-index: 1; }
    .ffs-eyebrow {
        display: inline-flex; align-items: center; gap: .5rem;
        font-size: .75rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase;
        color: rgb(var(--ffs-300));
    }
    .ffs-eyebrow::before {
        content: ""; width: 1.5rem; height: 2px; border-radius: 2px; background: rgb(var(--ffs-400));
    }
    .ffs-hero h1 {
        margin: .75rem 0 .5rem;
        font-size: clamp(1.75rem, 3.6vw, 2.75rem);
        line-height: 1.1;
        font-weight: 800;
        letter-spacing: -.02em;
        max-width: 22ch;
    }
    .ffs-hero p { margin: 0; color: rgba(255, 255, 255, .72); max-width: 56ch; font-size: 1.02rem; }

    .ffs-search {
        margin-top: 1.5rem;
        display: flex; align-items: center; gap: .75rem;
        max-width: 560px;
        padding: .35rem .35rem .35rem 1rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, .5);
    }
    .ffs-search svg { width: 1.25rem; height: 1.25rem; color: #6b6d7a; flex: none; }
    .ffs-search input {
        flex: 1; min-width: 0; border: 0; outline: 0; background: transparent;
        font-size: 1rem; color: #17171c; padding: .6rem 0;
    }
    .ffs-search input:focus { box-shadow: none; }

    /* ---------- Barra de filtros ---------- */
    .ffs-toolbar {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;
        margin: 1.75rem 0 1.25rem;
    }
    .ffs-chips { display: flex; flex-wrap: wrap; gap: .5rem; }
    .ffs-chip {
        appearance: none; cursor: pointer;
        border: 1px solid var(--ffs-border);
        background: var(--ffs-surface);
        color: var(--ffs-text);
        padding: .5rem 1rem;
        border-radius: 999px;
        font-size: .875rem; font-weight: 500;
        transition: all .15s ease;
    }
    .ffs-chip:hover { border-color: rgba(var(--ffs-500), .6); color: rgb(var(--ffs-600)); }
    .ffs-chip.is-active {
        background: rgb(var(--ffs-500)); border-color: rgb(var(--ffs-500)); color: #fff;
        box-shadow: 0 6px 16px -8px rgba(var(--ffs-500), .9);
    }
    .ffs-toolbar-end { display: flex; align-items: center; gap: .75rem; color: var(--ffs-text-soft); font-size: .875rem; }
    .ffs-select {
        appearance: none; cursor: pointer;
        border: 1px solid var(--ffs-border); background-color: var(--ffs-surface); color: var(--ffs-text);
        border-radius: .75rem; padding: .55rem 2.25rem .55rem .9rem; font-size: .875rem;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%236b6d7a'%3E%3Cpath d='M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4z'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right .7rem center; background-size: 1rem;
    }
    .ffs-link-btn {
        appearance: none; border: 0; background: none; cursor: pointer;
        color: rgb(var(--ffs-600)); font-weight: 600; font-size: .875rem;
    }
    .ffs-link-btn:hover { text-decoration: underline; }

    /* ---------- Grade de produtos ---------- */
    .ffs-grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fill, minmax(min(100%, 250px), 1fr)); }
    .ffs-card {
        display: flex; flex-direction: column;
        background: var(--ffs-surface);
        border: 1px solid var(--ffs-border);
        border-radius: 1.25rem;
        overflow: hidden;
        box-shadow: var(--ffs-shadow);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        cursor: pointer;
    }
    .ffs-card:hover { transform: translateY(-4px); box-shadow: var(--ffs-shadow-hover); border-color: rgba(var(--ffs-500), .35); }
    .ffs-card-media { position: relative; aspect-ratio: 4 / 3; background: var(--ffs-muted-surface); overflow: hidden; }
    .ffs-card-media img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
    .ffs-card:hover .ffs-card-media img { transform: scale(1.05); }
    .ffs-tag {
        position: absolute; top: .75rem; left: .75rem;
        background: rgba(12, 12, 15, .78); color: #fff; backdrop-filter: blur(6px);
        font-size: .7rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase;
        padding: .3rem .6rem; border-radius: 999px;
    }
    .ffs-card-body { display: flex; flex-direction: column; gap: .35rem; padding: 1rem 1.1rem 1.15rem; flex: 1; }
    .ffs-card-title {
        margin: 0; font-size: 1.02rem; font-weight: 700; line-height: 1.3;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .ffs-card-code { font-size: .78rem; color: var(--ffs-text-soft); }
    .ffs-card-foot { margin-top: auto; padding-top: .75rem; display: flex; align-items: flex-end; justify-content: space-between; gap: .75rem; }
    .ffs-price-label { display: block; font-size: .72rem; color: var(--ffs-text-soft); }
    .ffs-price { font-size: 1.25rem; font-weight: 800; letter-spacing: -.01em; color: var(--ffs-text); }
    .ffs-price small { font-size: .75rem; font-weight: 500; color: var(--ffs-text-soft); }
    .ffs-min { font-size: .74rem; color: var(--ffs-text-soft); }

    /* ---------- Botões ---------- */
    .ffs-btn {
        appearance: none; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        border-radius: .85rem; border: 1px solid transparent;
        padding: .7rem 1.15rem; font-size: .9rem; font-weight: 650; line-height: 1.1;
        transition: all .15s ease; white-space: nowrap;
    }
    .ffs-btn svg { width: 1.1rem; height: 1.1rem; }
    .ffs-btn-primary { background: rgb(var(--ffs-500)); color: #fff; box-shadow: 0 8px 20px -10px rgba(var(--ffs-600), .9); }
    .ffs-btn-primary:hover { background: rgb(var(--ffs-600)); }
    .ffs-btn-dark { background: #17171c; color: #fff; }
    .dark .ffs-btn-dark { background: #f4f4f6; color: #17171c; }
    .ffs-btn-dark:hover { opacity: .9; }
    .ffs-btn-ghost { background: transparent; color: var(--ffs-text); border-color: var(--ffs-border); }
    .ffs-btn-ghost:hover { border-color: rgba(var(--ffs-500), .6); color: rgb(var(--ffs-600)); }
    .ffs-btn-block { width: 100%; padding-top: .9rem; padding-bottom: .9rem; font-size: .98rem; }
    .ffs-btn-sm { padding: .5rem .85rem; font-size: .82rem; border-radius: .7rem; }
    .ffs-btn[disabled] { opacity: .55; cursor: not-allowed; }

    /* ---------- Caixas ---------- */
    .ffs-panel {
        background: var(--ffs-surface); border: 1px solid var(--ffs-border);
        border-radius: 1.25rem; box-shadow: var(--ffs-shadow); padding: 1.5rem;
    }
    .ffs-panel h2, .ffs-panel h3 { margin: 0; }
    .ffs-divider { height: 1px; background: var(--ffs-border); margin: 1.25rem 0; border: 0; }
    .ffs-muted { color: var(--ffs-text-soft); }

    .ffs-empty {
        display: flex; flex-direction: column; align-items: center; text-align: center; gap: .75rem;
        padding: 3.5rem 1.5rem; border: 1px dashed var(--ffs-border); border-radius: 1.25rem;
        background: var(--ffs-surface);
    }
    .ffs-empty-icon {
        width: 3.5rem; height: 3.5rem; border-radius: 1rem; display: grid; place-items: center;
        background: rgba(var(--ffs-500), .12); color: rgb(var(--ffs-600));
    }
    .ffs-empty-icon svg { width: 1.75rem; height: 1.75rem; }
    .ffs-empty h3 { margin: 0; font-size: 1.15rem; font-weight: 700; }
    .ffs-empty p { margin: 0; color: var(--ffs-text-soft); max-width: 40ch; }

    .ffs-pagination { margin-top: 1.75rem; }

    /* ---------- Página do produto ---------- */
    .ffs-crumbs { display: flex; align-items: center; gap: .5rem; font-size: .85rem; color: var(--ffs-text-soft); margin-bottom: 1.25rem; }
    .ffs-crumbs a:hover { color: rgb(var(--ffs-600)); }
    /* Celular: fotos, compra, descrição. Desktop: fotos e descrição à esquerda, compra fixa à direita. */
    .ffs-product {
        display: grid; gap: 1.5rem 2rem; align-items: start;
        grid-template-columns: minmax(0, 1fr);
        grid-template-areas: "gallery" "buy" "about";
    }
    .ffs-product-gallery { grid-area: gallery; }
    .ffs-product .ffs-buy { grid-area: buy; }
    .ffs-product-about { grid-area: about; }
    @media (min-width: 1024px) {
        .ffs-product {
            grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
            grid-template-areas: "gallery buy" "about buy";
        }
    }
    .ffs-gallery-main {
        position: relative; aspect-ratio: 1 / 1; border-radius: 1.5rem; overflow: hidden;
        background: var(--ffs-muted-surface); border: 1px solid var(--ffs-border);
    }
    .ffs-gallery-main img { width: 100%; height: 100%; object-fit: contain; }
    .ffs-gallery-nav {
        position: absolute; top: 50%; transform: translateY(-50%);
        width: 2.75rem; height: 2.75rem; border-radius: 999px; border: 0; cursor: pointer;
        display: grid; place-items: center;
        background: rgba(255, 255, 255, .92); color: #17171c; box-shadow: 0 6px 16px -6px rgba(0, 0, 0, .35);
        transition: transform .15s ease;
    }
    .ffs-gallery-nav:hover { transform: translateY(-50%) scale(1.06); }
    .ffs-gallery-nav svg { width: 1.2rem; height: 1.2rem; }
    .ffs-gallery-nav.prev { left: .9rem; }
    .ffs-gallery-nav.next { right: .9rem; }
    .ffs-gallery-count {
        position: absolute; bottom: .9rem; right: .9rem;
        background: rgba(12, 12, 15, .72); color: #fff; font-size: .75rem; font-weight: 600;
        padding: .3rem .65rem; border-radius: 999px;
    }
    .ffs-thumbs { display: flex; gap: .6rem; margin-top: .85rem; overflow-x: auto; padding-bottom: .25rem; scrollbar-width: thin; }
    .ffs-thumb {
        flex: none; width: 4.5rem; height: 4.5rem; border-radius: .85rem; overflow: hidden; cursor: pointer;
        border: 2px solid transparent; background: var(--ffs-muted-surface); padding: 0; opacity: .7;
        transition: all .15s ease;
    }
    .ffs-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .ffs-thumb:hover { opacity: 1; }
    .ffs-thumb.is-active { border-color: rgb(var(--ffs-500)); opacity: 1; }

    .ffs-buy { position: sticky; top: 5.5rem; }
    .ffs-buy h1 { margin: .35rem 0 .25rem; font-size: clamp(1.5rem, 2.4vw, 2rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.15; }
    .ffs-buy-price { display: flex; align-items: baseline; gap: .5rem; margin-top: 1rem; }
    .ffs-buy-price strong { font-size: 2rem; font-weight: 800; letter-spacing: -.02em; }
    .ffs-total {
        display: flex; align-items: center; justify-content: space-between;
        margin: 1.25rem 0; padding: 1rem 1.15rem; border-radius: 1rem;
        background: rgba(var(--ffs-500), .08); border: 1px solid rgba(var(--ffs-500), .22);
    }
    .ffs-total span { font-size: .85rem; color: var(--ffs-text-soft); }
    .ffs-total strong { font-size: 1.35rem; font-weight: 800; color: rgb(var(--ffs-700)); }
    .dark .ffs-total strong { color: rgb(var(--ffs-300)); }
    .ffs-actions { display: grid; gap: .7rem; margin-top: 1.25rem; }
    .ffs-perks { list-style: none; margin: 1.25rem 0 0; padding: 0; display: grid; gap: .6rem; }
    .ffs-perks li { display: flex; gap: .65rem; align-items: center; font-size: .85rem; color: var(--ffs-text-soft); }
    .ffs-perks svg { width: 1.15rem; height: 1.15rem; color: rgb(var(--ffs-500)); flex: none; }
    .ffs-description h2 { font-size: 1.15rem; font-weight: 750; margin: 0 0 .75rem; }
    .ffs-prose { color: var(--ffs-text-soft); line-height: 1.7; font-size: .98rem; }
    .ffs-prose p { margin: 0 0 .9rem; }

    /* Cores do produto (campo Radio do formulário) como amostras grandes */
    .ffs .color-radio {
        display: grid !important; gap: .75rem .6rem !important;
        grid-template-columns: repeat(auto-fill, minmax(4.25rem, 1fr)) !important;
    }
    .ffs .color-radio label { align-items: center; }
    .ffs .color-radio .color-swatch {
        width: 2rem !important; height: 2rem !important; border-radius: .6rem !important;
        border: 2px solid rgba(15, 15, 20, .12) !important; box-shadow: inset 0 0 0 2px rgba(255, 255, 255, .35);
    }

    /* ---------- Carrinho ---------- */
    .ffs-cart { display: grid; gap: 2rem; grid-template-columns: minmax(0, 1fr); align-items: start; }
    @media (min-width: 1024px) { .ffs-cart { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); } }
    .ffs-cart-head { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
    .ffs-cart-head h1 { margin: 0; font-size: clamp(1.6rem, 2.6vw, 2.1rem); font-weight: 800; letter-spacing: -.02em; }
    .ffs-items { display: grid; gap: .9rem; }
    .ffs-item {
        display: grid; grid-template-columns: 6.5rem minmax(0, 1fr); gap: 1.1rem;
        padding: 1rem; background: var(--ffs-surface); border: 1px solid var(--ffs-border);
        border-radius: 1.25rem; box-shadow: var(--ffs-shadow);
    }
    .ffs-item-media { width: 6.5rem; height: 6.5rem; border-radius: 1rem; overflow: hidden; background: var(--ffs-muted-surface); }
    .ffs-item-media img { width: 100%; height: 100%; object-fit: cover; }
    .ffs-item-top { display: flex; justify-content: space-between; gap: 1rem; align-items: flex-start; }
    .ffs-item-top h3 { margin: 0; font-size: 1rem; font-weight: 700; line-height: 1.3; }
    .ffs-item-meta { display: flex; flex-wrap: wrap; gap: .4rem .9rem; margin-top: .35rem; font-size: .8rem; color: var(--ffs-text-soft); }
    .ffs-dot { display: inline-block; width: .8rem; height: .8rem; border-radius: 999px; border: 1px solid rgba(15, 15, 20, .2); vertical-align: -1px; margin-right: .3rem; }
    .ffs-item-bottom { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-top: .9rem; flex-wrap: wrap; }
    .ffs-stepper { display: inline-flex; align-items: center; border: 1px solid var(--ffs-border); border-radius: 999px; overflow: hidden; }
    .ffs-stepper button {
        appearance: none; border: 0; background: transparent; color: var(--ffs-text); cursor: pointer;
        width: 2.25rem; height: 2.25rem; font-size: 1.1rem; display: grid; place-items: center;
    }
    .ffs-stepper button:hover { background: var(--ffs-muted-surface); }
    .ffs-stepper span { min-width: 2.75rem; text-align: center; font-weight: 700; font-size: .95rem; }
    .ffs-remove {
        appearance: none; border: 0; background: transparent; cursor: pointer; padding: .35rem; border-radius: .6rem;
        color: var(--ffs-text-soft); display: inline-flex;
    }
    .ffs-remove:hover { color: #dc2626; background: rgba(220, 38, 38, .08); }
    .ffs-remove svg { width: 1.15rem; height: 1.15rem; }
    .ffs-line-total { font-size: 1.1rem; font-weight: 800; }
    .ffs-summary { position: sticky; top: 5.5rem; }
    .ffs-summary-row { display: flex; justify-content: space-between; font-size: .92rem; color: var(--ffs-text-soft); margin: .4rem 0; }
    .ffs-summary-total { display: flex; justify-content: space-between; align-items: baseline; margin-top: .75rem; }
    .ffs-summary-total strong { font-size: 1.6rem; font-weight: 800; letter-spacing: -.02em; }
    .ffs-secure { display: flex; align-items: center; justify-content: center; gap: .4rem; margin-top: .85rem; font-size: .78rem; color: var(--ffs-text-soft); }
    .ffs-secure svg { width: 1rem; height: 1rem; }

    /* Formulários do Filament dentro dos cartões da loja */
    .ffs .fi-fo-field-wrp-label span { font-weight: 600; }
    .ffs .fi-fo-fieldset { border-radius: 1rem; }
</style>
@include('federal-filament-store::partials.confirm')

{{-- No celular o menu lateral do painel começa fechado (senão cobre a loja na primeira visita). --}}
<script>
    document.addEventListener('alpine:initialized', () => {
        if (window.innerWidth < 1024 && window.Alpine?.store('sidebar')?.isOpen) {
            window.Alpine.store('sidebar').close();
        }
    });
</script>
@endonce
