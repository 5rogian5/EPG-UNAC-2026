<?php
/* app/views/programas.php - Vista de Oferta Académica con Filtros e Inteligencia de Búsqueda */
?>

<!-- Header Sticky Global -->
<div id="sticky-header" class="fixed left-1/2 -translate-x-1/2 z-50">
    <div class="header-wrapper" id="header-aos-container" data-aos="zoom-in" data-aos-duration="1200" data-aos-delay="300">
        <?php require_once APP_PATH . '/views/components/navbar.php'; ?>
    </div>
</div>

<!-- HEADER DE SECCIÓN (Hero Secundario) -->
<section class="relative pt-44 pb-20 px-6 overflow-hidden">
    <!-- Fondos dinámicos -->
    <div class="fixed inset-0 w-screen h-screen bg-[url('img/epg-unac-fachada.png')] bg-cover bg-center opacity-[0.40] z-0 pointer-events-none mix-blend-luminosity -z-[15]"></div>
    <div class="fixed inset-0 bg-[#0A101D]/90 -z-20"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[600px] bg-accent/5 rounded-full blur-[200px] -z-10"></div>
    
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <div class="inline-flex items-center gap-3 px-4 py-2 bg-white/5 border border-white/10 rounded-full mb-8" data-aos="fade-down">
            <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
            <span class="text-[10px] text-gray-300 font-bold uppercase tracking-[0.3em]">Explora tu Futuro</span>
        </div>
        
        <h1 class="text-4xl sm:text-6xl lg:text-7xl text-white font-black uppercase tracking-tighter leading-[1.1] mb-8" data-aos="zoom-in">
            Nuestra Oferta <br> <span class="text-accent">Académica</span>
        </h1>
        
        <p class="text-gray-400 text-sm sm:text-lg font-light max-w-2xl mx-auto leading-relaxed mb-16" data-aos="fade-up" data-aos-delay="200">
            Programas de alto nivel diseñados para potenciar tus competencias profesionales bajo los estándares de <span class="text-white font-semibold italic underline decoration-accent/40 decoration-2 underline-offset-8">Excelencia UNAC</span>.
        </p>

        <!-- BUSCADOR E INTELIGENCIA DE FILTROS (DISEÑO CREATIVO GLASSMORPHISM) -->
        <div class="max-w-4xl mx-auto mb-20 px-4" data-aos="fade-up" data-aos-delay="400">
            <div class="bg-white/[0.03] backdrop-blur-3xl border border-white/10 p-4 rounded-[2.5rem] shadow-[0_30px_60px_rgba(0,0,0,0.5)] flex flex-col sm:flex-row items-center gap-4">
                
                <!-- Input de Búsqueda con Icono Dinámico -->
                <div class="relative w-full group">
                    <i class="fa-solid fa-magnifying-glass absolute left-6 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-accent transition-colors"></i>
                    <input type="text" id="program-search" placeholder="¿Qué programa estás buscando?" class="w-full bg-transparent border-none text-white pl-16 pr-6 py-4 focus:outline-none focus:ring-0 placeholder-gray-500 text-lg font-light">
                </div>

                <!-- Botón de Búsqueda (Estética Premium) -->
                <div class="hidden sm:block">
                    <button class="px-8 py-4 bg-accent text-[#0A101D] font-black rounded-3xl uppercase text-xs tracking-widest hover:scale-105 active:scale-95 transition-all shadow-xl shadow-accent/20">
                        Buscar
                    </button>
                </div>
            </div>
            
            <!-- Tags Rápidos de Facultad (Filtro por Facultad) -->
            <div class="flex flex-wrap justify-center gap-3 mt-8">
                <button onclick="filterByFaculty('all')" class="faculty-chip active scale-90 opacity-60 hover:opacity-100 hover:scale-100 transition-all text-[9px] font-bold uppercase tracking-[0.2em] px-4 py-2 rounded-full border border-white/10 bg-white/5 text-white">Todas las Facultades</button>
                <button onclick="filterByFaculty('FCS')" class="faculty-chip scale-90 opacity-60 hover:opacity-100 hover:scale-100 transition-all text-[9px] font-bold uppercase tracking-[0.2em] px-4 py-2 rounded-full border border-rose-500/20 bg-rose-500/5 text-rose-400">C. de la Salud (FCS)</button>
                <button onclick="filterByFaculty('FI')" class="faculty-chip scale-90 opacity-60 hover:opacity-100 hover:scale-100 transition-all text-[9px] font-bold uppercase tracking-[0.2em] px-4 py-2 rounded-full border border-indigo-500/20 bg-indigo-500/5 text-indigo-400">Ingeniería (FI)</button>
                <button onclick="filterByFaculty('FCE')" class="faculty-chip scale-90 opacity-60 hover:opacity-100 hover:scale-100 transition-all text-[9px] font-bold uppercase tracking-[0.2em] px-4 py-2 rounded-full border border-blue-500/20 bg-blue-500/5 text-blue-400">C. Económicas (FCE)</button>
                <button onclick="filterByFaculty('FE')" class="faculty-chip scale-90 opacity-60 hover:opacity-100 hover:scale-100 transition-all text-[9px] font-bold uppercase tracking-[0.2em] px-4 py-2 rounded-full border border-emerald-500/20 bg-emerald-500/5 text-emerald-400">Educación (FE)</button>
                <button onclick="filterByFaculty('FCNM')" class="faculty-chip scale-90 opacity-60 hover:opacity-100 hover:scale-100 transition-all text-[9px] font-bold uppercase tracking-[0.2em] px-4 py-2 rounded-full border border-orange-500/20 bg-orange-500/5 text-orange-400">C. Naturales (FCNM)</button>
            </div>
        </div>

        <!-- FILTROS POR NIVEL ACADÉMICO -->
        <div class="flex flex-wrap justify-center gap-4 sm:gap-6 mb-24" data-aos="fade-up" data-aos-delay="600">
            <button onclick="filterByLevel('all')" class="level-filter active px-8 py-3 rounded-2xl bg-white/5 border border-white/10 text-gray-400 text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition-all border-b-2 border-transparent">Todo</button>
            <button onclick="filterByLevel('Maestría')" class="level-filter px-8 py-3 rounded-2xl bg-white/5 border border-white/10 text-gray-400 text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition-all border-b-2 border-transparent">Maestrías</button>
            <button onclick="filterByLevel('Doctorado')" class="level-filter px-8 py-3 rounded-2xl bg-white/5 border border-white/10 text-gray-400 text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition-all border-b-2 border-transparent">Doctorados</button>
            <button onclick="filterByLevel('Especialidad')" class="level-filter px-8 py-3 rounded-2xl bg-white/5 border border-white/10 text-gray-400 text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition-all border-b-2 border-transparent">Especialidades</button>
        </div>
    </div>
</section>

<!-- GRID DE PROGRAMAS DINÁMICO -->
<section class="pb-32 px-6 sm:px-12 relative z-10 min-h-[400px]">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="programs-grid">
        <!-- Los programas se inyectarán aquí por JS -->
    </div>

    <!-- Empty State -->
    <div id="no-results" class="hidden flex flex-col items-center justify-center py-20 opacity-30">
        <i class="fa-solid fa-graduation-cap text-[10rem] mb-12 text-gray-700"></i>
        <p class="text-2xl font-black uppercase tracking-[0.5em] text-center text-gray-600">Sin resultados encontrados</p>
    </div>
</section>

<!-- ESTILOS ADICIONALES PARA LA VISTA -->
<style>
    .level-filter.active {
        background: rgba(255, 193, 7, 0.1);
        border-color: rgba(255, 193, 7, 0.3);
        color: #FFC107;
        box-shadow: 0 10px 30px rgba(255, 193, 7, 0.1);
        border-bottom-color: #FFC107;
    }
    
    .faculty-chip.active {
        opacity: 1;
        scale: 1.1;
        border-color: currentColor;
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.05);
        background: rgba(255, 255, 255, 0.1);
    }
    
    .program-card {
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1), 
                    box-shadow 0.6s ease-out;
    }
    
    .program-card:hover {
        transform: translateY(-12px);
    }
</style>

<!-- LÓGICA DE PROGRAMAS -->
<script>
    const allPrograms = [
        // MAESTRÍAS
        { 
            id: 1, 
            level: 'Maestría', 
            name: 'Administración Marítima y Portuaria', 
            faculty: 'FCA', 
            description: 'Programa líder en gestión estratégica de operaciones portuarias y logística marítima internacional.',
            duration: '1 año y 6 meses',
            schedule: 'Sábados / Domingos',
            image: 'img/epg-unac-fachada.png', // Usaremos esta de ejemplo
            icon: 'fa-ship', 
            color: 'text-blue-400' 
        },
        { 
            id: 2, 
            level: 'Maestría', 
            name: 'Gestión Educativa Administrativa', 
            faculty: 'FE', 
            description: 'Especialización en liderazgo pedagógico y optimización de instituciones de educación básica y superior.',
            duration: '1 año y 8 meses',
            schedule: 'Sábados / Domingos',
            image: 'img/epg-unac-fachada.png',
            icon: 'fa-book-open-reader', 
            color: 'text-emerald-400' 
        },
        { 
            id: 3, 
            level: 'Maestría', 
            name: 'Ingeniería de Sistemas y Computación', 
            faculty: 'FI', 
            description: 'Desarrollo de arquitecturas de software avanzadas e inteligencia de datos para la transformación digital.',
            duration: '2 años',
            schedule: 'Domingos Intensivo',
            image: 'img/epg-unac-fachada.png',
            icon: 'fa-code-branch', 
            color: 'text-indigo-400' 
        },
        { 
            id: 4, 
            level: 'Maestría', 
            name: 'Salud Pública con mención en Gestión', 
            faculty: 'FCS', 
            description: 'Enfoque integral en políticas de salud, prevención y epidemiología para el sector público y privado.',
            duration: '1 año y 6 meses',
            schedule: 'Sábados / Domingos',
            image: 'img/epg-unac-fachada.png',
            icon: 'fa-user-nurse', 
            color: 'text-rose-400' 
        },
        // DOCTORADOS
        { 
            id: 7, 
            level: 'Doctorado', 
            name: 'Ciencias de la Salud', 
            faculty: 'FCS', 
            description: 'Investigación científica avanzada en biociencias y salud pública con impacto global.',
            duration: '3 años',
            schedule: 'Sábados Intensivo',
            image: 'img/epg-unac-fachada.png',
            icon: 'fa-microscope', 
            color: 'text-rose-400' 
        },
        { 
            id: 8, 
            level: 'Doctorado', 
            name: 'Educación y Humanidades', 
            faculty: 'FE', 
            description: 'Formación de investigadores de primer nivel para la generación de nuevas teorías pedagógicas.',
            duration: '3 años',
            schedule: 'Domingos presencial',
            image: 'img/epg-unac-fachada.png',
            icon: 'fa-user-graduate', 
            color: 'text-emerald-400' 
        }
    ];

    let currentLevel = 'all';
    let currentFaculty = 'all';
    let searchQuery = '';

    const grid = document.getElementById('programs-grid');
    const searchInput = document.getElementById('program-search');
    const emptyState = document.getElementById('no-results');

    function renderPrograms() {
        const filtered = allPrograms.filter(prog => {
            const matchesLevel = currentLevel === 'all' || prog.level === currentLevel;
            const matchesFaculty = currentFaculty === 'all' || prog.faculty === currentFaculty;
            const textToSearch = (prog.name + ' ' + prog.faculty + ' ' + prog.level).toLowerCase();
            const matchesSearch = textToSearch.includes(searchQuery.toLowerCase());
            
            return matchesLevel && matchesFaculty && matchesSearch;
        });

        grid.innerHTML = '';
        
        if (filtered.length === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
            filtered.forEach((prog, index) => {
                const card = document.createElement('div');
                card.className = "program-card relative group bg-[#1e293b]/50 backdrop-blur-3xl border border-white/5 shadow-2xl rounded-[1.5rem] overflow-hidden flex flex-col cursor-pointer";
                card.setAttribute('data-aos', 'fade-up');
                card.setAttribute('data-aos-delay', (index % 6) * 100);
                
                // Redirigir al detalle al hacer clic en la tarjeta
                card.onclick = () => {
                    window.location.href = `?page=detalle_programa&id=${prog.id}`;
                };

                card.innerHTML = `
                    <!-- 1. Imagen y Badge -->
                    <div class="relative h-48 sm:h-56 w-full overflow-hidden">
                        <img src="${prog.image}" alt="${prog.name}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute top-4 right-4 bg-accent px-4 py-1.5 rounded-2xl shadow-lg">
                            <span class="text-[10px] font-black text-[#0A101D] uppercase tracking-wider">${prog.level}</span>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0A101D] via-transparent to-transparent opacity-60"></div>
                    </div>

                    <!-- 2. Información del Programa -->
                    <div class="p-8 flex-grow flex flex-col">
                        <!-- Facultad -->
                        <span class="text-accent text-sm font-black uppercase tracking-[0.2em] mb-4">${prog.faculty}</span>
                        
                        <!-- Título -->
                        <h3 class="text-xl sm:text-2xl text-white font-black leading-tight mb-4 group-hover:text-accent transition-colors">
                            ${prog.level} en ${prog.name}
                        </h3>
                        
                        <!-- Descripción -->
                        <p class="text-gray-400 text-sm font-light leading-relaxed mb-10">
                            ${prog.description}
                        </p>

                        <!-- Datos Rápidos Icons -->
                        <div class="grid grid-cols-2 gap-4 mb-10">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-clock text-accent text-sm"></i>
                                <span class="text-[11px] text-gray-300 font-medium">${prog.duration}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-calendar-alt text-accent text-sm"></i>
                                <span class="text-[11px] text-gray-300 font-medium">${prog.schedule}</span>
                            </div>
                        </div>

                        <!-- 3. Botones (Estructura Solicitada) -->
                        <div class="grid grid-cols-2 gap-4 mt-auto">
                            <!-- Botón Plan de Estudios (Evita burbujear el clic de la tarjeta) -->
                            <button onclick="event.stopPropagation(); alert('Descargando Plan de Estudios...')" class="flex items-center justify-center gap-2 py-3.5 bg-[#0a1525] border border-white/5 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-[#1a2535] transition-all">
                                <i class="fa-solid fa-download"></i>
                                Plan
                            </button>
                            
                            <!-- Botón Postular (Evita burbujear el clic de la tarjeta) -->
                            <a href="?page=inscripcion" onclick="event.stopPropagation()" class="flex items-center justify-center gap-2 py-3.5 bg-accent text-[#0A101D] rounded-xl text-[10px] font-black uppercase tracking-widest hover:brightness-110 hover:shadow-[0_10px_30px_rgba(255,193,7,0.3)] transition-all">
                                <i class="fa-solid fa-user-plus"></i>
                                Postular
                            </a>
                        </div>
                    </div>

                    <!-- Efecto hover de borde brillante base -->
                    <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-accent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                `;
                grid.appendChild(card);
            });
            
            if(window.AOS) AOS.refresh();
        }
    }

    function filterByLevel(level) {
        currentLevel = level;
        document.querySelectorAll('.level-filter').forEach(btn => {
            if(btn.textContent.toLowerCase().includes(level.toLowerCase()) || (level === 'all' && btn.textContent === 'Todo')) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        renderPrograms();
    }
    
    function filterByFaculty(faculty) {
        currentFaculty = faculty;
        document.querySelectorAll('.faculty-chip').forEach(btn => {
            if(btn.onclick.toString().includes(`'${faculty}'`)) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        renderPrograms();
    }

    searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        renderPrograms();
    });

    document.addEventListener('DOMContentLoaded', () => {
        renderPrograms();
    });
</script>
