<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DebugUserModel extends CI_Controller {
    public function index() {
        $this->load->model('User_model');
        echo "User_model loaded successfully";
    }
}
