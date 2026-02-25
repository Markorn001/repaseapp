<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckOrderItems extends CI_Controller {

    public function index() {
        echo "<h1>Columnas de la tabla order_supplier_items...</h1>";
        
        $this->load->database();
        
        if ($this->db->table_exists('order_supplier_items')) {
            $fields = $this->db->list_fields('order_supplier_items');
            echo "<pre>";
            print_r($fields);
            echo "</pre>";
        } else {
            echo "La tabla order_supplier_items no existe.";
        }
    }
}
