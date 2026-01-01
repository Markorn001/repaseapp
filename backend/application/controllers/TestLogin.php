<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TestLogin extends CI_Controller {
    public function index() {
        // Habilitar errores
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        $this->load->model('User_model');
        $this->load->library('session');
        
        echo "<h2>Probando login...</h2>";
        
        $username = 'admin';
        $password = 'admin123';
        
        echo "<p>Verificando credenciales para: $username / $password</p>";
        
        try {
            $user = $this->User_model->verify_login($username, $password);
            
            if ($user) {
                echo "<p style='color:green;'>✓ Usuario autenticado correctamente</p>";
                echo "<pre>";
                print_r($user);
                echo "</pre>";
                
                // Probar sesión
                $session_data = [
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'full_name' => $user->full_name,
                    'role' => $user->role,
                    'logged_in' => true
                ];
                
                echo "<p>Intentando crear sesión...</p>";
                $this->session->set_userdata($session_data);
                echo "<p style='color:green;'>✓ Sesión creada correctamente</p>";
                
            } else {
                echo "<p style='color:red;'>✗ Credenciales incorrectas</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color:red;'>✗ Error: " . $e->getMessage() . "</p>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
    }
}
