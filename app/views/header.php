<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postgrado UNAC</title>
    
    <!-- Tailwind CSS (CDN para arquitectura Flat-File requerida) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS Library CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Font Awesome 6.5.1 (Para Iconos de Redes Sociales actuales) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind Config Personalizada -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                    },
                    colors: {
                        dark: '#0f172a',    /* Slate 900 - Fondo base */
                        primary: '#1e293b', /* Slate 800 - Fondos sec. */
                        accent: '#FFC107',  /* Color institucional resalte */
                        hover: '#F59E0B'
                    },
                    keyframes: {
                        scan: {
                            '0%, 100%': { top: '0px' },
                            '25%, 75%': { top: '96px' }, // h-24 is 96px
                            '50%': { top: '0px' }
                        },
                        cut: {
                            '0%, 100%': { clipPath: 'inset(0 0 0 0)' },
                            '25%': { clipPath: 'inset(100% 0 0 0)' },
                            '50%': { clipPath: 'inset(0 0 100% 0)' }
                        }
                    },
                    animation: {
                        scan: 'scan 3s cubic-bezier(0.175, 0.885, 0.32, 1.275) infinite',
                        cut: 'cut 3s cubic-bezier(0.175, 0.885, 0.32, 1.275) infinite'
                    }
                }
            }
        }
    </script>
    
    <!-- Carga CSS Modular Abstraída -->
    <link rel="stylesheet" href="css/global.css">
    <?php 
    global $page;
    $cssFile = 'css/' . $page . '.css';
    if (file_exists(dirname(__DIR__, 2) . '/public/' . $cssFile)): 
    ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($cssFile) ?>">
    <?php endif; ?>
</head>
<body data-page="<?= $page ?>" class="font-sans antialiased min-h-screen flex flex-col selection:bg-accent selection:text-dark">
    <!-- Componente Global: Loader de Página -->
    <?php require_once APP_PATH . '/views/components/page_loader.php'; ?>
    
    <!-- Componente Global: Redes Sociales Lateral -->
    <?php require_once APP_PATH . '/views/components/social_sidebar.php'; ?>

    <!-- Componente Global: Menú Móvil Inmersivo -->
    <div id="mobile-drawer" class="fixed inset-0 z-[10005] hidden flex-col items-center justify-start py-8 sm:py-10 opacity-0 pointer-events-none transition-all duration-700 bg-[#0A101D]/95 backdrop-blur-3xl overflow-y-auto overflow-x-hidden custom-scrollbar" tabindex="-1" data-lenis-prevent>
        
        <!-- Decoración de fondo del menú - Usamos absolute para que se mantengan con el scroll del menú -->
        <div class="absolute top-0 right-0 w-[300px] sm:w-[500px] h-[300px] sm:h-[500px] bg-accent/10 rounded-full blur-[100px] sm:blur-[150px] -z-10 animate-orb-1 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[200px] sm:w-[300px] h-[200px] sm:h-[300px] bg-blue-500/10 rounded-full blur-[80px] sm:blur-[120px] -z-10 animate-orb-2 pointer-events-none"></div>
        
        <!-- Texto decorativo vertical (Solo en Desktop o Tablet grande) -->
        <div class="fixed left-6 top-1/2 -translate-y-1/2 hidden lg:block pointer-events-none">
            <span class="text-[12px] font-black text-white/5 uppercase tracking-[1em] [writing-mode:vertical-lr] rotate-180">POSTULACIÓN ABIERTA 2026</span>
        </div>

        <!-- Links Stack wrapper para scroll centralizado -->
        <div class="relative z-10 flex flex-col items-center gap-10 sm:gap-16 w-full max-w-4xl px-4 sm:px-10">
            
            <!-- Header del Menú (Logo + X) -->
            <div class="flex justify-between items-center w-full border-b border-white/5 pb-10 drawer-item opacity-0 translate-y-10 transition-all duration-700">
                <!-- Logo -->
                <div class="flex items-center pr-10">
                    <img src="img/epg-logo.png" alt="EPG Logo" class="h-10 sm:h-16 lg:h-20 h-auto drop-shadow-[0_0_15px_rgba(255,255,255,0.2)]">
                </div>
                
                <!-- Botón Cerrar Ultra Premium -->
                <button id="close-drawer" class="w-12 h-12 sm:w-16 sm:h-16 shrink-0 rounded-full border border-white/10 bg-white/5 flex items-center justify-center text-white hover:text-accent hover:border-accent/40 hover:bg-white/10 transition-all duration-500 group relative">
                    <div class="relative w-5 h-5 sm:w-7 sm:h-7 flex items-center justify-center">
                        <div class="absolute w-full h-0.5 bg-current rotate-45 transition-transform group-hover:rotate-180"></div>
                        <div class="absolute w-full h-0.5 bg-current -rotate-45 transition-transform group-hover:rotate-180"></div>
                    </div>
                </button>
            </div>
            
            <!-- Lista de Navegación con Tipografía Grande -->
            <nav class="flex flex-col items-center gap-8 sm:gap-12 w-full text-center">
                
                <!-- Sección: La Escuela -->
                <div class="opacity-0 translate-y-10 drawer-item transition-all duration-700 delay-100 flex flex-col items-center gap-4">
                    <a href="?page=escuela" class="text-2xl sm:text-5xl font-light tracking-[0.2em] sm:tracking-[0.4em] text-white hover:text-accent transition-all uppercase">La Escuela</a>
                    <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 max-w-xs sm:max-w-md">
                        <a href="?page=escuela#presentacion" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Presentación</a>
                        <a href="?page=escuela#autoridades" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Autoridades</a>
                        <a href="?page=escuela#normativas" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Normativas</a>
                    </div>
                </div>

                <!-- Sección: Admisión -->
                <div class="opacity-0 translate-y-10 drawer-item transition-all duration-700 delay-200 flex flex-col items-center gap-4">
                    <a href="?page=admision" class="text-2xl sm:text-5xl font-light tracking-[0.2em] sm:tracking-[0.4em] text-white hover:text-accent transition-all uppercase">Admisión</a>
                    <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 max-w-xs sm:max-w-md">
                        <a href="?page=admision#proceso" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Proceso</a>
                        <a href="?page=admision#cronograma" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Cronograma Académico</a>
                        <a href="?page=admision#requisitos" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Requisitos y Costos</a>
                        <a href="?page=admision#formatos" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Formatos y Tutoriales</a>
                    </div>
                </div>

                <!-- Sección: Programas -->
                <div class="opacity-0 translate-y-10 drawer-item transition-all duration-700 delay-300 flex flex-col items-center gap-4">
                    <a href="?page=programas" class="text-2xl sm:text-5xl font-light tracking-[0.2em] sm:tracking-[0.4em] text-white hover:text-accent transition-all uppercase">Programas</a>
                    <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 max-w-xs sm:max-w-md">
                        <a href="?page=programas&tipo=maestria" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Maestrías</a>
                        <a href="?page=programas&tipo=doctorado" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Doctorados</a>
                        <a href="?page=programas&tipo=especialidad" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Especialidades</a>
                    </div>
                </div>

                <!-- Sección: SGI -->
                <div class="opacity-0 translate-y-10 drawer-item transition-all duration-700 delay-400 flex flex-col items-center gap-4">
                    <a href="?page=sgi" class="text-2xl sm:text-5xl font-light tracking-[0.2em] sm:tracking-[0.4em] text-white hover:text-accent transition-all uppercase">SGI</a>
                    <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 max-w-xs sm:max-w-md">
                        <a href="?page=sgi#inicio" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Inicio</a>
                        <a href="?page=sgi#sistema" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Sistema</a>
                        <a href="?page=sgi#faq" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Preguntas Frecuentes</a>
                        <a href="?page=sgi#videos" class="text-[10px] sm:text-xs font-bold tracking-[0.3em] text-white/30 hover:text-accent uppercase transition-colors">Videos Tutoriales</a>
                    </div>
                </div>
            </nav>

        <!-- Botón de Acción Final -->
        <div class="opacity-0 translate-y-10 drawer-item transition-all duration-700 delay-500 w-full max-w-sm">
            <a href="?page=inscripcion" class="block w-full py-4 sm:py-5 text-center rounded-2xl bg-accent text-dark font-black tracking-[0.2em] text-xs sm:text-sm hover:bg-white hover:shadow-[0_0_30px_rgba(255,193,7,0.4)] transition-all transform active:scale-95 shadow-xl">
                INICIAR INSCRIPCIÓN
            </a>
            
            <!-- Redes Sociales Integradas en Menú (Mobile) -->
            <div class="mt-12 w-full">
                <p class="text-[10px] text-white/30 uppercase tracking-[0.4em] font-bold text-center mb-6">SÍGUENOS EN NUESTRAS REDES</p>
                <div class="flex justify-center gap-4">
                    <a href="https://www.facebook.com/PosgradoCallao" target="_blank" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:bg-[#1877F2] transition-all duration-500 bg-white/5">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="https://www.instagram.com/epg.unac" target="_blank" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:bg-gradient-to-tr hover:from-[#FFB700] hover:via-[#E4405F] hover:to-[#833AB4] transition-all duration-500 bg-white/5">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:bg-black transition-all duration-500 bg-white/5">
                        <i class="fa-brands fa-x-twitter text-sm"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:bg-[#0A66C2] transition-all duration-500 bg-white/5">
                        <i class="fa-brands fa-linkedin-in text-sm"></i>
                    </a>
                    <a href="https://wa.me/51912345678" target="_blank" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:bg-[#25D366] transition-all duration-500 bg-white/5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                </div>
            </div>

            <p class="text-[8px] sm:text-[10px] text-white/20 uppercase tracking-[0.4em] font-bold text-center mt-10">Escuela de Posgrado UNAC</p>
        </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('mobile-menu-toggle');
            const drawer = document.getElementById('mobile-drawer');
            const close = document.getElementById('close-drawer');
            const items = drawer.querySelectorAll('.drawer-item');

            const openMenu = () => {
                if (!drawer || !toggle) return;
                drawer.classList.remove('hidden');
                drawer.classList.add('flex');
                
                void drawer.offsetWidth;
                
                drawer.classList.add('opacity-100');
                drawer.classList.remove('pointer-events-none');
                drawer.focus(); // Dar foco para facilitar el scroll con scroll-wheel
                
                // Bloquear scroll de la página (Nativo + Lenis)
                document.body.style.overflow = 'hidden';
                document.documentElement.style.overflow = 'hidden';
                if (window.lenis) window.lenis.stop();
                
                items.forEach(item => {
                    item.classList.remove('translate-y-10', 'opacity-0');
                    item.classList.add('translate-y-0', 'opacity-100');
                });
            };

            const closeMenu = () => {
                if (!drawer) return;
                drawer.classList.add('pointer-events-none');
                drawer.classList.remove('opacity-100');
                
                // Restaurar scroll de la página (Nativo + Lenis)
                document.body.style.overflow = '';
                document.documentElement.style.overflow = '';
                if (window.lenis) window.lenis.start();
                
                items.forEach(item => {
                    item.classList.add('translate-y-10', 'opacity-0');
                    item.classList.remove('translate-y-0', 'opacity-100');
                });

                setTimeout(() => {
                    drawer.classList.add('hidden');
                    drawer.classList.remove('flex');
                }, 700);
            };

            // Usar delegación o verificar existencia ya que el toggle vive en el navbar
            document.addEventListener('click', (e) => {
                if (e.target.closest('#mobile-menu-toggle')) {
                    openMenu();
                }
            });

            if (close) close.addEventListener('click', closeMenu);
            drawer.querySelectorAll('nav a, div a').forEach(l => l.addEventListener('click', closeMenu));
        });
    </script>
