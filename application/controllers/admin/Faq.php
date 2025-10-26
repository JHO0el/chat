<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Faq extends AdminController
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index(){
        $this->load->view('admin/faq/manage',[]);
    }

}
