<?php
// public/index.php - Controlador Frontal Único (Flat-File Architecture)

// 1. Cargar archivo central de configuración y utilidades (anti-XSS incluido)
require_once dirname(__DIR__) . '/config/config.php';

// 2. Sistema de enrutamiento estricto
// Prevención de ataques LFI (Local File Inclusion) filtrando estrictamente las vistas.
$page = isset($_GET['page']) ? filter_var($_GET['page'], FILTER_SANITIZE_STRING) : 'home';
$allowed_pages = ['home', 'escuela', 'admision', 'programas', 'sgi', 'inscripcion', 'detalle_programa'];

// 3. Renderizado - Header
require_once APP_PATH . '/views/header.php';

// 4. Renderizado - Vista Principal
if (in_array($page, $allowed_pages)) {
    $view_path = APP_PATH . '/views/' . $page . '.php';
    if (file_exists($view_path)) {
        require_once $view_path;
    } else {
        echo "<main class='flex-grow flex items-center justify-center min-h-screen text-center'>
                <h1 class='text-2xl text-white'>La vista solicitada no fue encontrada en el sistema.</h1>
              </main>";
    }
} else {
    echo "<main class='flex-grow flex items-center justify-center min-h-screen text-center'>
            <h1 class='text-4xl text-white font-bold tracking-wider'>Error 404 <br> <span class='text-accent mt-2 block text-lg'>Página no encontrada</span></h1>
          </main>";
}

// 5. Renderizado - Footer
require_once APP_PATH . '/views/footer.php';
