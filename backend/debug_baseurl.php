<?php
// Archivo temporal de diagnóstico - ELIMINAR DESPUÉS DE USAR
echo "<h2>Diagnóstico de base_url</h2>";
echo "<pre>";
echo "HTTP_HOST: " . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'NO DEFINIDO') . "\n";
echo "SCRIPT_NAME: " . (isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : 'NO DEFINIDO') . "\n";
echo "HTTPS: " . (isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : 'NO DEFINIDO') . "\n";
echo "SERVER_PORT: " . (isset($_SERVER['SERVER_PORT']) ? $_SERVER['SERVER_PORT'] : 'NO DEFINIDO') . "\n";
echo "strpos check: " . (strpos($_SERVER['HTTP_HOST'], 'repase.mx') !== false ? 'ES PRODUCCIÓN' : 'NO es producción') . "\n";
echo "</pre>";

// Simular la lógica de config.php
if (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'repase.mx') !== false) {
    $base = 'https://repase.mx/opera360/backend/';
    echo "<p style='color:green; font-size:20px;'><b>✅ Producción detectada → base_url = $base</b></p>";
} else {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    $script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
    $path = str_replace('\\', '/', dirname($script));
    $path = ($path == '/' || $path == '\\') ? '' : $path;
    $base = $protocol . $host . $path . '/';
    echo "<p style='color:red; font-size:20px;'><b>❌ NO detectó producción → base_url = $base</b></p>";
}

// Ahora probar con CodeIgniter real
define('BASEPATH', __DIR__ . '/system/');
define('APPPATH', __DIR__ . '/application/');
define('ENVIRONMENT', 'development');
require_once __DIR__ . '/application/config/config.php';
echo "<p><b>base_url real del config.php:</b> " . $config['base_url'] . "</p>";

// Test de imagen
echo "<h3>Test de imagen:</h3>";
echo "<p>URL que se generaría: <code>" . $config['base_url'] . "uploads/cotizaciones/b2ebcbc15228b348f38fe03d31cd13a2.jpeg</code></p>";
echo "<img src='" . $config['base_url'] . "uploads/cotizaciones/b2ebcbc15228b348f38fe03d31cd13a2.jpeg' style='max-width:300px; border:2px solid red;'>";
