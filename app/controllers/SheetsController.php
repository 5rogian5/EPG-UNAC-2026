<?php
/**
 * REGLA DE NEGOCIO: Toda comunicación Backend debe ser SIN cURL.
 * Este controlador gestiona las peticiones a Google Apps Script usando file_get_contents.
 */

namespace App\Controllers;

class SheetsController {

    // URL de la Web App desplegada en Google Apps Script
    private $gas_url = 'https://script.google.com/macros/s/AKfycbxndIlPYjBC_9oSrZvzHwmYYco49XuF2xjvQsZdULPHTMD7S-yACStcV26ZwfYD2dE/exec';
    
    // Palabra clave de seguridad para autorizar el acceso al AppScript
    private $api_key = 'MI_PALABRA_CLAVE_EPG';

    /**
     * Leer datos de Google Sheets
     * @param string|null $sheetName Nombre de la pestaña (opcional)
     * @return array Respuesta decodificada
     */
    public function read($sheetName = null) {
        $query = http_build_query([
            'action' => 'read',
            'apiKey' => $this->api_key,
            'sheetName' => $sheetName
        ]);

        return $this->request('GET', null, $query);
    }

    /**
     * Obtener toda la configuración del formulario en una sola petición (3 veces más rápido)
     */
    public function allConfig() {
        $query = http_build_query([
            'action' => 'read_config',
            'apiKey' => $this->api_key
        ]);

        return $this->request('GET', null, $query);
    }

    /**
     * Enviar datos a Google Sheets (Append Row)
     * @param array $values Lista de valores a insertar
     * @param string|null $sheetName Nombre de la pestaña (opcional)
     * @return array Respuesta decodificada
     */
    public function append($values, $sheetName = null) {
        $payload = [
            'action' => 'append',
            'apiKey' => $this->api_key,
            'sheetName' => $sheetName, // Destino dinámico (ej: 'Inscripciones')
            'values' => $values
        ];

        return $this->request('POST', $payload);
    }

    /**
     * Proceso Relacional: Inserta en múltiples tablas sincronizadas
     */
    public function saveInscription($data) {
        // REGLA DE SEGURIDAD: Nunca enviar contraseñas en texto plano.
        // Generamos un Hash robusto (bcrypt) usando el DNI como clave inicial.
        if (isset($data['dni'])) {
            $data['password'] = password_hash((string)$data['dni'], PASSWORD_DEFAULT);
        }

        $payload = array_merge([
            'action' => 'save_inscription',
            'apiKey' => $this->api_key
        ], $data);

        return $this->request('POST', $payload);
    }

    /**
     * Motor de peticiones HTTP nativo (Especialmente adaptado para servidores SIN cURL)
     */
    private function request($method, $data = null, $query = null) {
        $url = $this->gas_url;
        if ($query) {
            $url .= (strpos($url, '?') === false ? '?' : '&') . $query;
        }

        $options = [
            'http' => [
                'method'  => $method,
                'header'  => "Content-Type: application/json\r\n", // Obligatorio para GAS
                'ignore_errors' => true, // Capturar errores HTTP en el stream
                'follow_location' => 1, // IMPORTANTE: GAS realiza redirecciones HTTP 302
                'max_redirects' => 5
            ]
        ];

        if ($data && $method === 'POST') {
            $options['http']['content'] = json_encode($data);
        }

        try {
            $context = stream_context_create($options);
            $response = file_get_contents($url, false, $context);
            
            if ($response === false) {
                return ['success' => false, 'message' => 'Error de conexión con el Servidor Google'];
            }

            return json_decode($response, true);
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Excepción de Red: ' . $e->getMessage()];
        }
    }
}
