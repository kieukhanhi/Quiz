<?php



defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Frontend_Controller {

	public function __construct ()
	{
		parent::__construct();
	}
	
	public function index()
    {
        $data['title'] = '.:: Đánh giá năng lực ::.';
		$data["non_quizz"] = true;
		$data['session'] = $this->session->userdata;
        $data['error'] = $this->session->userdata('alert');
        $data['error_type'] = $this->session->userdata('alert_type');
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $data['main'] = 'home';
        $this->smarty->view('layout_main.tpl',$data);
    }
	
}
