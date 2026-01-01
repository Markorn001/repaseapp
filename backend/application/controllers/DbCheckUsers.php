<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckUsers extends CI_Controller {
    public function index() {
        $this->load->database();
        $fields = $this->db->list_fields('users');
        echo json_encode(['users' => $fields]);
    }
}
