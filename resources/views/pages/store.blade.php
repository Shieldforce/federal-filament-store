@php
    $storeTitle = config('federal-filament-store.store_title') ?: 'Produtos personalizados para a sua marca';
    $storeSubtitle = config('federal-filament-store.store_subtitle')
        ?: 'Escolha o produto, envie a sua arte e acompanhe o pedido até a entrega.';
    $products = $this->paginatedProducts;
    $placeholder = asset('vendor/federal-filament-store/files/not-products-image.png');
    $priceOptions = [
        2 => 'Até R$ 100',
        3 => 'R$ 101 a R$ 500',
        4 => 'R$ 501 a R$ 1.000',
        5 => 'R$ 1.001 a R$ 5.000',
        6 => 'Acima de R$ 5.000',
    ];
@endphp

<x-filament::page class="!max-w-full">
    @include('federal-filament-store::partials.styles')

    <div class="ffs">
        <section class="ffs-hero">
            <span class="ffs-eyebrow">Loja</span>
            <h1>{{ $storeTitle }}</h1>
            <p>{{ $storeSubtitle }}</p>

            <label class="ffs-search">
                <x-heroicon-o-magnifying-glass />
                <input
                    type="search"
                    placeholder="Buscar por nome ou código"
                    wire:model.live.debounce.400ms="search"
                    aria-label="Buscar produtos"
                >
            </label>
        </section>

        <div class="ffs-toolbar">
            <div class="ffs-chips" role="group" aria-label="Categorias">
                <button
                    type="button"
                    class="ffs-chip {{ blank($selectedCategory) ? 'is-active' : '' }}"
                    wire:click="$set('selectedCategory', null)"
                >Todos</button>

                @foreach ($productsCategories as $category)
                    <button
                        type="button"
                        class="ffs-chip {{ $selectedCategory === $category['uuid'] ? 'is-active' : '' }}"
                        wire:click="$set('selectedCategory', '{{ $category['uuid'] }}')"
                    >{{ $category['name'] }}</button>
                @endforeach
            </div>

            <div class="ffs-toolbar-end">
                <span>
                    {{ $products->total() }} {{ $products->total() === 1 ? 'produto' : 'produtos' }}
                </span>
                <select class="ffs-select" wire:model.live="price_range" aria-label="Faixa de preço">
                    <option value="">Qualquer preço</option>
                    @foreach ($priceOptions as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                @if (filled($search) || filled($selectedCategory) || filled($price_range))
                    <button type="button" class="ffs-link-btn" wire:click="clearFilters">Limpar filtros</button>
                @endif
            </div>
        </div>

        @if ($products->count())
            <div class="ffs-grid">
                @foreach ($products as $product)
                    @php
                        $image = $product['image'] ? asset("storage/{$product['image']}") : $placeholder;
                        $category = $product['categories'][0]['name'] ?? null;
                        $minAmount = (int) ($product['min_amount'] ?? 0);
                    @endphp

                    <a
                        class="ffs-card"
                        href="/admin/ffs-product/{{ $product['uuid'] }}"
                        wire:key="p-{{ $product['uuid'] }}"
                    >
                        <div class="ffs-card-media">
                            <img src="{{ $image }}" alt="{{ $product['name'] }}" loading="lazy">
                            @if ($category)
                                <span class="ffs-tag">{{ $category }}</span>
                            @endif
                        </div>

                        <div class="ffs-card-body">
                            <h3 class="ffs-card-title" title="{{ $product['name'] }}">{{ $product['name'] }}</h3>
                            @if ($product['code'])
                                <span class="ffs-card-code">Código {{ $product['code'] }}</span>
                            @endif

                            <div class="ffs-card-foot">
                                <div>
                                    <span class="ffs-price-label">A partir de</span>
                                    <span class="ffs-price">
                                        R$ {{ number_format((float) $product['price'], 2, ',', '.') }}
                                        <small>/un</small>
                                    </span>
                                    @if ($minAmount > 1)
                                        <div class="ffs-min">Pedido mínimo: {{ $minAmount }} un</div>
                                    @endif
                                </div>
                                <span class="ffs-btn ffs-btn-dark ffs-btn-sm">
                                    Ver
                                    <x-heroicon-m-arrow-right />
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="ffs-pagination">
                    <x-filament::pagination :paginator="$products" />
                </div>
            @endif
        @else
            <div class="ffs-empty">
                <div class="ffs-empty-icon"><x-heroicon-o-magnifying-glass /></div>
                <h3>Nenhum produto encontrado</h3>
                <p>Tente outra palavra ou limpe os filtros para ver todos os produtos.</p>
                <button type="button" class="ffs-btn ffs-btn-ghost" wire:click="clearFilters">Limpar filtros</button>
            </div>
        @endif
    </div>
</x-filament::page>
