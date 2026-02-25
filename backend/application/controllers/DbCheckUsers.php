<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DbCheckUsers extends CI_Controller {

    public function index() {
        echo "<h1>Columnas de la tabla users...</h1>";
        
        $this->load->database();
        $fields = $this->db->list_fields('users');
        
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
        
        // Ver los primeros 5 usuarios para ver datos reales
        $query = $this->db->get('users', 5);
        echo "<h2>Datos de muestra:</h2>";
        echo "<pre>";
        print_r($query->result_array());
        echo "</pre>";
    }
}
