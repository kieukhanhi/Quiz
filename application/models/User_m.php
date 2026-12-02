<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class User_M extends ESC_Model
{
	
	protected $_table_name = 'users';
	protected $_order_by = 'name';
	protected $_random_or_view = '';
	public $rules = array(
		'code' => array(
			'field' => 'username', 
			'label' => 'Tên đăng nhập', 
			'rules' => 'trim|required|xss_clean'
		), 
		'password' => array(
			'field' => 'password', 
			'label' => 'Mật khẩu', 
			'rules' => 'trim|required'
		)
	);
	public $forget = array(
		'email' => array(
			'field' => 'email', 
			'label' => 'Email', 
			'rules' => 'trim|required|valid_email'
		)
	);
	public $feedback = array(
		'fullname' => array(
			'field' => 'fullname', 
			'label' => 'Họ và tên', 
			'rules' => 'trim|required|xss_clean'
		), 
		'code' => array(
			'field' => 'code', 
			'label' => 'Mã nhân viên', 
			'rules' => 'trim|required'
		), 
		'phone' => array(
			'phone' => 'phone', 
			'label' => 'Số điện thoại', 
			'rules' => 'trim|required'
		), 
		'email' => array(
			'field' => 'email', 
			'label' => 'Email', 
			'rules' => 'trim|required|valid_email'
		), 
		'note' => array(
			'field' => 'note', 
			'label' => 'Nội dung phản hồi', 
			'rules' => 'trim|required'
		)
	);
	public $changePass = array(
		'password' => array(
			'field' => 'password', 
			'label' => 'Mật khẩu hiện tại', 
			'rules' => 'trim|required'
		), 
		'new_password' => array(
			'field' => 'new_password', 
			'label' => 'Mật khẩu mới', 
			'rules' => 'trim|required'
		), 
		'renew_password' => array(
			'field' => 'renew_password', 
			'label' => 'Xác nhận mật khẩu mới', 
			'rules' => 'trim|required'
		)
	);
	public $rules_admin = array(
		'code' => array(
			'field' => 'code', 
			'label' => 'Mã nhân viên', 
			'rules' => 'trim|required|xss_clean'
		),
		'password' => array(
			'field' => 'password', 
			'label' => 'Mật khẩu', 
			'rules' => 'trim'
		),
		'password2' => array(
			'field' => 'password2', 
			'label' => 'Xác nhận mật khẩu', 
			'rules' => 'trim|matches[password]'
		),
		'email' => array(
			'field' => 'email', 
			'label' => 'Email', 
			'rules' => 'trim|required|valid_email|callback__unique_email|xss_clean'
		),
		'name' => array(
			'field' => 'name', 
			'label' => 'Họ và tên', 
			'rules' => 'trim|required|xss_clean'
		),
		'gid' => array(
			'field' => 'gid', 
			'label' => 'Chứ vụ', 
			'rules' => 'required'
		),
		'phone' => array(
			'field' => 'phone', 
			'label' => 'Số điện thoại', 
			'rules' => 'required'
		),
	);

	function __construct ()
	{
		parent::__construct();
	}

	public function login ()
	{
		$user = $this->get_by(array(
			'code' => $this->input->post('username'),
			'password' => $this->hash($this->input->post('password')),
		), '', TRUE);
		if (count($user)) {
			// Log in user
			$data = array(
				'code' => $user->code,
				'name' => $user->name,
				'email' => $user->email,
				'title' => $user->title,
				'id' => $user->id,
				'group' => $user->gid,
				'status' => $user->status,
				'done' => $user->done,
				'caching' => $user->caching,
				'loggedin' => TRUE,
			);
			$this->session->set_userdata($data);
			return true;
		}else{
			return false;
		}
	}

	public function logout ()
	{
		$this->session->sess_destroy();
	}

	public function loggedin ()
	{
		return (bool) $this->session->userdata('loggedin');
	}
	
	public function get_new(){
		$user = new stdClass();
		$user->code = '';
		$user->password = '';
		$user->name = '';
		$user->title = '';
		$user->gid = '';
		$user->code_rsm = '';
		$user->code_sales_sup = '';
		$user->code_team_leader = '';
		$user->phone = '';
		$user->email = '';
		$user->status = '';
		$user->note = '';
		return $user;
	}

	public function hash ($string)
	{
		return hash('sha512', $string . config_item('encryption_key'));
	}
	
	public function update_password($id,$new_password)
	{
		$data = array('password'=>$new_password);
		$this->update($id,$data);
	}
	
	public function insertFB($data)
	{
		$this->_table_name = "users_feedback";
		return $this->save($data);
	}
	
	public function get_user($id){
		$result = $this->get_by("id = $id",1);
		return $result[0];
	}
}