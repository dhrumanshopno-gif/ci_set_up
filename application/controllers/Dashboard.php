<?php
defined('BASEPATH') OR exit('No direct script access allowed');

 


class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library(['session', 'form_validation']);
    }
	 
	public function index()
	{    
	 
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
	    $data['page'] = 'pages/dashboard';
		 
		$this->load->view('layouts/main', $data);
	}
}