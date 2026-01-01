<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CheckPassword extends CI_Controller {
    public function index() {
        $this->load->database();
        
        // Obtener el usuario admin
        $this->db->where('username', 'admin');
        $query = $this->db->get('users');
        $user = $query->row();
        
        if ($user) {
            echo "<h2>Usuario Admin encontrado:</h2>";
            echo "<p>ID: " . $user->id . "</p>";
            echo "<p>Username: " . $user->username . "</p>";
            echo "<p>Hash actual en DB: " . $user->password . "</p>";
            echo "<p>Hash de 'admin123': " . sha1('admin123') . "</p>";
            
            if ($user->password === sha1('admin123')) {
                echo "<p style='color: green;'><strong>✓ La contraseña 'admin123' es CORRECTA</strong></p>";
            } else {
                echo "<p style='color: red;'><strong>✗ La contraseña NO coincide</strong></p>";
                echo "<p>Actualizando contraseña a 'admin123'...</p>";
                
                // Actualizar la contraseña
                $this->db->where('id', $user->id);
                $this->db->update('users', ['password' => sha1('admin123')]);
                
                echo "<p style='color: green;'><strong>✓ Contraseña actualizada exitosamente</strong></p>";
            }
        } else {
            echo "<p style='color: red;'>Usuario admin no encontrado</p>";
        }
    }
}
