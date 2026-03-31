<?php
/**
 * ROUTER API - PORTAL POSGRADO UNAC
 * Centraliza la lectura y escritura hacia Google Sheets.
 */

// 1. Configuración de errores para diagnóstico
ini_set('display_errors', 0); // Desactivar en producción para evitar romper JSON
error_reporting(E_ALL);

require_once '../../app/controllers/SheetsController.php';
use App\Controllers\SheetsController;

header('Content-Type: application/json');

$sheets = new SheetsController();
$action = $_GET['action'] ?? $_POST['action'] ?? null;

// Si es un POST con JSON, capturamos el cuerpo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input) {
        $action = $input['action'] ?? $action;
    }
}

try {
    switch ($action) {
        case 'get_config':
            // Obtener todo en una sola petición (3 veces más rápido)
            $res = $sheets->allConfig();
            
            if (!$res || !isset($res['success']) || !$res['success']) {
                throw new Exception($res['error'] ?? 'Error de conexión con Google');
            }

            $unidades  = parseTable(['data' => $res['unidades']]);
            $tipos     = parseTable(['data' => $res['tipos']]);
            $programas = [];
            
            if (isset($res['programas'])) {
                for ($i = 1; $i < count($res['programas']); $i++) {
                    $row = $res['programas'][$i];
                    if(!empty($row[0])) {
                        $programas[] = [
                            'id' => $row[0],
                            'id_unidad' => $row[1] ?? '',
                            'id_tipo' => $row[2] ?? '',
                            'nombre' => $row[3] ?? ''
                        ];
                    }
                }
            }

            echo json_encode([
                'success' => true,
                'config' => ['unidades' => $unidades, 'tipos' => $tipos, 'programas' => $programas]
            ]);
            break;

        case 'save_inscription':
            if (!$input) throw new Exception("No se recibieron datos.");

            // Sanitización básica
            $cleanData = [
                'nombre' => htmlspecialchars($input['nombre'] ?? '', ENT_QUOTES, 'UTF-8'),
                'apellidos' => htmlspecialchars($input['apellidos'] ?? '', ENT_QUOTES, 'UTF-8'),
                'email' => filter_var($input['email'] ?? '', FILTER_SANITIZE_EMAIL),
                'dni' => htmlspecialchars($input['dni'] ?? '', ENT_QUOTES, 'UTF-8'),
                'celular' => htmlspecialchars($input['celular'] ?? '', ENT_QUOTES, 'UTF-8'),
                'fechaNacimiento' => htmlspecialchars($input['fechaNacimiento'] ?? '', ENT_QUOTES, 'UTF-8'),
                'idPrograma' => $input['idPrograma'] ?? null,
                'medioConocimiento' => htmlspecialchars($input['medioConocimiento'] ?? '', ENT_QUOTES, 'UTF-8')
            ];

            $result = $sheets->saveInscription($cleanData);
            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

/**
 * Función auxiliar para limpiar datos de tablas simples
 */
function parseTable($raw) {
    $items = [];
    if ($raw && isset($raw['data'])) {
        for ($i = 1; $i < count($raw['data']); $i++) {
            $row = $raw['data'][$i];
            if(!empty($row[0])) {
                $items[] = ['id' => $row[0], 'nombre' => $row[1] ?? ''];
            }
        }
    }
    return $items;
}
