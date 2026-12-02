<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Quizzes_Result_M extends ESC_Model
{
	protected $_table_name = 'quiz_result';
	protected $_order_by = 'id';
	protected $_random_or_view = 'RANDOM';

	function __construct ()
	{
		parent::__construct();
	}
	
	public function quiz_list ($where, $limit = NULL)
	{
		return $this->get_by($where, $limit);
	}
	
	public function get_num ($where, $limit = NULL)
	{
		$this->_random_or_view = "DESC";
		return $this->get_by($where, $limit);
	}
	
	public function quiz_last_list ($where, $limit = NULL)
	{
		$this->_random_or_view = "DESC";
		$results = $this->get_by($where, $limit);
		if($results)
			return $results[0];
		return null;
	}
}