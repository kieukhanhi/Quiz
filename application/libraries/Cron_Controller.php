<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cron_Controller extends ESC_Controller
{	
	function __construct ()
	{
		parent::__construct();
		$this->data['meta_title'] = 'My awesome CMS';
		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->load->model('user_m');
	}
}