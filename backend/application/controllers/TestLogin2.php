<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TestLogin2 extends CI_Controller {
    public function index() {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        $this->load->database();
        
        echo "<h2>Debug Login Detallado</h2>";
        
        $username = 'admin';
        $password = 'admin123';
        $password_hash = sha1($password);
        
        echo "<p><strong>Datos de entrada:</strong></p>";
        echo "<p>Username: $username</p>";
        echo "<p>Password: $password</p>";
        echo "<p>SHA1 Hash: $password_hash</p>";
        
        // Consulta directa
        $this->db->where('username', $username);
        $query = $this->db->get('users');
        
        echo "<p><strong>Resultados de búsqueda:</strong></p>";
        echo "<p>Filas encontradas: " . $query->num_rows() . "</p>";
        
        if ($query->num_rows() > 0) {
            $user = $query->row();
            echo "<p>Usuario encontrado: " . $user->username . "</p>";
            echo "<p>Status: " . $user->status . "</p>";
            echo "<p>Hash en DB: " . $user->password . "</p>";
            echo "<p>Hash calculado: " . $password_hash . "</p>";
            
            if ($user->password === $password_hash) {
                echo "<p style='color:green;'><strong>✓ HASH COINCIDE</strong></p>";
            } else {
                echo "<p style='color:red;'><strong>✗ HASH NO COINCIDE</strong></p>";
                echo "<p>Comparación carácter por carácter:</p>";
                echo "<p>DB: " . strlen($user->password) . " caracteres</p>";
                echo "<p>Calc: " . strlen($password_hash) . " caracteres</p>";
            }
            
            if ($user->status !== 'active') {
                echo "<p style='color:orange;'><strong>⚠ Usuario no está activo</strong></p>";
            }
        } else {
            echo "<p style='color:red;'>✗ Usuario no encontrado</p>";
        }
    }
}
