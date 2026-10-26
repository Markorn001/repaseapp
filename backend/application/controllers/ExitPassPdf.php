<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ExitPassPdf extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Exit_pass_model');
        $this->load->model('Client_model');
        $this->load->model('Settings_model');
    }

    public function index($id) {
        // Obtener datos
        $pass = $this->Exit_pass_model->get_exit_pass_by_id($id);
        
        if (!$pass) {
            show_404();
            return;
        }

        // Obtener información del cliente incluyendo RFC
        $client = $this->Client_model->get_client_by_id($pass->client_id);
        $client_rfc = $client ? ($client->rfc ?? '') : '';

        $items = $this->Exit_pass_model->get_exit_pass_items($id);

        // Remitente configurable (Configuración > Pases de Salida)
        $sender = $this->Settings_model->get_exit_pass_sender();

        $data = [
            'pass' => $pass,
            'items' => $items,
            'client_rfc' => $client_rfc,
            'sender' => $sender
        ];

        $this->load->view('pdf/exit_pass_template', $data);
    }
}
