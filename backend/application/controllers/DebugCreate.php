<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DebugCreate extends CI_Controller {

    public function index() {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $this->load->model('Quotation_model');
        $this->load->model('Client_model');
        $this->load->model('User_model');

        echo "Models Loaded.<br>";

        $data = [
            'client_id' => 1, // Assume client 1 exists
            'client_name' => 'Debug Client',
            'quotation_date' => date('Y-m-d'),
            'items' => [
                [
                    'item_number' => 1,
                    'part_number' => '123',
                    'description' => 'Test Item',
                    'quantity' => 1,
                    'unit_price' => 100,
                    'subtotal' => 100,
                    'delivery_time' => '1 week'
                ]
            ],
            'status' => 'draft',
            'created_by' => 1,
            'validity_days' => 15,
            'payment_terms' => 'credito',
            'delivery_location' => 'Test Loc',
            'brand' => 'Test Brand',
            'tax_rate' => 0.16,
            'discount_rate' => 0
        ];

        try {
            echo "Attempting create_quotation...<br>";
            $id = $this->Quotation_model->create_quotation($data);
            if ($id) {
                echo "Success! ID: " . $id;
            } else {
                echo "Failed (returned false).";
            }
        } catch (Throwable $e) {
            echo "Exception/Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
    }
}
