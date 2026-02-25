<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckQuotations extends CI_Controller {

    public function index() {
        echo "<h1>Columnas de la tabla quotations...</h1>";
        
        $this->load->database();
        $fields = $this->db->list_fields('quotations');
        
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
    }
}
