<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Loja' }}</title>
    {{-- Só os assets do Filament: não depende do build (Vite) do sistema hospedeiro. --}}
    @filamentStyles
    @livewireStyles
    <style>
        body { margin: 0; background: #f4f4f6; font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
        .ffs-external { max-width: 1280px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }
    </style>
</head>
<body>
<div class="ffs-external">
    {{ $slot }}
</div>
@livewireScripts
@filamentScripts
</body>
</html>
