<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attitude extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		
		// SET View
		if($this->session->userdata('title') == 'RSM' OR $this->session->userdata('title') == 'KAM' OR $this->session->userdata('title') == 'MSM'){
			$this->session->set_userdata('alert','Bạn không có quyền truy cập!');
			$this->session->set_userdata('alert_type','warning');
			redirect(base_url().'/admin','refresh');
		}
		
		$this->load->model('attitude_m');
		$this->load->model('attitude_criterias_m');
		$this->load->model('attitude_results_m');
		$this->load->model('evaluations_m');
		$this->load->model('user_m');
		$this->load->model('user_view_m');
		
		$this->data['title'] = 'Attitude';
		$this->data['menu_active'] = 'attitude';
		$this->data['submenu_active'] = 'attitude';
		$this->data['session'] = $this->session->userdata();
    }

    public function index() {
    	$userdata = $this->session->userdata();
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'MCM'){
			$where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%' ";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL'){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%' ";
		}
		// $where_set .= " AND (`u`.`gid` < 8 OR `u`.`gid` = 11)";
		
		$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
		$evaluations = $this->data['evaluations'][0];
		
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
			$where .= " AND `u`.`name` LIKE '%".urldecode($getVar['keyword'])."%' OR `u`.`code` LIKE '%".urldecode($getVar['keyword'])."%'";
				    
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
		$data['sortUrl'] = base_url().'admin/attitude'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->user_m->fetch_join("users as u", "u.id", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` ORDER BY `ar`.`id`  DESC LIMIT 1)', $where_set.$where, "u.name", "ASC", '', ''));
        $config['base_url'] = base_url().'admin/attitude'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#SQL By Tran Binh
			// SELECT u.id AS user_id, u.attit, u.name, u.title, u.code, u.done, a.score, a.status, qr.score AS diem
			// FROM eapp_users u
			// LEFT join eapp_attitude_results a on `a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` AND `ar`.`eval_id` = 5 ORDER BY `ar`.`id`  DESC LIMIT 1)
			// left join eapp_quiz_result qr on `qr`.`uid` = `u`.`id`

			// WHERE `u`.`code_sales_sup` LIKE '%547490%' AND (`u`.`gid` < 8 OR `u`.`gid` = 11)

			// ORDER by u.name
		#END Pagination
		//$this->data['attitude'] = $this->user_m->fetch_join("users as u", "u.id AS user_id, u.attit, u.name, u.title, u.code, u.done, a.score, a.status", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` AND `ar`.`eval_id` = '.$evaluations['eid'].' ORDER BY `ar`.`id`  DESC LIMIT 1)', $where_set.$where, "u.name", "ASC", $config['cur_page'], $config['per_page']);
		$this->data['attitude'] = $this->user_m->fetch_join_muti("users as u", "u.id AS user_id, u.attit, u.name, u.title, u.code, u.done, a.score, a.status, qr.score AS diem ", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` AND `ar`.`eval_id` = '.$evaluations['eid'].' ORDER BY `ar`.`id`  DESC LIMIT 1)', 'LEFT', 'quiz_result AS qr', '`qr`.`uid` = `u`.`id`', $join2='', $table2='', $on2='', $where_set.$where, "u.name", "ASC", $config['cur_page'], $config['per_page']);
		if($this->data['session']['title'] == 'HR'){
			$this->data['button_reset']=true;
		}
		else {
			$this->data['button_reset']=false;
		}
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
    	$this->data['main'] = 'admin/attitude/index';
    	// var_dump($where_set);die();
    	$this->smarty->view('admin/layout_main.tpl', $this->data);

    }
	
	public function view($id) {
		// Thông tin user
		$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
		$evaluations = $this->data['evaluations'][0];
		$this->data['att_user'] = $this->user_m->get_by("id = ".$id, 1);
		$this->data['user'] = $this->data['att_user'][0];
		
		if($this->data['user']['attit']==1 || $this->data['user']['attit']==2){
			redirect(base_url().'/admin/attitude','refresh');
		}
		//get Leader
		$this->data['leader'] = $this->user_m->get_by("code like '".trim($this->data['user']['code_team_leader'])."'", 1);
		if($this->data['leader'] AND trim($this->data['user']['code_team_leader']) != ''){
			$this->data['leader'] = $this->data['leader'][0]['name'];
		}else{
			$this->data['leader'] = '';
		}
		
		//get Supervisor
		$this->data['supervisor'] = $this->user_m->get_by("code like '".trim($this->data['user']['code_sales_sup'])."'", 1);
		if($this->data['supervisor'] AND trim($this->data['user']['code_sales_sup']) != ''){
			$this->data['supervisor'] = $this->data['supervisor'][0]['name'];
		}else{
			$this->data['supervisor'] = '';
		}
		
		//get manager
		$this->data['manager'] = $this->user_m->get_by("code like '".trim($this->data['user']['code_rsm'])."'", 1);
		if($this->data['manager'] AND trim($this->data['user']['code_rsm']) != ''){
			$this->data['manager'] = $this->data['manager'][0]['name'];
		}else{
			$this->data['manager'] = '';
		}
		// Get điểm user
		
		// Get đánh giá
		$this->data['attitude_criterias'] = $this->attitude_criterias_m->get();
		$this->data['att_criterias'] = json_decode($this->data['attitude_criterias'][0]['q_value'], true);
		
		if($this->input->post('submit') AND ($this->data['user']['attit'] == 0 || $this->data['user']['attit'] == 3)){
			$score = $this->input->post('q_value_0')+$this->input->post('q_value_1')+$this->input->post('q_value_2')+$this->input->post('q_value_3')+$this->input->post('q_value_4')+$this->input->post('q_value_5')+$this->input->post('q_value_6')+$this->input->post('q_value_7')+$this->input->post('q_value_8');
			$json = array(
				1	=>	array( 'question' => $this->input->post('question_0'), 'asw' => $this->input->post('q_value_0'), 'comment' => $this->input->post('ss_comment_0')),
				2	=>	array( 'question' => $this->input->post('question_1'), 'asw' => $this->input->post('q_value_1'), 'comment' => $this->input->post('ss_comment_1')),
				3	=>	array( 'question' => $this->input->post('question_2'), 'asw' => $this->input->post('q_value_2'), 'comment' => $this->input->post('ss_comment_2')),
				4	=>	array( 'question' => $this->input->post('question_3'), 'asw' => $this->input->post('q_value_3'), 'comment' => $this->input->post('ss_comment_3')),
				5	=>	array( 'question' => $this->input->post('question_4'), 'asw' => $this->input->post('q_value_4'), 'comment' => $this->input->post('ss_comment_4')),
				6	=>	array( 'question' => $this->input->post('question_5'), 'asw' => $this->input->post('q_value_5'), 'comment' => $this->input->post('ss_comment_5')),
				7	=>	array( 'question' => $this->input->post('question_6'), 'asw' => $this->input->post('q_value_6'), 'comment' => $this->input->post('ss_comment_6')),
				8	=>	array( 'question' => $this->input->post('question_7'), 'asw' => $this->input->post('q_value_7'), 'comment' => $this->input->post('ss_comment_7')),
				9	=>	array( 'question' => $this->input->post('question_8'), 'asw' => $this->input->post('q_value_8'), 'comment' => $this->input->post('ss_comment_8'))
			);
			$ss_comment = json_encode($json,JSON_UNESCAPED_UNICODE);
			
			$data = array(
				'uid' => $id,
				'code_team_leader' => $this->data['user']['code_team_leader'],	
				'code_sales_sup' => $this->data['user']['code_sales_sup'],	
				'code_rsm' => $this->data['user']['code_rsm'],
				'eval_id' => $evaluations['eid'],
				'a_value' => $ss_comment,
				'score' => $score,
				'rated_day' => date('Y-m-d H:i:s'),
				'rsm_comment' => '',
				'ss_comment' => $ss_comment,
				'confirm_day' => '',
				'status' => 'waiting',
			);
			
			if($this->attitude_results_m->save($data, NULL)){
				$this->session->set_userdata('alert','Đánh giá thành công');
				$this->session->set_userdata('alert_type','success');
				$this->user_m->save(array( 'attit' => 1 ), $id);
			}else{
				$this->session->set_userdata('alert','Đánh giá không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/attitude','refresh');
		}
		
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['main'] = 'admin/attitude/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function add() {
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
	}
	
	public function delete() {
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				$this->quizzes_bank_m->delete_cate($id);
			}
			$this->session->set_userdata('alert','Xóa thành công');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'/admin/attitude', 'refresh');
		}
	}
	
	public function publish($id) {
		$item = $this->quizzes_bank_m->get_by("id = $id",1);
		if($item){
			if($item[0]['status']){
				$data = array("status" => 0);
				$this->quizzes_bank_m->update($id,$data);
			}
			else {
				$data = array("status" => 1);
				$this->quizzes_bank_m->update($id,$data);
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