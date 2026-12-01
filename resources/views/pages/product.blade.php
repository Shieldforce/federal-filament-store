@php
    $product = $this->product;
    $category = $product['categories'][0]['name'] ?? null;
    $minAmount = (int) ($this->productConfig->limit_min_amount ?? 1);
    $price = (float) ($product['price'] ?? 0);
@endphp

<x-filament::page class="!max-w-full">
    @include('federal-filament-store::partials.styles')

    <div class="ffs">
        <nav class="ffs-crumbs" aria-label="Navegação">
            <a href="/admin/ffs-store">Loja</a>
            <x-heroicon-m-chevron-right style="width: 1rem; height: 1rem;" />
            <span>{{ $product['name'] ?? 'Produto' }}</span>
        </nav>

        <div class="ffs-product">
            {{-- GALERIA --}}
            <div
                class="ffs-product-gallery"
                x-data="{ selected: 0, images: @js($this->images) }"
                x-on:keydown.left.window="selected = selected > 0 ? selected - 1 : images.length - 1"
                x-on:keydown.right.window="selected = selected < images.length - 1 ? selected + 1 : 0"
            >
                <div class="ffs-gallery-main">
                    <img :src="images[selected]" alt="{{ $product['name'] ?? '' }}">

                    <template x-if="images.length > 1">
                        <div>
                            <button
                                type="button"
                                class="ffs-gallery-nav prev"
                                aria-label="Imagem anterior"
                                x-on:click="selected = selected > 0 ? selected - 1 : images.length - 1"
                            ><x-heroicon-m-chevron-left /></button>
                            <button
                                type="button"
                                class="ffs-gallery-nav next"
                                aria-label="Próxima imagem"
                                x-on:click="selected = selected < images.length - 1 ? selected + 1 : 0"
                            ><x-heroicon-m-chevron-right /></button>
                            <span class="ffs-gallery-count" x-text="(selected + 1) + ' / ' + images.length"></span>
                        </div>
                    </template>
                </div>

                <div class="ffs-thumbs" x-show="images.length > 1">
                    <template x-for="(image, index) in images" :key="index">
                        <button
                            type="button"
                            class="ffs-thumb"
                            :class="{ 'is-active': selected === index }"
                            x-on:click="selected = index"
                            :aria-label="'Ver imagem ' + (index + 1)"
                        ><img :src="image" alt="" loading="lazy"></button>
                    </template>
                </div>

            </div>

            @if (filled($product['description'] ?? null))
                <div class="ffs-panel ffs-description ffs-product-about">
                    <h2>Sobre o produto</h2>
                    <div class="ffs-prose">{!! $product['description'] !!}</div>
                </div>
            @endif

            {{-- COMPRA --}}
            <aside class="ffs-panel ffs-buy">
                @if ($category)
                    <span class="ffs-eyebrow" style="color: rgb(var(--ffs-600));">{{ $category }}</span>
                @endif
                <h1>{{ $product['name'] ?? '' }}</h1>
                @if (filled($product['code'] ?? null))
                    <span class="ffs-muted" style="font-size: .85rem;">Código {{ $product['code'] }}</span>
                @endif

                <div class="ffs-buy-price">
                    <strong>R$ {{ number_format($price, 2, ',', '.') }}</strong>
                    <span class="ffs-muted">por unidade</span>
                </div>
                @if ($minAmount > 1)
                    <span class="ffs-muted" style="font-size: .85rem;">Pedido mínimo de {{ $minAmount }} unidades</span>
                @endif

                <hr class="ffs-divider">

                <form wire:submit="submit">
                    {{ $this->form }}

                    <div class="ffs-total">
                        <span>Total estimado</span>
                        <strong>
                            R$ {{ number_format((float) ($this->totalPrice ?? 0), 2, ',', '.') }}
                        </strong>
                    </div>

                    <div class="ffs-actions">
                        <button
                            type="submit"
                            class="ffs-btn ffs-btn-primary ffs-btn-block"
                            wire:click="$set('action', 'finish')"
                            wire:loading.attr="disabled"
                            wire:target="submit"
                        >
                            <x-heroicon-m-bolt />
                            Comprar agora
                        </button>
                        <button
                            type="submit"
                            class="ffs-btn ffs-btn-ghost ffs-btn-block"
                            wire:click="$set('action', 'addCart')"
                            wire:loading.attr="disabled"
                            wire:target="submit"
                        >
                            <x-heroicon-o-shopping-cart />
                            Adicionar ao carrinho
                        </button>
                    </div>
                </form>

                <ul class="ffs-perks">
                    <li><x-heroicon-o-sparkles /> Personalizado com a sua arte</li>
                    <li><x-heroicon-o-credit-card /> Pague com PIX, boleto ou cartão</li>
                    <li><x-heroicon-o-truck /> Acompanhe o pedido até a entrega</li>
                </ul>
            </aside>
        </div>
    </div>
</x-filament::page>

@push('scripts')
    <script>
        window.addEventListener('cart-updated', updateCartBadge);
        async function updateCartBadge() {
            const res = await fetch('/admin/cart-count');
            const count = await res.json();
            const badge = document.querySelector(
                '.fi-topbar-item a[href="/admin/ffs-cart"] .fi-badge .truncate'
            );
            if (badge) badge.textContent = count;
        }

        window.addEventListener('redirect-after-delay', redirectAfterDelay);
        function redirectAfterDelay() {
            setTimeout(() => {
                window.location.href = "/admin/ffs-store";
            }, 5000);
        }
    </script>
@endpush
