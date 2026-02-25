<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckExitPassItems extends CI_Controller {

    public function index() {
        echo "<h1>Columnas de la tabla exit_pass_items...</h1>";
        
        $this->load->database();
        $fields = $this->db->list_fields('exit_pass_items');
        
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
    }
}
