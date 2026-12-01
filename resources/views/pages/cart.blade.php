@php
    $items = $this->items;
    $count = collect($items)->sum(fn ($item) => (int) ($item['amount'] ?? 0));
    $placeholder = asset('vendor/federal-filament-store/files/not-products-image.png');
    $money = fn ($value) => 'R$ '.number_format((float) $value, 2, ',', '.');
@endphp

<x-filament::page class="!max-w-full">
    @include('federal-filament-store::partials.styles')

    <div class="ffs">
        <nav class="ffs-crumbs" aria-label="Navegação">
            <a href="/admin/ffs-store">Loja</a>
            <x-heroicon-m-chevron-right style="width: 1rem; height: 1rem;" />
            <span>Carrinho</span>
        </nav>

        @if (count($items))
            <div class="ffs-cart">
                <section>
                    <div class="ffs-cart-head">
                        <h1>Seu carrinho</h1>
                        <span class="ffs-muted">{{ count($items) }} {{ count($items) === 1 ? 'item' : 'itens' }}</span>
                    </div>

                    <div class="ffs-items">
                        @foreach ($items as $item)
                            @php
                                $data = $item['data_product'] ?? [];
                                $image = filled($data['image'] ?? null) ? asset("storage/{$data['image']}") : $placeholder;
                                $files = count($data['files'] ?? []);
                            @endphp

                            <article class="ffs-item" wire:key="item-{{ $item['uuid'] }}">
                                <div class="ffs-item-media">
                                    <img src="{{ $image }}" alt="{{ $item['name'] }}" loading="lazy">
                                </div>

                                <div>
                                    <div class="ffs-item-top">
                                        <h3>{{ $item['name'] }}</h3>
                                        <button
                                            type="button"
                                            class="ffs-remove"
                                            title="Remover do carrinho"
                                            aria-label="Remover {{ $item['name'] }} do carrinho"
                                            x-data
                                            x-on:click="ffsConfirm({
                                                title: 'Remover do carrinho?',
                                                text: @js($item['name']),
                                                confirmText: 'Remover',
                                            }).then(ok => ok && $wire.removeItem(@js($item['uuid'])))"
                                        ><x-heroicon-o-trash /></button>
                                    </div>

                                    <div class="ffs-item-meta">
                                        @if (filled($data['color'] ?? null))
                                            <span><i class="ffs-dot" style="background: {{ $data['color'] }}"></i>Cor escolhida</span>
                                        @endif
                                        @if ($files)
                                            <span>{{ $files }} {{ $files === 1 ? 'arte enviada' : 'artes enviadas' }}</span>
                                        @endif
                                    </div>

                                    <div class="ffs-item-bottom">
                                        <span class="ffs-muted" style="font-size: .9rem;">
                                            {{ (int) $item['amount'] }} un × {{ $money($item['price']) }}
                                        </span>
                                        <span class="ffs-line-total">{{ $money($item['price'] * $item['amount']) }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <a href="/admin/ffs-store" class="ffs-btn ffs-btn-ghost" style="margin-top: 1.25rem;">
                        <x-heroicon-m-arrow-left />
                        Continuar comprando
                    </a>
                </section>

                <aside class="ffs-panel ffs-summary">
                    <h2 style="font-size: 1.15rem; font-weight: 750;">Resumo do pedido</h2>

                    <div style="margin-top: 1rem;">
                        <div class="ffs-summary-row">
                            <span>Produtos ({{ $count }} un)</span>
                            <span>{{ $money($this->totalPrice) }}</span>
                        </div>
                    </div>

                    <hr class="ffs-divider">

                    <div class="ffs-summary-total">
                        <span style="font-weight: 600;">Total</span>
                        <strong>{{ $money($this->totalPrice) }}</strong>
                    </div>

                    <hr class="ffs-divider">

                    <form wire:submit="submit">
                        {{ $this->form }}

                        <button
                            type="submit"
                            class="ffs-btn ffs-btn-primary ffs-btn-block"
                            style="margin-top: 1.25rem;"
                            wire:loading.attr="disabled"
                            wire:target="submit"
                        >
                            <span wire:loading.remove wire:target="submit">Ir para o pagamento</span>
                            <span wire:loading wire:target="submit">Processando...</span>
                            <x-heroicon-m-arrow-right wire:loading.remove wire:target="submit" />
                        </button>
                    </form>

                    <div class="ffs-secure">
                        <x-heroicon-o-lock-closed />
                        Pagamento seguro por PIX, boleto ou cartão
                    </div>
                </aside>
            </div>
        @else
            <div class="ffs-empty" style="margin-top: 1rem;">
                <div class="ffs-empty-icon"><x-heroicon-o-shopping-cart /></div>
                <h3>Seu carrinho está vazio</h3>
                <p>Escolha um produto na loja, envie a sua arte e ele aparece aqui.</p>
                <a href="/admin/ffs-store" class="ffs-btn ffs-btn-primary">
                    Ver produtos
                    <x-heroicon-m-arrow-right />
                </a>
            </div>
        @endif
    </div>
</x-filament::page>
