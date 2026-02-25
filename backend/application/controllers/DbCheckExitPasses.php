<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckExitPasses extends CI_Controller {

    public function index() {
        echo "<h1>Columnas de la tabla exit_passes...</h1>";
        
        $this->load->database();
        
        if ($this->db->table_exists('exit_passes')) {
            $fields = $this->db->list_fields('exit_passes');
            echo "<pre>";
            print_r($fields);
            echo "</pre>";
        } else {
            echo "La tabla exit_passes no existe.";
        }
    }
}
