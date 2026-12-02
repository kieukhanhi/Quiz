<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Feedback_M extends ESC_Model
{
	
	protected $_table_name = 'users_feedback';
	protected $_order_by = 'id';
	protected $_random_or_view = '';
	
	function __construct ()
	{
		parent::__construct();
	}
	public function updateStatus($id){
		$data = $this->get_by('id = '.$id,1);
		$data = $data[0];
		$data['status']=1;
		$this->update($id,$data);
	}
}