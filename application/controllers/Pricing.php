<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pricing extends App_Controller {

    public function index() {
        $this->load->view('pricing_view');
    }

}
