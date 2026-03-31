<?php
/* app/views/detalle_programa.php - Vista detallada del programa académico */
?>

<!-- Header Sticky Global -->
<div id="sticky-header" class="fixed left-1/2 -translate-x-1/2 z-50">
    <div class="header-wrapper" id="header-aos-container" data-aos="zoom-in" data-aos-duration="1200" data-aos-delay="300">
        <?php require_once APP_PATH . '/views/components/navbar.php'; ?>
    </div>
</div>

<?php
// Datos de ejemplo equilibrados (En un entorno real vendrían de JSON o DB)
$programas_data = [
    1 => [
        'level' => 'Maestría', 'name' => 'Administración Marítima y Portuaria', 'faculty' => 'FCA', 
        'desc' => 'El programa de Maestría en Administración Marítima y Portuaria está diseñado para formar líderes capaces de gestionar la complejidad de las operaciones logísticas y comerciales en el ámbito marítimo global.',
        'duration' => '1 año y 6 meses', 'schedule' => 'Sábados / Domingos', 'image' => 'img/epg-unac-fachada.png',
        'cost' => 'S/ 1,200 mensuales', 'requisitos' => ['Grado de Bachiller', 'DNI vigente', 'CV descriptivo']
    ],
    // Otros programas se llenarían dinámicamente
];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$prog = isset($programas_data[$id]) ? $programas_data[$id] : $programas_data[1];
?>

<div class="pt-32 pb-20 px-6 min-h-screen bg-[#0A101D] text-white">
    <div class="max-w-7xl mx-auto">
        
        <!-- Breadcrumb & Back -->
        <a href="?page=programas" class="inline-flex items-center gap-2 text-accent text-xs font-bold tracking-widest uppercase mb-12 hover:translate-x-[-10px] transition-transform">
            <i class="fa-solid fa-arrow-left"></i>
            Volver a Programas
        </a>

        <div class="flex flex-col lg:flex-row gap-16">
            
            <!-- CONTENIDO PRINCIPAL (Izquierda) -->
            <div class="w-full lg:w-2/3">
                <div class="bg-white/5 border border-white/10 rounded-[2.5rem] overflow-hidden backdrop-blur-3xl shadow-2xl" data-aos="fade-right">
                    <!-- Hero Image -->
                    <div class="relative h-[400px]">
                        <img src="<?= $prog['image'] ?>" alt="<?= $prog['name'] ?>" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0A101D] to-transparent"></div>
                        <div class="absolute bottom-10 left-10">
                            <span class="inline-block px-4 py-1.5 bg-accent text-[#0A101D] text-[10px] font-black uppercase rounded-lg mb-4"><?= $prog['level'] ?></span>
                            <h1 class="text-4xl lg:text-5xl font-black leading-tight"><?= $prog['level'] ?> en <br> <?= $prog['name'] ?></h1>
                        </div>
                    </div>

                    <!-- Info Tabs / Secciones -->
                    <div class="p-10 lg:p-14">
                        <div class="mb-12">
                            <h2 class="text-accent text-sm font-black uppercase tracking-[0.2em] mb-6">Presentación</h2>
                            <p class="text-gray-300 text-lg font-light leading-relaxed">
                                <?= $prog['desc'] ?>
                                <br><br>
                                Este programa integra las últimas tendencias en gestión estratégica y tecnología aplicada, asegurando que nuestros egresados mantengan una ventaja competitiva en el mercado laboral.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                            <div class="p-8 bg-white/5 rounded-3xl border border-white/5">
                                <h3 class="text-white font-bold mb-4 flex items-center gap-3">
                                    <i class="fa-solid fa-list-check text-accent"></i>
                                    Requisitos de Admisión
                                </h3>
                                <ul class="text-gray-400 text-sm space-y-3 font-light">
                                    <?php foreach($prog['requisitos'] as $req): ?>
                                        <li class="flex items-center gap-2">
                                            <i class="fa-solid fa-circle-check text-accent/40 text-[8px]"></i>
                                            <?= $req ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="p-8 bg-white/5 rounded-3xl border border-white/5">
                                <h3 class="text-white font-bold mb-4 flex items-center gap-3">
                                    <i class="fa-solid fa-graduation-cap text-accent"></i>
                                    Perfil del Egresado
                                </h3>
                                <p class="text-gray-400 text-sm font-light">
                                    Nuestros egresados son capaces de liderar proyectos complejos, aplicar pensamiento crítico en la resolución de problemas institucionales y nacionales.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR DE ACCIÓN (Derecha) -->
            <div class="w-full lg:w-1/3">
                <div class="sticky top-40 space-y-6" data-aos="fade-left">
                    <div class="bg-white/5 border border-white/10 rounded-[2.5rem] p-10 backdrop-blur-3xl shadow-2xl">
                        <h3 class="text-white text-xl font-black mb-8">Información General</h3>
                        
                        <div class="space-y-6 mb-10">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Duración</span>
                                <span class="text-white text-sm"><?= $prog['duration'] ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Horario</span>
                                <span class="text-white text-sm"><?= $prog['schedule'] ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Inversión</span>
                                <span class="text-accent text-sm font-bold"><?= $prog['cost'] ?></span>
                            </div>
                        </div>

                        <a href="?page=inscripcion" class="w-full py-5 bg-accent text-[#0A101D] font-black rounded-2xl flex items-center justify-center gap-3 uppercase text-xs tracking-widest hover:scale-105 transition-transform shadow-[0_15px_35px_rgba(255,193,7,0.3)]">
                            <i class="fa-solid fa-user-plus"></i>
                            Postular Ahora
                        </a>
                    </div>

                    <div class="bg-accent/10 border border-accent/20 rounded-[2.5rem] p-8 text-center">
                        <p class="text-accent text-xs font-bold uppercase tracking-widest mb-4">¿Necesitas ayuda?</p>
                        <p class="text-white text-sm font-light mb-6">Contacta con un asesor especializado para resolver tus dudas.</p>
                        <a href="#" class="text-white text-xs font-black uppercase tracking-widest flex items-center justify-center gap-2 hover:text-accent transition-colors">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            Hablar por WhatsApp
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
