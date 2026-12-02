<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Quizzes_exam_M extends ESC_Model
{
	protected $_table_name = 'quiz_exam';
	protected $_order_by = 'id';
	protected $_primary_key = 'id';
	protected $_random_or_view = 'ASC';
	public $rules = array(
		'code' => array(
			'field' => 'quizze_name', 
			'label' => 'Tên bộ đề', 
			'rules' => 'trim|required|xss_clean'
		), 
		'quizze_time' => array(
			'field' => 'quizze_time', 
			'label' => 'Thời gian làm bài', 
			'rules' => 'trim|required'
		),
		'start_day' => array(
			'field' => 'start_day', 
			'label' => 'Ngày bắt đầu', 
			'rules' => 'trim|required'
		),
		'end_day' => array(
			'field' => 'end_day', 
			'label' => 'Ngày kết thúc', 
			'rules' => 'trim|required'
		),
		'gid[]' => array(
			'field' => 'gid[]', 
			'label' => 'Nhóm làm bài', 
			'rules' => 'trim|required'
		),
		'cid[]' => array(
			'field' => 'cid[]', 
			'label' => 'Chủ đề', 
			'rules' => 'trim|required'
		),
		'did[]' => array(
			'field' => 'did[]', 
			'label' => 'Mức độ', 
			'rules' => 'trim|required'
		),
		'number[]' => array(
			'field' => 'number[]', 
			'label' => 'Số câu', 
			'rules' => 'trim|required'
		)
	);
	
	function __construct ()
	{
		parent::__construct();
	}

	function check_default($post_string)
	{
	  return $post_string == '0' ? FALSE : TRUE;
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