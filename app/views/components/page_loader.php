<!-- app/views/components/page_loader.php -->
<div id="page-loader" class="fixed inset-0 z-[10000] flex items-center justify-center bg-[#0A101D] transition-opacity duration-700">
    <div class="relative max-w-fit flex flex-col items-center">
        <!-- Contenedor del Logo con animación de escaneo adaptada -->
        <div class="relative group">
            <img src="img/logo_unac.png" alt="UNAC Logo" class="h-20 sm:h-24 w-auto animate-cut transition-all duration-1000 ease-[cubic-bezier(0.175,0.885,0.32,1.275)]">
            
            <!-- Barras de Escaneo (Scan effect) con el color de acento institucional -->
            <div class="absolute w-full h-[8px] rounded bg-accent/30 top-0 left-0 z-0 blur-[12px] animate-scan transition-all duration-1000 ease-[cubic-bezier(0.175,0.885,0.32,1.275)]"></div>
            <div class="absolute w-full h-[4px] rounded bg-accent top-0 left-0 z-[1] opacity-90 animate-scan transition-all duration-1000 ease-[cubic-bezier(0.175,0.885,0.32,1.275)] shadow-[0_0_15px_rgba(255,193,7,0.5)]"></div>
        </div>
        
        <!-- Branding Inferior -->
        <div class="mt-10 flex flex-col items-center gap-2">
            <h2 class="text-white font-black tracking-[0.5em] text-[10px] sm:text-xs uppercase opacity-40">UNAC</h2>
            <div class="h-px w-12 bg-gradient-to-r from-transparent via-accent/40 to-transparent"></div>
            <p class="text-[8px] text-white/20 tracking-[0.3em] font-light uppercase">Escuela de Posgrado</p>
        </div>
    </div>
</div>

<script>
    // Bloqueo de scroll preventivo (Nativo)
    document.documentElement.style.overflow = 'hidden';
    document.body.style.overflow = 'hidden';

    window.addEventListener('load', () => {
        const loader = document.getElementById('page-loader');
        if (loader) {
            setTimeout(() => {
                loader.classList.add('opacity-0');
                loader.classList.add('pointer-events-none');
                
                // Restauración de scroll (Nativo + Lenis si existe)
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
                
                if (window.lenis) {
                    window.lenis.start();
                }

                setTimeout(() => {
                    loader.style.display = 'none';
                }, 700);
            }, 800);
        }
    });

    // Fallback: Si Lenis se inicializa mientras el loader está activo, lo pausamos
    const checkLenis = setInterval(() => {
        const loader = document.getElementById('page-loader');
        if (window.lenis && loader && !loader.classList.contains('opacity-0')) {
            window.lenis.stop();
        } else if (window.lenis) {
            clearInterval(checkLenis);
        }
    }, 100);
</script>
