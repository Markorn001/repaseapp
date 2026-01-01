<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckImagesCols extends CI_Controller {

    public function index() {
        $this->load->database();
        $columns = $this->db->list_fields('quotation_images');
        echo json_encode(['columns' => $columns]);
    }
}
