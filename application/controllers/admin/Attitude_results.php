<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attitude_results extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		
		// SET View
		if($this->session->userdata('title') == 'SS' OR $this->session->userdata('title') == 'KAS' OR $this->session->userdata('title') == 'KATL'){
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
		$this->data['submenu_active'] = 'attitude_results';
		$this->data['session'] = $this->session->userdata();
		
		$this->session->set_userdata('alert','Đánh giá không thành công');
		$this->session->set_userdata('alert_type','warning');
		
    }

    public function index() {
    	$userdata = $this->session->userdata();
		
		$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
		$evaluations = $this->data['evaluations'][0];
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "a.eval_id = ".$evaluations['eid'];
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'MCM' OR $userdata['title'] == 'ADM'){
			if($userdata['title'] == 'ADM'){
				$userdata['code'] = $this->user_m->get_by('code like \'%'.$userdata['code'].'%\'',1);
				$userdata['code'] = $userdata['code'][0]['code_rsm'];
			}
			$where_set = "`u`.`code_rsm` = '".$userdata['code']."' AND `u`.`code_sales_sup` != ''";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL' ){
			$where_set = "`u`.`code_sales_sup` = '".$userdata['code']."'";
		}
		
		
		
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
		if($getVar['keyword'] != FALSE && trim($getVar['keyword']) != '' && $getVar['status'] == FALSE && trim($getVar['status']) == '' )
		{
            $keyword = urldecode($getVar['keyword']);
			$sortUrl .= '/keyword/'.$keyword;
			$pageUrl .= '/keyword/'.$keyword;
			if($keyword == 'all'){
				$where .= "";
			}else{
				$where .= " AND (u.name LIKE '%".$keyword."%' OR u.code LIKE '%".$keyword."%')";
			}   
		}
		if($getVar['status'] != FALSE && trim($getVar['status']) != '' && $getVar['keyword'] != FALSE && trim($getVar['keyword']) != '')
		{
            $status = urldecode($getVar['status']);
			$keyword = urldecode($getVar['keyword']);
			$sortUrl .= '/status/'.$status;
			$pageUrl .= '/status/'.$status;
			if($keyword == 'all'){
				$where .= " AND a.status LIKE '%".$status."%'";
			}else{
				$where .= " AND ((u.name LIKE '%".$keyword."%' OR u.code LIKE '%".$keyword."%') AND a.status LIKE '%".$status."%')";
			}
			
				    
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
		$data['sortUrl'] = base_url().'admin/attitude_results'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->user_m->fetch_join("users as u", "u.id", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` ORDER BY `ar`.`id`  DESC LIMIT 1)', $where_set.$where, "u.name", "ASC", '', ''));
        $config['base_url'] = base_url().'admin/attitude_results'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		//$this->data['attitude_rs'] = $this->user_m->fetch("*", $where_set.$where, 'id', 'ASC', $config['cur_page'], $config['per_page']);
		//$this->data['attitude_rs'] = $this->user_m->fetch_join("users as u", "DISTINCT (a.uid) AS aid, u.id AS user_id, u.attit, u.name, u.title, a.score, a.status", 'LEFT', 'attitude_results as a', '`a`.`uid`=`u`.`id`', $where_set.$where, "u.name", "ASC", $config['cur_page'], $config['per_page'], 'u.id');
		$this->data['attitude_rs'] = $this->user_m->fetch_join("users as u", "u.id AS user_id, u.attit, u.name, u.title, u.code, a.score, a.status", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` AND `ar`.`eval_id` = '.$evaluations['eid'].' ORDER BY `ar`.`id`  DESC LIMIT 1)', $where_set.$where, "u.name", "ASC", $config['cur_page'], $config['per_page']);
		foreach($this->data['attitude_rs'] as $key=>$att){
			$this->data['attitude_rs'][$key]['getstatus'] = $this->lang->line($this->data['attitude_rs'][$key]['status']);
		}
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
    	$this->data['main'] = 'admin/attitude_results/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
	public function view($id) {
		// Thông tin user
		$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
		$evaluations = $this->data['evaluations'][0];
		$this->data['att_user'] = $this->user_m->get_by("id = ".$id, 1);
		$this->data['user'] = $this->data['att_user'][0];
		
		if($this->data['user']['attit']==2){
			redirect(base_url().'/admin/attitude_results','refresh');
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
			$this->data['to_mail'] = $this->data['supervisor'][0]['email'];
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
		$this->data['attitude_results'] = $this->attitude_results_m->get_viewid("uid = ".$id." AND eval_id = ".$evaluations['eid'],1);
		if(count($this->data['attitude_results'])){
			$this->data['att_results'] = @json_decode($this->data['attitude_results'][0]['a_value'], true);
		}
		
		$this->data['attitude_criterias'] = $this->attitude_criterias_m->get();
		$this->data['att_criterias'] = @json_decode($this->data['attitude_criterias'][0]['q_value'], true);
		
		if($this->input->post('submit') == 'confirmed' AND $this->data['user']['attit'] == 1){
			$score = $this->input->post('q_value_0')+$this->input->post('q_value_1')+$this->input->post('q_value_2')+$this->input->post('q_value_3')+$this->input->post('q_value_4')+$this->input->post('q_value_5')+$this->input->post('q_value_6')+$this->input->post('q_value_7')+$this->input->post('q_value_8');
			$json = array(
				$this->input->post('question_0') => $this->input->post('q_value_0'),
				$this->input->post('question_1') => $this->input->post('q_value_1'),
				$this->input->post('question_2') => $this->input->post('q_value_2'),
				$this->input->post('question_3') => $this->input->post('q_value_3'),
				$this->input->post('question_4') => $this->input->post('q_value_4'),
				$this->input->post('question_5') => $this->input->post('q_value_5'),
				$this->input->post('question_6') => $this->input->post('q_value_6'),
				$this->input->post('question_7') => $this->input->post('q_value_7'),
				$this->input->post('question_8') => $this->input->post('q_value_8')
			);
			$json = array(
				1	=>	array( 'question' => $this->input->post('question_0'), 'asw' => $this->input->post('q_value_0'), 'comment' => $this->input->post('rsm_comment_0')),
				2	=>	array( 'question' => $this->input->post('question_1'), 'asw' => $this->input->post('q_value_1'), 'comment' => $this->input->post('rsm_comment_1')),
				3	=>	array( 'question' => $this->input->post('question_2'), 'asw' => $this->input->post('q_value_2'), 'comment' => $this->input->post('rsm_comment_2')),
				4	=>	array( 'question' => $this->input->post('question_3'), 'asw' => $this->input->post('q_value_3'), 'comment' => $this->input->post('rsm_comment_3')),
				5	=>	array( 'question' => $this->input->post('question_4'), 'asw' => $this->input->post('q_value_4'), 'comment' => $this->input->post('rsm_comment_4')),
				6	=>	array( 'question' => $this->input->post('question_5'), 'asw' => $this->input->post('q_value_5'), 'comment' => $this->input->post('rsm_comment_5')),
				7	=>	array( 'question' => $this->input->post('question_6'), 'asw' => $this->input->post('q_value_6'), 'comment' => $this->input->post('rsm_comment_6')),
				8	=>	array( 'question' => $this->input->post('question_7'), 'asw' => $this->input->post('q_value_7'), 'comment' => $this->input->post('rsm_comment_7')),
				9	=>	array( 'question' => $this->input->post('question_8'), 'asw' => $this->input->post('q_value_8'), 'comment' => $this->input->post('rsm_comment_8'))
			);
			$rsm_comment = json_encode($json,JSON_UNESCAPED_UNICODE);
			
			$data = array(
				'a_value' => $rsm_comment,
				'score' => $score,
				'rsm_comment' => $rsm_comment,
				'confirm_day' => date('Y-m-d H:i:s'),
				'status' => 'confirmed',
				'id' => $this->data['attitude_results'][0]['id'],
			);
			
			if($this->attitude_results_m->save($data, $this->data['attitude_results'][0]['id'])){
				$this->session->set_userdata('alert','Đánh giá thành công');
				$this->session->set_userdata('alert_type','success');
				$this->user_m->save(array( 'attit' => 2 ), $id);
			}else{
				$this->session->set_userdata('alert','Đánh giá không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/attitude_results/','refresh');
			
		}else if($this->input->post('submit') == 'rejected' AND ($this->data['user']['attit'] < 2 || $this->data['user']['attit'] == 3)){
			$data = array(
				'uid' => $id,
				'code_team_leader' => $this->data['user']['code_team_leader'],	
				'code_sales_sup' => $this->data['user']['code_sales_sup'],	
				'code_rsm' => $this->data['user']['code_rsm'],
				'eval_id' => $evaluations['eid'],
				'a_value' => '',
				'score' => 0,
				'rated_day' => '',
				'rsm_comment' => '',
				'ss_comment' => '',
				'confirm_day' => date('Y-m-d H:i:s'),
				'status' => 'rejected',
				'why_rejected' => $this->input->post('why_rejected'),
			);
			if($this->attitude_results_m->save($data, $this->data['attitude_results'][0]['id'])){
				$this->session->set_userdata('alert','Đánh giá thành công');
				$this->session->set_userdata('alert_type','success');
				$this->user_m->save(array( 'attit' => 3 ), $id);
				
				$this->load->library('email');

				$this->email->from('Huong.Huynh@fonterra.com', 'Fonterra');
				$this->email->to($this->data['to_mail']);
				//$this->email->cc('another@another-example.com');
				//$this->email->bcc('them@their-example.com');

				$this->email->subject('Email Test');
				$this->email->message($this->input->post('why_rejected'));

				//$this->email->send();

				//echo $this->email->print_debugger();
				
			}else{
				$this->session->set_userdata('alert','Đánh giá không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/attitude_results/','refresh');
			
		}else if($this->input->post('submit') == 'confirmed' AND $this->data['user']['attit'] == 0){
			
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
				'rated_day' => '',
				'rsm_comment' => '',
				'ss_comment' => $ss_comment,
				'confirm_day' => date('Y-m-d H:i:s'),
				'status' => 'confirmed',
			);
			
			if($this->attitude_results_m->save($data, NULL)){
				$this->session->set_userdata('alert','Đánh giá thành công');
				$this->session->set_userdata('alert_type','success');
				$this->user_m->save(array( 'attit' => 2 ), $id);
			}else{
				$this->session->set_userdata('alert','Đánh giá không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/attitude_results','refresh');
		}
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['main'] = 'admin/attitude_results/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function add() {
		
		$user = '';
		if($this->input->post('getuser') AND $this->input->post('code') != '' ){
			$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
			$evaluations = $this->data['evaluations'][0];
			
			$att_user = $this->user_m->get_by("code LIKE '%".$this->input->post('code')."%' AND title NOT IN ('HR', 'SC', 'RSM', 'KAM', 'KAS', 'KATL', 'ADM')");
			$user = @$att_user[0];
			if($user){
				// Get đánh giá
				$this->data['attitude_results'] = $this->attitude_results_m->get_by("uid = ".$user['id']." AND eval_id = ".$evaluations['eid']);
				$this->data['att_results'] = @json_decode($this->data['attitude_results'][0]['a_value'], true);
				
				$this->data['attitude_criterias'] = $this->attitude_criterias_m->get();
				$this->data['att_criterias'] = @json_decode($this->data['attitude_criterias'][0]['q_value'], true);
			}else{
				// Get đánh giá
				$this->data['att_results'] = '';
				$this->data['att_criterias'] = '';
			}
		}
		
		switch($this->input->post('submit')){
			case 'confirmed':{
				$att_user = $this->user_m->get_by("code LIKE '%".$this->input->post('code')."%'");
				$user = $att_user[0];
				if($user['attit'] == 0){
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
						'code_team_leader' => $user['code_team_leader'],	
						'code_sales_sup' => $user['code_sales_sup'],	
						'code_rsm' => $this->session->userdata('code'),
						'eval_id' => $evaluations['eid'],
						'a_value' => $ss_comment,
						'score' => $score,
						'rated_day' => '',
						'rsm_comment' => '',
						'ss_comment' => $ss_comment,
						'confirm_day' => date('Y-m-d H:i:s'),
						'status' => 'confirmed',
						'why_rejected' => $this->input->post('why_rejected'),
					);
					
					if($this->attitude_results_m->save($data, NULL)){
						$this->session->set_userdata('alert','Đánh giá thành công');
						$this->session->set_userdata('alert_type','success');
						$this->user_m->save(array( 'attit' => 2 ), $id);
					}else{
						$this->session->set_userdata('alert','Đánh giá không thành công');
						$this->session->set_userdata('alert_type','warning');
					}
					redirect(base_url().'/admin/attitude_results','refresh');
				}elseif($user['attit'] == 1){
					$score = $this->input->post('q_value_0')+$this->input->post('q_value_1')+$this->input->post('q_value_2')+$this->input->post('q_value_3')+$this->input->post('q_value_4')+$this->input->post('q_value_5')+$this->input->post('q_value_6')+$this->input->post('q_value_7')+$this->input->post('q_value_8');
					$json = array(
						$this->input->post('question_0') => $this->input->post('q_value_0'),
						$this->input->post('question_1') => $this->input->post('q_value_1'),
						$this->input->post('question_2') => $this->input->post('q_value_2'),
						$this->input->post('question_3') => $this->input->post('q_value_3'),
						$this->input->post('question_4') => $this->input->post('q_value_4'),
						$this->input->post('question_5') => $this->input->post('q_value_5'),
						$this->input->post('question_6') => $this->input->post('q_value_6'),
						$this->input->post('question_7') => $this->input->post('q_value_7'),
						$this->input->post('question_8') => $this->input->post('q_value_8')
					);
					$json = array(
						1	=>	array( 'question' => $this->input->post('question_0'), 'asw' => $this->input->post('q_value_0'), 'comment' => $this->input->post('rsm_comment_0')),
						2	=>	array( 'question' => $this->input->post('question_1'), 'asw' => $this->input->post('q_value_1'), 'comment' => $this->input->post('rsm_comment_1')),
						3	=>	array( 'question' => $this->input->post('question_2'), 'asw' => $this->input->post('q_value_2'), 'comment' => $this->input->post('rsm_comment_2')),
						4	=>	array( 'question' => $this->input->post('question_3'), 'asw' => $this->input->post('q_value_3'), 'comment' => $this->input->post('rsm_comment_3')),
						5	=>	array( 'question' => $this->input->post('question_4'), 'asw' => $this->input->post('q_value_4'), 'comment' => $this->input->post('rsm_comment_4')),
						6	=>	array( 'question' => $this->input->post('question_5'), 'asw' => $this->input->post('q_value_5'), 'comment' => $this->input->post('rsm_comment_5')),
						7	=>	array( 'question' => $this->input->post('question_6'), 'asw' => $this->input->post('q_value_6'), 'comment' => $this->input->post('rsm_comment_6')),
						8	=>	array( 'question' => $this->input->post('question_7'), 'asw' => $this->input->post('q_value_7'), 'comment' => $this->input->post('rsm_comment_7')),
						9	=>	array( 'question' => $this->input->post('question_8'), 'asw' => $this->input->post('q_value_8'), 'comment' => $this->input->post('rsm_comment_8'))
					);
					$rsm_comment = json_encode($json,JSON_UNESCAPED_UNICODE);
					
					$data = array(
						'code_rsm' => $this->session->userdata('code'),
						'a_value' => $rsm_comment,
						'score' => $score,
						'rsm_comment' => $rsm_comment,
						'confirm_day' => date('Y-m-d H:i:s'),
						'status' => 'confirmed',
						'id' => $this->data['attitude_results'][0]['id'],
						'why_rejected' => $this->input->post('why_rejected'),
					);
					
					if($this->attitude_results_m->save($data, $this->data['attitude_results'][0]['id'])){
						$this->session->set_userdata('alert','Đánh giá thành công');
						$this->session->set_userdata('alert_type','success');
						$this->user_m->save(array( 'attit' => 2 ), $id);
					}else{
						$this->session->set_userdata('alert','Đánh giá không thành công');
						$this->session->set_userdata('alert_type','warning');
					}
					redirect(base_url().'/admin/attitude_results','refresh');
				}
				break;
			}
			case 'rejected':{
				$att_user = $this->user_m->get_by("code LIKE '%".$this->input->post('code')."%'");
				$user = $att_user[0];
				$supervisor = $this->user_m->get_by("code like '".trim($user['code_sales_sup'])."'", 1);
				if($supervisor  AND trim($user['code_sales_sup']) != ''){
					$to_mail = trim($supervisor['email']);
				}
				
				if($user['attit'] < 2 || $user['attit'] == 3){
					$data = array(
						'uid' => $id,
						'code_team_leader' => $user['code_team_leader'],	
						'code_sales_sup' => $user['code_sales_sup'],	
						'code_rsm' => $this->session->userdata('code'),
						'eval_id' => $evaluations['eid'],
						'a_value' => '',
						'score' => 0,
						'rated_day' => '',
						'rsm_comment' => '',
						'ss_comment' => '',
						'confirm_day' => date('Y-m-d H:i:s'),
						'status' => 'rejected',
						'why_rejected' => $this->input->post('why_rejected'),
					);
					if($this->attitude_results_m->save($data, $this->data['attitude_results'][0]['id'])){
						$this->session->set_userdata('alert','Đánh giá thành công');
						$this->session->set_userdata('alert_type','success');
						$this->user_m->save(array( 'attit' => 3 ), $id);
						
						$this->load->library('email');

						$this->email->from('Huong.Huynh@fonterra.com', 'fonterra');
						$this->email->to($to_mail);
						//$this->email->cc('another@another-example.com');
						//$this->email->bcc('them@their-example.com');

						$this->email->subject('Email Test');
						$this->email->message($this->input->post('why_rejected'));

						$this->email->send();

						//echo $this->email->print_debugger();
						
					}else{
						$this->session->set_userdata('alert','Đánh giá không thành công');
						$this->session->set_userdata('alert_type','warning');
					}
					redirect(base_url().'/admin/attitude_results','refresh');
				}
				break;
			}
		}
		
		$this->data['user'] = $user;
		$this->data['main'] = 'admin/attitude_results/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function confirmed() {
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				$this->attitude_results_m->save(array( 'status' => 'confirmed' ), $id, 'uid');
				$user = $this->user_m->get_by('id = '.$id,1);
				$this->user_m->save(array( 'attit' => '2'), $id, 'id');
			}
			$this->session->set_userdata('alert','Đã duyệt thành công!');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'/admin/attitude_results', 'refresh');
		}
	}
	
	public function rejected() {
		if($this->input->post('check')){			
			//Danh sách quản lí
			$arr_ss = array();
			$count = 0;
			$allow = false;
			foreach($this->input->post('check') as $id){
				$this->attitude_results_m->save(array( 'status' => 'rejected', 'why_rejected' =>  $this->input->post('why_rejected')), $id, 'uid');
				$user = $this->user_m->get_by('id = '.$id,1);
				$this->user_m->save(array( 'attit' => '3'), $id, 'id');
				if($user[0]['attit'] == 1 || $user[0]['attit'] == 2){
					$allow = true;
				}
				$check = true;
				foreach($arr_ss as $ka=>$arr){
					if(isset($arr['ss_id']) && $arr['ss_id'] == $user[0]['code_sales_sup']){
						$arr_ss[$ka]['nv_id'][] = $id;
						$check = false;
						break;
					}
				}
				if($check){
					$arr_ss[$count]['ss_id'] = $user[0]['code_sales_sup'];
					$arr_ss[$count]['nv_id'][] = $id;
					$count++;
				}
			}
			if($allow){
				foreach($arr_ss as $ka=>$arr){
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
					$ci->email->initialize($config);
					$ci->email->from('Huong.Huynh@fonterra.com', 'Fonterra');
					$ci->email->subject('Danh sách nhân viên cần đánh giá lại - Fonterra');
					$ss_user = $this->user_m->get_by('code like \'%'.$arr['ss_id'].'%\'',1);
					$body = 'Gửi Ông/Bà '.$ss_user[0]['name'].' -'.$ss_user[0]['code'].'!'.
							'<br/>Dưới đây là danh sách nhân viên cần phải đánh giá lại:<br/>'.
							'<table style="border-collapse: collapse; border: 1px solid #ccc; width: 600px; max-width: 100%"><thead><tr>'.
							'<th style="border:1px solid #ccc; padding: 5px">Mã nhân viên</th>'.
							'<th style="border:1px solid #ccc; padding: 5px">Họ và tên</th>'.
							'</tr></thead><tbody>';
					foreach($arr['nv_id'] as $id){
						$user = $this->user_m->get_by('id = '.$id,1);
						$body .= '<tr>'.
								'<th style="border:1px solid #ccc; font-weight: normal; padding: 5px">'.$user[0]['code'].'</th>'.
								'<th style="border:1px solid #ccc; font-weight: normal; padding: 5px">'.$user[0]['name'].'</th>'.
								'</tr>';
					}
					$body.='</tbody></table>Lý do cần đánh giá lại: '.$this->input->post('why_rejected').'<br/>Trân trọng!';
					$list = array($ss_user[0]['email']);
					$ci->email->to($list);
					$ci->email->message($body);
					$ci->email->send();
				}			
				
				$this->session->set_userdata('alert','Yêu cầu đánh giá lại thành công!');
				$this->session->set_userdata('alert_type','success');
			}
			else{
				$this->session->set_userdata('alert','Không thể thực hiện chức năng này!');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/attitude_results', 'refresh');
		}
	}
	
	public function publish($id) {
		$item = $this->attitude_results_m->get_by("id = $id",1);
		if($item){
			if($item[0]['status']){
				$data = array("status" => 0);
				$this->attitude_results_m->update($id,$data);
			}
			else {
				$data = array("status" => 1);
				$this->attitude_results_m->update($id,$data);
			}
			$this->session->set_userdata('alert','Thay đổi trạng thái thành công');
			$this->session->set_userdata('alert_type','success');
		}
	}
	
}