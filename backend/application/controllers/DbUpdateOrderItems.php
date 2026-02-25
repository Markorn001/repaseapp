<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbUpdateOrderItems extends CI_Controller {

    public function index() {
        echo "<h1>Actualizando tabla order_supplier_items...</h1>";
        
        $this->load->database();
        $this->load->dbforge();
        
        if (!$this->db->field_exists('delivery_time', 'order_supplier_items')) {
            $fields = array(
                'delivery_time' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '100',
                    'null' => TRUE,
                    'after' => 'supplier_cost'
                )
            );
            
            if ($this->dbforge->add_column('order_supplier_items', $fields)) {
                echo "<p style='color: green;'>Columna 'delivery_time' agregada exitosamente.</p>";
            } else {
                echo "<p style='color: red;'>Error al agregar la columna.</p>";
            }
        } else {
            echo "<p style='color: blue;'>La columna 'delivery_time' ya existe.</p>";
        }
    }
}
