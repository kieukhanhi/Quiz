<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Passport_result_M extends ESC_Model
{
	protected $_table_name = 'passport_result';
	protected $_order_by = 'id';
	protected $_primary_key = 'id';
	protected $_random_or_view = 'DESC';
	public $rules = array(
		'question' => array(
			'field' => 'question', 
			'label' => 'Câu hỏi', 
			'rules' => 'trim|required|xss_clean'
		), 
		'answers' => array(
			'field' => 'answers', 
			'label' => 'Đáp án đúng', 
			'rules' => 'trim|required'
		)
	);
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