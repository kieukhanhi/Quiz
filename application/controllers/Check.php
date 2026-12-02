<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Check extends Check_Controller {

	public function __construct ()
	{
		parent::__construct();
	}
	
	public function index($code=NULL)
    {
		if($code){
			$this->load->model('user_m');
			$this->user_m->save( array('received' => 1), $code);
		}
	}
}