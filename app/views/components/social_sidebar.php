<!-- app/views/components/social_sidebar.php -->
<!-- PANEL DE REDES SOCIALES LATERAL (Medio Derecho) -->
<div class="fixed right-2 lg:right-4 top-1/2 -translate-y-1/2 z-[9998] hidden md:flex flex-col items-center">
    <div class="social-panel bg-white/[0.02] border border-accent/20 backdrop-blur-3xl rounded-full py-4 lg:py-6 px-2 lg:px-2.5 flex flex-col items-center gap-4 lg:gap-5 shadow-2xl relative group/panel">
        
        <!-- Glow sutil de fondo del panel -->
        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 w-full h-1/2 bg-accent/5 blur-3xl -z-10 group-hover/panel:bg-accent/10 transition-colors"></div>

        <!-- Facebook -->
        <div class="relative group/item">
            <div class="absolute right-full mr-3 top-1/2 -translate-y-1/2 pointer-events-none opacity-0 group-hover/item:opacity-100 translate-x-4 group-hover/item:translate-x-0 transition-all duration-300">
                <div class="bg-[#1877F2] text-white text-[9px] font-bold px-3 py-1.5 rounded flex items-center gap-2 whitespace-nowrap shadow-xl">
                    Facebook
                    <div class="absolute -right-1 top-1/2 -translate-y-1/2 w-2 h-2 bg-[#1877F2] rotate-45"></div>
                </div>
            </div>
            <a href="https://www.facebook.com/PosgradoCallao" target="_blank" class="social-link w-9 h-9 rounded-full flex items-center justify-center text-white/40 hover:text-white hover:bg-[#1877F2] transition-all duration-300 shadow-md border border-white/5 hover:border-transparent">
                <i class="fa-brands fa-facebook-f text-sm"></i>
            </a>
        </div>

        <!-- Instagram -->
        <div class="relative group/item">
            <div class="absolute right-full mr-3 top-1/2 -translate-y-1/2 pointer-events-none opacity-0 group-hover/item:opacity-100 translate-x-4 group-hover/item:translate-x-0 transition-all duration-300">
                <div class="bg-gradient-to-tr from-[#FFB700] via-[#E4405F] to-[#833AB4] text-white text-[9px] font-bold px-3 py-1.5 rounded flex items-center gap-2 whitespace-nowrap shadow-xl">
                    Instagram
                    <div class="absolute -right-1 top-1/2 -translate-y-1/2 w-2 h-2 bg-[#E4405F] rotate-45"></div>
                </div>
            </div>
            <a href="https://www.instagram.com/epg.unac" target="_blank" class="social-link w-9 h-9 rounded-full flex items-center justify-center text-white/40 hover:text-white hover:bg-gradient-to-tr hover:from-[#FFB700] hover:via-[#E4405F] hover:to-[#833AB4] transition-all duration-300 shadow-md border border-white/5 hover:border-transparent">
                <i class="fa-brands fa-instagram text-sm"></i>
            </a>
        </div>

        <!-- X (Twitter) -->
        <div class="relative group/item">
            <div class="absolute right-full mr-3 top-1/2 -translate-y-1/2 pointer-events-none opacity-0 group-hover/item:opacity-100 translate-x-4 group-hover/item:translate-x-0 transition-all duration-300">
                <div class="bg-black text-white text-[9px] font-bold px-3 py-1.5 rounded flex items-center gap-2 whitespace-nowrap shadow-xl border border-white/10">
                    X (Twitter)
                    <div class="absolute -right-1 top-1/2 -translate-y-1/2 w-2 h-2 bg-black rotate-45 border-t border-r border-white/10"></div>
                </div>
            </div>
            <a href="#" class="social-link w-9 h-9 rounded-full flex items-center justify-center text-white/40 hover:text-white hover:bg-black transition-all duration-300 shadow-md border border-white/5 hover:border-white/20">
                <i class="fa-brands fa-x-twitter text-sm"></i>
            </a>
        </div>

        <!-- LinkedIn -->
        <div class="relative group/item">
            <div class="absolute right-full mr-3 top-1/2 -translate-y-1/2 pointer-events-none opacity-0 group-hover/item:opacity-100 translate-x-4 group-hover/item:translate-x-0 transition-all duration-300">
                <div class="bg-[#0A66C2] text-white text-[9px] font-bold px-3 py-1.5 rounded flex items-center gap-2 whitespace-nowrap shadow-xl">
                    LinkedIn
                    <div class="absolute -right-1 top-1/2 -translate-y-1/2 w-2 h-2 bg-[#0A66C2] rotate-45"></div>
                </div>
            </div>
            <a href="#" class="social-link w-9 h-9 rounded-full flex items-center justify-center text-white/40 hover:text-white hover:bg-[#0A66C2] transition-all duration-300 shadow-md border border-white/5 hover:border-transparent">
                <i class="fa-brands fa-linkedin-in text-sm"></i>
            </a>
        </div>

        <!-- WhatsApp -->
        <div class="relative group/item">
            <div class="absolute right-full mr-3 top-1/2 -translate-y-1/2 pointer-events-none opacity-0 group-hover/item:opacity-100 translate-x-4 group-hover/item:translate-x-0 transition-all duration-300">
                <div class="bg-[#25D366] text-white text-[9px] font-bold px-3 py-1.5 rounded flex items-center gap-2 whitespace-nowrap shadow-xl">
                    WhatsApp
                    <div class="absolute -right-1 top-1/2 -translate-y-1/2 w-2 h-2 bg-[#25D366] rotate-45"></div>
                </div>
            </div>
            <a href="https://wa.me/51912345678" target="_blank" class="social-link w-9 h-9 rounded-full flex items-center justify-center text-white/40 hover:text-white hover:bg-[#25D366] transition-all duration-300 shadow-md border border-white/5 hover:border-transparent">
                <i class="fa-brands fa-whatsapp text-sm"></i>
            </a>
        </div>

        <!-- Separador sutil -->
        <div class="w-3/4 h-px bg-white/10 my-1"></div>

        <!-- Texto Vertical -->
        <div class="py-2">
            <span class="contact-text text-[8px] font-black text-accent/60 group-hover/panel:text-accent tracking-[.3em] uppercase [writing-mode:vertical-lr] select-none rotate-180 transition-colors">CONTÁCTENOS</span>
        </div>
    </div>
</div>
