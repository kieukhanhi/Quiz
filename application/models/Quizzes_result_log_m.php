<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Quizzes_Result_Log_M extends ESC_Model
{
	protected $_table_name = 'quiz_result_log';
	protected $_order_by = 'id';
	protected $_random_or_view = 'ASC';

	function __construct ()
	{
		parent::__construct();
	}
	
}