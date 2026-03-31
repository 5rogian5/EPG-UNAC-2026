<?php
// Configuración base de la aplicación y funciones core
define('APP_PATH', dirname(__DIR__) . '/app');
define('DATA_PATH', dirname(__DIR__) . '/data');
define('BASE_URL', '/PROYECTO-POSGRADO-EPG/public');

/**
 * Función global de saneamiento anti-XSS.
 * Obligatoria para imprimir cualquier salida al HTML.
 */
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}
