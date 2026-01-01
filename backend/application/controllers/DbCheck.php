<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheck extends CI_Controller {

    public function index() {
        $this->load->database();
        $fields = $this->db->list_fields('quotations');
        $item_fields = $this->db->list_fields('quotation_items');
        echo json_encode(['quotations' => $fields, 'items' => $item_fields]);
    }
}
