<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckClients extends CI_Controller {

    public function index() {
        echo "<h1>Columnas de la tabla clients...</h1>";
        
        $this->load->database();
        $fields = $this->db->list_fields('clients');
        
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
    }
}
