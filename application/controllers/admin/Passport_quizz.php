<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Passport_quizz extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		
		// SET View
		if($this->session->userdata('title') == 'RSM' OR $this->session->userdata('title') == 'KAM'){
			$this->session->set_userdata('alert','Bạn không có quyền truy cập!');
			$this->session->set_userdata('alert_type','warning');
			redirect(base_url().'/admin','refresh');
		}
		$this->load->model('user_m');
		$this->load->model('usergroup_m');
		$this->load->model('user_view_m');
		$this->load->model('passport_quizz_m');
		
		$this->data['title'] = 'H&S Passport';
		$this->data['menu_active'] = 'passport';
		$this->data['submenu_active'] = 'passport_quizz';
		$this->data['session'] = $this->session->userdata();
    }

    public function index() {
    	$userdata = $this->session->userdata();
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'MCM'){
			$where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%' ";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL' ){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%' ";
		}
		$where_set .= " AND (`u`.`gid` < 8 OR `u`.`gid` = 11)";
		
		if($this->input->get('limit')){
			$this->session->set_userdata('limit',$this->input->get('limit'));
		}
		
		if(!isset($this->data['session']['limit'])){
			$this->data['session']['limit']=5;
		}
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
		
		#Define url for $getVar
		$action = array('search', 'keyword', 'filter', 'key', 'sort', 'by', 'page', 'status', 'id');
		$getVar = $this->uri->uri_to_assoc(1, $action);
		#BEGIN: Search & Filter
		$where = "";
		$sort = '';
		$by = '';
		$sortUrl = '';
		$pageSort = '';
		$pageUrl = '';
		$keyword = '';
		#If search
		if($getVar['keyword'] != FALSE && trim($getVar['keyword']) != '')
		{
            $keyword = $getVar['keyword'];
			
			$sortUrl .= '/keyword/'.urldecode($getVar['keyword']);
			$pageUrl .= '/keyword/'.urldecode($getVar['keyword']);
			$where .= "`name` LIKE '%".urldecode($getVar['keyword'])."%'";
				    
		}
        #If sort
		if($getVar['sort'] != FALSE && trim($getVar['sort']) != '')
		{
			switch(strtolower($getVar['sort']))
			{
				case 'category_name':
				    $pageUrl .= '/sort/category_name';
				    $sort .= "category_name";
				    break;
				default:
				    $pageUrl .= '/sort/id';
				    $sort .= "id";
			}
			if($getVar['by'] != FALSE && strtolower($getVar['by']) == 'desc')
			{
                $pageUrl .= '/by/desc';
				$by .= "DESC";
			}
			else
			{
                $pageUrl .= '/by/asc';
				$by .= "ASC";
			}
		}
	    #If have page
       
		if($getVar['page'] != FALSE && (int)$getVar['page'] > 0)
		{
			$start = (int)$getVar['page'];
			$pageSort .= '/page/'.$start;
		}
		else
		{
			$start = 0;
		}
        #Keyword
		$data['keyword'] = $keyword;
		#BEGIN: Create link sort
		$data['sortUrl'] = base_url().'admin/passport_quizz'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->passport_quizz_m->fetch("", $where));
        $config['base_url'] = base_url().'admin/passport_quizz'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		//$this->data['attitude'] = $this->user_m->fetch_join("users as u", "u.id AS user_id, u.attit, u.name, u.title, u.code, u.done, a.score, a.status", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` AND `ar`.`eval_id` = '.$evaluations['eid'].' ORDER BY `ar`.`id`  DESC LIMIT 1)', $where_set.$where, "u.name", "ASC", $config['cur_page'], $config['per_page']);
		$this->data['quizzes'] = $this->passport_quizz_m->fetch("", $where, "", "", $config['cur_page'], $config['per_page']);
		if($this->data['session']['title'] == 'HR'){
			$this->data['button_reset']=true;
		}
		else {
			$this->data['button_reset']=false;
		}
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
    	$this->data['main'] = 'admin/passport_quizz/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
	public function view($id) {
		// Thông tin user
		$this->data['gid'] = $this->usergroup_m->get_by('level = 0', NULL);
		if($this->input->post('submit')){			
			$data = array(
				'name' => $this->input->post('name'),
				'description' => $this->input->post('description'),
				'note' => $this->input->post('note'),
				'gid' => json_encode($this->input->post('gid')),
				'status' => $this->input->post('status'),
				'feedback' => $this->input->post('feedback'),
				'admin_id' => $this->input->post('admin_id'),
			);			
			if($this->passport_quizz_m->save($data, $id)){
				$check = true;
				$this->session->set_userdata('alert','Chỉnh sửa thành công');
				$this->session->set_userdata('alert_type','success');
			}else{
				$check = false;
				$this->session->set_userdata('alert','Chỉnh sửa không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			
			if($check) {		
				$this->data['error'] = 'Thêm chủ đề thành công!';
				$this->data['error_type'] = 'success';
			}
			redirect(base_url().'admin/passport_quizz/view/'.$id,'refresh');
		}
		$this->data['admin'] = $this->user_m->get_by("(gid = 13 OR gid = 9) AND status like 'active'");
		$this->data['quizz'] = $this->passport_quizz_m->get_by("id = ".$id);
		$this->data['quizz'] = $this->data['quizz'][0];
		$this->data['quizz']['gid'] = json_decode($this->data['quizz']['gid'],true);
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
		$this->data['main'] = 'admin/passport_quizz/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function add() {
		// Thông tin user
		$this->data['gid'] = $this->usergroup_m->get_by('level = 0', NULL);
		if($this->input->post('submit')){
			
			$data = array(
				'name' => $this->input->post('name'),
				'description' => $this->input->post('description'),
				'note' => $this->input->post('note'),
				'gid' => json_encode($this->input->post('gid')),
				'status' => $this->input->post('status'),
				'feedback' => $this->input->post('feedback'),
				'admin_id' => $this->input->post('admin_id'),
			);			
			if($this->passport_quizz_m->save($data, $id)){
				$check = true;
				$this->session->set_userdata('alert','Tạo thành công');
				$this->session->set_userdata('alert_type','success');
			}else{
				$check = false;
				$this->session->set_userdata('alert','Tạo không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			
			if($check) {		
				$this->data['error'] = 'Thêm chủ đề thành công!';
				$this->data['error_type'] = 'success';
			}
			redirect(base_url().'admin/passport_quizz/add','refresh');
		}
		$this->data['admin'] = $this->user_m->get_by("(gid = 13 OR gid = 9) AND status like 'active'");
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
		$this->data['main'] = 'admin/passport_quizz/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	/*public function add() {
		$this->data['quizzes_cate'] = $this->quizzes_cate_m->get();
		if($this->input->post('submit')){
			
			$json = array();
			$json[1] = $this->input->post('q_value')[0];
			$json[2] = $this->input->post('q_value')[1];
			$json[3] = $this->input->post('q_value')[2];
			$json[4] = $this->input->post('q_value')[3];
			$q_value = json_encode($json,JSON_UNESCAPED_UNICODE);
			
			$data = array(
				'question' => $this->input->post('question'),
				'q_value' => $q_value,
				'answers' => $this->input->post('answers'),
				'level' => $this->input->post('level'),
				'quiz_cid' => $this->input->post('quiz_cid'),
				'status' => $this->input->post('category_status'),
			);
			
			if($this->quizzes_bank_m->save($data, $id)){
				$check = true;
			}else{
				$check = false;
			}
			
			if($check) {		
				$this->data['error'] = 'Thêm chủ đề thành công!';
				$this->data['error_type'] = 'success';
			}
		}
		$this->data['main'] = 'admin/quizzes_bank/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}*/
	
	public function delete() {
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				$this->passport_quizz_m->delete_quizz($id);
			}
			$this->session->set_userdata('alert','Xóa thành công');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'admin/passport_quizz', 'refresh');
		}
	}
	
	public function publish($id) {
		$item = $this->passport_quizz_m->get_by("id = $id",1);
		if($item){
			if($item[0]['status']){
				$data = array("status" => 0);
				$this->passport_quizz_m->update($id,$data);
			}
			else {
				$data = array("status" => 1);
				$this->passport_quizz_m->update($id,$data);
			}
			$this->session->set_userdata('alert','Thay đổi trạng thái thành công');
			$this->session->set_userdata('alert_type','success');
		}
	}
	
	public function reset(){
		//$this->attitude_m->reset_attitude();
		redirect(base_url().'/admin/attitude', 'refresh');
	}
	
	function importExcel()
	{
		if($this->input->post('submit'))
		{
			$file = $_FILES['myfile']['tmp_name'];
			$handle = fopen($file, "r");
			$c = 0;
			while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
			{
				$question = $filesop[1];
				$answers = $filesop[2];
				$q_group_id = $this->input->post('question_category');
				
				$json = array();
				$json[1] = $filesop[3];
				$json[2] = $filesop[4];
				$json[3] = $filesop[5];
				$json[4] = $filesop[6];
				$q_value = json_encode($json,JSON_UNESCAPED_UNICODE);
				
				$data = array(
					'question' => $filesop[1], 
					'q_value' => $q_value, 
					'answers' => $filesop[2], 
					'description' => '', 
					'level' => 0, 
					'quiz_cid' => $q_group_id, 
					'ugid' => $this->session->userdata('group'),
					'status' => 1
				);
				
				if($this->quizzes_bank_m->save($data, NULL)){
					$this->session->set_userdata('alert','Import vào dữ liệu nhân viên thành công. Bạn đã nhập '. $c .' recoreds');
					$this->session->set_userdata('alert_type','success');
				}else{
					$this->session->set_userdata('alert','Lỗi không thể cập nhật dữ liệu!');
					$this->session->set_userdata('alert_type','warning');
				}
				
				$c = $c + 1;
			}

		}
		
		$question_category = $this->db->query("SELECT cid, category_name FROM `eapp_quiz_category`");
		
		$this->data['question_category'] = $question_category->result_array();
		
		$this->data['main'] = 'admin/quizzes_bank/import';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
}