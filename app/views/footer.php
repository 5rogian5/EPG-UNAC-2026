    <!-- FOOTER ULTRA-PREMIUM CON DISEÑO GLASSMORPHISM -->
    <footer class="relative z-[30] mt-auto py-16 sm:py-24 px-6 sm:px-12 bg-[#0A101D]/90 border-t border-white/5 backdrop-blur-3xl overflow-hidden">
        
        <!-- Orbes de luz decorativos de fondo (Fijos para profundidad) -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-accent/5 rounded-full blur-[150px] -z-10 animate-pulse pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-blue-500/5 rounded-full blur-[120px] -z-10 animate-pulse pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-12 sm:gap-16 mb-16 border-b border-white/5 pb-16">
                
                <!-- Columna 1: Branding & Misión -->
                <div class="md:col-span-2">
                    <div class="flex items-center gap-4 mb-8">
                        <img src="img/epg-logo.png" alt="EPG Logo" class="h-12 sm:h-16 w-auto drop-shadow-[0_0_15px_rgba(255,255,255,0.1)]">
                    </div>
                    <p class="text-gray-400 font-light leading-relaxed max-w-sm text-sm sm:text-base">
                        Líderes en formación avanzada e investigación científica. La Escuela de Posgrado de la UNAC forma profesionales de excelencia con visión global y compromiso social.
                    </p>
                </div>

                <!-- Columna 2: Navegación Institucional -->
                <div>
                    <h4 class="text-white font-bold tracking-[0.2em] text-[10px] uppercase mb-8 border-l-2 border-accent pl-4">Navegación</h4>
                    <ul class="flex flex-col gap-4">
                        <li><a href="?page=escuela" class="text-gray-400 hover:text-accent transition-all duration-300 text-sm hover:translate-x-2 inline-block">La Escuela</a></li>
                        <li><a href="?page=admision" class="text-gray-400 hover:text-accent transition-all duration-300 text-sm hover:translate-x-2 inline-block">Admisión 2026</a></li>
                        <li><a href="?page=programas" class="text-gray-400 hover:text-accent transition-all duration-300 text-sm hover:translate-x-2 inline-block">Programas</a></li>
                        <li><a href="?page=sgi" class="text-gray-400 hover:text-accent transition-all duration-300 text-sm hover:translate-x-2 inline-block">Sistema SGI</a></li>
                    </ul>
                </div>

                <!-- Columna 3: Información de Contacto -->
                <div class="lg:col-span-2 lg:pl-10">
                    <h4 class="text-white font-bold tracking-[0.2em] text-[10px] uppercase mb-8 border-l-2 border-blue-500 pl-4">Contacto Directo</h4>
                    <div class="flex flex-col gap-6">
                        <div class="flex items-start gap-4 group">
                            <i class="fa-solid fa-location-dot text-accent mt-1 group-hover:scale-125 transition-transform"></i>
                            <p class="text-gray-400 text-sm font-light leading-relaxed group-hover:text-gray-200 transition-colors">Sede Central EPG - Calle Manuel Arispe s/n, Bellavista, Callao, Perú.</p>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <i class="fa-solid fa-envelope text-accent group-hover:scale-125 transition-transform"></i>
                            <p class="text-gray-400 text-sm font-light group-hover:text-gray-200 transition-colors">contacto.epg@unac.edu.pe</p>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <i class="fa-solid fa-clock text-accent group-hover:scale-125 transition-transform"></i>
                            <p class="text-gray-400 text-sm font-light group-hover:text-gray-200 transition-colors">Lun - Vie: 08:00 AM - 17:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Footer: Copyright & Legal -->
            <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex flex-col gap-2 text-center md:text-left">
                    <p class="text-[10px] sm:text-xs text-gray-500 tracking-[0.1em] font-medium">
                        &copy; <?= date('Y') ?> <span class="text-gray-300">Escuela de Posgrado UNAC</span>. Todos los derechos reservados.
                    </p>
                    <p class="text-[9px] text-gray-600 font-bold uppercase tracking-[0.2em]">Desarrollo Institucional e Innovación Tecnológica</p>
                </div>
                
                <!-- Social Links Quick Access -->
                <div class="flex gap-6">
                    <a href="#" class="w-10 h-10 rounded-full border border-white/5 flex items-center justify-center text-gray-500 hover:text-white hover:bg-[#1877F2] hover:border-transparent transition-all"><i class="fa-brands fa-facebook-f text-sm"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full border border-white/5 flex items-center justify-center text-gray-500 hover:text-white hover:bg-gradient-to-tr hover:from-[#FFB700] hover:via-[#E4405F] hover:to-[#833AB4] hover:border-transparent transition-all"><i class="fa-brands fa-instagram text-sm"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full border border-white/5 flex items-center justify-center text-gray-500 hover:text-white hover:bg-[#25D366] hover:border-transparent transition-all"><i class="fa-brands fa-whatsapp text-sm"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Lenis Smooth Scroll (Premium Experience) -->
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.33/dist/lenis.min.js"></script>

    <!-- GSAP Core & Plugins -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <!-- AOS Animation Engine -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Inicialización Limpia de Protocolos Globales Front-end -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Inicializar AOS Globalmente
            AOS.init({
                once: true,
                offset: 20,
                duration: 800,
                easing: 'ease-out-cubic',
            });
            console.log('✅ AOS y GSAP Engine iniciados.');
        });
    </script>

    <!-- SCRIPTS DINÁMICOS GLOBAL / VISTAS -->
    <script src="js/global.js"></script>
    
    <!-- SCRIPTS EXCLUSIVOS POR VISTA -->
    <?php 
    global $page;
    $jsFile = 'js/' . $page . '.js';
    if (file_exists(dirname(__DIR__, 2) . '/public/' . $jsFile)): 
    ?>
        <script src="<?= htmlspecialchars($jsFile) ?>"></script>
    <?php endif; ?>
</body>
</html>
