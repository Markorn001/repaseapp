<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbUpdateExitPasses extends CI_Controller {

    public function index() {
        echo "<h1>Actualizando tabla exit_passes...</h1>";
        
        $this->load->database();
        $this->load->dbforge();
        
        if (!$this->db->field_exists('shipping_method', 'exit_passes')) {
            $fields = array(
                'shipping_method' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '100',
                    'null' => TRUE,
                    'after' => 'delivery_address'
                )
            );
            
            if ($this->dbforge->add_column('exit_passes', $fields)) {
                echo "<p style='color: green;'>Columna 'shipping_method' agregada exitosamente.</p>";
            } else {
                echo "<p style='color: red;'>Error al agregar la columna.</p>";
            }
        } else {
            echo "<p style='color: blue;'>La columna 'shipping_method' ya existe.</p>";
        }
    }
}
