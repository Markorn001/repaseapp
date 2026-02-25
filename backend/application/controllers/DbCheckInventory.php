<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckInventory extends CI_Controller {

    public function index() {
        echo "<h1>Columnas de la tabla inventory...</h1>";
        
        $this->load->database();
        $fields = $this->db->list_fields('inventory');
        
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
    }
}
