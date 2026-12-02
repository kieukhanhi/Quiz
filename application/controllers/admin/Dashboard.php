<?php


defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		$this->data['menu_active']="dashboard";
		
		$this->load->model('attitude_m');
		$this->load->model('attitude_criterias_m');
		$this->load->model('attitude_results_m');
		$this->load->model('evaluations_m');
		$this->load->model('user_m');
		$this->load->model('user_view_m');
		$this->load->model('feedback_m');
    }

    public function index() {
    	// 
		//var_dump($this->session->userdata());
		//get employer
		$title = trim($this->session->userdata('title'));
		$code = trim($this->session->userdata('code'));		
		if($title == 'KAM' || $title == 'MSM' || $title == 'RSM' || $title == 'MCM' || $title == 'ADM'){
			if($title == 'ADM'){
				$code = $this->user_m->get_by('code like \'%'.$code.'%\'',1);
				$code = $code[0]['code_rsm'];
			}
			$employers = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', "`g`.`level` = 0 AND `u`.`code_rsm` like '%".$code."%'", "u.id", "ASC", '', '');
			$this->data['employers'] = count($employers);
			
			$managers = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', "`g`.`level` = 1 AND `u`.`code_rsm` like '%".$code."%'", "u.id", "ASC", '', '');
			$this->data['managers'] = count($managers);
			$this->data['data_supervior'] = $managers;
			foreach($managers as $key=>$manager){
				$quizzes = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '`g`.`level` = 0 AND `u`.`code_sales_sup` like \'%'.$manager['code'].'%\'', "u.title", "ASC", '', '');
				$this->data['data_supervior'][$key]['quizz_done'] = 0;
				$this->data['data_supervior'][$key]['quizz_not'] = 0;
				$this->data['data_supervior'][$key]['quizz_att'] = 0;
				$this->data['data_supervior'][$key]['quizz_notatt'] = 0;
				$this->data['data_supervior'][$key]['quizz_reatt'] = 0;
				foreach($quizzes as $quizz){
					if($quizz['done'] && $quizz['status']=='active'){
						$this->data['data_supervior'][$key]['quizz_done']++;
					}
					else{
						if( $quizz['status']=='active' )
						$this->data['data_supervior'][$key]['quizz_not']++;
					}
					if($quizz['attit'] == 1 || $quizz['attit'] == 2){
						$this->data['data_supervior'][$key]['quizz_att']++;
					}
					else {
						if($quizz['attit'] == 3){
							$this->data['data_supervior'][$key]['quizz_reatt']++;
						}
						else{
							$this->data['data_supervior'][$key]['quizz_notatt']++;
						}
					}
				}
			}
			
			$this->data['did'] = 0;
			$this->data['do_not'] = 0;
			$this->data['atti'] = 0;
			$this->data['yes_atti'] = 0;
			$this->data['not_atti'] = 0;
			$this->data['re_atti'] = 0;
			foreach($employers as $employer) {
				//count quizz
				if($employer['done'] && $employer['status']=='active'){
					$this->data['did']++;
				}
				else{
					if( $employer['status']=='active' )
						$this->data['do_not']++;
				}
				//count attitute
				if($employer['attit'] == 1){
					$this->data['atti']++;
				}
				else {
					if($employer['attit'] == 2){
						$this->data['yes_atti']++;
					}
					else {
						if($employer['attit'] == 3){
							$this->data['re_atti']++;
						}
						else{
							$this->data['not_atti']++;
						}
					}
				}
			}
			$this->data['feedback'] = count($this->feedback_m->fetch_join("eapp_users_feedback as fb", "fb.id as fbid,fb.note as fbnote,fb.add_date as fbdate,fb.status as fbstatus,u.*", 'INNER', 'users as u', '`u`.`code` = `fb`.`code` AND `u`.`name` = `fb`.`fullname`', "`u`.`code_rsm` like '%".$code."%'", "fb.fullname", "ASC", '', ''));
			//get rank attitude
			$atties = $this->user_m->fetch_join("users as u", "u.*,a.score as score", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` ORDER BY `ar`.`id`  DESC LIMIT 1)',"(`u`.`gid` < 8 OR `u`.`gid` = 11) AND (`u`.`attit` = 1 OR  `u`.`attit` = 2) AND `u`.`code_rsm` like '%".$code."%'", "u.name", "ASC", '', '');
			$this->data['exellent'] = 0;
			$this->data['great'] = 0;
			$this->data['good'] = 0;
			$this->data['bad'] = 0;
			$avg_score = 0;
			foreach($atties as $attit){
				$avg_score += $attit['score'];
				if($attit['score'] >= 315){
					$this->data['exellent']++;
				}
				elseif($attit['score'] >= 225){
					$this->data['great']++;
				}
				elseif($attit['score'] >= 135){
					$this->data['good']++;
				}
				else{
					$this->data['bad']++;
				}
			}
			//Xep loai trung binh
			if($atties){
				$avg_score = $avg_score/count($atties);
				if($avg_score >= 315){
					$this->data['avg_attit'] = "Differentiated Impact";
				}
				elseif($avg_score >= 225){
					$this->data['avg_attit'] = "Strong Contribution";
				}
				elseif($avg_score >= 135){
					$this->data['avg_attit'] = "Progressing";
				}
				else{
					$this->data['avg_attit'] = "Needs Improvement";
				}
			}
			else {
				$this->data['avg_attit'] = "Chưa có đánh giá";
			}

		
			$this->data['ptime1'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = '.date("Y").' and time = 1) > 3 AND `g`.`level` = 0 AND `g`.`status` = 1 AND `u`.`code_rsm` like \'%'.$code.'%\'', "u.id", "ASC", "", ""));

			$this->data['ptime2'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = '.date("Y").' and time = 2) > 3 AND `g`.`level` = 0 AND `g`.`status` = 1 AND `u`.`code_rsm` like \'%'.$code.'%\'', "u.id", "ASC", "", ""));

			$this->data['pfeedback'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT `f`.`admin_id` FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = \''.date("Y").'\' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 0 AND `g`.`level` = 0 AND `g`.`status` = 1 AND `u`.`code_rsm` like \'%'.$code.'%\'', "u.id", "ASC", "", ""));
			
			//Top 10 quizzes
			$this->data['top_quizzes'] = $this->user_m->fetch_join_multi_order("users as u", "u.*,q.percentage as percentage,q.score as score,(SELECT TIMEDIFF(`q`.`last_response_time`,`q`.`starting_time`)) as time_done", 'LEFT', 'eapp_quiz_result as q', '`q`.`uid` = `u`.`id` AND `q`.`id` = (SELECT `ar`.`id` FROM eapp_quiz_result AS `ar` WHERE `ar`.`uid` = `u`.`id` ORDER BY `ar`.`id`  DESC LIMIT 1)','(`u`.`gid` < 8 OR `u`.`gid` = 11) AND `u`.`done` = 1 ', "q.percentage DESC,time_done ASC", '0', '10');

		}
		elseif($title == 'SS' || $title == 'KAS' || $title == 'KATL' ){
			$employers = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', "`g`.`level` = 0 AND `u`.`code_sales_sup` like '%".$code."%'", "u.title", "ASC", '', '');
			$this->data['employers'] = count($employers);
			$this->data['managers'] = "";
			$this->data['data_supervior']="";
			
			$this->data['did'] = 0;
			$this->data['do_not'] = 0;
			$this->data['atti'] = 0;
			$this->data['yes_atti'] = 0;
			$this->data['not_atti'] = 0;
			$this->data['re_atti'] = 0;
			foreach($employers as $employer) {
				//count quizz
				if($employer['done'] && $employer['status']=='active'){
					$this->data['did']++;
				}
				else{
					if( $employer['status']=='active' )
						$this->data['do_not']++;
				}
				//count attitute
				if($employer['attit'] == 1){
					$this->data['atti']++;
				}
				else {
					if($employer['attit'] == 2){
						$this->data['yes_atti']++;
					}
					else {
						if($employer['attit'] == 3){
							$this->data['re_atti']++;
						}
						else{
							$this->data['not_atti']++;
						}
					}
				}
			}
			$this->data['feedback'] = count($this->feedback_m->fetch_join("eapp_users_feedback as fb", "fb.id as fbid,fb.note as fbnote,fb.add_date as fbdate,fb.status as fbstatus,u.*", 'INNER', 'users as u', '`u`.`code` = `fb`.`code` AND `u`.`name` = `fb`.`fullname`', "`u`.`code_rsm` like '%".$code."%'", "fb.fullname", "ASC", '', ''));
			//get rank attitude
			$atties = $this->user_m->fetch_join("users as u", "u.*,a.score as score", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` ORDER BY `ar`.`id`  DESC LIMIT 1)',"(`u`.`gid` < 8 OR `u`.`gid` = 11) AND (`u`.`attit` = 1 OR  `u`.`attit` = 2) AND `u`.`code_sales_sup` like '%".$code."%'", "u.name", "ASC", '', '');
			$this->data['exellent'] = 0;
			$this->data['great'] = 0;
			$this->data['good'] = 0;
			$this->data['bad'] = 0;
			$avg_score = 0;
			foreach($atties as $attit){
				$avg_score += $attit['score'];
				if($attit['score'] >= 315){
					$this->data['exellent']++;
				}
				elseif($attit['score'] >= 225){
					$this->data['great']++;
				}
				elseif($attit['score'] >= 135){
					$this->data['good']++;
				}
				else{
					$this->data['bad']++;
				}
			}
			//Xep loai trung binh
			if($atties){
				$avg_score = $avg_score/count($atties);
				if($avg_score >= 315){
					$this->data['avg_attit'] = "Differentiated Impact";
				}
				elseif($avg_score >= 225){
					$this->data['avg_attit'] = "Strong Contribution";
				}
				elseif($avg_score >= 135){
					$this->data['avg_attit'] = "Progressing";
				}
				else{
					$this->data['avg_attit'] = "Needs Improvement";
				}
			}
			else {
				$this->data['avg_attit'] = "Chưa có đánh giá";
			}
			$this->data['ptime1'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = '.date("Y").' and time = 1) > 3 AND `g`.`level` = 0 AND `g`.`status` = 1 AND `u`.`code_sales_sup` like \'%'.$code.'%\'', "u.id", "ASC", "", ""));

			$this->data['ptime2'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = '.date("Y").' and time = 2) > 3 AND `g`.`level` = 0 AND `g`.`status` = 1 AND `u`.`code_sales_sup` like \'%'.$code.'%\'', "u.id", "ASC", "", ""));

			$this->data['pfeedback'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT `f`.`admin_id` FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = \''.date("Y").'\' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 0 AND `g`.`level` = 0 AND `g`.`status` = 1 AND `u`.`code_sales_sup` like \'%'.$code.'%\'', "u.id", "ASC", "", ""));
		}
		else{
			$employers = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '`g`.`level` = 0', "u.id", "ASC", '', '');
			$this->data['employers'] = count($employers);
			//get manager
			$managers = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '`g`.`level` = 1', "u.id", "ASC", '', '');
			$this->data['managers'] = count($managers);
			
			$managers = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '`u`.`title` like \'%RSM%\' OR `u`.`title` like \'%KAM%\' OR `u`.`title` like \'%MCM%\'', "u.title", "ASC", '', '');
			$this->data['data_managers'] = $managers;
			foreach($managers as $key=>$manager){
				$quizzes = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '`g`.`level` = 0 AND `u`.`code_rsm` like \'%'.$manager['code'].'%\'', "u.id", "ASC", '', '');
				$this->data['data_managers'][$key]['quizz_done'] = 0;
				$this->data['data_managers'][$key]['quizz_not'] = 0;
				$this->data['data_managers'][$key]['quizz_att'] = 0;
				$this->data['data_managers'][$key]['quizz_notatt'] = 0;
				$this->data['data_managers'][$key]['quizz_reatt'] = 0;
				foreach($quizzes as $quizz){
					if($quizz['done']  && $quizz['status']=='active' ){
						$this->data['data_managers'][$key]['quizz_done']++;
					}
					else{
						if( $quizz['status']=='active' )
							$this->data['data_managers'][$key]['quizz_not']++;
					}
					if($quizz['attit'] == 1 || $quizz['attit'] == 2){
						$this->data['data_managers'][$key]['quizz_att']++;
					}
					else {
						if($quizz['attit'] == 3){
							$this->data['data_managers'][$key]['quizz_reatt']++;
						}
						else{
							$this->data['data_managers'][$key]['quizz_notatt']++;
						}
					}
				}
			}
			
			$managers = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '`u`.`title` like \'%SS%\' OR `u`.`title` like \'%KAS%\' OR `u`.`title` like \'%KATL%\'', "u.title", "ASC", '', '');
			$this->data['data_supervior'] = $managers;
			foreach($managers as $key=>$manager){
				$quizzes = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '`g`.`level` = 0 AND `u`.`code_sales_sup` like \'%'.$manager['code'].'%\'', "u.id", "ASC", '', '');
				$this->data['data_supervior'][$key]['quizz_done'] = 0;
				$this->data['data_supervior'][$key]['quizz_not'] = 0;
				$this->data['data_supervior'][$key]['quizz_att'] = 0;
				$this->data['data_supervior'][$key]['quizz_notatt'] = 0;
				$this->data['data_supervior'][$key]['quizz_reatt'] = 0;
				foreach($quizzes as $quizz){
					if($quizz['done']  && $quizz['status']=='active' ){
						$this->data['data_supervior'][$key]['quizz_done']++;
					}
					else{
						if( $quizz['status']=='active' )
							$this->data['data_supervior'][$key]['quizz_not']++;
					}
					if($quizz['attit'] == 1 || $quizz['attit'] == 2){
						$this->data['data_supervior'][$key]['quizz_att']++;
					}
					else {
						if($quizz['attit'] == 3){
							$this->data['data_supervior'][$key]['quizz_reatt']++;
						}
						else{
							$this->data['data_supervior'][$key]['quizz_notatt']++;
						}
					}
				}
			}
			
			//count quizz
			$this->data['did'] = 0;
			$this->data['do_not'] = 0;
			$this->data['atti'] = 0;
			$this->data['yes_atti'] = 0;
			$this->data['not_atti'] = 0;
			$this->data['re_atti'] = 0;
			foreach($employers as $employer) {
				//count quizz
				if($employer['done'] && $employer['status']=='active'){
					$this->data['did']++;
				}
				else{
					if( $employer['status']=='active' )
						$this->data['do_not']++;
				}
				//count attitute
				if($employer['attit'] == 1){
					$this->data['atti']++;
				}
				else {
					if($employer['attit'] == 2){
						$this->data['yes_atti']++;
					}
					else {
						if($employer['attit'] == 3){
							$this->data['re_atti']++;
						}
						else{
							$this->data['not_atti']++;
						}
					}
				}
			}
			//get feedback
			$this->data['feedback'] = count($this->feedback_m->fetch_join("eapp_users_feedback as fb", "fb.id as fbid,fb.note as fbnote,fb.add_date as fbdate,fb.status as fbstatus,u.*", 'INNER', 'users as u', '`u`.`code` = `fb`.`code` AND `u`.`name` = `fb`.`fullname`', '', "fb.fullname", "ASC", '', ''));
			//get rank attitude
			$atties = $this->user_m->fetch_join("users as u", "u.*,a.score as score", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` ORDER BY `ar`.`id`  DESC LIMIT 1)','(`u`.`gid` < 8 OR `u`.`gid` = 11) AND (`u`.`attit` = 1 OR  `u`.`attit` = 2)', "u.name", "ASC", '', '');
			$this->data['exellent'] = 0;
			$this->data['great'] = 0;
			$this->data['good'] = 0;
			$this->data['bad'] = 0;
			$avg_score = 0;
			foreach($atties as $attit){
				$avg_score += $attit['score'];
				if($attit['score'] >= 315){
					$this->data['exellent']++;
				}
				elseif($attit['score'] >= 225){
					$this->data['great']++;
				}
				elseif($attit['score'] >= 135){
					$this->data['good']++;
				}
				else{
					$this->data['bad']++;
				}
			}
			//Xep loai trung binh
			if($atties){
				$avg_score = $avg_score/count($atties);
				if($avg_score >= 315){
					$this->data['avg_attit'] = "Differentiated Impact";
				}
				elseif($avg_score >= 225){
					$this->data['avg_attit'] = "Strong Contribution";
				}
				elseif($avg_score >= 135){
					$this->data['avg_attit'] = "Progressing";
				}
				else{
					$this->data['avg_attit'] = "Needs Improvement";
				}
			}
			else {
				$this->data['avg_attit'] = "Chưa có đánh giá";
			}
		
			$this->data['ptime1'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = '.date("Y").' and time = 1) > 3 AND `g`.`level` = 0 AND `g`.`status` = 1', "u.id", "ASC", "", ""));

			$this->data['ptime2'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT count(*) FROM `eapp_passport_result` as `r` WHERE `r`.`uid` = `u`.`id` and status = 1 and year = '.date("Y").' and time = 2) > 3 AND `g`.`level` = 0 AND `g`.`status` = 1', "u.id", "ASC", "", ""));

			$this->data['pfeedback'] = count($this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`', '(SELECT `f`.`admin_id` FROM `eapp_passport_feedback` as `f` LEFT JOIN `eapp_passport_result` as `r` ON `f`.`rid` = `r`.`id` WHERE `f`.`uid` = `u`.`id` AND `r`.`year` = \''.date("Y").'\' ORDER BY `f`.`id` DESC  LIMIT 0,1) = 0 AND `g`.`level` = 0 AND `g`.`status` = 1', "u.id", "ASC", "", ""));
			
			//Top 10 quizzes
			$this->data['top_quizzes'] = $this->user_m->fetch_join_multi_order("users as u", "u.*,q.percentage as percentage,q.score as score,(SELECT TIMEDIFF(`q`.`last_response_time`,`q`.`starting_time`)) as time_done", 'LEFT', 'eapp_quiz_result as q', '`q`.`uid` = `u`.`id` AND `q`.`id` = (SELECT `ar`.`id` FROM eapp_quiz_result AS `ar` WHERE `ar`.`uid` = `u`.`id` ORDER BY `ar`.`id`  DESC LIMIT 1)','(`u`.`gid` < 8 OR `u`.`gid` = 11) AND `u`.`done` = 1 ', "q.percentage DESC,time_done ASC", '0', '10');
		}

    	$this->data['session'] = $this->session->userdata();
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";		
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
    	$this->data['main'] = 'admin/dashboard/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
}
