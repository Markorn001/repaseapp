<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbAddQuoteCols extends CI_Controller {

    public function index() {
        $this->load->database();
        $this->load->dbforge();

        $fields = [
            'valid_until' => [
                'type' => 'DATE',
                'null' => TRUE,
                'after' => 'quotation_date'
            ],
            'exchange_rate' => [
                'type' => 'DECIMAL',
                'constraint' => '10,4',
                'default' => '1.0000',
                'after' => 'currency'
            ]
        ];

        // Check if exists before adding to avoid error
        if (!$this->db->field_exists('valid_until', 'quotations')) {
             $this->dbforge->add_column('quotations', ['valid_until' => $fields['valid_until']]);
             echo "Added valid_until.<br>";
        } else {
             echo "valid_until already exists.<br>";
        }

        if (!$this->db->field_exists('exchange_rate', 'quotations')) {
             $this->dbforge->add_column('quotations', ['exchange_rate' => $fields['exchange_rate']]);
             echo "Added exchange_rate.<br>";
        } else {
             echo "exchange_rate already exists.<br>";
        }
        
        echo "Done.";
    }
}
