<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends Admin_Controller
{

	public function __construct ()
	{
		parent::__construct();
		
		$this->load->model('attitude_m');
		$this->load->model('attitude_criterias_m');
		$this->load->model('attitude_results_m');
		$this->load->model('evaluations_m');
		$this->load->model('user_view_m');
		$this->load->model('usergroup_m');
		$this->load->model('quizzes_result_m');
		$this->load->model('quizzes_result_log_m');
		
		$this->data['title'] = 'User';
		$this->data['menu_active'] = 'user';
		$this->data['session'] = $this->session->userdata();
	}

	public function index ()
	{
		$this->data['submenu_active'] = 'employer-list';
		$userdata = $this->session->userdata();
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'SM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'ADM'){
			if($userdata['title'] == 'ADM'){
				$userdata['code'] = $this->user_m->get_by('code like \'%'.$userdata['code'].'%\'',1);
				$userdata['code'] = $userdata['code'][0]['code_rsm'];
			}
			$where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%'";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL'){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%'";
		}
		$where_set .= ' AND `g`.`level` = 0 ';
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
		$action = array('search', 'keyword', 'filter', 'key', 'sort', 'by', 'page', 'status', 'id', 'done', 'keynhom');
		$getVar = $this->uri->uri_to_assoc(1, $action);
		#BEGIN: Search & Filter
		$where = "";
		$sort = '';
		$by = '';
		$sortUrl = '';
		$pageSort = '';
		$pageUrl = '';
		$keyword = '';
		$keynhom = '';
		#If search
		if(trim($getVar['keyword']) != '')
		{
            $keyword = urldecode($getVar['keyword']);
			$sortUrl .= '/keyword/'.$keyword;
			$pageUrl .= '/keyword/'.$keyword;
			if($keyword != 'all') {
				$where .= "AND ((u.name LIKE '%".$keyword."%' OR u.code LIKE '%".$keyword."%')";
			}
			else {
				$where .= "AND ((u.name LIKE '%' OR u.code LIKE '%')";
			}
		}
		if(trim($getVar['keynhom']) != '')
		{
            $keynhom = urldecode($getVar['keynhom']);
			$sortUrl .= '/keynhom/'.$keynhom;
			$pageUrl .= '/keynhom/'.$keynhom;
			$where .= "AND u.title = '".$keynhom."'";
		}
		if(trim($getVar['status']) != '')
		{
            $status = urldecode($getVar['status']);
			$sortUrl .= '/status/'.$status;
			$pageUrl .= '/status/'.$status;
			if($getVar['keyword']!="all"){
				$where .= " AND u.status LIKE '%".$status."%'";
			}
			else {
				$where .= " AND u.status LIKE '%".$status."%'";
			}
				    
		}
		if(trim($getVar['done']) != '')
		{
            $done = urldecode($getVar['done']);
			$sortUrl .= '/done/'.$done;
			$pageUrl .= '/done/'.$done;
			if($getVar['keyword']!="all"){
				$where .= " AND u.status LIKE 'active' AND u.done = ".$done;
			}
			else {
				$where .= " AND ( u.done = ".$done.")";
			}
				    
		}
		if(trim($getVar['keyword']) != ''){
			$where .= ")";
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
		$data['sortUrl'] = base_url().'admin/user'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		
		$totalRecord = count($this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`',$where_set.$where, "u.id", "ASC", '', ''));
        $config['base_url'] = base_url().'admin/user'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		
		//$this->data['user'] = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`',$where_set.$where, "u.id", "ASC", $config['cur_page'], $config['per_page']);
		
		$this->data['user'] = $this->user_m->fetch_join_muti("eapp_users as u", "u.*,q.starting_time,q.last_response_time", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`','LEFT','eapp_quiz_result as q','`q`.`uid` = `u`.`id` AND q.id = (SELECT qr.id FROM eapp_quiz_result as qr WHERE qr.uid = `u`.`id` ORDER BY id DESC LIMIT 1)','','','',$where_set.$where, "u.id", "ASC", $config['cur_page'], $config['per_page']);
		foreach($this->data['user'] as $key=>$user){
			if($user['starting_time']){
				$interval = new DateTime($user['last_response_time']);
				$interval = $interval->diff(new DateTime($user['starting_time']));
				$interval = ($interval->format('%H:%i:%s'));
				$minutes = explode(":",$interval);
				if((int)$minutes[0]){
					$minutes[1] = $minutes[0]*60;
				}
				$this->data['user'][$key]['starting_time'] = date("d/m/Y h:i:s A",strtotime($user['starting_time']));
				$this->data['user'][$key]['time'] = $minutes[1].' phút';
			}
			else {
				$this->data['user'][$key]['time'] = "";
			}
		}
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		
		// Load view
		
		$this->data['main'] = 'admin/user/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}

	public function view ($id = NULL)
	{
		// Fetch a user or set a new one
		if($this->data['session']['title'] == "HR" || $this->data['session']['title'] == "SC" || $this->data['session']['title'] == "HO"){
			$id = $id;
		}
		else {
			$id = $this->data['session']['id'];
		}
		if ($id) {
			$this->data['user'] = $this->user_m->get_by('id = '.$id);
			$this->data['user'] = $this->data['user'][0];
			$this->data['user']['starting_day'] = date('d/m/Y',strtotime($this->data['user']['starting_day']));
			$this->data['user']['code_rsm'] = trim($this->data['user']['code_rsm']);
			//get Title
			$this->data['title'] = $this->usergroup_m->get();
			//get Leader
			$this->data['leader'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_team_leader'])."%'", 1);
			$this->data['leader_list'] = $this->user_m->get_by("title like '%NRTL%' OR title like '%PGTL%' OR title like '%BSTL%' OR title like '%MRTL%'");
			$this->data['leader'] = $this->data['leader'][0]['name'];
			//get Supervisor
			$this->data['supervisor'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_sales_sup'])."%'", 1);
			$this->data['sup_list'] = $this->user_m->get_by("title like '%SS%' OR title like '%KAS%'  OR title like '%KATL%'");
			$this->data['supervisor'] = $this->data['supervisor'][0]['name'];
			//get manager nht
			$this->data['manager'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_rsm'])."%'", 1);
			$this->data['man_list'] = $this->user_m->get_by("title like '%RSM%' OR title like '%SM%' OR title like '%KAM%' OR title like '%MSM%' OR title like '%MCM%'");
			$this->data['manager'] = $this->data['manager'][0]['name'];
			
			count($this->data['user']) || $this->data['errors'][] = 'User could not be found';
		}
		else {
			redirect(base_url().'admin/user');
		}
		
	
		
		// Set up the form
		$rules = $this->user_m->rules_admin;
		$this->form_validation->set_rules($rules);
		
		if($this->input->post()){
			// Process the form
			if ($this->form_validation->run() == TRUE) {
				$gid = $this->input->post('gid');
				$title = $this->usergroup_m->get_by('gid = '.$gid);
				$title = $title[0]['code'];
				$data = $this->user_m->array_from_post(array('code', 'starting_day', 'name', 'gid', 'code_rsm', 'code_sales_sup', 'code_team_leader', 'phone', 'passport', 'address', 'email', 'location', 'status', 'note'));
				$data['title'] = $title;
				$data['starting_day'] = DateTime::createFromFormat('d/m/Y', $data['starting_day']);
				$data['starting_day'] = $data['starting_day']->format('Y-m-d 00:00:00');
				if($this->user_m->save($data, $id)){
					$this->session->set_userdata('alert','Chỉnh sửa thông tin thành công');
					$this->session->set_userdata('alert_type','success');
				}
				redirect(base_url().'admin/user');
			}else{
				$this->session->set_userdata('alert',validation_errors());
				$this->session->set_userdata('alert_type','warning');
				redirect(base_url().'admin/user/view/'.$id);
			}
		}
		
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
		$this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		
		// Load view
		$userdata = $this->session->userdata();
		$this->data['u_title'] = $userdata['title'];
		$this->data['main'] = 'admin/user/edit';
		$this->smarty->view('admin/layout_main.tpl', $this->data);
	}

	public function add ()
	{
		if($this->data['session']['title'] == "HR" || $this->data['session']['title'] == "SC" || $this->data['session']['title'] == "HO"){
			$this->session->unset_userdata('alert');
			$this->session->unset_userdata('alert_type');
			//get Usergroup
			$this->data['usergroup'] = $this->usergroup_m->get_by('gid IN(1,2,3,4,5,6,7)');
			//get Title
			$this->data['title'] = $this->usergroup_m->get();
			//get Leader
			$this->data['leader_list'] = $this->user_m->get_by("title like '%NRTL%' OR title like '%PGTL%' OR title like '%BSTL%' OR title like '%MRTL%'");
			//get Supervisor
			$this->data['sup_list'] = $this->user_m->get_by("title like '%SS%' OR title like '%KAS%'  OR title like '%KATL%'");
			//get manager nht
			$this->data['man_list'] = $this->user_m->get_by("title like '%RSM%' OR title like '%SM%' OR title like '%MSM%' OR title like '%KAM%' OR title like '%MCM%'");
			
			#END Query
			$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
			$this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
			
			// Set up the form
			$rules = $this->user_m->rules_admin;
			$this->form_validation->set_rules($rules);
			
			if($this->input->post()){
				// Process the form
				if ($this->form_validation->run() == TRUE) {
					if($this->input->post('password')){
						$gid = $this->input->post('gid');
						$title = $this->usergroup_m->get_by('gid = '.$gid);
						$title = $title[0]['code'];
						$data = $this->user_m->array_from_post(array('code', 'starting_day', 'password', 'name', 'gid', 'code_rsm', 'code_sales_sup', 'code_team_leader', 'phone', 'passport', 'address', 'email', 'location', 'status', 'note'));
						$data['title'] = $title;
						$data['starting_day'] = DateTime::createFromFormat('d/m/Y', $data['starting_day']);
						$data['starting_day'] = $data['starting_day']->format('Y-m-d 00:00:00');
						$data['password'] = $this->user_m->hash($data['password']);
						if($this->user_m->save($data, NULL)){
							$this->session->set_userdata('alert','Thêm nhân viên thành công');
							$this->session->set_userdata('alert_type','success');
						}
						redirect(base_url().'admin/user');
					}
					else {
						$this->session->set_userdata('alert','Mật khẩu và Xác nhận mật khẩu là trường bắt buộc');
						$this->session->set_userdata('alert_type','warning');
						redirect(base_url().'admin/user/add');
					}
				}else{
					$this->session->set_userdata('alert',validation_errors());
					$this->session->set_userdata('alert_type','warning');
					redirect(base_url().'admin/user/add');
				}
			}
			
			#END Query
			$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
			$this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
			
			// Load view
			$this->data['main'] = 'admin/user/add';
			$this->smarty->view('admin/layout_main.tpl', $this->data);
		}
		else {
			redirect(base_url().'admin/user');
		}
	}

	public function manager ()
	{
		if($this->data['session']['title'] == "HR" || $this->data['session']['title'] == "SC" || $this->data['session']['title'] == "HO"){
			$this->data['submenu_active'] = 'manager-list';
			$userdata = $this->session->userdata();
			// SET View
			if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
				$where_set = "(1)";
			}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'SM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'MSM'){
				$where_set = "";
				redirect(base_url().'admin');
			}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL'){
				$where_set = "";
				redirect(base_url().'admin');
			}
			$where_set .= ' AND `g`.`level` = 1';
			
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
			$getVar = $this->uri->uri_to_assoc(2, $action);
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
				$keyword = urldecode($getVar['keyword']);
				$sortUrl .= '/keyword/'.$keyword;
				$pageUrl .= '/keyword/'.$keyword;
				if($keyword!="all")
				$where .= " AND u.name LIKE '%".$keyword."%' OR u.code LIKE '%".$keyword."%' OR u.title LIKE '%".$keyword."%'";
						
			}
			/*if($getVar['status'] != FALSE && trim($getVar['status']) != '')
			{
				$status = urldecode($getVar['status']);
				$sortUrl .= '/status/'.$status;
				$pageUrl .= '/status/'.$status;
				$where .= " OR a.status LIKE '%".$status."%'";
						
			}*/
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
			$data['sortUrl'] = base_url().'admin/user/manager'.$sortUrl.'/sort/';
			$data['pageSort'] = $pageSort;
			#END Create link sort
			#BEGIN: Pagination
			$this->load->library('pagination');
			#Count total record
			$totalRecord = count($this->user_m->fetch_join("users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`',$where_set.$where, "u.id", "ASC", '', ''));
			$config['base_url'] = base_url().'admin/user/manager'.$pageUrl.'/page/';
			$config['total_rows'] = $totalRecord;
			$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
			$config['num_links'] = 2; // Số link phân trang
			$config['cur_page'] = $start;
			$this->pagination->initialize($config);
			$this->data['linkPage'] = $this->pagination->create_links();
			#END Pagination
			
			$this->data['user'] = $this->user_m->fetch_join("users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`',$where_set.$where, "u.id", "ASC", $config['cur_page'], $config['per_page']);
					
			#END Query
			$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
			$this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
			
			// Load view
			$this->data['main'] = 'admin/user/manager';
			$this->smarty->view('admin/layout_main.tpl', $this->data);
		}
		else {
			redirect(base_url().'admin/user');
		}
	}
	
	public function feedback ()
	{
		if($this->data['session']['title'] == "HR" || $this->data['session']['title'] == "SC" || $this->data['session']['title'] == "HO"){
			$this->data['submenu_active'] = 'feedback-list';
			$this->load->model('feedback_m');
			$userdata = $this->session->userdata();
			// SET View
			if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
				$where_set = "";
			}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'SM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'MSM'){
				$where_set = "";
				redirect(base_url().'admin');
			}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS'  OR $userdata['title'] == 'KATL'){
				$where_set = "";
				redirect(base_url().'admin');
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
			$getVar = $this->uri->uri_to_assoc(2, $action);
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
				$keyword = urldecode($getVar['keyword']);
				$sortUrl .= '/keyword/'.$keyword;
				$pageUrl .= '/keyword/'.$keyword;
				$where .= " u.name LIKE '%".$keyword."%' OR u.title LIKE '%".$keyword."%'";
						
			}
			if(isset($getVar['status']))
			{
				$status = urldecode($getVar['status']);
				$sortUrl .= '/status/'.$status;
				$pageUrl .= '/status/'.$status;
				if($getVar['keyword']!="all"){
					$where .= " AND fb.status = ".$status;
				}
				else {
					$where .= " OR fb.status = ".$status;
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
			$data['sortUrl'] = base_url().'admin/user/feedback'.$sortUrl.'/sort/';
			$data['pageSort'] = $pageSort;
			#END Create link sort
			#BEGIN: Pagination
			$this->load->library('pagination');
			#Count total record
			$totalRecord = count($this->feedback_m->fetch_join("users_feedback as fb", "fb.id as fbid,fb.note as fbnote,fb.add_date as fbdate,fb.status as fbstatus,u.*", 'INNER', 'users as u', '`u`.`code` = `fb`.`code` AND `u`.`name` = `fb`.`fullname`', $where_set.$where, "fb.fullname", "ASC",'',''));
			$config['base_url'] = base_url().'admin/user/feedback'.$pageUrl.'/page/';
			$config['total_rows'] = $totalRecord;
			$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
			$config['num_links'] = 2; // Số link phân trang
			$config['cur_page'] = $start;
			$this->pagination->initialize($config);
			$this->data['linkPage'] = $this->pagination->create_links();
			#END Pagination
			
			//$this->data['feedback'] = $this->feedback_m->fetch("*", $where_set.$where, "id", "DESC", $config['cur_page'], $config['per_page']);
			$this->data['feedback'] = $this->feedback_m->fetch_join("users_feedback as fb", "fb.id as fbid,fb.note as fbnote,fb.add_date as fbdate,fb.status as fbstatus,u.*", 'INNER', 'users as u', '`u`.`code` = `fb`.`code` AND `u`.`name` = `fb`.`fullname`', $where_set.$where, "fb.fullname", "ASC", $config['cur_page'], $config['per_page']);
			$this->data['title'] = $this->usergroup_m->get();
			foreach($this->data['feedback'] as $key=>$feedback){
				$this->data['feedback'][$key]['fbdate'] = date("d/m/Y",strtotime($feedback['fbdate']));
				foreach($this->data['title'] as $title) {
					if($this->data['feedback'][$key]['gid']==$title['gid']){
						$this->data['feedback'][$key]['gid']=$title['code'];
						break;
					}
				}
			}
					
			#END Query
			$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
			$this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
			
			// Load view
			$this->data['main'] = 'admin/user/feedback';
			$this->smarty->view('admin/layout_main.tpl', $this->data);
		}
		else {
			redirect(base_url().'admin/user');
		}
	}
	
	public function viewfeed ($id = NULL)
	{
		if($this->data['session']['title'] == "HR" || $this->data['session']['title'] == "SC" || $this->data['session']['title'] == "HO"){
			$this->data['submenu_active'] = 'feedback-list';
			// Fetch a user or set a new one
			if ($id) {
				$this->load->model('feedback_m');
				$this->load->model('quizzes_result_m');
				$this->load->model('attitude_results_m');
				// Feedback
				$this->data['feedback'] = $this->feedback_m->fetch_join("users_feedback as fb", "fb.id as fbid,fb.note as fbnote,fb.add_date as fbdate,fb.status as fbstatus,u.*", 'INNER', 'users as u', '`u`.`code` = `fb`.`code` AND `u`.`name` = `fb`.`fullname`', '`fb`.`id` = '.$id, "fb.fullname", "ASC", '', '');
				$this->data['feedback'] = $this->data['feedback'][0];
				if(!$this->data['feedback']['fbstatus']){
					$arr = array('status' => 1);
					$this->feedback_m->updateStatus($id);
				}
				$this->data['feedback']['fbdate'] = date("d/m/Y",strtotime($this->data['feedback']['fbdate']));
				// User
				$this->data['user'] = $this->user_m->get_by("code LIKE '".$this->data['feedback']['code']."'", 1);
				$this->data['user'] = $this->data['user'][0];
				//get Leader
				if(trim($this->data['user']['code_team_leader'])){
					$this->data['leader'] = $this->user_m->get_by("code like '".trim($this->data['user']['code_team_leader'])."'", 1);
					$this->data['leader'] = $this->data['leader'][0]['name'];
				}
				else {
					$this->data['leader'] = '';
				}
				//get Supervisor
				if(trim($this->data['user']['code_sales_sup'])){
					$this->data['supervisor'] = $this->user_m->get_by("code like '".trim($this->data['user']['code_sales_sup'])."'", 1);
					$this->data['supervisor'] = $this->data['supervisor'][0]['name'];
				}
				else {
					$this->data['supervisor'] = '';
				}
				//get manager
				if(trim($this->data['user']['code_rsm'])){
					$this->data['manager'] = $this->user_m->get_by("code like '".trim($this->data['user']['code_rsm'])."'", 1);
					$this->data['manager'] = $this->data['manager'][0]['name'];
				}
				else {
					$this->data['manager'] = '';
				}
				// Get trắc nghiệm
				$this->data['quiz_result'] = $this->quizzes_result_m->get_num("uid = ".$this->data['user']['id'], 1);
				if($this->data['quiz_result']){
					$this->data['answers'] = @json_decode($this->data['quiz_result'][0]['answers'], true);
					$this->data['quiz_res'] = $this->data['quiz_result'][0];
					$this->data['quiz_res']['starting_time'] = date("d/m/Y h:i:s A",strtotime($this->data['quiz_res']['starting_time']));
					$this->data['quiz_res']['last_response_time'] = date("d/m/Y h:i:s A",strtotime($this->data['quiz_res']['last_response_time']));
				}else{
					$this->data['answers'] = 0;
					$this->data['quiz_res'] = array('browser' => '', 'ip_address' => '');
					$this->data['quiz_res']['starting_time'] = '';
					$this->data['quiz_res']['last_response_time'] = '';
				}
			}
			else {
				redirect(base_url().'admin/feedback');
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
				redirect(base_url().'admin/feedback');
			}
			
			#END Query
			$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
			$this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
			
			// Load view
			$this->data['main'] = 'admin/user/viewfeed';
			$this->smarty->view('admin/layout_main.tpl', $this->data);
		}
		else {
			redirect(base_url().'admin/user');
		}
	}
	
	function replay( $ids = NULL,$type = NULL ){
		$check = false;
		if($ids){
			if($ids == "all"){
				$users = $this->user_m->fetch_join("users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '`u`.`gid` < 8 ', "u.id", "ASC", '', '');
				foreach($users as $user){
					/*$replay = (int)$user['replay'];
					$replay++;*/
					$id = $user['id'];
					if($user['done']!=0 /* OR $user['replay']!=0 OR $user['attit']!=0*/ ){
						$check = true;
						// Chuyển toàn bộ User về 0
						$this->user_m->save( array( 'replay' => 0,'done' => 0 ), $id );
						/*
						// Tìm bộ đề mới nhất
						$evaluations = $this->evaluations_m->get_by("status = 1", 1);
						$evaluations = $evaluations[0];
						// lấy danh sách câu hỏi của user theo bộ đề
						$quizzes_result = $this->quizzes_result_m->quiz_last_list("uid = ".$id." AND eid = ".$evaluations['eid'], 1);
						// Xóa bài làm của User
						@$this->quizzes_result_m->delete($quizzes_result['id']);
						// Lấy danh sách đánh giá thái độ nhân viên
						$attitude_res = $this->attitude_results_m->get_by("uid = ".$quizzes_result['uid']." AND eval_id = ".$quizzes_result['eid']);
						if($attitude_res){
							// Chuyển toàn bộ User về đánh giá thái độ nhân viên
							foreach($attitude_res as $id){
								$this->attitude_results_m->delete($id['id']);
							}
						}
						*/
					}
				}
			}
			else {
				$ids = explode("-",$ids);
				if($type == "feedback"){
					$this->load->model('feedback_m');
					foreach($ids as $id){
						$feedback = $this->feedback_m->get_by('id = '.$id,1);
						$user = $this->user_m->get_by("code LIKE '".$feedback[0]['code']."'",1);
						$user = $user[0];
						$replay = (int)$user['replay'];
						$replay++;
						$id = $user['id'];
						if($user['done']!=0){
							$check = true;
							$this->user_m->save( array( 'replay' => $replay,'done' => 0 ), $id );
							$evaluations = $this->evaluations_m->get_by("status = 1", 1);
							$evaluations = $evaluations[0];
							
							$quizzes_result = $this->quizzes_result_m->quiz_last_list("uid = ".$id." AND eid = ".$evaluations['eid'], 1);
							
							$data = array(
								'question' => $quizzes_result['question'], 
								'q_value' => $quizzes_result['q_value'], 
								'answers' => $quizzes_result['answers'], 
								'right_answer' => $quizzes_result['right_answer'], 
								'description' => $quizzes_result['description'], 
								'level' => $quizzes_result['level'], 
								'quiz_cid' => $quizzes_result['quiz_cid'], 
								'gid' => $quizzes_result['gid'], 
								'uid' => $quizzes_result['uid'], 
								'eid' => $quizzes_result['eid'], 
								'images' => $quizzes_result['images'],
								'add_date' => date('Y-m-d H:i:s'),
								'starting_time' => $quizzes_result['starting_time'],
								'ending_time' => $quizzes_result['ending_time'], 
								'last_response_time' => $quizzes_result['last_response_time'],
								'score' => $quizzes_result['score'],
								'percentage' => $quizzes_result['percentage'],
								'browser' => $quizzes_result['browser'],
								'ip_address' => $quizzes_result['ip_address'],
								'error' => 1,
								'error_note' => 'Cho làm bài lại lần '.$replay,
								'status' => $quizzes_result['status'],
								'replay' => $replay
							);
							// Copy câu hỏi ra log
							if($this->quizzes_result_log_m->save( $data )){
								// Xóa câu hỏi user
								@$this->quizzes_result_m->delete($quizzes_result['id']);
								/*
								// Get đánh giá
								$attitude_res = $this->attitude_results_m->get_by("uid = ".$quizzes_result['uid']." AND eval_id = ".$quizzes_result['eid']);
								// Xóa đánh giá
								if($attitude_res){
									foreach($attitude_res as $id){
										$this->attitude_results_m->delete($id['id']);
									}
								}
								*/
							}
						}
					}
				}
				else {
					foreach($ids as $id){
						$user = $this->user_m->get_by("id = ".$id,1);
						$user = $user[0];
						$replay = (int)$user['replay'];
						$replay++;
						if($user['done']!=0){
							$check = true;
							$this->user_m->save( array( 'replay' => $replay,'done' => 0 ), $id );
							
							$evaluations = $this->evaluations_m->get_by("status = 1", 1);
							$evaluations = $evaluations[0];
							
							$quizzes_result = $this->quizzes_result_m->quiz_last_list("uid = ".$id." AND eid = ".$evaluations['eid'], 1);
							
							$data = array(
								'question' => $quizzes_result['question'], 
								'q_value' => $quizzes_result['q_value'], 
								'answers' => $quizzes_result['answers'], 
								'right_answer' => $quizzes_result['right_answer'], 
								'description' => $quizzes_result['description'], 
								'level' => $quizzes_result['level'], 
								'quiz_cid' => $quizzes_result['quiz_cid'], 
								'gid' => $quizzes_result['gid'], 
								'uid' => $quizzes_result['uid'], 
								'eid' => $quizzes_result['eid'], 
								'images' => $quizzes_result['images'],
								'add_date' => date('Y-m-d H:i:s'),
								'starting_time' => $quizzes_result['starting_time'],
								'ending_time' => $quizzes_result['ending_time'], 
								'last_response_time' => $quizzes_result['last_response_time'],
								'score' => $quizzes_result['score'],
								'percentage' => $quizzes_result['percentage'],
								'browser' => $quizzes_result['browser'],
								'ip_address' => $quizzes_result['ip_address'],
								'error' => 1,
								'error_note' => 'Cho làm bài lại lần '.$replay,
								'status' => $quizzes_result['status'],
								'replay' => $replay
							);
							// Copy câu hỏi ra log
							if($this->quizzes_result_log_m->save( $data )){
								// Xóa câu hỏi user
								@$this->quizzes_result_m->delete($quizzes_result['id']);
								/*
								// Get đánh giá
								$attitude_res = $this->attitude_results_m->get_by("uid = ".$quizzes_result['uid']." AND eval_id = ".$quizzes_result['eid']);
								// Xóa đánh giá
								if($attitude_res){
									foreach($attitude_res as $id){
										$this->attitude_results_m->delete($id['id']);
									}
								}
								*/
							}
						}
					}
				}
			}
			if($check) {
				$this->session->set_userdata('alert','Thành công');
				$this->session->set_userdata('alert_type','success');
			}
			else {
				$this->session->set_userdata('alert','Không có nhân viên nào đã làm bài');
				$this->session->set_userdata('alert_type','warning');
			}
		}
	}
	
	public function import ()
	{
		if($this->data['session']['title'] == "HR" || $this->data['session']['title'] == "SC" || $this->data['session']['title'] == "HO"){
			$this->data['submenu_active'] = 'user-import';
			if(isset($_POST["submit"]))
			{
				#================#
				$file = $_FILES['myfile']['tmp_name'];
				$handle = fopen($file, "r");
				$c = 0;
				while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
				{
					$user_group = $this->usergroup_m->get_group(@$filesop[5]);
					// Process the form
					$data = array(
						'gid' => $user_group->gid, 
						'code' => @$filesop[1], 
						'password' => $this->user_m->hash(@$filesop[10]), 
						'name' => @$filesop[2], 
						'starting_day' => (@$filesop[3])?date('Y-m-d H:i:s', strtotime($filesop[3])):'', 
						'stopping_day' => (@$filesop[4])?date('Y-m-d H:i:s', strtotime($filesop[4])):'', 
						'title' => @$filesop[5], 
						'location' => @$filesop[6], 
						'code_team_leader' => @$filesop[7], 
						'code_sales_sup' => @$filesop[8], 
						'code_rsm' => @$filesop[9], 
						'passport' => @$filesop[10], 
						'address' => @$filesop[11], 
						'phone' => @$filesop[12], 
						'email' => @$filesop[13], 
						'status' => @$filesop[14], 
						'note' => @$filesop[15]
					);
					//var_dump($this->user_m->save($data, NULL)); EXIT();
					if($this->user_m->save($data, NULL)){
						$this->session->set_userdata('alert',"Import vào dữ liệu nhân viên thành công. Bạn đã nhập ". $c ." recoreds");
						$this->session->set_userdata('alert_type','success');
					}else{
						$error = "Xin lỗi! lỗi không thể nhập liệu.";
						$this->session->set_userdata('alert',"Xin lỗi! lỗi không thể nhập liệu.");
						$this->session->set_userdata('alert_type','warning');
					}
					$c++;
				}
				redirect(base_url().'admin/user');
			}
			
			$data['error'] = '';
			
			#END Query
			$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
			$this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
			
			// Load view
			$this->data['main'] = 'admin/user/import';
			$this->smarty->view('admin/layout_main.tpl', $this->data);
		}
		else {
			redirect(base_url().'admin/user');
		}
	}

	public function delete ()
	{
		if($this->data['session']['title'] == "HR" || $this->data['session']['title'] == "SC" || $this->data['session']['title'] == "HO"){
			if($this->input->post('check')){
				foreach($this->input->post('check') as $id){
					$this->user_m->delete($id);
				}
				$this->session->set_userdata('alert','Xóa thành công');
				$this->session->set_userdata('alert_type','success');
				redirect(base_url().'/admin/user', 'refresh');
			}
		}
		else {
			redirect(base_url().'admin/user');
		}
	}

	public function login ()
	{
		// Redirect a user if he's already logged in
		$dashboard = base_url().'admin/dashboard';
		$this->user_m->loggedin() == FALSE || redirect($dashboard);
		
		// Set form
		$rules = $this->user_m->rules;
		$this->form_validation->set_rules($rules);
		
		// Process form
		if($this->input->post()){
			if ($this->form_validation->run() == TRUE) {
				// We can login and redirect
				if ($this->user_m->login() == TRUE) {
					$allowedTitles = array('SD', 'HR', 'SC', 'RSM', 'SM', 'KAM', 'SS', 'KAS', 'KATL', 'MCM', 'ADM', 'HO', 'MSM');
					if (in_array($this->session->userdata['title'], $allowedTitles) == TRUE) {
						$this->session->set_userdata('alert', 'Đăng nhập thành công');
						$this->session->set_userdata('alert_type', 'success');
						redirect($dashboard);
					}else{
						$this->session->sess_destroy();
						$this->session->set_userdata('alert', 'Bạn không có quyền vào hệ thống');
						$this->session->set_userdata('alert_type', 'warning');
						//redirect(base_url().'admin/user/login', 'refresh');
					}
				}
				else {
					$this->session->set_userdata('alert', 'Tên đăng nhập hoặc mật khẩu không đúng');
					$this->session->set_userdata('alert_type', 'warning');
					redirect(base_url().'admin/user/login', 'refresh');
				}
			}
			else {
				$this->session->set_userdata('alert',validation_errors());
				$this->session->set_userdata('alert_type','warning');
			}
		}
		$this->data['session'] = $this->session->userdata();
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
		// Load view
		$this->data['main'] = 'admin/user/login';
		$this->smarty->view('admin/user/login.tpl', $this->data);
	}
	
	public function forget ()
	{
		$rules = $this->user_m->forget;
		$this->form_validation->set_rules($rules);
		
		// Process form
		if ($this->form_validation->run() == TRUE) {
			$email = $this->input->post('email');
			$user = $this->user_m->get_by('email = '.$this->db->escape($email),1);
			if($user){
				$date = bin2hex(random_bytes(16));
				$new_pass = $this->user_m->hash($date);
				$id = $user[0]['id'];
				$this->user_m->save(array("password" => $new_pass),$id);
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

				$body = 'Xin chào '.$user[0]['name'].
						'!<br/>Chúng tôi xin gửi lại thông tin tài khoản như sau: <br/>'.
						'Tên đăng nhập: '.$user[0]['code'].'<br/>'.
						'Mật khẩu: '.$date.
						'<br/>Trân trọng!';
				$ci->email->initialize($config);
				$ci->email->from(config_item('from_email'), config_item('from_name'));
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
		redirect(base_url().'admin/user/login');
	}
	
	public function changepass()
	{
		$id = $this->session->userdata['id'];
		$this->data['profile'] = $this->user_m->get_user($id);
		
		$rules = $this->user_m->changePass;
		$this->form_validation->set_rules($rules);
		if ($this->form_validation->run() == TRUE) {
			if($this->user_m->hash($this->input->post('new_password')) == $this->user_m->hash($this->input->post('renew_password'))){
				if($this->user_m->hash($this->input->post('password')) == $this->data['profile']['password']){
					$this->user_m->update_password($id,$this->user_m->hash($this->input->post('new_password')));
					$this->session->set_userdata('alert', 'Đổi mật khẩu thành công!');
					$this->session->set_userdata('alert_type', 'success');
					redirect(base_url().'/admin');
				}
				else {
					$this->data['error'] = "Mật khẩu hiện tại không đúng";
					$this->data['error_type'] = 'warning';
				}
			}
			else{
				$this->data['error'] = "Mật khẩu mới và xác nhận không giống nhau";
				$this->data['error_type'] = 'warning';
			}
		}
		else {
			$this->data['error'] = validation_errors();
			$this->data['error_type'] = 'warning';
		}
		
		$this->data['main'] = 'admin/user/changepass';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function logout ()
	{
		$this->user_m->logout();
		redirect(base_url().'admin/user/login');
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
	
	function checkscore(){
		
		$this->load->model('attitude_results_m');
		$this->load->model('evaluations_m');
		$this->load->model('quizzes_result_m');
		$answers = $this->quizzes_result_m->get();
		if($answers){
			foreach($answers as $item){
				$r_answers = json_decode($item['right_answer'],true);
				$u_answers = json_decode($item['answers'],true);
				$data['score'] = array(
					'score' => 0,
					'correct' => 0,
					'incorrect' => 0,
					'p_correct' => 0,
					'p_incorrect' => 0,
				);
				$question = 0;
				foreach($u_answers as $key=>$answer) {
					if($answer == $r_answers[$key]){
						$data['score']['correct']++;
					}
					else{
						$data['score']['incorrect']++;
					}
					$question++;
				}
				// Tính điểm trắc nghiệm: ((số câu đúng / (Tổng câu hỏi * điểm đúng)) * 120% kinh doanh)
				$rscore = @round(($data['score']['correct'] / ($question * config_item('score') )) * config_item('percent'));
				$data['score']['score'] = $data['score']['correct'];
				$data = array(
					'score' => $data['score']['score'],
					'percentage' => $rscore
				);
				// Add vào dữ liệu
				if($id = $this->quizzes_result_m->save($data, $item['id'])){
					echo 1;
				}else{
					echo 0;
				}
			}
			
		}
		
	}
}