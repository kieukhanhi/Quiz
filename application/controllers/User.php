<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends Frontend_Controller
{

	public function __construct ()
	{
		parent::__construct();
		$this->data['title'] = 'Login';
		$this->data['non_quizz'] = false;
	}

	public function index ()
	{
		// Fetch all users
		$this->data['users'] = $this->user_m->get();
		
		// Load view
		$this->data['subview'] = 'admin/user/index';
		$this->load->view('layout_main', $this->data);
	}

	public function edit ($id = NULL)
	{
		// Fetch a user or set a new one
		if ($id) {
			$this->data['user'] = $this->user_m->get($id);
			count($this->data['user']) || $this->data['errors'][] = 'User could not be found';
		}
		else {
			$this->data['user'] = $this->user_m->get_new();
		}
		
		// Set up the form
		$rules = $this->user_m->rules_admin;
		$id || $rules['password']['rules'] .= '|required';
		$this->form_validation->set_rules($rules);
		
		// Process the form
		if ($this->form_validation->run() == TRUE) {
			$data = $this->user_m->array_from_post(array('name', 'email', 'password'));
			$data['password'] = $this->user_m->hash($data['password']);
			$this->user_m->save($data, $id);
			redirect(base_url().'admin/user');
		}
		
		// Load the view
		$this->data['subview'] = 'admin/user/edit';
		$this->load->view('admin/_layout_main', $this->data);
	}
	
	public function profile()
	{
		$data['title'] = '.:: Đánh giá năng lực ::.';
		//var_dump($this->session->userdata);
		$id = $this->session->userdata['id'];
		$data['profile'] = $this->user_m->get_user($id);
		$data['session'] = $this->session->userdata;
		$data['main'] = 'profile';
		$this->smarty->view('layout_main.tpl', $data);
	}
	
	public function changepass()
	{
		$data['title'] = '.:: Đánh giá năng lực ::.';
		//var_dump($this->session->userdata);
		$id = $this->session->userdata['id'];
		$data['profile'] = $this->user_m->get_user($id);
		
		# Set dữ liệu
		$rules = $this->user_m->changePass;
		$this->form_validation->set_rules($rules);
		// Process the form
		if ($this->form_validation->run() == TRUE) {
			if($this->user_m->hash($this->input->post('new_password')) == $this->user_m->hash($this->input->post('renew_password'))){
				if($this->user_m->hash($this->input->post('password')) == $data['profile']['password']){
					$this->user_m->update_password($id,$this->user_m->hash($this->input->post('new_password')));
					$this->session->set_userdata('alert', 'Đổi mật khẩu thành công!');
					$this->session->set_userdata('alert_type', 'success');
					redirect(base_url().'member');
				}
				else {
					$data['error'] = "Mật khẩu hiện tại không đúng";
					$data['error_type'] = 'warning';
				}
			}
			else{
				$data['error'] = "Mật khẩu mới và xác nhận không giống nhau";
				$data['error_type'] = 'warning';
			}
		}
		else {
			$data['error'] = validation_errors();
			$data['error_type'] = 'warning';
		}
		
		$data['session'] = $this->session->userdata;
		$data['main'] = 'change_password';
		$this->smarty->view('layout_main.tpl', $data);
	}


	public function login ()
	{
		// Redirect a user if he's already logged in
		$dashboard = base_url().'dashboard';
		$this->user_m->loggedin() == FALSE || redirect($dashboard);
		
		// Set form
		$rules = $this->user_m->rules;
		$this->form_validation->set_rules($rules);
		
		// Process form
		if ($this->form_validation->run() == TRUE) {
			// We can login and redirect
			if ($this->user_m->login() == TRUE) {
				$allowedTitles = array('SD', 'HR', 'SC', 'RSM', 'SM', 'KAM',  'KATL', 'MCM','HO','MSM');
				if (in_array($this->session->userdata['title'], $allowedTitles) == FALSE) {
					redirect($dashboard);
				}else{
					$this->session->sess_destroy();
					$this->data['error'] = 'Bạn không có quyền vào hệ thống!';
					$this->data['error_type'] = 'warning';
				}
			}
			else {
				$this->data['error'] = 'That username/password combination does not exist';
				$this->data['error_type'] = 'warning';
				//redirect(base_url().'user/login', 'refresh');
			}
		}else{
			$this->data['error'] = validation_errors();
			$this->data['error_type'] = 'warning';
		}
		
		// ham form email
		
		
		$data['session'] = $this->session->userdata;
		if($this->session->userdata('alert')){
			$this->data['error'] = $this->session->userdata('alert');
			$this->data['error_type'] = $this->session->userdata('alert_type');
			$this->session->unset_userdata('alert');
			$this->session->unset_userdata('alert_type');
		}
		
		// Load view
		$this->data['main'] = 'login';
		$this->smarty->view('layout_main.tpl', $this->data);
	}
	
	public function feedback ()
	{
		// Fetch a user or set a new one
		$data['title'] = '.:: Đánh giá năng lực ::.';
		//var_dump($this->session->userdata);
		$rules = $this->user_m->feedback;
		$this->form_validation->set_rules($rules);
		if ($this->form_validation->run() == TRUE) {
			$arr = $this->input->post();
			$data = $this->user_m->get_by('code like \'%'.$arr['code'].'%\' AND name like \'%'.$arr['fullname'].'%\'',1);
			if($data){
				unset($arr['page']);
				unset($arr['send']);
				$arr['add_date']=date("Y-m-d");
				$this->user_m->insertFB($arr);
				
				$ci = get_instance();
				$ci->load->library('email');
				$config['protocol'] = config_item('protocol');
				$config['smtp_host'] = config_item('smtp_host');
				$config['smtp_port'] = config_item('smtp_port');
				$config['smtp_user'] = config_item('smtp_user'); 
				$config['smtp_pass'] = config_item('smtp_pass');
				$config['charset'] = config_item('charset');
				$config['mailtype'] = config_item('mailtype');
				$config['newline'] = config_item('newline');

				$body = 'Xin chào '.$arr['fullname'].
						'!<br/>Email phản hồi của bạn với nội dung như sau: <br/>'.$arr['note'].
						'<br/>Đã được gửi tới cho chúng tôi.<br/>Trân trọng!';
				$ci->email->initialize($config);
				$ci->email->from('Huong.Huynh@fonterra.com', 'Fonterra');
				$list = array($arr['email']);
				$ci->email->to($list);
				$ci->email->bcc('Huong.Huynh@fonterra.com');
				$ci->email->subject('Phản hồi - Fonterra');
				$ci->email->message($body);
				$rsend = $ci->email->send();
				$this->session->set_userdata('alert', 'Gửi phản hồi thành công');
				$this->session->set_userdata('alert_type', 'success');
			}
			else {
				$this->session->set_userdata('alert', 'Họ tên và tên đăng nhập không trùng khớp');
				$this->session->set_userdata('alert_type', 'warning');
			}
		}
		else {
			$this->session->set_userdata('alert', validation_errors());
			$this->session->set_userdata('alert_type', 'warning');
		}
		redirect($this->input->post('page'),'refresh');
	}
	
	public function forget ()
	{
		$rules = $this->user_m->forget;
		$this->form_validation->set_rules($rules);
		
		// Process form
		if ($this->form_validation->run() == TRUE) {
			$email = $this->input->post('email');
			$user = $this->user_m->get_by("email like '%".$email."%'",1);
			if(count($user)){
				$date = substr(md5(date("d/m/Y h:i:s")),0,8);
				$new_pass = $this->user_m->hash($date);
				$id = $user[0]['id'];
				$this->user_m->save(array("password" => $new_pass),$id);
				$ci = get_instance();
				$ci->load->library('email');
				$config['protocol'] = "smtp";
				$config['smtp_host'] = "ssl://smtp.gmail.com";
				$config['smtp_port'] = "465";
				$config['smtp_user'] = "ngonluavocam1994@gmail.com"; 
				$config['smtp_pass'] = "duongpro";
				$config['charset'] = "utf-8";
				$config['mailtype'] = "html";
				$config['newline'] = "\r\n";

				$body = 'Xin chào '.$user[0]['name'].
						'!<br/>Chúng tôi xin gửi lại thông tin tài khoản như sau: <br/>'.
						'Tên đăng nhập: '.$user[0]['code'].'<br/>'.
						'Mật khẩu: '.$date.
						'<br/>Trân trọng!';
				$ci->email->initialize($config);
				$ci->email->from('ngonluavocam1994@gmail.com', 'Dương Silver');
				$list = array($email);
				$ci->email->to($list);
				$ci->email->subject('Thông tin tài khoản - Fonterra');
				$ci->email->message($body);
				$ci->email->send();
				$this->session->set_userdata('alert', 'Thông tin đã được gửi tới email của bạn');
				$this->session->set_userdata('alert_type', 'success');
			}
			else {
				$this->session->set_userdata('alert', 'Email không tồn tại');
				$this->session->set_userdata('alert_type', 'warning');
			}
		}
		else {
			$this->session->set_userdata('alert',validation_errors());
			$this->session->set_userdata('alert_type','warning');
		}
		redirect(base_url().'user/login');
	}

	public function logout ()
	{
		$this->user_m->logout();
		redirect(base_url().'user/login');
	}

	public function _unique_email ($str)
	{
		// Do NOT validate if email already exists
		// UNLESS it's the email for the current user
		
		$id = $this->uri->segment(4);
		$this->db->where('email', $this->input->post('email'));
		!$id || $this->db->where('id !=', $id);
		$user = $this->user_m->get();
		
		if (count($user)) {
			$this->form_validation->set_message('_unique_email', '%s should be unique');
			return FALSE;
		}
		
		return TRUE;
	}
	
	public function import ()
	{
		if(isset($_POST["submit"]))
		{
			#================#
			$file = $_FILES['myfile']['tmp_name'];
			$handle = fopen($file, "r");
			$c = 0;
			while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
			{
				$user_group = $this->usergroup_m->get_group($filesop[5]);
				// Process the form
				$data = array(
					'gid' => $user_group->gid, 
					'code' => $filesop[1], 
					'password' => $this->user_m->hash($filesop[10]), 
					'name' => $filesop[2], 
					'starting_day' => ($filesop[3])?date('Y-m-d H:i:s', strtotime($filesop[3])):'', 
					'stopping_day' => ($filesop[4])?date('Y-m-d H:i:s', strtotime($filesop[4])):'', 
					'title' => $filesop[5], 
					'location' => $filesop[6], 
					'code_team_leader' => $filesop[7], 
					'code_sales_sup' => $filesop[8], 
					'code_rsm' => $filesop[9], 
					'passport' => $filesop[10], 
					'address' => $filesop[11], 
					'phone' => $filesop[12], 
					'email' => $filesop[13], 
					'status' => $filesop[14], 
					'note' => $filesop[15]
				);
				//var_dump($this->user_m->save($data, NULL)); EXIT();
				if($this->user_m->save($data, NULL)){
					$error = "Import vào dữ liệu nhân viên thành công. Bạn đã nhập ". $c ." recoreds";
				}else{
					$error = "Xin lỗi! lỗi không thể nhập liệu.";
				}
				$c++;
			}

		}
		
		$question_category = $this->db->query("SELECT cid, category_name FROM `eapp_quiz_category`");
		$query = $this->db->query("SELECT * FROM `eapp_quiz_bank` order by id DESC");
		
		$data['error'] = @$error;
		$data['question_category'] = $question_category->result_array();
		$data['filesop'] = $query->row_array();
		$data['main'] = 'importExcel';
        $this->smarty->view('layout_main.tpl',$data);
	}
}