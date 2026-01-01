<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckImages extends CI_Controller {

    public function index() {
        $this->load->database();
        $tables = $this->db->list_tables();
        $quotation_files_exists = in_array('quotation_files', $tables);
        $files_columns = $quotation_files_exists ? $this->db->list_fields('quotation_files') : [];
        
        echo json_encode([
            'quotation_files_exists' => $quotation_files_exists,
            'columns' => $files_columns,
            'all_tables' => $tables
        ]);
    }
}
