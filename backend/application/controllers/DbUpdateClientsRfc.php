<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbUpdateClientsRfc extends CI_Controller {

    public function index() {
        echo "<h1>Actualizando tabla clients...</h1>";
        
        $this->load->database();
        $this->load->dbforge();
        
        if (!$this->db->field_exists('rfc', 'clients')) {
            $fields = array(
                'rfc' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '20',
                    'null' => TRUE,
                    'after' => 'empresa'
                )
            );
            
            if ($this->dbforge->add_column('clients', $fields)) {
                echo "<p style='color: green;'>Columna 'rfc' agregada exitosamente.</p>";
            } else {
                echo "<p style='color: red;'>Error al agregar la columna.</p>";
            }
        } else {
            echo "<p style='color: blue;'>La columna 'rfc' ya existe.</p>";
        }
    }
}
