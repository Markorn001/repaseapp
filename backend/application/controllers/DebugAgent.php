<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DebugAgent extends CI_Controller {

    public function index() {
        $this->load->database();
        // Manually run query to avoid model loading issues first
        $query = $this->db->query("SELECT * FROM clients LIMIT 1");
        if ($query) {
             echo "Clients Table OK. count: " . $query->num_rows() . "\n";
             $row = $query->row();
             echo json_encode($row);
        } else {
             $error = $this->db->error();
             echo "DB Error: " . $error['message'];
        }

        echo "\n\nTesting Model:\n";
        $this->load->model('Client_model');
        try {
            $clients = $this->Client_model->get_all_clients();
            echo "Model Count: " . count($clients);
        } catch (Exception $e) {
            echo "Model Error: " . $e->getMessage();
        }
    }
}
