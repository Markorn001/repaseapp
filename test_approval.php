<?php
// Script de prueba para ver el error real
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simular la aprobación de una cotización
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REQUEST_URI'] = '/api/update_status/1';

// Datos de prueba
$test_data = [
    'status' => 'approved',
    'order_type' => 'national',
    'order_prefix' => 'OP'
];

// Simular php://input
file_put_contents('php://input', json_encode($test_data));

// Cargar CodeIgniter
define('BASEPATH', true);
require_once __DIR__ . '/backend/index.php';
