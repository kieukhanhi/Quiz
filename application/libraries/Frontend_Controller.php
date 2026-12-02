<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Frontend_Controller extends ESC_Controller
{	
	function __construct ()
	{
		parent::__construct();
		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->model('user_m');
		$this->load->model('usergroup_m');
		$this->load->model('quizzes_m');
		$this->load->model('quizzes_result_m');
		//var_dump('Welcome from Frontend Controller');
		// Login check
		$exception_uris = array(
			'user/login', 
			'user/logout'
		);
		if (in_array(uri_string(), $exception_uris) == FALSE) {
			if(uri_string() != "user/feedback" && uri_string() != "user/forget"){
				if ($this->user_m->loggedin() == FALSE) {
					redirect('user/login');
				}else{
					$allowedTitles = array('SD', 'HR', 'SC', 'RSM', 'KAM', 'KATL', 'MCM', 'ADM','HO','MSM');
					if (in_array($this->session->userdata['title'], $allowedTitles) == TRUE) {
						redirect('user/logout');
					}
				}
			}
		}
	}
}