<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Evaluations_M extends ESC_Model
{
	protected $_table_name = 'eapp_evaluations';
	protected $_order_by = 'eid';
	protected $_primary_key = 'eid';
	protected $_random_or_view = 'ASC';

	function __construct ()
	{
		parent::__construct();
	}

	public function get_qui ()
	{
		return $this->get();
	}
	
	public function quiz_list ($where, $limit)
	{
		return $this->get_by($where, $limit);
	}
	
	public function delete_cate ($id)
	{
		$this->delete($id);
	}
	
}