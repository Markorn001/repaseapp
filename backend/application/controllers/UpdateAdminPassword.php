<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UpdateAdminPassword extends CI_Controller {
    public function index() {
        $this->load->database();
        
        $new_password = 'admin123';
        $password_hash = sha1($new_password);
        
        echo "<h2>Actualizando Contraseña de Admin</h2>";
        echo "<p>Nueva contraseña: $new_password</p>";
        echo "<p>Nuevo hash: $password_hash</p>";
        
        $this->db->where('username', 'admin');
        $this->db->update('users', [
            'password' => $password_hash,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        if ($this->db->affected_rows() > 0) {
            echo "<p style='color:green;'><strong>✓ Contraseña actualizada exitosamente</strong></p>";
            
            // Verificar
            $this->db->where('username', 'admin');
            $query = $this->db->get('users');
            $user = $query->row();
            
            echo "<p>Hash verificado en DB: " . $user->password . "</p>";
            
            if ($user->password === $password_hash) {
                echo "<p style='color:green;'><strong>✓ Verificación exitosa</strong></p>";
            }
        } else {
            echo "<p style='color:red;'>✗ No se pudo actualizar</p>";
        }
    }
}
