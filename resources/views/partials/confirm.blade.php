@once
{{--
    Confirmações da loja: sempre SweetAlert2, nunca o confirm() nativo do navegador.
    Usa o Swal do sistema se existir; senão carrega uma versão fixa do CDN.
    Uso (Alpine): ffsConfirm({ title, text, confirmText }).then(ok => ok && $wire.metodo())
--}}
<script>
    window.ffsConfirm = window.ffsConfirm || (() => {
        const src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js';
        let loading = null;
        const load = () => window.Swal
            ? Promise.resolve(window.Swal)
            : (loading ??= new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = src;
                script.onload = () => resolve(window.Swal);
                script.onerror = reject;
                document.head.appendChild(script);
            }));
        const accent = () => {
            const root = document.querySelector('.ffs') || document.documentElement;
            const rgb = getComputedStyle(root).getPropertyValue('--ffs-500').trim();
            return rgb ? `rgb(${rgb})` : undefined;
        };
        // Carrega cedo para o clique abrir na hora.
        window.addEventListener('load', () => load().catch(() => null));

        return (options = {}) => load()
            .then(Swal => Swal.fire({
                icon: options.icon || 'warning',
                title: options.title || 'Tem certeza?',
                text: options.text || '',
                showCancelButton: true,
                confirmButtonText: options.confirmText || 'Confirmar',
                cancelButtonText: options.cancelText || 'Cancelar',
                confirmButtonColor: accent(),
                reverseButtons: true,
                focusCancel: true,
            }))
            .then(result => Boolean(result.isConfirmed));
    })();
</script>
@endonce
