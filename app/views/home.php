<!-- HEADER DINÁMICO (Empieza en Centro Medio y viaja al Top fluidamente) -->
<div id="sticky-header" class="fixed left-1/2 -translate-x-1/2 z-[1000]">
    <?php require_once APP_PATH . '/views/components/navbar.php'; ?>
</div>

<main class="flex-grow w-full relative overflow-hidden bg-[#0A101D]">
    
    <!-- Elementos de Ambientación Abstracta -->
    <div class="fixed inset-0 w-screen h-screen bg-[url('img/epg-unac-fachada.png')] bg-cover bg-center opacity-[0.35] z-0 pointer-events-none mix-blend-luminosity"></div>
    <div class="fixed inset-0 w-screen h-screen bg-gradient-to-b from-[#0A101D]/60 via-[#0A101D]/85 to-[#0A101D]/95 z-0 pointer-events-none"></div>

    <!-- 1. SECCIÓN HERO (100vh) -->
    <section id="hero-section" class="relative z-10 flex flex-col items-center justify-between w-full h-screen px-6 py-12 lg:py-20 overflow-hidden">
        
        <!-- Bloque Superior: Slogan Institucional -->
        <div class="w-full flex justify-center h-12 relative z-20" data-aos="fade-down" data-aos-delay="500">
            <div class="flex items-center gap-4 bg-white/[0.03] border border-white/10 px-6 py-2 rounded-full backdrop-blur-xl hover:bg-white/[0.05] transition-all group pointer-events-auto">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-accent"></span>
                </span>
                <span class="text-[9px] sm:text-[11px] font-bold tracking-[0.3em] text-white/50 group-hover:text-accent transition-colors uppercase">Perú es la clave, y Posgrado UNAC la llave</span>
            </div>
        </div>

        <!-- Bloque Central: Branding Monumental -->
        <div class="flex-grow flex flex-col items-center justify-center w-full relative z-10" data-aos="zoom-in" data-aos-duration="2000">
            <!-- Título con Mascarilla de Imagen - Balanceado -->
            <h1 id="hero-title-parallax" class="text-[12vw] sm:text-[15vw] font-black uppercase tracking-tighter leading-[0.8] lg:leading-[1.1] text-center text-transparent bg-clip-text bg-[url('img/epg-unac-fachada.png')] bg-cover bg-center bg-no-repeat filter drop-shadow-[0_0_20px_rgba(255,255,255,0.1)] selection:bg-accent selection:text-dark">
                POSGRADO<br>UNAC
            </h1>

            <div class="h-2 w-[60%] bg-accent/20 blur-3xl rounded-full -mt-10 animate-pulse pointer-events-none"></div>
            <div class="h-px w-48 bg-gradient-to-r from-transparent via-accent/40 to-transparent mt-12 lg:mt-16 relative z-20"></div>
        </div>

        <!-- Bloque Inferior: Indicador de Scroll -->
        <div class="w-full flex justify-center relative z-20 h-24">
            <a id="scroll-indicator" href="#reveal-trigger" class="flex flex-col items-center opacity-60 hover:opacity-100 transition-all hover:scale-110 group cursor-pointer pb-6">
                <span class="text-[9px] text-white/40 font-bold tracking-[0.5em] uppercase mb-4 group-hover:text-accent transition-colors">Descubre la Excelencia</span>
                <div class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center group-hover:border-accent/40 transition-all bg-black/20 backdrop-blur-sm">
                    <i class="fa-solid fa-chevron-down text-accent animate-bounce text-sm"></i>
                </div>
            </a>
        </div>
    </section>

    <!-- SECCIÓN DE REVELADO EXPANSIVO -->
    <section id="reveal-trigger" class="relative z-50 w-full min-h-screen bg-transparent perspective-[1000px] [transform-style:preserve-3d]">
        <div id="expanding-reveal-block" class="w-full h-screen bg-white flex flex-col items-center justify-center overflow-hidden [clip-path:circle(0%_at_50%_50%)]">
            <div id="offer-content" class="w-full max-w-7xl px-6 sm:px-12 flex flex-col items-center opacity-0 translate-y-10">
                <div class="text-center mb-16 text-[#0A101D]">
                    <h2 class="text-sm font-black tracking-[0.5em] uppercase mb-4 opacity-40">Excelencia Académica</h2>
                    <h3 class="text-4xl sm:text-7xl font-black uppercase tracking-tighter">Nuestra Oferta</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 w-full max-w-6xl">
                    <div class="bg-accent/10 border border-accent/20 p-10 rounded-[2.5rem] text-[#0A101D] flex flex-col items-start transition-all hover:bg-accent/20">
                        <i class="fa-solid fa-graduation-cap text-3xl mb-6 text-accent"></i>
                        <h4 class="text-2xl font-bold mb-4">Maestrías</h4>
                        <p class="text-base text-[#0A101D]/70 font-light leading-relaxed">Alta especialización para liderazgo regional.</p>
                    </div>
                    <div class="bg-accent/10 border border-accent/20 p-10 rounded-[2.5rem] text-[#0A101D] flex flex-col items-start transition-all hover:bg-accent/20">
                        <i class="fa-solid fa-microscope text-3xl mb-6 text-accent"></i>
                        <h4 class="text-2xl font-bold mb-4">Doctorados</h4>
                        <p class="text-base text-[#0A101D]/70 font-light leading-relaxed">El más alto grado de investigación científica.</p>
                    </div>
                    <div class="bg-accent/10 border border-accent/20 p-10 rounded-[2.5rem] text-[#0A101D] flex flex-col items-start transition-all hover:bg-accent/20">
                        <i class="fa-solid fa-building-columns text-3xl mb-6 text-accent"></i>
                        <h4 class="text-2xl font-bold mb-4">Especialidades</h4>
                        <p class="text-base text-[#0A101D]/70 font-light leading-relaxed">Capacitación técnica de resolución inmediata.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN GALLERY (El talento UNAC se premia) -->
    <section id="logos-gallery" class="relative z-20 py-12 bg-[#0A101D] overflow-hidden">
        <div class="max-w-7xl mx-auto text-center mb-4 mt-0 px-6" data-aos="fade-up">
            <h2 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter mb-4">
                El talento UNAC se <span class="text-accent underline decoration-4">premia</span>
            </h2>
            <div class="h-1 w-24 bg-accent/30 mx-auto mb-6"></div>
            <p class="text-gray-400 text-xs md:text-sm font-bold uppercase tracking-[0.3em] opacity-60 max-w-2xl mx-auto">
                Nuestros egresados del Posgrado UNAC - Universidad Nacional del Callao trabajan en empresas líderes como:
            </p>
        </div>
        
        <!-- Contenedor para el Circular Gallery 3D -->
        <div id="circular-gallery-container" class="relative h-[600px] w-full cursor-grab active:cursor-grabbing">
            <!-- El canvas será inyectado aquí por el script circular-gallery.js -->
        </div>
    </section>

    <!-- SECCIÓN ADMISIÓN PROCESOS -->
    <section id="admision-home" class="relative z-20 py-40 px-6 sm:px-12 bg-[#0A101D] border-t border-white/5 overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-[500px] bg-accent/5 rounded-full blur-[200px] pointer-events-none -z-10"></div>
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-24">
            <div class="w-full lg:w-1/2 flex justify-center order-2 lg:order-1" data-aos="fade-right">
                <div class="relative group">
                    <div class="absolute -inset-4 bg-gradient-to-tr from-accent to-blue-500 rounded-[3rem] blur-2xl opacity-10"></div>
                    <img src="img/epg-unac-fachada.png" alt="Sede" class="relative rounded-[2.5rem] w-full max-w-xl object-cover shadow-2xl brightness-110">
                </div>
            </div>
            <div class="w-full lg:w-1/2 flex flex-col items-center lg:items-start text-center lg:text-left order-1 lg:order-2" data-aos="fade-left">
                <div class="inline-flex items-center px-4 py-1.5 bg-accent/10 border border-accent/20 rounded-lg mb-8">
                    <span class="text-accent text-xs font-bold tracking-[0.25em] uppercase">Proceso de Admisión</span>
                </div>
                <h2 class="text-5xl lg:text-6xl text-white font-black leading-[1.1] mb-8 uppercase tracking-tighter">
                    Admisión Posgrado <br> <span class="text-accent">UNAC 2026 - I</span>
                </h2>
                <div class="flex flex-col gap-2 mb-10">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-[0.3em] opacity-60">Inscripciones hasta:</p>
                    <p class="text-5xl lg:text-6xl text-red-500 font-black tracking-tighter">18 de Marzo</p>
                </div>
                <div class="h-px w-full max-w-md bg-gradient-to-r from-white/20 to-transparent mb-12"></div>
                <a href="?page=admision" class="group relative px-10 py-5 bg-accent text-[#0A101D] font-black rounded-2xl transition-all shadow-xl flex items-center justify-center gap-4">
                    <span class="text-sm uppercase tracking-widest">Ver Guía de Admisión</span>
                    <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- SECCIÓN QUOTE CON EFECTO SHIMMER -->
    <section id="shimmer-quote" class="relative z-20 py-40 px-6 bg-[#0A101D] border-t border-white/5 overflow-hidden">
        <!-- Orbes de luz sutil para profundidad -->
        <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-[300px] h-[300px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>
        <div class="absolute bottom-0 right-1/4 w-[400px] h-[400px] bg-accent/5 rounded-full blur-[150px] pointer-events-none -z-10 animate-pulse"></div>
        
        <div class="max-w-6xl mx-auto text-center" data-aos="zoom-out" data-aos-duration="1500">
            <h2 class="shimmer-text-effect text-2xl md:text-4xl lg:text-5xl font-black leading-[1.2] mb-10 uppercase tracking-tighter italic selection:bg-accent selection:text-dark">
                "UNAC - Universidad Nacional del Callao: <br class="hidden lg:block"> La Universidad que forma líderes para transformar el futuro"
            </h2>
            
            <div class="flex flex-col items-center gap-8">
                <div class="flex items-center gap-4 w-full max-w-xs opacity-50">
                    <div class="h-px flex-grow bg-gradient-to-r from-transparent to-accent/30"></div>
                    <div class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></div>
                    <div class="h-px flex-grow bg-gradient-to-l from-transparent to-accent/30"></div>
                </div>
                
                <p class="text-white/20 text-[9px] md:text-[11px] font-bold tracking-[0.5em] uppercase max-w-2xl leading-relaxed">
                    Más de 50 años de excelencia académica en el Posgrado UNAC y compromiso con el desarrollo del país
                </p>
            </div>
        </div>
    </section>
</main>

<!-- LÓGICA DE GALERÍA CIRCULAR 3D (OGL) -->
<script type="module" src="js/circular-gallery.js"></script>
