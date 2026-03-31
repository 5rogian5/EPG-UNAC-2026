<!-- app/views/components/navbar.php -->
<!-- Header Central Flotante con diseño Glassmorphism y bordes redondeados (Pill shape) -->
<nav class="glass-pill rounded-full px-2 py-2 flex items-center justify-between gap-2 mx-auto w-max max-w-[95vw] sm:max-w-none relative z-[110]" id="main-nav">
    
    <!-- Logo -->
    <a href="?page=home" class="flex items-center justify-center pl-4 pr-3 hover:opacity-80 transition-opacity shrink-0">
        <img src="img/epg-logo.png" alt="EPG Logo" class="h-6 sm:h-8 w-auto">
    </a>

    <!-- Desktop Links (Solo visibles en Desktop XL 1280px+) -->
    <div class="hidden xl:flex items-center gap-1 xl:gap-2">
        <!-- Item: La Escuela (Dropdown) -->
        <div class="relative group/nav-item">
            <a href="?page=escuela" class="px-4 py-2.5 rounded-full text-xs xl:text-sm font-semibold tracking-wider text-gray-300 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2">
                LA ESCUELA
                <i class="fa-solid fa-chevron-down text-[10px] opacity-30 group-hover/nav-item:rotate-180 transition-transform"></i>
            </a>
            <!-- Dropdown: La Escuela -->
            <div class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-56 nav-dropdown rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] opacity-0 pointer-events-none group-hover/nav-item:opacity-100 group-hover/nav-item:pointer-events-auto transition-all duration-300 transform scale-95 origin-top group-hover/nav-item:scale-100 p-2 z-[120]">
                <!-- Puente invisible para evitar el salto del puntero -->
                <div class="absolute -top-3 left-0 w-full h-3 bg-transparent"></div>
                <div class="relative flex flex-col gap-1">
                    <a href="?page=escuela#presentacion" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-building-columns text-accent opacity-60"></i>
                        Presentación
                    </a>
                    <a href="?page=escuela#autoridades" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-users text-accent opacity-60"></i>
                        Autoridades
                    </a>
                    <a href="?page=escuela#normativas" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-file-contract text-accent opacity-60"></i>
                        Normativas
                    </a>
                </div>
            </div>
        </div>

        <!-- Item: Admisión (Dropdown) -->
        <div class="relative group/nav-item">
            <a href="?page=admision" class="px-4 py-2.5 rounded-full text-xs xl:text-sm font-semibold tracking-wider text-gray-300 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2 uppercase">
                ADMISIÓN
                <i class="fa-solid fa-chevron-down text-[10px] opacity-30 group-hover/nav-item:rotate-180 transition-transform"></i>
            </a>
            <!-- Dropdown: Admisión -->
            <div class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-64 nav-dropdown rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] opacity-0 pointer-events-none group-hover/nav-item:opacity-100 group-hover/nav-item:pointer-events-auto transition-all duration-300 transform scale-95 origin-top group-hover/nav-item:scale-100 p-2 z-[120]">
                <!-- Puente invisible para evitar el salto del puntero -->
                <div class="absolute -top-3 left-0 w-full h-3 bg-transparent"></div>
                <div class="relative flex flex-col gap-1">
                    <a href="?page=admision#proceso" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-arrows-spin text-accent opacity-60"></i>
                        Proceso
                    </a>
                    <a href="?page=admision#cronograma" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-calendar-days text-accent opacity-60"></i>
                        Cronograma Académico
                    </a>
                    <a href="?page=admision#requisitos" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-file-invoice-dollar text-accent opacity-60"></i>
                        Requisitos y Costos
                    </a>
                    <a href="?page=admision#formatos" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-book-open text-accent opacity-60"></i>
                        Formatos y Tutoriales
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Item: Programas (Dropdown) -->
        <div class="relative group/nav-item">
            <a href="?page=programas" class="px-4 py-2.5 rounded-full text-xs xl:text-sm font-semibold tracking-wider text-gray-300 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2">
                PROGRAMAS
                <i class="fa-solid fa-chevron-down text-[10px] opacity-30 group-hover/nav-item:rotate-180 transition-transform"></i>
            </a>
            <!-- Dropdown: Programas -->
            <div class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-64 nav-dropdown rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] opacity-0 pointer-events-none group-hover/nav-item:opacity-100 group-hover/nav-item:pointer-events-auto transition-all duration-300 transform scale-95 origin-top group-hover/nav-item:scale-100 p-2 z-[120]">
                <!-- Puente invisible para evitar el salto del puntero -->
                <div class="absolute -top-3 left-0 w-full h-3 bg-transparent"></div>
                <div class="relative flex flex-col gap-1">
                    <a href="?page=programas&tipo=maestria" class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-graduation-cap text-accent opacity-60"></i>
                            Maestrías
                        </div>
                        <span class="text-[9px] bg-accent/10 px-2 py-0.5 rounded-md text-accent">TOP</span>
                    </a>
                    <a href="?page=programas&tipo=doctorado" class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-microscope text-accent opacity-60"></i>
                            Doctorados
                        </div>
                        <span class="text-[9px] bg-blue-500/10 px-2 py-0.5 rounded-md text-blue-400">CIENCIA</span>
                    </a>
                    <a href="?page=programas&tipo=especialidad" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-briefcase text-accent opacity-60"></i>
                        Especialidades
                    </a>
                </div>
            </div>
        </div>

        <!-- Item: SGI (Dropdown) -->
        <div class="relative group/nav-item">
            <a href="?page=sgi" class="px-4 py-2.5 rounded-full text-xs xl:text-sm font-semibold tracking-wider text-gray-300 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2">
                SGI
                <i class="fa-solid fa-chevron-down text-[10px] opacity-30 group-hover/nav-item:rotate-180 transition-transform"></i>
            </a>
            <!-- Dropdown: SGI -->
            <div class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-64 nav-dropdown rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] opacity-0 pointer-events-none group-hover/nav-item:opacity-100 group-hover/nav-item:pointer-events-auto transition-all duration-300 transform scale-95 origin-top group-hover/nav-item:scale-100 p-2 z-[120]">
                <!-- Puente invisible para evitar el salto del puntero -->
                <div class="absolute -top-3 left-0 w-full h-3 bg-transparent"></div>
                <div class="relative flex flex-col gap-1">
                    <a href="?page=sgi#inicio" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-house-user text-accent opacity-60"></i>
                        Inicio
                    </a>
                    <a href="?page=sgi#sistema" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-laptop-code text-accent opacity-60"></i>
                        Sistema
                    </a>
                    <a href="?page=sgi#faq" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-circle-question text-accent opacity-60"></i>
                        Preguntas Frecuentes
                    </a>
                    <a href="?page=sgi#videos" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-[11px] font-medium text-gray-400 hover:text-white transition-all">
                        <i class="fa-solid fa-circle-play text-accent opacity-60"></i>
                        Videos Tutoriales
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Botón Inscripción (Siempre visible o responsive) -->
    <a href="?page=inscripcion" class="px-5 sm:px-8 py-2.5 rounded-full text-[10px] sm:text-xs font-bold tracking-widest bg-accent text-dark hover:bg-white hover:text-dark transition-all duration-300 shadow-[0_0_15px_rgba(255,193,7,0.3)] hover:shadow-[0_0_25px_rgba(255,193,7,0.5)] active:scale-95 whitespace-nowrap">
        INSCRIPCIÓN
    </a>

    <!-- Mobile Menu Toggle (Visible en XL para abajo) -->
    <button id="mobile-menu-toggle" class="xl:hidden flex items-center justify-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 text-white transition-all mr-1">
        <i class="fa-solid fa-bars-staggered text-lg"></i>
    </button>
</nav>


