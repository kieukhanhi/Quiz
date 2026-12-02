<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ESC_Controller extends CI_Controller {
	public $data = array();
		function __construct() {
			parent::__construct();			
			$this->data['errors'] = array();
			$this->data['site_name'] = config_item('site_name');
			$this->data['target_dir'] = config_item('target_dir');
		}
}