<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckColumns extends CI_Controller {

    public function index() {
        $this->load->database();
        $q_columns = $this->db->list_fields('quotations');
        $qi_columns = $this->db->list_fields('quotation_items');
        
        echo json_encode([
            'quotations' => $q_columns,
            'quotation_items' => $qi_columns
        ]);
    }
}
