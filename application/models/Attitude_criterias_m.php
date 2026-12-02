<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Attitude_criterias_M extends ESC_Model
{
	protected $_table_name = 'attitude_criterias';
	protected $_order_by = 'id';
	protected $_primary_key = 'id';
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