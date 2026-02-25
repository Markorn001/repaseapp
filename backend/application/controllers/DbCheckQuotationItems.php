<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckQuotationItems extends CI_Controller {

    public function index() {
        echo "<h1>Columnas de la tabla quotation_items...</h1>";
        
        $this->load->database();
        $fields = $this->db->list_fields('quotation_items');
        
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
    }
}
