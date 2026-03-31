<div id="sticky-header" class="fixed left-1/2 -translate-x-1/2 z-50">
    <div class="header-wrapper" id="header-aos-container" data-aos="zoom-in" data-aos-duration="1200" data-aos-delay="300">
        <?php require_once APP_PATH . '/views/components/navbar.php'; ?>
    </div>
</div>

<main class="flex-grow w-full relative overflow-hidden bg-[#0A101D] pt-36 pb-20 flex flex-col items-center min-h-screen">
    
    <!-- Elementos de Ambientación Abstracta -->
    <div class="fixed inset-0 w-screen h-[50vh] bg-[url('img/epg-unac-fachada.png')] bg-cover bg-center opacity-30 z-0 pointer-events-none"></div>
    <div class="fixed inset-0 w-screen h-screen bg-gradient-to-b from-[#0A101D]/40 via-[#0A101D]/90 to-[#0A101D] z-0 pointer-events-none"></div>
    
    <div class="relative z-10 w-full max-w-4xl px-6 sm:px-12 flex flex-col items-center">
        
        <!-- Título Hero -->
        <div class="text-center mb-12" data-aos="fade-down" data-aos-duration="1000">
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white uppercase leading-tight">
                Proceso de Admisión <br>
                <span class="text-white">de Posgrado</span>
            </h1>
            
            <!-- Icono Decorativo -->
            <div class="flex items-center justify-center gap-6 my-4">
                <div class="h-px w-16 bg-gradient-to-r from-transparent to-accent/40"></div>
                <div class="w-12 h-12 rounded-full border border-accent/30 flex items-center justify-center text-accent bg-accent/5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <div class="h-px w-16 bg-gradient-to-l from-transparent to-accent/40"></div>
            </div>

            <p class="text-gray-300 text-lg sm:text-lg font-light max-w-2xl mx-auto leading-relaxed">
                Descubre el proceso de admisión y los requisitos necesarios <span class="text-accent font-semibold">para formar parte de nuestra comunidad académica.</span>
            </p>
        </div>
        
        <!-- Contenedor Principal Glassmorphism -->
        <div class="w-full bg-[#1e293b]/60 backdrop-blur-xl border border-white/10 shadow-2xl rounded-[2.5rem] p-8 sm:p-14 relative overflow-hidden" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
            
            <!-- Luces decorativas de fondo (Blobs) -->
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-accent/20 rounded-full blur-[100px] z-0 pointer-events-none"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-500/10 rounded-full blur-[100px] z-0 pointer-events-none"></div>

            <form id="inscripcionForm" class="relative z-10 w-full" onsubmit="event.preventDefault(); return false;">
                
                <!--============================
                    PASO 1: INGRESO DE DATOS
                =============================-->
                <div id="step1" class="transition-all duration-500 ease-in-out block opacity-100">
                    
                    <!-- SECCIÓN: DATOS PERSONALES -->
                    <div class="mb-12">
                        <div class="flex items-center gap-5 mb-8 group/title cursor-default">
                            <div class="w-14 h-14 bg-accent/20 rounded-2xl flex items-center justify-center text-accent shadow-[0_0_15px_rgba(255,193,7,0.2)] border border-accent/20 transition-all duration-500 group-hover/title:rotate-[15deg] group-hover/title:scale-110 group-hover/title:bg-accent/30">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div class="flex-grow">
                                <div class="flex items-center gap-4">
                                    <h2 class="text-2xl text-white font-bold tracking-tight">Datos Personales</h2>
                                    <div class="h-0.5 w-12 bg-accent rounded-full opacity-60"></div>
                                </div>
                                <p class="text-gray-400 text-sm mt-1 font-light">Ingresa tu información personal básica</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                            <!-- Nombres -->
                            <div class="group">
                                <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 mb-2 block group-focus-within:text-accent transition-colors">Nombres *</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-600 group-focus-within:text-accent/60 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </span>
                                    <input type="text" id="nombres" required class="w-full bg-[#0A101D]/40 border border-white/5 text-white rounded-xl pl-12 pr-4 py-3.5 focus:outline-none focus:border-accent/50 focus:bg-[#0A101D]/60 focus:ring-0 transition-colors duration-300 placeholder-gray-700" placeholder="Ingrese sus nombres">
                                </div>
                            </div>

                            <!-- Apellidos -->
                            <div class="group">
                                <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 mb-2 block group-focus-within:text-accent transition-colors">Apellidos *</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-600 group-focus-within:text-accent/60 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </span>
                                    <input type="text" id="apellidos" required class="w-full bg-[#0A101D]/40 border border-white/5 text-white rounded-xl pl-12 pr-4 py-3.5 focus:outline-none focus:border-accent/50 focus:bg-[#0A101D]/60 focus:ring-0 transition-colors duration-300 placeholder-gray-700" placeholder="Ingrese sus apellidos">
                                </div>
                            </div>

                            <!-- Correo -->
                            <div class="group">
                                <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 mb-2 block group-focus-within:text-accent transition-colors">Correo Electrónico *</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-600 group-focus-within:text-accent/60 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </span>
                                    <input type="email" id="correo" required class="w-full bg-[#0A101D]/40 border border-white/5 text-white rounded-xl pl-12 pr-12 py-3.5 focus:outline-none focus:border-accent/50 focus:bg-[#0A101D]/60 focus:ring-0 transition-colors duration-300 placeholder-gray-700" placeholder="correo@ejemplo.com">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </span>
                                </div>
                            </div>

                            <!-- DNI -->
                            <div class="group">
                                <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 mb-2 block group-focus-within:text-accent transition-colors">DNI / Documento *</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-600 group-focus-within:text-accent/60 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                    </span>
                                    <input type="text" id="dni" required class="w-full bg-[#0A101D]/40 border border-white/5 text-white rounded-xl pl-12 pr-12 py-3.5 focus:outline-none focus:border-accent/50 focus:bg-[#0A101D]/60 focus:ring-0 transition-colors duration-300 placeholder-gray-700" placeholder="Ingrese su documento">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    </span>
                                </div>
                            </div>

                            <!-- Celular -->
                            <div class="group">
                                <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 mb-2 block group-focus-within:text-accent transition-colors">Celular *</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-600 group-focus-within:text-accent/60 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    </span>
                                    <input type="tel" id="celular" required class="w-full bg-[#0A101D]/40 border border-white/5 text-white rounded-xl pl-12 pr-4 py-3.5 focus:outline-none focus:border-accent/50 focus:bg-[#0A101D]/60 focus:ring-0 transition-colors duration-300 placeholder-gray-700" placeholder="Ej. 999 999 999">
                                </div>
                            </div>

                            <!-- Fecha Nacimiento -->
                            <div class="group">
                                <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 mb-2 block group-focus-within:text-accent transition-colors">Fecha de Nacimiento *</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-600 group-focus-within:text-accent/60 transition-colors pointer-events-none">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </span>
                                    <input type="date" id="fechaNacimiento" required class="w-full bg-[#0A101D]/40 border border-white/5 text-gray-300 rounded-xl pl-12 pr-4 py-3.5 focus:outline-none focus:border-accent/50 focus:bg-[#0A101D]/60 focus:ring-0 transition-colors duration-300 [color-scheme:dark]">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN: PROGRAMA DE INTERÉS -->
                    <div class="mb-12 pt-8 border-t border-white/5">
                        <div class="flex items-center gap-5 mb-8 group/title cursor-default">
                            <div class="w-14 h-14 bg-blue-500/20 rounded-2xl flex items-center justify-center text-blue-400 shadow-[0_0_15px_rgba(59,130,246,0.1)] border border-blue-500/20 transition-all duration-500 group-hover/title:rotate-[-15deg] group-hover/title:scale-110 group-hover/title:bg-blue-500/30">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                            </div>
                            <div class="flex-grow">
                                <div class="flex items-center gap-4">
                                    <h2 class="text-2xl text-white font-bold tracking-tight">Programa de Interés</h2>
                                    <div class="h-0.5 w-12 bg-blue-500 rounded-full opacity-60"></div>
                                </div>
                                <p class="text-gray-400 text-sm mt-1 font-light">Selecciona el tipo y programa al que deseas postular</p>
                            </div>
                        </div>

                        <!-- Selector de Área de Interés (HARDCODED) -->
                        <div class="mb-10">
                            <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 mb-4 block">Área de Interés *</label>
                            <input type="hidden" id="areaInteres" value="">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="selectorArea">
                                <button type="button" onclick="selectArea('Ciencias')" class="area-card group p-6 rounded-2xl border border-white/5 bg-[#0A101D]/40 hover:border-accent/30 hover:bg-[#0A101D]/60 transition-all flex flex-col items-center gap-3" data-value="Ciencias">
                                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-500 group-hover:text-amber-400 transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.673.337a4 4 0 01-2.574.344l-3.347-.67a2 2 0 01-1.565-1.957V4.587a2 2 0 012.815-1.815l1.285.535a4 4 0 002.572.341l3.34-.668a6 6 0 013.861.517l2.387.477a2 2 0 011.565 1.957v10.428z"></path></svg>
                                    </div>
                                    <span class="text-sm font-semibold tracking-wide text-gray-400 group-hover:text-white transition-colors">Ciencias</span>
                                </button>

                                <button type="button" onclick="selectArea('Ingeniería')" class="area-card group p-6 rounded-2xl border border-white/5 bg-[#0A101D]/40 hover:border-accent/30 hover:bg-[#0A101D]/60 transition-all flex flex-col items-center gap-3" data-value="Ingeniería">
                                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-500 group-hover:text-blue-400 transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </div>
                                    <span class="text-sm font-semibold tracking-wide text-gray-400 group-hover:text-white transition-colors">Ingeniería</span>
                                </button>
                            </div>
                        </div>

                        <!-- Selector de Tipo de Programa (DINÁMICO) -->
                        <div class="mb-8">
                            <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 mb-4 block">Tipo de Programa *</label>
                            <input type="hidden" id="tipoPrograma" value="">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" id="containerTipos">
                                <!-- Se carga dinámicamente desde el Backend -->
                                <div class="col-span-3 py-8 text-center opacity-40 text-xs uppercase tracking-widest">Cargando tipos...</div>
                            </div>
                        </div>

                        <!-- Programa de Interés (BUSCADOR DINÁMICO) -->
                        <div class="group mt-12">
                            <div class="flex items-center justify-between mb-4">
                                <label class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold ml-1 group-focus-within:text-blue-400 transition-colors">Seleccione el Programa *</label>
                                <span id="facultyLabel" class="text-[10px] text-accent/80 font-bold uppercase tracking-widest hidden italic">
                                    Facultad: <span id="facultadDisplay" class="text-white">---</span>
                                </span>
                            </div>
                            
                            <input type="hidden" id="programa" name="programa" value="">
                            
                            <!-- Buscador Card -->
                            <div class="w-full bg-[#0A101D]/40 border border-white/5 rounded-3xl overflow-hidden focus-within:border-blue-500/30 transition-all duration-300 shadow-inner">
                                <!-- Barra de Búsqueda -->
                                <div class="p-4 border-b border-white/5 bg-white/5 flex items-center gap-4 relative">
                                    <div class="flex-grow relative">
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                        </span>
                                        <input type="text" id="progSearch" oninput="filterPrograms()" placeholder="Buscar programa..." class="w-full bg-black/10 border border-white/5 text-white rounded-xl pl-12 pr-4 py-2.5 focus:outline-none focus:border-blue-500/30 transition-all text-sm placeholder-gray-600">
                                    </div>
                                    <div id="progCounter" class="bg-black/20 px-3 py-1.5 rounded-full border border-white/5 text-[10px] text-gray-500 font-bold uppercase tracking-widest shrink-0">
                                        0 programas
                                    </div>
                                </div>
                                
                                <!-- Lista de Resultados Scrollable -->
                                <div id="progList" class="max-h-[300px] overflow-y-auto custom-scrollbar p-2 space-y-1 min-h-[150px]" data-lenis-prevent>
                                    <!-- Mensaje Inicial -->
                                    <div id="noSelectionMsg" class="flex flex-col items-center justify-center py-12 h-full opacity-40">
                                        <svg class="w-12 h-12 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        <p class="text-[10px] uppercase tracking-widest text-center">Selecciona un Tipo de Programa arriba</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Medio Conocimiento (CARDS) -->
                        <div class="group mt-12 pt-8 border-t border-white/5">
                            <div class="flex items-center gap-5 mb-8 group/title cursor-default">
                                <div class="w-14 h-14 bg-emerald-500/20 rounded-2xl flex items-center justify-center text-emerald-400 shadow-[0_0_15px_rgba(16,185,129,0.1)] border border-emerald-500/20 transition-all duration-500 group-hover/title:rotate-[15deg] group-hover/title:scale-110 group-hover/title:bg-emerald-500/30">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                                </div>
                                <div class="flex-grow">
                                    <div class="flex items-center gap-4">
                                        <h2 class="text-2xl text-white font-bold tracking-tight">Medio de Captación</h2>
                                        <div class="h-0.5 w-12 bg-emerald-500 rounded-full opacity-60"></div>
                                    </div>
                                    <p class="text-gray-400 text-sm mt-1 font-light">¿Cómo te enteraste de nuestro proceso de admisión?</p>
                                </div>
                            </div>
                            
                            <input type="hidden" id="medioConocimiento" value="">
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4" id="selectorMedio">
                                
                                <button type="button" onclick="selectMedio('Redes Sociales')" class="medio-card group p-5 rounded-2xl border border-white/5 bg-[#0A101D]/40 hover:border-emerald-500/30 hover:bg-[#0A101D]/60 transition-all flex flex-col items-center gap-3" data-value="Redes Sociales">
                                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-500 group-hover:text-emerald-400 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                                    </div>
                                    <span class="text-[11px] font-semibold tracking-wide text-gray-500 group-hover:text-white transition-colors text-center">Redes Sociales</span>
                                </button>

                                <button type="button" onclick="selectMedio('Web Oficial')" class="medio-card group p-5 rounded-2xl border border-white/5 bg-[#0A101D]/40 hover:border-emerald-500/30 hover:bg-[#0A101D]/60 transition-all flex flex-col items-center gap-3" data-value="Web Oficial">
                                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-500 group-hover:text-emerald-400 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                    </div>
                                    <span class="text-[11px] font-semibold tracking-wide text-gray-500 group-hover:text-white transition-colors text-center">Web Oficial</span>
                                </button>

                                <button type="button" onclick="selectMedio('Recomendación')" class="medio-card group p-5 rounded-2xl border border-white/5 bg-[#0A101D]/40 hover:border-emerald-500/30 hover:bg-[#0A101D]/60 transition-all flex flex-col items-center gap-3" data-value="Recomendación">
                                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-500 group-hover:text-emerald-400 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <span class="text-[11px] font-semibold tracking-wide text-gray-500 group-hover:text-white transition-colors text-center">Recomendación</span>
                                </button>

                                <button type="button" onclick="selectMedio('Otro')" class="medio-card group p-5 rounded-2xl border border-white/5 bg-[#0A101D]/40 hover:border-emerald-500/30 hover:bg-[#0A101D]/60 transition-all flex flex-col items-center gap-3" data-value="Otro">
                                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-500 group-hover:text-emerald-400 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <span class="text-[11px] font-semibold tracking-wide text-gray-500 group-hover:text-white transition-colors text-center">Otro</span>
                                </button>
                            </div>
                        </div>
                    </div>


                    <div class="mt-12 flex justify-end">
                        <button type="button" onclick="verifyData()" class="group relative px-8 py-4 bg-white text-black font-bold uppercase tracking-[0.15em] text-sm rounded-xl overflow-hidden hover:scale-105 transition-transform duration-500 will-change-transform shadow-[0_0_20px_rgba(255,255,255,0.1)] hover:shadow-[0_0_30px_rgba(255,255,255,0.2)] block w-full md:w-auto text-center">
                            <div class="absolute inset-0 w-full h-full bg-accent transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500 ease-[cubic-bezier(0.19,1,0.22,1)] z-0 block"></div>
                            <span class="relative z-10 group-hover:text-white transition-colors duration-500 flex items-center justify-center gap-3">
                                CONTINUAR 
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                        </button>
                    </div>
                </div>

                <!--============================
                    PASO 2: CONFIRMACIÓN Y ENVÍO
                =============================-->
                <div id="step2" class="hidden opacity-0 transition-opacity duration-500 ease-in-out">
                    <div class="text-center mb-10">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-accent/10 mb-5 relative">
                            <div class="absolute inset-0 rounded-full border border-accent/30 animate-[spin_4s_linear_infinite]"></div>
                            <svg class="w-10 h-10 text-accent animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h2 class="text-3xl text-white font-light tracking-wide uppercase">Verifica tu<br><span class="font-bold text-accent">Información</span></h2>
                        <p class="text-gray-400 text-sm mt-3 tracking-wider">Asegúrate de que todos tus datos sean correctos antes de enviar.</p>
                    </div>

                    <!-- Resumen de Datos -->
                    <div class="bg-[#0A101D]/70 border border-white/5 rounded-3xl p-8 mb-10 backdrop-blur-md shadow-inner relative overflow-hidden">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-8 gap-x-12 relative z-10">
                            <div class="group">
                                <span class="block text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-2 group-hover:text-accent transition-colors">Nombre Completo</span>
                                <span class="block text-white font-medium text-lg" id="confirmNombre"></span>
                            </div>
                            <div class="group">
                                <span class="block text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-2 group-hover:text-accent transition-colors">DNI / CE</span>
                                <span class="block text-white font-medium text-lg" id="confirmDni"></span>
                            </div>
                            <div class="group">
                                <span class="block text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-2 group-hover:text-accent transition-colors">Correo Electrónico</span>
                                <span class="block text-white font-medium text-lg" id="confirmCorreo"></span>
                            </div>
                            <div class="group">
                                <span class="block text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-2 group-hover:text-accent transition-colors">Celular</span>
                                <span class="block text-white font-medium text-lg" id="confirmCelular"></span>
                            </div>
                            <div class="group">
                                <span class="block text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-2 group-hover:text-accent transition-colors">Fecha de Nacimiento</span>
                                <span class="block text-white font-medium text-lg" id="confirmFecha"></span>
                            </div>
                            <div class="group">
                                <span class="block text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-2 group-hover:text-amber-400 transition-colors">Área de Interés</span>
                                <span class="block text-white font-medium text-lg" id="confirmArea"></span>
                            </div>
                            <div class="group sm:col-span-2 mt-2 pt-6 border-t border-white/5">
                                <span class="block text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-2">Programa Elegido</span>
                                <span class="block text-accent font-semibold text-xl tracking-wide highlight-glow" id="confirmPrograma"></span>
                            </div>
                            <div class="group sm:col-span-2 mt-2 pt-4">
                                <span class="block text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-2">Facultad</span>
                                <span class="block text-white font-medium text-lg" id="confirmFacultad"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Confirmaciones Legales y de Seguridad -->
                    <div class="space-y-6 mb-12 relative z-10">
                        <!-- Checkbox Términos -->
                        <label class="flex items-start gap-5 cursor-pointer group bg-black/20 p-4 rounded-2xl border border-white/5 hover:border-accent/40 transition-colors">
                            <div class="relative flex items-center justify-center mt-0.5">
                                <input type="checkbox" id="aceptoTerminos" class="peer appearance-none w-6 h-6 border-2 border-gray-600 rounded bg-transparent checked:bg-accent checked:border-accent transition-all duration-300">
                                <svg class="absolute w-4 h-4 text-white opacity-0 peer-checked:opacity-100 transition-opacity duration-300 pointer-events-none drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="text-sm text-gray-400 flex-1 leading-relaxed group-hover:text-gray-200 transition-colors pt-0.5">
                                Acepto los <a href="#" onclick="event.stopPropagation();" class="text-accent hover:text-white transition-colors underline decoration-accent/30 underline-offset-4">términos y condiciones</a> y la <a href="#" onclick="event.stopPropagation();" class="text-accent hover:text-white transition-colors underline decoration-accent/30 underline-offset-4">política de privacidad</a>. *
                            </span>
                        </label>

                        <!-- Box de Seguridad -->
                        <div class="flex items-start sm:items-center gap-4 p-5 bg-gradient-to-r from-emerald-500/10 to-transparent border-l-4 border-emerald-500 rounded-lg text-emerald-400/90 text-sm shadow-lg">
                            <div class="bg-emerald-500/20 p-2 rounded-full shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <p class="leading-relaxed"><strong class="text-emerald-400">Tus datos están protegidos y encriptados</strong> para certificar la máxima privacidad a lo largo del proceso admisionario.</p>
                        </div>
                    </div>

                    <!-- Botonera -->
                    <div class="flex flex-col-reverse sm:flex-row justify-between items-center gap-6 mt-8">
                        <button type="button" onclick="goBack()" class="text-gray-500 hover:text-white text-xs font-bold uppercase tracking-[0.2em] flex items-center gap-2 transition-colors w-full sm:w-auto justify-center py-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Volver y Editar
                        </button>
                        
                        <button type="submit" id="btnSubmit" onclick="submitForm()" class="group relative px-10 py-4 bg-accent text-white font-bold uppercase tracking-[0.15em] text-sm rounded-xl overflow-hidden hover:scale-105 transition-all duration-300 shadow-[0_0_20px_rgba(234,179,8,0.3)] hover:shadow-[0_0_40px_rgba(234,179,8,0.5)] w-full sm:w-auto">
                            <div class="absolute inset-0 w-full h-full bg-yellow-400 opacity-0 group-hover:opacity-20 transition-opacity duration-300 pointer-events-none"></div>
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                ENVIAR INSCRIPCIÓN
                                <svg class="w-5 h-5 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </span>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- SUCCESS MODAL (Hidden default) -->
    <!-- SUCCESS MODAL (Hidden default) -->
    <div id="successModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-[#0A101D]/90 backdrop-blur-md opacity-0 transition-opacity duration-500 px-4">
        <div class="bg-[#1e293b] border border-emerald-500/30 shadow-[0_0_50px_rgba(16,185,129,0.15)] rounded-3xl p-10 max-w-md w-full text-center transform scale-90 opacity-0 transition-all duration-500 custom-bounce" id="successModalContent">
            
            <div class="relative mx-auto w-24 h-24 mb-8">
                <div class="absolute inset-0 bg-emerald-500/20 rounded-full animate-ping"></div>
                <div class="relative flex items-center justify-center w-full h-full rounded-full bg-gradient-to-tr from-emerald-600 to-emerald-400 shadow-[0_0_20px_rgba(16,185,129,0.5)]">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>
            
            <h3 class="text-3xl text-white font-light tracking-wide mb-3 uppercase">¡Inscripción <span class="font-bold text-emerald-400">Exitosa!</span></h3>
            <p class="text-gray-400 text-sm leading-relaxed mb-10 tracking-wider">Hemos recibido tus datos correctamente y se encuentran encriptados en nuestro sistema. Nos pondremos en contacto contigo pronto.</p>
            
            <button onclick="window.location.href='?page=home'" class="w-full py-4 bg-white text-black font-bold uppercase text-xs tracking-[0.2em] rounded-xl hover:bg-gray-200 transition-colors shadow-lg shadow-white/10 hover:shadow-white/20">
                Volver al Inicio
            </button>
        </div>
    </div>

    <!-- Modal de Validación (Simple Alert Replacement) -->
    <div id="validationModal" class="fixed inset-0 z-[150] hidden items-center justify-center bg-[#0A101D]/80 backdrop-blur-sm opacity-0 transition-opacity duration-300 px-4">
        <div class="bg-[#1e293b] border border-amber-500/20 shadow-2xl rounded-3xl p-8 max-w-sm w-full text-center transform scale-95 opacity-0 transition-all duration-300" id="validationModalContent">
            <div class="mx-auto w-16 h-16 mb-6 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h4 class="text-xl text-white font-medium mb-2 tracking-tight">Atención Necesaria</h4>
            <p id="validationMsg" class="text-gray-400 text-sm mb-8 leading-relaxed"></p>
            <button onclick="closeValidationModal()" class="w-full py-3.5 bg-amber-500/20 hover:bg-amber-500/30 text-amber-500 font-bold uppercase text-[10px] tracking-widest rounded-xl transition-all border border-amber-500/20">
                Entendido
            </button>
        </div>
    </div>

</main>
