<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbUpdateSoldTo extends CI_Controller {

    public function index() {
        echo "<h1>Verificando campo sold_to_company en tabla quotations...</h1>";
        
        $this->load->database();
        $this->load->dbforge();
        
        if (!$this->db->field_exists('sold_to_company', 'quotations')) {
            $fields = array(
                'sold_to_company' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null' => TRUE,
                    'after' => 'order_delivery_date'
                )
            );
            
            if ($this->dbforge->add_column('quotations', $fields)) {
                echo "<p style='color: green;'>Columna 'sold_to_company' agregada exitosamente.</p>";
            } else {
                echo "<p style='color: red;'>Error al agregar la columna.</p>";
            }
        } else {
            echo "<p style='color: blue;'>La columna 'sold_to_company' ya existe.</p>";
        }
    }
}
