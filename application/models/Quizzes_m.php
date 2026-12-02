<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Quizzes_M extends ESC_Model
{
	protected $_table_name = 'quiz_bank';
	protected $_order_by = 'id';
	protected $_random_or_view = 'RANDOM';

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
}