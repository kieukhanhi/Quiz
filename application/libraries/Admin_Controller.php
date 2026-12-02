<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_Controller extends ESC_Controller
{	
	function __construct ()
	{
		parent::__construct();
		$this->data['meta_title'] = 'My awesome CMS';
		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->load->model('user_m');
		
		// Login check
		$exception_uris = array(
			'admin/user/login', 
			'admin/user/logout'
		);
		if (in_array(uri_string(), $exception_uris) == FALSE) {
			if(uri_string()!= "admin/user/forget"){
				if ($this->user_m->loggedin() == FALSE) {
					redirect('admin/user/login');
				}else{
					$allowedTitles = array('SD', 'HR', 'SC', 'RSM', 'KAM', 'SS', 'KAS', 'KATL', 'MCM', 'ADM','HO','MSM');
					if (in_array($this->session->userdata['title'], $allowedTitles) == FALSE) {
						redirect('user/logout');
					}
				}
			}
		}
	}
}