<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Passport_result extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		
		$this->load->model('user_m');
		$this->load->model('usergroup_m');
		$this->load->model('user_view_m');
		$this->load->model('passport_quizz_m');
		$this->load->model('passport_result_m');
		$this->load->model('passport_feedback_m');
		
		$this->data['title'] = 'H&S Passport';
		$this->data['menu_active'] = 'passport';
		$this->data['submenu_active'] = 'passport_result';
		$this->data['session'] = $this->session->userdata();
    }

    public function index() {
    	$userdata = $this->session->userdata();
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'ADM'){
			if($userdata['title'] == 'ADM'){
				$userdata['code'] = $this->user_m->get_by('code like \'%'.$userdata['code'].'%\'',1);
				$userdata['code'] = $userdata['code'][0]['code_rsm'];
			}
			$where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%'";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL' ){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%'";
		}
		$group_year = $this->passport_result_m->fetch("year","year < ".date("Y"),"year","DESC","","","year");
		$this->data['years'] = array(date("Y"));
		if(count($group_year)){
			foreach ($group_year as $key => $value) {
				if($value['year'] < date("Y")){
					$this->data['years'][] = $value['year'];
				}
			}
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
		if($getVar['keyword'] != FALSE && trim($getVar['keyword']) != '' && trim($getVar['keyword']) != 'all')
		{
            $keyword = $getVar['keyword'];
			
			$sortUrl .= '/keyword/'.urldecode($getVar['keyword']);
			$pageUrl .= '/keyword/'.urldecode($getVar['keyword']);
			$where .= " AND `name` LIKE '%".urldecode($getVar['keyword'])."%'";
				    
		}
		else {
			$pageUrl .= '/keyword/all';
		}
		#If search
		if(isset($getVar['year']) && $getVar['year'] != FALSE && trim($getVar['year']) != '')
		{
            $where_year = $getVar['year'];
			
			$sortUrl .= '/year/'.urldecode($getVar['year']);
			$pageUrl .= '/year/'.urldecode($getVar['year']);
				    
		}
		else {
			$where_year = date("Y");
		}
		
		if(isset($getVar['time1']) && $getVar['time1'] != FALSE && trim($getVar['time1']) != '')
		{
			$time1 = ($getVar['time1']=="passed")?" > 3":" < 4";
        	$where .= " AND (SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = ".$where_year." and time = 1)".$time1;
        	$sortUrl .= '/time1/'.urldecode($getVar['time1']);
			$pageUrl .= '/time1/'.urldecode($getVar['time1']);
		}
		if(isset($getVar['time2']) && $getVar['time2'] != FALSE && trim($getVar['time2']) != '')
		{
			$time2 = ($getVar['time2']=="passed")?" > 3":" < 4";
        	$where .= " AND (SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = ".$where_year." and time = 2)".$time2;
        	$sortUrl .= '/time2/'.urldecode($getVar['time2']);
			$pageUrl .= '/time2/'.urldecode($getVar['time2']);
		}
		if(isset($getVar['feedback']) && $getVar['feedback'] != FALSE && trim($getVar['feedback']) != '')
		{
			if($getVar['feedback']=="true"){
	        	$where .= " AND (SELECT `f`.`admin_id` FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = '".$where_year."' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 0";
	        }
	        else {
	        	$where .= " AND ((SELECT `f`.`admin_id` FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = '2017' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 1 OR (SELECT count(*) FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = '2017' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 0)";
	        }
        	$sortUrl .= '/feedback/'.urldecode($getVar['feedback']);
			$pageUrl .= '/feedback/'.urldecode($getVar['feedback']);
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
		$data['sortUrl'] = base_url().'admin/passport_result'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', $where_set.$where.' AND `g`.`level` = 0 AND `g`.`status` = 1', "u.id", "ASC", "", ""));
        $config['base_url'] = base_url().'admin/passport_result'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		$this->data['user'] = $this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', $where_set.$where.' AND `g`.`level` = 0 AND `g`.`status` = 1', "u.id", "ASC", $config['cur_page'], $config['per_page']);
		foreach ($this->data['user'] as $key => $value) {
			$time = $this->passport_result_m->fetch_join("passport_quizz as p", "p.*,r.status as done,r.id as rid", "LEFT", "passport_result as r", "`p`.`id` = `r`.`pid` AND `r`.`year` = ".$where_year." AND r.uid = ".$value['user_id']." AND r.time = 1", "`p`.`status` = 1 AND p.gid like '%\"".$value['gid']."\"%'", "p.id", "ASC");
			$done = 0;
			$this->data['user'][$key]['time1_failed'] = "";
			$this->data['user'][$key]['feedback'] = false;
			foreach ($time as $i => $v_time) {
				if(!$this->data['user'][$key]['feedback']){
					$pfeedback = $this->passport_feedback_m->fetch("*","rid = ".$v_time['rid'],"id","DESC",0,1);
					$this->data['user'][$key]['feedback'] = count($pfeedback)?(!$pfeedback[0]['admin_id']?true:false):false;
				}
				if($v_time['done'])	{
					$done++;
				}
				else {
					if($this->data['user'][$key]['time1_failed']=="") {
						$this->data['user'][$key]['time1_failed'] = $i+1;
					}
					else {
						$this->data['user'][$key]['time1_failed'] .= ",".($i+1);
					}
				}
			}
			$this->data['user'][$key]['time1_status'] = ($done < 4)?0:1;
			if($where_year == date("Y") && date("m") < 8 && date("m") > 1) {
				$time = $this->passport_result_m->fetch_join("passport_quizz as p", "p.*,r.status as done,r.id as rid", "LEFT", "passport_result as r", "`p`.`id` = `r`.`pid` AND `r`.`year` = ".$where_year." AND r.uid = ".$value['user_id']." AND r.time = 2", "`p`.`status` = 1 AND p.gid like '%\"".$value['gid']."\"%'", "p.id", "ASC");
				$done = 0;
				$this->data['user'][$key]['time2_failed'] = "";
				foreach ($time as $i => $v_time) {
					if(!$this->data['user'][$key]['feedback']){
						$pfeedback = $this->passport_feedback_m->fetch("*","rid = ".$v_time['rid'],"id","DESC",0,1);
						$this->data['user'][$key]['feedback'] = count($pfeedback)?(!$pfeedback[0]['admin_id']?true:false):false;
					}
					if($v_time['done'])	{
						$done++;
					}
					else {
						if($this->data['user'][$key]['time2_failed']=="") {
							$this->data['user'][$key]['time2_failed'] = $i+1;
						}
						else {
							$this->data['user'][$key]['time2_failed'] .= ",".($i+1);
						}
					}
				}
				$this->data['user'][$key]['time2_status'] = ($done < 4)?0:1;
			}
		}
		//var_dump($this->data['user']);
		$this->data['export'] = base_url().'admin/passport_result/export'.$sortUrl;
		$this->data['year'] = $where_year;
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
    	$this->data['main'] = 'admin/passport_result/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
	public function view($id,$year) {
		// Thông tin user
		$user = $this->user_m->get_by('id = '.$id, NULL);
		$user = $user[0];
		$this->data['quizzes'] = $this->passport_quizz_m->fetch("", "status = 1 AND gid like '%\"".$user['gid']."\"%'","id","ASC");
		foreach ($this->data['quizzes'] as $key => $value) {
			$time = $this->passport_result_m->fetch_join("passport_quizz as p", "r.status as done,r.id as rid, r.taskname, r.comment, r.datecomplete", "LEFT", "passport_result as r", "`p`.`id` = `r`.`pid` AND `r`.`year` = ".$year." AND r.uid = ".$id." AND r.time = 1", "`p`.`status` = 1 AND p.id = ".$value['id'], "p.id", "ASC");
			foreach ($time as $i => $t) {
				$pfeedback = $this->passport_feedback_m->fetch("*","rid = ".$t['rid'],"id","DESC",0,1);
				$time[$i]['feedback'] = count($pfeedback)?(!$pfeedback[0]['admin_id']?true:false):false;
			}
			$this->data['quizzes'][$key]['time1'] = $time[0];

			$time = $this->passport_result_m->fetch_join("passport_quizz as p", "r.status as done,r.id as rid, r.taskname, r.comment, r.datecomplete", "LEFT", "passport_result as r", "`p`.`id` = `r`.`pid` AND `r`.`year` = ".$year." AND r.uid = ".$id." AND r.time = 2", "`p`.`status` = 1 AND p.id = ".$value['id'], "p.id", "ASC");			
			foreach ($time as $i => $t) {
				if(date("m")>8 && date("m")<2) {
					$time[$i]['done'] = -1;
				}
				else {
					$pfeedback = $this->passport_feedback_m->fetch("*","rid = ".$t['rid'],"id","DESC",0,1);
					$time[$i]['feedback'] = count($pfeedback)?(!$pfeedback[0]['admin_id']?true:false):false;
				}
			}
			$this->data['quizzes'][$key]['time2'] = $time[0];
		}
		//$admin = $this->user_m->get_by("id = ".$data['quizz']['admin_id']);
		$this->data['id'] = $id;
		$this->data['year'] = $year;
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
		$this->data['main'] = 'admin/passport_result/view';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function detail($uid,$pid,$question,$time,$year) {
		// Thông tin user
		$this->data['passport'] = $this->passport_result_m->fetch_join("passport_quizz as p", "p.*, r.status as done, r.id as rid, r.taskname, r.comment, r.datecomplete", "LEFT", "passport_result as r", "`p`.`id` = `r`.`pid` AND `r`.`year` = ".$year." AND r.uid = ".$uid." AND r.time = ".$time, "`p`.`status` = 1 AND p.id = ".$pid, "p.id", "ASC");
		if(count($this->data['passport'])){
			$this->data['passport'] = $this->data['passport'][0];
			if($this->data['passport']['feedback']){
				$this->data['feedback_contents'] = $this->passport_feedback_m->get_by("rid = ".$this->data['passport']['rid']);
			}
		}
		if($this->input->post('submit')){
			$feedback = array(
				"uid" => $uid,
				"rid" => $this->data['passport']['rid'],
				"feedback" => trim($this->input->post('feedback')),
				"created" => date("d/m/Y H:i:s"),
				"admin_id" => $this->data['session']['id'],
			);
			if($this->passport_feedback_m->save($feedback)){
				$this->session->set_userdata('alert','Thành công');
				$this->session->set_userdata('alert_type','success');
			}
			else {
				$this->session->set_userdata('alert','Không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'admin/passport_result/detail/'.$uid.'/'.$pid.'/'.$question.'/'.$time.'/'.$year);
		}
		$user = $this->user_m->get_by("id = ".$uid);
		$user = $user[0];
		if(trim($user['code_team_leader'])){
			$this->data['manager'] = $this->user_m->get_by("code like '".trim($user['code_team_leader'])."'");
			$this->data['manager'] = $this->data['manager'][0];
		}
		elseif(trim($user['code_sales_sup'])){
			$this->data['manager'] = $this->user_m->get_by("code like '".trim($user['code_sales_sup'])."'");
			$this->data['manager'] = $this->data['manager'][0];
		}
		$this->data['admin'] = $this->user_m->get_by("id = ".$this->data['passport']['admin_id']);
		$this->data['admin'] = $this->data['admin'][0];
		$this->data['question'] = $question;
		$this->data['uid'] = $uid;
		$this->data['year'] = $year;
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
		$this->data['main'] = 'admin/passport_result/detail';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	function export() {
		$userdata = $this->session->userdata();
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'ADM'){
			if($userdata['title'] == 'ADM'){
				$userdata['code'] = $this->user_m->get_by('code like \'%'.$userdata['code'].'%\'',1);
				$userdata['code'] = $userdata['code'][0]['code_rsm'];
			}
			$where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%'";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL' ){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%'";
		}
		$action = array('search', 'keyword', 'filter', 'key', 'sort', 'by', 'page', 'status', 'id');
		$getVar = $this->uri->uri_to_assoc(2, $action);
		$where = "";
		if($getVar['keyword'] != FALSE && trim($getVar['keyword']) != '' && trim($getVar['keyword']) != 'all')
		{
            $keyword = $getVar['keyword'];
			$where .= " AND `name` LIKE '%".urldecode($getVar['keyword'])."%'";
				    
		}
		#If search
		if(isset($getVar['year']) && $getVar['year'] != FALSE && trim($getVar['year']) != '')
		{
            $where_year = $getVar['year'];				    
		}
		else {
			$where_year = date("Y");
		}
		
		if(isset($getVar['time1']) && $getVar['time1'] != FALSE && trim($getVar['time1']) != '')
		{
			$time1 = ($getVar['time1']=="passed")?" > 3":" < 4";
        	$where .= " AND (SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = ".$where_year." and time = 1)".$time1;
		}
		if(isset($getVar['time2']) && $getVar['time2'] != FALSE && trim($getVar['time2']) != '')
		{
			$time2 = ($getVar['time2']=="passed")?" > 3":" < 4";
        	$where .= " AND (SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = ".$where_year." and time = 2)".$time2;
		}
		if(isset($getVar['feedback']) && $getVar['feedback'] != FALSE && trim($getVar['feedback']) != '')
		{
			if($getVar['feedback']=="true"){
	        	$where .= " AND (SELECT `f`.`admin_id` FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = '2017' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 0";
	        }
	        else {
	        	$where .= " AND ((SELECT `f`.`admin_id` FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = '2017' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 1 OR (SELECT count(*) FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = '2017' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 0)";
	        }
		}
		$data = $this->user_m->fetch_join("users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', $where_set.$where.' AND `g`.`level` = 0 AND `g`.`status` = 1', "u.id", "ASC", "", "");
		//Export Config
		$this->load->library('excel');
		
		//activate worksheet number 1
		$this->excel->setActiveSheetIndex(0);
		//name the worksheet
		$this->excel->getActiveSheet()->setTitle('Báo cáo H&S Passport - '.$where_year);
		//===== HEADER =====
		$this->excel->getActiveSheet()->setCellValue('A1', 'BÁO CÁO H&S PASSPORT NĂM '.$where_year);
		$this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->mergeCells('A1:P1');
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		//===== BODY ===== 
		$this->excel->getActiveSheet()->setCellValue('A3', 'Serial');
		$this->excel->getActiveSheet()->setCellValue('B3', 'Name');
		$this->excel->getActiveSheet()->setCellValue('C3', 'Code');
		$this->excel->getActiveSheet()->setCellValue('D3', 'Title');
		$this->excel->getActiveSheet()->setCellValue('E3', 'Location');
		$this->excel->getActiveSheet()->setCellValue('F3', 'Team leader code');
		$this->excel->getActiveSheet()->setCellValue('G3', 'Team leader name');
		$this->excel->getActiveSheet()->setCellValue('H3', 'SS code');
		$this->excel->getActiveSheet()->setCellValue('I3', 'SS name');
		$this->excel->getActiveSheet()->setCellValue('J3', 'RSM code');
		$this->excel->getActiveSheet()->setCellValue('K3', 'RSM name');
		$this->excel->getActiveSheet()->setCellValue('L3', 'First');
		$this->excel->getActiveSheet()->setCellValue('M3', 'Incompleted');
		$this->excel->getActiveSheet()->setCellValue('N3', 'Second');
		$this->excel->getActiveSheet()->setCellValue('O3', 'Incompleted');
		$this->excel->getActiveSheet()->setCellValue('P3', 'Year');

		//Export DATA
		$stt = 4;
		$time1_status = "";
		$time1_failed = "";
		$time2_status = "";
		$time2_failed = "";
		foreach ($data as $key => $value) {
			$time = $this->passport_result_m->fetch_join("passport_quizz as p", "p.*,r.status as done,r.id as rid", "LEFT", "passport_result as r", "`p`.`id` = `r`.`pid` AND `r`.`year` = ".$where_year." AND r.uid = ".$value['id']." AND r.time = 1", "`p`.`status` = 1 AND p.gid like '%\"".$value['gid']."\"%'", "p.id", "ASC");
			$done = 0;
			$time1_failed = "";
			foreach ($time as $i => $v_time) {
				if($v_time['done'])	{
					$done++;
				}
				else {
					if($time1_failed=="") {
						$time1_failed = $i+1;
					}
					else {
						$time1_failed .= ",".($i+1);
					}
				}
			}
			$time1_status = ($done < 4)?"Chưa đạt":"Đạt";
			if($where_year < date("Y") || ($where_year == date("Y") && (date("m") < 8 && date("m") > 1))) {
				$time = $this->passport_result_m->fetch_join("passport_quizz as p", "p.*,r.status as done,r.id as rid", "LEFT", "passport_result as r", "`p`.`id` = `r`.`pid` AND `r`.`year` = ".$where_year." AND r.uid = ".$value['id']." AND r.time = 2", "`p`.`status` = 1 AND p.gid like '%\"".$value['gid']."\"%'", "p.id", "ASC");
				$done = 0;
				$time2_failed = "";
				foreach ($time as $i => $v_time) {
					if($v_time['done'])	{
						$done++;
					}
					else {
						if($time2_failed=="") {
							$time2_failed = $i+1;
						}
						else {
							$time2_failed .= ",".($i+1);
						}
					}
				}
				$time2_status = ($done < 4)?"Chưa đạt":"Đạt";
			}
			$name_team_leader = $this->user_m->get_by("code LIKE '%".trim($value['code_team_leader'])."%'", 1);
			$name_team_leader = ($name_team_leader AND trim($value['code_team_leader']) != '')?$name_team_leader[0]['name']:'';
			
			$name_sales_sup = $this->user_m->get_by("code LIKE '%".trim($value['code_sales_sup'])."%'", 1);
			$name_sales_sup = ($name_sales_sup AND trim($value['code_sales_sup']) != '')?$name_sales_sup[0]['name']:'';
			
			$name_rsm = $this->user_m->get_by("code LIKE '%".trim($value['code_rsm'])."%'", 1);
			$name_rsm = ($name_rsm AND trim($value['code_rsm']) != '')?$name_rsm[0]['name']:'';

			$this->excel->getActiveSheet()->setCellValue('A'.$stt,$key+1);
			$this->excel->getActiveSheet()->setCellValue('B'.$stt,$value['name']);
			$this->excel->getActiveSheet()->setCellValue('C'.$stt,$value['code']);
			$this->excel->getActiveSheet()->setCellValue('D'.$stt,$value['title']);
			$this->excel->getActiveSheet()->setCellValue('E'.$stt,$value['location']);
			$this->excel->getActiveSheet()->setCellValue('F'.$stt,$value['code_team_leader']);
			$this->excel->getActiveSheet()->setCellValue('G'.$stt,$name_team_leader);
			$this->excel->getActiveSheet()->setCellValue('H'.$stt,$value['code_sales_sup']);
			$this->excel->getActiveSheet()->setCellValue('I'.$stt,$name_sales_sup);
			$this->excel->getActiveSheet()->setCellValue('J'.$stt,$value['code_rsm']);
			$this->excel->getActiveSheet()->setCellValue('K'.$stt,$name_rsm);
			$this->excel->getActiveSheet()->setCellValue('L'.$stt,$time1_status);
			$this->excel->getActiveSheet()->setCellValue('M'.$stt,$time1_failed);
			$this->excel->getActiveSheet()->setCellValue('N'.$stt,$time2_status);
			$this->excel->getActiveSheet()->setCellValue('O'.$stt,$time2_failed);
			$this->excel->getActiveSheet()->setCellValue('P'.$stt,$where_year);
			$stt++;
		}
		$filename='Bao_cao_hs_passport_'.$where_year.'.xls'; //save our workbook as this file name
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
					
		//save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
		//if you want to save it as .XLSX Excel 2007 format
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
		//force user to download the Excel file without writing it to server's HD
		$objWriter->save('php://output');
	}
	function subexport() {
		$userdata = $this->session->userdata();
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'ADM'){
			if($userdata['title'] == 'ADM'){
				$userdata['code'] = $this->user_m->get_by('code like \'%'.$userdata['code'].'%\'',1);
				$userdata['code'] = $userdata['code'][0]['code_rsm'];
			}
			$where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%'";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL' ){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%'";
		}
		$data = $this->user_m->fetch_join("users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', $where_set.' AND `g`.`level` = 0 AND `g`.`status` = 1', "u.id", "ASC", "", "");
		$where_year = date("Y");
		$time = ((date("m")<8 && date("m") > 2))?2:1;
		//Export Config
		$this->load->library('excel');
		
		//activate worksheet number 1
		$this->excel->setActiveSheetIndex(0);
		//name the worksheet
		$this->excel->getActiveSheet()->setTitle('Báo cáo H&S Passport - '.$where_year);
		//===== HEADER =====
		$this->excel->getActiveSheet()->setCellValue('A1', 'BÁO CÁO ATLĐ & ATTP VÀ THAM GIA KHẮC PHỤC - '.$where_year);
		$this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->mergeCells('A1:M1');
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		//===== BODY ===== 
		$this->excel->getActiveSheet()->setCellValue('A3', 'Serial');
		$this->excel->getActiveSheet()->setCellValue('B3', 'Name');
		$this->excel->getActiveSheet()->setCellValue('C3', 'Code');
		$this->excel->getActiveSheet()->setCellValue('D3', 'Title');
		$this->excel->getActiveSheet()->setCellValue('E3', 'Location');
		$this->excel->getActiveSheet()->setCellValue('F3', 'Team leader name');
		$this->excel->getActiveSheet()->setCellValue('G3', 'SS name');
		$this->excel->getActiveSheet()->setCellValue('H3', 'RSM name');
		$this->excel->getActiveSheet()->setCellValue('I3', ($time == 1)?'First':'Second');
		$this->excel->getActiveSheet()->setCellValue('J3', 'Ngày báo cáo');
		$this->excel->getActiveSheet()->setCellValue('K3', 'Nội dung');
		$this->excel->getActiveSheet()->setCellValue('L3', 'Diễn giải');
		$this->excel->getActiveSheet()->setCellValue('M3', 'Nội dung trao đổi');

		//Export DATA
		$stt = 4;
		$time1_status = "";
		$time1_failed = "";
		$time2_status = "";
		$time2_failed = "";
		foreach ($data as $key => $value) {
			$e_data = $this->passport_result_m->fetch_join("passport_quizz as p", "p.*,r.status as done,r.id as rid,r.datecomplete,r.taskname,r.comment", "LEFT", "passport_result as r", "`p`.`id` = `r`.`pid` AND `r`.`year` = ".$where_year." AND r.uid = ".$value['id']." AND r.time = ".$time, "`p`.`status` = 1 AND p.gid like '%\"".$value['gid']."\"%'", "p.id", "ASC");
			$done = 0;
			$fb = '';
			$datecomplete = '';
			$taskname = '';
			$comment = '';
			foreach ($e_data as $i => $v_time) {
				if($v_time['done'])	{
					$done++;
				}
				if($i==2) {
					$datecomplete = $v_time['datecomplete'];
					$taskname = $v_time['taskname'];
					$comment = $v_time['comment'];
					if($v_time['rid']){
						$feedback = $this->passport_feedback_m->get_by('rid = '.$v_time['rid']);
						foreach($feedback as $kf=>$f) {
							$fb .= ($f['admin_id'])?"Quản lý: ":"Nhân viên: ";
							$fb .= $f['feedback'];
							if($kf<count($feedback)-1){
								$fb .= PHP_EOL;
							}
						}
					}
				}
			}
			$status = ($done < 4)?"Chưa đạt":"Đạt";
			
			$name_team_leader = $this->user_m->get_by("code LIKE '%".trim($value['code_team_leader'])."%'", 1);
			$name_team_leader = ($name_team_leader AND trim($value['code_team_leader']) != '')?$name_team_leader[0]['name']:'';
			
			$name_sales_sup = $this->user_m->get_by("code LIKE '%".trim($value['code_sales_sup'])."%'", 1);
			$name_sales_sup = ($name_sales_sup AND trim($value['code_sales_sup']) != '')?$name_sales_sup[0]['name']:'';
			
			$name_rsm = $this->user_m->get_by("code LIKE '%".trim($value['code_rsm'])."%'", 1);
			$name_rsm = ($name_rsm AND trim($value['code_rsm']) != '')?$name_rsm[0]['name']:'';

			$this->excel->getActiveSheet()->setCellValue('A'.$stt,$key+1);
			$this->excel->getActiveSheet()->setCellValue('B'.$stt,$value['name']);
			$this->excel->getActiveSheet()->setCellValue('C'.$stt,$value['code']);
			$this->excel->getActiveSheet()->setCellValue('D'.$stt,$value['title']);
			$this->excel->getActiveSheet()->setCellValue('E'.$stt,$value['location']);
			$this->excel->getActiveSheet()->setCellValue('F'.$stt,$name_team_leader);
			$this->excel->getActiveSheet()->setCellValue('G'.$stt,$name_sales_sup);
			$this->excel->getActiveSheet()->setCellValue('H'.$stt,$name_rsm);
			$this->excel->getActiveSheet()->setCellValue('I'.$stt,$status);
			$this->excel->getActiveSheet()->setCellValue('J'.$stt,$datecomplete);
			$this->excel->getActiveSheet()->setCellValue('K'.$stt,$taskname);
			$this->excel->getActiveSheet()->setCellValue('L'.$stt,$comment);
			$this->excel->getActiveSheet()->setCellValue('M'.$stt,$fb);
			$this->excel->getActiveSheet()->getStyle('M'.$stt)->getAlignment()->setWrapText(true);
			$stt++;
		}
		$filename='Bao_cao_hs_passport_'.$where_year.'.xls'; //save our workbook as this file name
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
					
		//save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
		//if you want to save it as .XLSX Excel 2007 format
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
		//force user to download the Excel file without writing it to server's HD
		$objWriter->save('php://output');
	}
}