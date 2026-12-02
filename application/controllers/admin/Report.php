<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		
		// SET View
		if($this->session->userdata('title') == 'RSM' OR $this->session->userdata('title') == 'KAM'){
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
		$this->load->model('quizzes_result_m');
		$this->load->model('quizzes_exam_m');
		$this->load->model('sale_performances_m');
		
		$this->data['title'] = 'Report';
		$this->data['menu_active'] = 'report';
		$this->data['submenu_active'] = 'report';
		$this->data['session'] = $this->session->userdata();
    }
	
	function index(){
		$this->data['submenu_active'] = 'report-list';
		$userdata = $this->session->userdata();
		// // SET View
		// if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			// $where_set = "";
		// }else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'KAM'){
			// $where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%' ";
		// }else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS'){
			// $where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%' ";
		// }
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
		$where_set .= ' AND `g`.`level` = 0 ';
		// Lấy nhiều
		$this->data['eval'] = $this->evaluations_m->get_by("status = 1 OR status = 0");
		// Lấy 1
		$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
		$this->data['eval_now'] = $this->data['evaluations'][0];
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
            $keyword = urldecode($getVar['keyword']);
			
			$sortUrl .= '/keyword/'.$keyword;
			$pageUrl .= '/keyword/'.$keyword;
			$where .= " AND ( `u`.`name` != 'esc' AND `u`.`code` != 'esc' ) AND ( `u`.`name` LIKE '%".$keyword."%' OR `u`.`code` LIKE '%".urldecode($getVar['keyword'])."%' ) ";
			//echo $where_set.$where; exit();   
		}
		else
		{
			$where .= " AND `u`.`name` != 'esc' OR `u`.`code` != 'esc'";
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
		$data['sortUrl'] = base_url().'admin/report'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		//$totalRecord = count($this->data['report'] = $this->user_m->fetch("*, id AS user_id", "(gid < 8 OR gid = 11)".$where, $order = "id", $by = "ASC", 0, ''));
		$totalRecord = count($this->data['report'] = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`',$where_set.$where, "u.id", "ASC", '', ''));
        $config['base_url'] = base_url().'admin/report'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 5; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		//$this->data['attitude'] = $this->user_m->fetch_join("users as u", "u.id AS user_id, u.attit, u.name, u.title, u.done, a.score, a.status", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` AND `ar`.`eval_id` = '.$evaluations['eid'].' ORDER BY `ar`.`id`  DESC LIMIT 1)', $where_set.$where, "u.name", "ASC", $config['cur_page'], $config['per_page']);
		//$report = $this->user_m->fetch_join_muti("users as u", "u.id AS user_id, u.gid, u.name, u.title, u.code as ucode, u.status, a.score as ascore, r.score as rscore, p.score as pscore", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` AND `ar`.`eval_id` = '.$evaluations['eid'].' ORDER BY `ar`.`id`  DESC LIMIT 1)', 'LEFT', 'quiz_result as r', '`r`.`uid` = `u`.`id` AND `r`.`eid` = '.$evaluations['eid'].' AND `r`.`id` = (SELECT `qr`.`id` FROM `eapp_quiz_result` as qr WHERE `qr`.`uid` = `u`.`id` AND `qr`.`eid` = '.$evaluations['eid'].' ORDER BY `qr`.`id` DESC LIMIT 1)' , 'LEFT', 'sale_performances as p', "`p`.`code` LIKE '%`u`.`code`%'", $where_set.$where, "u.id", "ASC", $config['cur_page'], $config['per_page']);
		
		//$report = $this->user_m->fetch("*, id AS user_id", "(gid < 8 OR gid = 11)".$where, $order = "id", $by = "ASC", $config['cur_page'], $config['per_page']);
		//$report = $this->user_m->fetch("*, id AS user_id", "code = 'MEK180'", $order = "id", $by = "ASC", $config['cur_page'], $config['per_page']);
		$report = $this->user_m->fetch_join_muti("eapp_users as u", "u.*, u.id as user_id", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`','LEFT','eapp_quiz_result as q','`q`.`uid` = `u`.`id` AND q.id = (SELECT qr.id FROM eapp_quiz_result as qr WHERE qr.uid = `u`.`id` ORDER BY id DESC LIMIT 1)','','','',$where_set.$where, "u.id", "ASC", $config['cur_page'], $config['per_page']);
		
		#======= Tính điểm ============#
		
		$baocao = array();
		foreach($report as $key => $items){
			# Kết quả kinh doanh
			$diemKD =0;
			$performances = $this->sale_performances_m->get_by("code = '".trim($items['code'])."' AND eid = ".$evaluations['eid'], 1);
			if($performances){
				$diemKD = $performances[0]['score'];
			}
			# Kết quả trắc nghiệm
			$quizzes_result = $this->quizzes_result_m->get_by("uid = ".$items['user_id']." AND eid = ".$evaluations['eid'], 1);
			$quizze_score = count($quizzes_result)?$quizzes_result[0]['score']:0;
			//report
			$question_u = $quizzes_result[0]['question'];
			#Tổng số câu trắc nghiệm
			$quizzes_exam = $this->quizzes_exam_m->get_by("gid = ".$items['gid']." AND eid = ".$evaluations['eid'], 1);
			$quizze_cate = @$quizzes_exam[0]['quizze_cate'];
			$question = 0;
			if($quizze_cate){
				foreach(json_decode($quizze_cate,true) as $item){
					$question += $item['question'];
				}
			}
			// Phần trăm điểm trắc nghiệm
			$rscore = round((round($quizze_score) / ($question * config_item('score') )) * config_item('percent'));
			# Kết quả lần 01: KQKD + KQTN
			if($items['status']=="active"){
				$KQKD = (($diemKD * 70) / 100);
				$KQTN = (($rscore * 30) / 100);
				$firstScore = round($KQTN+$KQKD);
			}
			else {
				$firstScore = $diemKD;
			}
			//echo ((78*70)/100) + ((90*30)/100);
			# Kết quả đánh giá thái độ.
			$attitude_results = $this->attitude_results_m->get_viewid("uid = ".$items['user_id']." AND eval_id = ".$evaluations['eid'], 1);
			$attitude_score = count($attitude_results)?$attitude_results[0]['score']:0;
			# Kết quả cuối cùng
			$KQCV = (($firstScore*70) / 100);
			$KQTD = (($attitude_score/360)*30);
			$lastScore = round($KQCV+$KQTD);
			// =====================================
			
			# Tính điểm đánh giá.
			if($attitude_score >= 160){
				$DanhGia = 'Luôn luôn';
			}elseif($attitude_score >= 80 AND $attitude_score < 160){
				$DanhGia = 'Thỉnh thoảng';
			}elseif($attitude_score < 80){
				$DanhGia = 'Không bao giờ';
			}
			# Tính kết quả lần 01
			if($firstScore >= 110){
				$LanMot = 'Game Changer';
			}elseif($firstScore >= 100 AND $firstScore < 110){
				$LanMot = 'Differentiated Impact';
			}elseif($firstScore >= 95 AND $firstScore < 100){
				$LanMot = 'Strong Contribution';
			}elseif($firstScore >= 85 AND $firstScore < 95){
				$LanMot = 'Progressing';
			}elseif($firstScore < 85){
				$LanMot = 'Need Improvement';
			}
			# Tính kết quả cuối cùng
			if($lastScore >= 110){
				$CuoiCung = 'Game Changer';
			}elseif($lastScore >= 100 AND $lastScore < 110){
				$CuoiCung = 'Differentiated Impact';
			}elseif($lastScore >= 95 AND $lastScore < 100){
				$CuoiCung = 'Strong Contribution';
			}elseif($lastScore >= 85 AND $lastScore < 95){
				$CuoiCung = 'Progressing';
			}elseif($lastScore < 85){
				$CuoiCung = 'Need Improvement';
			}
			// if($firstScore < 50){
			// 	$CuoiCung = 'Need Improvement';
			// }elseif($firstScore >= 50 AND $firstScore < 80 AND $attitude_score < 120){
			// 	$CuoiCung = 'Need Improvement';
			// }elseif($firstScore >= 50 AND $firstScore < 80 AND $attitude_score >= 120){
			// 	$CuoiCung = 'Becoming Effective';
			// }elseif($firstScore >= 80 AND $firstScore < 110 AND $attitude_score < 120){
			// 	$CuoiCung = 'Becoming Effective';
			// }elseif($firstScore >= 80 AND $firstScore < 110 AND $attitude_score >= 120 AND $attitude_score < 280){
			// 	$CuoiCung = 'Effective';
			// }elseif($firstScore >= 80 AND $firstScore < 110 AND $attitude_score >= 280){
			// 	$CuoiCung = 'Differentiated Impact';
			// }elseif($firstScore >= 110 AND $firstScore < 125 AND $attitude_score < 120){
			// 	$CuoiCung = 'Becoming Effective';
			// }elseif($firstScore >= 110 AND $firstScore < 125 AND $attitude_score >= 120 AND $attitude_score < 180){
			// 	$CuoiCung = 'Effective';
			// }elseif($firstScore >= 110 AND $firstScore < 125 AND $attitude_score >= 180 AND $attitude_score < 280){
			// 	$CuoiCung = 'Differentiated Impact';
			// }elseif($firstScore >= 110 AND $firstScore < 125 AND $attitude_score >= 280){
			// 	$CuoiCung = 'Exceptional';
			// }elseif($firstScore >= 125 AND $attitude_score < 120){
			// 	$CuoiCung = 'Becoming Effective';
			// }elseif($firstScore >= 125 AND $attitude_score < 180){
			// 	$CuoiCung = 'Differentiated Impact';
			// }else{
			// 	$CuoiCung = 'Exceptional';
			// }
			
			
			$baocao += array( $key => array(
							'user_id' => $items['user_id'],
							'ucode' => $items['code'],
							'name' => $items['name'],
							'title' => $items['title'],
							'status' => $items['status'],
							'ascore' => $attitude_score,
							'rscore' => $rscore,
							'pscore' => $diemKD,
							'performances' => $performances,
							'firstScore' => $LanMot,
							'result' => $CuoiCung
						));
		}
		
		$this->data['report'] = $baocao;
		
		//( obtained score /(number of question * correct score) )*100
        //$percentage = ($score / (count(explode(",", $qr['qids'])) * $correct_score )) * 120;
		
		// Get điểm bài test
		//var_dump($this->data['attitude'][0]['score']);
		// Get điểm KD
		// Get % test [20%]
		// Get % KD [80%]
		
		/*
		
		$percentage = (43 / (50 * 1 )) * 120;
		
		$firstScore = $percentage * config_item('knowledge_testing') / 100 + 110 * config_item('sales_target') / 100; 
		
		//var_dump($this->data['attitude']);

		*/
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
    	$this->data['main'] = 'admin/report/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	function view($id){
		
		$userdata = $this->session->userdata();
		// // SET View
		// if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC'){
			// $where_set = "";
		// }else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'KAM'){
			// $where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%' ";
		// }else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS'){
			// $where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%' ";
		// }
		
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'ADM'){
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
		
		//get User
		$this->data['att_user'] = $this->user_m->get_by("id = ".$id, 1);
		$this->data['user'] = $this->data['att_user'][0];
		
		//get Leader
		$this->data['leader'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_team_leader'])."%'", 1);
		$this->data['leader'] = $this->data['leader'][0]['name'];
		
		//get Supervisor
		$this->data['supervisor'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_sales_sup'])."%'", 1);
		$this->data['supervisor'] = $this->data['supervisor'][0]['name'];
		
		//get manager
		$this->data['manager'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_rsm'])."%'", 1);
		$this->data['manager'] = $this->data['manager'][0]['name'];
		
		// Get điểm user 
		$this->data['quizzes_result'] = $this->quizzes_result_m->get_by("uid = ".$id." AND eid = ".$evaluations['eid'], 1);
		$this->data['quizzes_result'] = @$this->data['quizzes_result'][0];
		
		// Get số câu hỏi
		$quizzes_result = $this->quizzes_exam_m->get_by("gid = ".$this->data['user']['gid']." AND eid = ".$evaluations['eid'], 1);
		$quizze_cate = $quizzes_result[0]['quizze_cate'];
		
		// Get điêm KD
		$this->data['performances'] = $this->sale_performances_m->get_by("code like '%".trim($this->data['user']['code'])."%'", 1);
		$this->data['performances'] = @$this->data['performances'][0]['score'];
		
		$question = 0;
		foreach(json_decode($quizze_cate,true) as $items){
			$question += $items['question'];
		}
		
		$percentage = ($this->data['quizzes_result']['score'] / ($question * config_item('score') )) * config_item('percent');
		$this->data['percentage'] = number_format($percentage,2);
		
		// Get đánh giá
		$attitude = $this->attitude_results_m->get_viewid("uid = ".$id." AND eval_id = ".$evaluations['eid'],1);
		$this->data['score_att'] = @$attitude[0]['score'];
		// Kết quả cuối cùng
		if(trim($this->data['user']['status'])=='maternity'){
			$this->data['firstScore'] = $this->data['performances'];
		}
		else{
			$this->data['firstScore'] = number_format($percentage,2) * config_item('knowledge_testing') / 100 + $this->data['performances'] * config_item('sales_target') / 100; 
		}
		$firstScore = $this->data['firstScore'];
		$attitude_score = $this->data['score_att'];
		if($firstScore > 125){
			if($attitude_score < 120){
				$result = 'Differentiated Impact';
			}
			else{
				$result = 'Exceptional';
			}
			$this->data['firstScore'] = 'Exceptional';
		}elseif($firstScore > 110 AND $firstScore <= 125){
			if($attitude_score < 120){
				$result = 'Becoming Effective';
			}
			elseif($attitude_score >= 280){
				$result = 'Exceptional';
			}
			else{
				$result = 'Differentiated Impact';
			}
			$this->data['firstScore'] = 'Differentiated Impact';
		}elseif($firstScore > 85 AND $firstScore <= 110){
			if($attitude_score < 120){
				$result = 'Becoming Effective';
			}
			elseif($attitude_score >= 280){
				$result = 'Differentiated Impact';
			}
			else{
				$result = 'Effective';
			}
			$this->data['firstScore'] = 'Effective';
		}elseif($firstScore > 50 AND $firstScore <= 85){
			if($attitude_score < 120){
				$result = 'Need Improvement';
			}
			else{
				$result = 'Becoming Effective';
			}
			$this->data['firstScore'] = 'Becoming Effective';
		}else{
			$result = 'Need Improvement';
			$this->data['firstScore'] = 'Need Improvement';
		}
		$this->data['result'] = $result;
		//var_dump($this->data['attitude']); exit();
		
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
    	$this->data['main'] = 'admin/report/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	function exportExcel($dot){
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
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL'){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%'";
		}
		$where_set .= ' AND `g`.`level` = 0 ';
		
		$this->data['submenu_active'] = 'export';
		
		# SET TIME
		date_default_timezone_set('Asia/Ho_Chi_Minh');
		if (PHP_SAPI == 'cli')
			die('This example should only be run from a Web Browser');
		
		/*$evaluations = $this->evaluations_m->get_by("status = 1", 1);
		$evaluations = $evaluations[0];*/
		
		$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
		$this->data['eval_now'] = $this->data['evaluations'][0];
		$evaluations = $this->data['evaluations'][0];
		
		//$report = $this->user_m->fetch_join_muti("users as u", "u.id AS user_id, u.location, u.gid, u.name, u.title, u.code as ucode, u.code_team_leader, u.code_sales_sup, u.code_rsm, u.starting_day, u.stopping_day, u.status, a.score as ascore, r.score as rscore, p.score as pscore", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` AND `ar`.`eval_id` = '.$evaluations['eid'].' ORDER BY `ar`.`id`  DESC LIMIT 1)', 'LEFT', 'quiz_result as r', '`r`.`uid` = `u`.`id` AND `r`.`eid` = '.$evaluations['eid'].' AND `r`.`id` = (SELECT `qr`.`id` FROM `eapp_quiz_result` as qr WHERE `qr`.`uid` = `u`.`id` AND `qr`.`eid` = '.$evaluations['eid'].' ORDER BY `qr`.`id` DESC LIMIT 1)' , 'LEFT', 'sale_performances as p', "`p`.`code` LIKE '%`u`.`code`%'", "`u`.`title` NOT IN ('HR','SC','RSM','KAM','MCM','SS','KAS')", "u.id", "ASC", 0, '');
		//$report = $this->user_m->fetch("*, id AS user_id", "(gid < 8 OR gid = 11)", $order = "id", $by = "ASC", 0, '');
		$report = $this->user_m->fetch_join_muti("eapp_users as u", "u.*, u.id as user_id", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`','LEFT','eapp_quiz_result as q','`q`.`uid` = `u`.`id` AND q.id = (SELECT qr.id FROM eapp_quiz_result as qr WHERE qr.uid = `u`.`id` ORDER BY id DESC LIMIT 1)','','','',$where_set, "u.id", "ASC", $config['cur_page'], $config['per_page']);
		
		#======= Tính điểm ============#
		
		$baocao = array(); 
		foreach($report as $key => $items){
			// Get người quản lý
			$name_team_leader = $this->user_m->get_by("code LIKE '%".trim($items['code_team_leader'])."%'", 1);
			($name_team_leader AND trim($items['code_team_leader']) != '')?$name_team_leader = $name_team_leader[0]:$name_team_leader = array( 'name' => '' );
			
			$name_sales_sup = $this->user_m->get_by("code LIKE '%".trim($items['code_sales_sup'])."%'", 1);
			($name_sales_sup AND trim($items['code_sales_sup']) != '')?$name_sales_sup = $name_sales_sup[0]:$name_sales_sup = array( 'name' => '' );
			
			$name_rsm = $this->user_m->get_by("code LIKE '%".trim($items['code_rsm'])."%'", 1);
			($name_rsm AND trim($items['code_rsm']) != '')?$name_rsm = $name_rsm[0]:$name_rsm = array( 'name' => '' );
			
			# Kết quả kinh doanh 
			$diemKD =0;
			$performances = $this->sale_performances_m->get_by("code = '".trim($items['code'])."' AND eid = ".$evaluations['eid'], 1);
			if($performances){
				$diemKD = $performances[0]['score'];
			}
			# Kết quả trắc nghiệm 
			$quizzes_result = $this->quizzes_result_m->get_by("uid = ".$items['user_id']." AND eid = ".$evaluations['eid'], 1);
			$quizze_score = $quizzes_result[0]['score'];
			$quizze_answers = $quizzes_result[0]["answers"];
			$quizze_question = $quizzes_result[0]["question"];
			$right_answer = $quizzes_result[0]["right_answer"];
			#Tổng số câu trắc nghiệm
			$quizzes_exam = $this->quizzes_exam_m->get_by("gid = ".$items['gid']." AND eid = ".$evaluations['eid'], 1);
			$quizze_cate = @$quizzes_exam[0]['quizze_cate'];
			$question = 0;
			if($quizze_cate){
				foreach(json_decode($quizze_cate,true) as $item){
					$question += $item['question'];
				}
			}
			// Phần trăm điểm trắc nghiệm
			$rscore = round((round($quizze_score) / ($question * config_item('score') )) * config_item('percent'));
			# Kết quả lần 01: 70% KQKD + 30 % KQTN
			if($items['status']=="active"){
				$KQKD = (($diemKD * 70) / 100);
				$KQTN = (($rscore * 30) / 100);
				$firstScore = round($KQTN+$KQKD);
			}
			else {
				$firstScore = $diemKD;
			}
			//echo ((78*70)/100) + ((90*30)/100);
			# Kết quả đánh giá thái độ.
			$attitude_results = $this->attitude_results_m->get_viewid("uid = ".$items['user_id']." AND eval_id = ".$evaluations['eid'], 1);
			
			$attitude_score = $attitude_results[0]['score'];
			$attitude_status = $attitude_results[0]['status'];

			
			
			# Kết quả cuối cùng
			$KQCV = (($firstScore*70) / 100);
			$KQTD = (($attitude_score/360)*30);
			$lastScore = round($KQCV+$KQTD);
			// =====================================
			
			# Tính điểm đánh giá.
			if($attitude_score >= 161){
				$DanhGia = 'Luôn luôn';
			}elseif($attitude_score >= 80 AND $attitude_score < 160){
				$DanhGia = 'Thỉnh thoảng';
			
			}elseif($attitude_score < 80){
				$DanhGia = 'Không bao giờ';
			}
			# Tính kết quả lần 01
			if($firstScore >= 110){
				$LanMot = 'Game Changer';
			}elseif($firstScore >= 100 AND $firstScore < 110){
				$LanMot = 'Differentiated Impact';
			}elseif($firstScore >= 95 AND $firstScore < 100){
				$LanMot = 'Strong Contribution';
			}elseif($firstScore >= 85 AND $firstScore < 95){
				$LanMot = 'Progressing';
			}elseif($firstScore < 85){
				$LanMot = 'Need Improvement';
			}
			# Tính kết quả cuối cùng
			if($lastScore >= 110){
				$CuoiCung = 'Game Changer';
			}elseif($lastScore >= 100 AND $lastScore < 110){
				$CuoiCung = 'Differentiated Impact';
			}elseif($lastScore >= 95 AND $lastScore < 100){
				$CuoiCung = 'Strong Contribution';
			}elseif($lastScore >= 85 AND $lastScore < 95){
				$CuoiCung = 'Progressing';
			}elseif($lastScore < 85){
				$CuoiCung = 'Need Improvement';
			}
			// if($firstScore < 50){
			// 	$CuoiCung = 'Need Improvement';
			// }elseif($firstScore >= 50 AND $firstScore < 80 AND $attitude_score < 120){
			// 	$CuoiCung = 'Need Improvement';
			// }elseif($firstScore >= 50 AND $firstScore < 80 AND $attitude_score >= 120){
			// 	$CuoiCung = 'Becoming Effective';
			// }elseif($firstScore >= 80 AND $firstScore < 110 AND $attitude_score < 120){
			// 	$CuoiCung = 'Becoming Effective';
			// }elseif($firstScore >= 80 AND $firstScore < 110 AND $attitude_score >= 120 AND $attitude_score < 280){
			// 	$CuoiCung = 'Effective';
			// }elseif($firstScore >= 80 AND $firstScore < 110 AND $attitude_score >= 280){
			// 	$CuoiCung = 'Differentiated Impact';
			// }elseif($firstScore >= 110 AND $firstScore < 125 AND $attitude_score < 120){
			// 	$CuoiCung = 'Becoming Effective';
			// }elseif($firstScore >= 110 AND $firstScore < 125 AND $attitude_score >= 120 AND $attitude_score < 180){
			// 	$CuoiCung = 'Effective';
			// }elseif($firstScore >= 110 AND $firstScore < 125 AND $attitude_score >= 180 AND $attitude_score < 280){
			// 	$CuoiCung = 'Differentiated Impact';
			// }elseif($firstScore >= 110 AND $firstScore < 125 AND $attitude_score >= 280){
			// 	$CuoiCung = 'Exceptional';
			// }elseif($firstScore >= 125 AND $attitude_score < 120){
			// 	$CuoiCung = 'Becoming Effective';
			// }elseif($firstScore >= 125 AND $attitude_score < 180){
			// 	$CuoiCung = 'Differentiated Impact';
			// }else{
			// 	$CuoiCung = 'Exceptional';
			// }
			
			
			$baocao += array( $key => array(
							'user_id' => $items['user_id'],
							'location' => $items['location'],
							'ucode' => $items['code'],
							'name' => $items['name'],
							'title' => $items['title'],
							'code_team_leader' => $items['code_team_leader'],
							'name_team_leader' => $name_team_leader['name'],
							'code_sales_sup' => $items['code_sales_sup'],
							'name_sales_sup' => $name_sales_sup['name'],
							'code_rsm' => $items['code_rsm'],
							'name_rsm' => $name_rsm['name'],
							'starting_day' => $items['starting_day'],
							'stopping_day' => ($items['stopping_day'] != '0000-00-00 00:00:00')?$items['stopping_day']:'',
							'status' => $items['status'],
							'ascore' => $DanhGia,
							'rscore' => $rscore,
							'pscore' => $diemKD,
							'performances' => $performances,
							'firstScore' => $LanMot,
							'result' => $CuoiCung,
							'ascore1'=> $attitude_score,
							'firstScore1' => $firstScore,
							'result1' => $lastScore,
				'attitude_status' => $attitude_status,
				'question' => $question,
				'quizze_score' => $quizze_score,
				'answers' => $quizze_answers,
				'quizze_question' => $quizze_question,
				'right_answer' => $right_answer,
				
						));


		}

		//load our new PHPExcel library
		$this->load->library('excel');
		
		//activate worksheet number 1
		$this->excel->setActiveSheetIndex(0);
		//name the worksheet
		$this->excel->getActiveSheet()->setTitle('Bảng kê');
		//===== HEADER =====
		$day = date('d');
		$month = date('m');
		$year = date('Y');
		$this->excel->getActiveSheet()->setCellValue('A1', 'BÁO CÁO ĐÁNH GIÁ (Tháng '.$month.'/'.$year.')');
		$this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->mergeCells('A1:H1');
		$this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		//===== BODY ===== 
		$this->excel->getActiveSheet()->setCellValue('A3', 'Location');
		$this->excel->getActiveSheet()->setCellValue('B3', 'Code');
		$this->excel->getActiveSheet()->setCellValue('C3', 'Title');
		$this->excel->getActiveSheet()->setCellValue('D3', 'Full name');
		$this->excel->getActiveSheet()->setCellValue('E3', 'Team leader code');
		$this->excel->getActiveSheet()->setCellValue('F3', 'Team leader name');
		$this->excel->getActiveSheet()->setCellValue('G3', 'SS code');
		$this->excel->getActiveSheet()->setCellValue('H3', 'SS name');
		$this->excel->getActiveSheet()->setCellValue('I3', 'RSM code');
		$this->excel->getActiveSheet()->setCellValue('J3', 'RSM name');
		$this->excel->getActiveSheet()->setCellValue('K3', 'Date started');
		$this->excel->getActiveSheet()->setCellValue('L3', 'Date ended');
		$this->excel->getActiveSheet()->setCellValue('M3', 'Status');
		$this->excel->getActiveSheet()->setCellValue('N3', 'Sale performance');
		$this->excel->getActiveSheet()->setCellValue('O3', 'Kết quả trắc nghiệm');
		$this->excel->getActiveSheet()->setCellValue('P3', 'Kết quả thái độ');
		$this->excel->getActiveSheet()->setCellValue('Q3', 'First rating');
		$this->excel->getActiveSheet()->setCellValue('R3', 'Final rating');
		$this->excel->getActiveSheet()->setCellValue('S3', 'Điểm ĐG Thái độ');
		$this->excel->getActiveSheet()->setCellValue('T3', 'KQĐG công việc');
		$this->excel->getActiveSheet()->setCellValue('U3', 'KQĐG cuối cùng');
		$this->excel->getActiveSheet()->setCellValue('V3', 'Trạng thái duyệt');
		$this->excel->getActiveSheet()->setCellValue('W3', 'Câu hỏi');
		$this->excel->getActiveSheet()->setCellValue('X3', 'Nhân viên trả lời');
		$this->excel->getActiveSheet()->setCellValue('Y3', 'Đáp án đúng');

		
		$i = 4;
		foreach($baocao as $items){
			$starting_day = date('d/m/Y',strtotime($items['starting_day']));
			if($items['stopping_day'] != "0000-00-00 00:00:00" && $items['stopping_day'] != ""){
				$stopping_day = date('d/m/Y',strtotime($items['stopping_day']));
			}
			else{
				$stopping_day ="";
			}
			$this->excel->getActiveSheet()->setCellValue('A'.$i, $items['location']);
			$this->excel->getActiveSheet()->setCellValue('B'.$i, $items['ucode']);
			$this->excel->getActiveSheet()->setCellValue('C'.$i, $items['title']);
			$this->excel->getActiveSheet()->setCellValue('D'.$i, $items['name']);
			$this->excel->getActiveSheet()->setCellValue('E'.$i, $items['code_team_leader']);
			$this->excel->getActiveSheet()->setCellValue('F'.$i, $items['name_team_leader']);
			$this->excel->getActiveSheet()->setCellValue('G'.$i, $items['code_sales_sup']);
			$this->excel->getActiveSheet()->setCellValue('H'.$i, $items['name_sales_sup']);
			$this->excel->getActiveSheet()->setCellValue('I'.$i, $items['code_rsm']);
			$this->excel->getActiveSheet()->setCellValue('J'.$i, $items['name_rsm']);
			$this->excel->getActiveSheet()->setCellValue('K'.$i, $starting_day);
			$this->excel->getActiveSheet()->setCellValue('L'.$i, $stopping_day);
			$this->excel->getActiveSheet()->setCellValue('M'.$i, $items['status']);
			$this->excel->getActiveSheet()->setCellValue('N'.$i, $items['pscore']);
			$this->excel->getActiveSheet()->setCellValue('O'.$i, $items['rscore']);
			$this->excel->getActiveSheet()->setCellValue('P'.$i, $items['ascore']);
			$this->excel->getActiveSheet()->setCellValue('Q'.$i, $items['firstScore']);
			$this->excel->getActiveSheet()->setCellValue('R'.$i, $items['result']);
			$this->excel->getActiveSheet()->setCellValue('S'.$i, $items['ascore1']);
			$this->excel->getActiveSheet()->setCellValue('T'.$i, $items['firstScore1']);
			$this->excel->getActiveSheet()->setCellValue('U'.$i, $items['result1']);
			$this->excel->getActiveSheet()->setCellValue('V'.$i, $items['attitude_status']);
			$this->excel->getActiveSheet()->setCellValue('W'.$i, $items['quizze_question']);
			$this->excel->getActiveSheet()->setCellValue('X'.$i, $items['answers']);
			$this->excel->getActiveSheet()->setCellValue('Y'.$i, $items['right_answer']);

			
			
			$i++;
		}
		
		//===== END =====
		$filename='Bao_cao_danh_gia_'.$month.'_'.$year.'.xls'; //save our workbook as this file name
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
					
		//save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
		//if you want to save it as .XLSX Excel 2007 format
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');  
		//force user to download the Excel file without writing it to server's HD
		$objWriter->save('php://output');
		redirect(base_url().'admin/report');
	}
	
}