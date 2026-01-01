<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ExitPassPdf extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Exit_pass_model');
        // $this->load->model('Client_model'); // Ya incluido en Exit_pass_model joins probablemente
    }

    public function index($id) {
        // Obtener datos
        $pass = $this->Exit_pass_model->get_exit_pass_by_id($id);
        
        if (!$pass) {
            show_404();
            return;
        }

        $items = $this->Exit_pass_model->get_exit_pass_items($id);
        
        $data = [
            'pass' => $pass,
            'items' => $items
        ];

        $this->load->view('pdf/exit_pass_template', $data);
    }
}
