<?php


defined('BASEPATH') OR exit('No direct script access allowed');

class Quizzes extends Frontend_Controller {

	function __construct ()
	{
		parent::__construct();
	}
	
	public function index()
    {
		$userdata = $this->session->userdata();

        $isManager = false;
        if ($userdata['title'] == 'HR' || $userdata['title'] == 'SD') {
            $isManager = true;
        }
		# Kiểm tra trạng thái
		switch($userdata['status']){
			case 'maternity':{
				// Nghỉ thai sản
				$this->session->set_userdata('alert', 'Bạn đang nghỉ thai sản! không cần phải làm bài trắc nghiệm nữa.');
				$this->session->set_userdata('alert_type', 'warning');
				redirect('member');
				break;
			}
			case 'active':{
				// Đang hoạt động
				if($userdata['done'] != 0){
					$this->session->set_userdata('alert', 'Bạn đã thực hiện bài kiểm tra rồi!');
					$this->session->set_userdata('alert_type', 'warning');
					redirect('member');
				}else{
					$data['error'] = 'Có thể bắt đầu làm bài kiểm tra.';
					// Get danh sách câu hỏi
					$this->load->model('quizzes_exam_m');
					$this->load->model('quizzes_bank_m');
					$this->load->model('evaluations_m');
					$this->load->model('usergroup_m');
					
					$evaluations = $this->evaluations_m->get_by("status = 1", 1);
					$code = $this->usergroup_m->get_in("code = '".$userdata['title']."'");
				//	var_dump($code[0]['gid']); exit();
					$quizzes_exam = $this->quizzes_exam_m->get_by('gid IN ('.$code->gid.') and status = 1');
					# Kiểm tra có bộ đề hay chưa
					if(!$quizzes_exam){
						$this->session->set_userdata('alert', 'Xin lỗi! Chưa có bộ đề trắc nghiệm. Vui lòng liên hệ người quản lý.');
						$this->session->set_userdata('alert_type', 'danger');
						redirect('member');
					}
					# Kiểm tra ngày giờ làm bài
					if(strtotime(date("Y-m-d H:i:s")) < strtotime($quizzes_exam[0]['start_day']) OR strtotime(date("Y-m-d H:i:s")) > strtotime($quizzes_exam[0]['end_day'])){
						$this->session->set_userdata('alert', 'Xin lỗi! Vui lòng liên hệ người quản lý.</br>Để biết về thời gian làm bài.');
						$this->session->set_userdata('alert_type', 'warning');
						redirect('member');
					}
					// List Chủ đề
					$json_quiz = json_decode($quizzes_exam[0]['quizze_cate'], TRUE);
					// Thời gian làm bài
					$quizze_time = $quizzes_exam[0]['quizze_time'];
					
					$chude = '';
					$level = '';
					//$question_num = 0;
					$merge_quizzes = [];
					$i = 1;
					// Lấy danh sách câu hỏi
					foreach($json_quiz as $items){
						if($i < COUNT($json_quiz)){
							$chude .= $items['chude'].',';
							$level .= $items['level'].',';
							// Lọc theo chủ đề và Level
							$merge_quizzes[$i] = $this->quizzes_bank_m->quiz_query('`level` = '.$items['level'].' AND `quiz_cid` = '.$items['chude'].' AND `status` = 1',$items['question']);
						}elseif($i == COUNT($json_quiz)){
							$chude .= $items['chude'];
							$level .= $items['level'];
							// Lọc theo chủ đề và Level
							$merge_quizzes[$i] = $this->quizzes_bank_m->quiz_query('`level` = '.$items['level'].' AND `quiz_cid` = '.$items['chude'].' AND `status` = 1',$items['question']);
						}
						//$question_num += $items['question'];
						$i++;
					}
					$merged = [];
					foreach($merge_quizzes as $list){
						$merged = array_merge($merged, $list);
					}
					//$get = $this->quizzes_bank_m->quiz_list('`level` IN('.$level.') AND `quiz_cid` IN ('.$chude.') AND `id` = (SELECT) AND `status` = 1', $question_num);
					//var_export($merged);
					$question = array();
					$question2 = array();
					$q_value2 = array();
					$answers2 = array();
					$right_answer = array();
					$json_value = '';
					foreach($merged as $key => $value){
						$question += array( $key => array(
							'question' => $value['question'],
							'value' => json_decode($value['q_value']),
							'question_images' => $value['question_images'],
							'qvalue_1' => $value['qvalue_1'],
							'qvalue_2' => $value['qvalue_2'],
							'qvalue_3' => $value['qvalue_3'],
							'qvalue_4' => $value['qvalue_4']
						));
						
						$question2 += array($key+1 => $value['question']);
						$json_value = json_decode($value['q_value']);
						$q_value2 += array($key+1 => $json_value);
						$answers2 += array($key+1 => '');
						$right_answer += array($key+1 => $value['answers']);
					}
					
					// Build câu hỏi cho nhân viên.
					#`question`, `q_value`, `answers`, `right_answer`, `description`, `level`, `quiz_cid`, `uid`, `images`, `starting_time`, `ending_time`, `last_response_time`, `score`, `percentage`, `browser`, `ip_address`, `error`, `error_note`, `status`
					if ($this->agent->is_browser())
					{
						$agent = $this->agent->browser().' '.$this->agent->version();
					}
					elseif ($this->agent->is_robot())
					{
						$agent = $this->agent->robot();
					}
					elseif ($this->agent->is_mobile())
					{
						$agent = $this->agent->mobile();
					}
					else
					{
						$agent = 'Unidentified User Agent';
					}
					
					$data = array(
						'question' => json_encode($question2,JSON_UNESCAPED_UNICODE), 
						'q_value' => json_encode($q_value2,JSON_UNESCAPED_UNICODE), 
						'answers' => json_encode($answers2,JSON_UNESCAPED_UNICODE), 
						'right_answer' => json_encode($right_answer,JSON_UNESCAPED_UNICODE), 
						'description' => '', 
						'level' => $level, 
						'quiz_cid' => $chude, 
						'gid' => $userdata['group'], 
						'uid' => $userdata['id'], 
						'eid' => $evaluations[0]['eid'], 
						'images' => '',
						'starting_time' => date('Y-m-d H:i:s'),
						'ending_time' => date('Y-m-d H:i:s', mktime(date('H'), date('i')+$quizze_time, date('s'), date('m'), date('d'), date('Y'))), 
						'last_response_time' => date('Y-m-d H:i:s'),
						'score' => 0,
						'percentage' => 0,
						'browser' => $agent.' | '.$this->agent->platform(),
						'ip_address' => $this->input->ip_address(),
						'error' => '',
						'error_note' => 0,
						'status' => 1
					);
					// Add vào dữ liệu
					if($id_qui_res = $this->quizzes_result_m->save($data, NULL)){
						$this->session->set_userdata('done', 1);
						$this->session->set_userdata('caching', $id_qui_res);
						$this->user_m->save(array('done' => 1), $userdata['id']);
						$this->session->set_userdata('alert', 'Hoàn thành!');
						$this->session->set_userdata('alert_type', 'success');
					}else{
						$this->session->set_userdata('alert', 'Xin lỗi! lỗi không thể nhập liệu.');
						$this->session->set_userdata('alert_type', 'danger');
						redirect('member');
					}
				}
				
				break;
			}
			case 'unactive':
			case 'Resigned':
			case 'resigned':{
				// Từ bỏ
				$this->session->set_userdata('alert', 'Bạn không thể làm bài trắc nghiệm.');
				$this->session->set_userdata('alert_type', 'warning');
				redirect('member');
				break;
			}
			default:{
				// Từ bỏ
				$this->session->set_userdata('alert', 'Bạn không thể làm bài trắc nghiệm.');
				$this->session->set_userdata('alert_type', 'warning');
				redirect('member');
				break;
			}
		}
        $data['get'] = $question;
        $data['caching'] = $id_qui_res;
        $data['total'] = $quizze_time;
        $data['non_quizz'] = false;
		$data['title'] = '.:: Đánh giá năng lực ::.';
        $data['main'] = 'quizzes';
        $this->smarty->view('layout_main.tpl',$data);
    }
	
	function settime($id, $cauhoi, $cautraloi)
	{
		if(isset($id) AND $id > 0)
		{
			$userdata = $this->session->userdata();
			$List = $this->quizzes_result_m->quiz_list('id = '.$id.' AND `status` = 1', 1);
			$answers = array();
			
			foreach($List as $value){
				$answers = json_decode($value['answers']);
				$right_answer = json_decode($value['right_answer'], TRUE);
			}
			$score = 0;
			$answers_rs = array();
			foreach($answers as $key => $value_asw){
				if($key == $cauhoi){ 
					$value_asw = $cautraloi;
				}
				$answers_rs[$key] = $value_asw;
				
			}
			foreach( $answers_rs AS $cau => $items){
				if($right_answer[$cau] == $answers_rs[$cau]){
					$score++;
				}
			}
			if ($this->agent->is_browser())
			{
				$agent = $this->agent->browser().' '.$this->agent->version();
			}
			elseif ($this->agent->is_robot())
			{
				$agent = $this->agent->robot();
			}
			elseif ($this->agent->is_mobile())
			{
				$agent = $this->agent->mobile();
			}
			else
			{
				$agent = 'Unidentified User Agent';
			}
			// Tính % điểm ((số câu đúng / (Tổng câu hỏi * điểm đúng)) * 120% kinh doanh)
			$percentage = ($score / (COUNT($right_answer) * config_item('score') )) * config_item('percent');
			$percentage = number_format($percentage,2);
			$data = array(
				
				'answers' => json_encode($answers_rs,JSON_UNESCAPED_UNICODE),
				'last_response_time' => date('Y-m-d H:i:s'),
				'score' => $score,
				'percentage' => $percentage,
				'browser' => $agent.' | '.$this->agent->platform(),
				'ip_address' => $this->input->ip_address(),
				'error' => '',
				'error_note' => 0,
				'status' => 1
			);
			// Add vào dữ liệu
			if($this->quizzes_result_m->save($data, $id)){}
		}
	}
	
	function settime_test($id = 91, $cauhoi = 50, $cautraloi = 4)
	{
		
		if(isset($id) AND $id > 0)
		{
			$userdata = $this->session->userdata();
			$List = $this->quizzes_result_m->quiz_list('id = '.$id.' AND `status` = 1', 1);
			$answers = array();
			var_dump($List);
			foreach($List as $value){
				$answers = json_decode($value['answers']);
				$right_answer = json_decode($value['right_answer'], TRUE);
			}
			$score = 0;
			$answers_rs = array();
			foreach($answers as $key => $value_asw){
				if($key == $cauhoi){ 
					$value_asw = $cautraloi;
				}
				$answers_rs[$key] = $value_asw;
				
			}
			foreach( $answers_rs AS $cau => $items){
				if($right_answer[$cau] == $answers_rs[$cau]){
					$score++;
				}
			}
			if ($this->agent->is_browser())
			{
				$agent = $this->agent->browser().' '.$this->agent->version();
			}
			elseif ($this->agent->is_robot())
			{
				$agent = $this->agent->robot();
			}
			elseif ($this->agent->is_mobile())
			{
				$agent = $this->agent->mobile();
			}
			else
			{
				$agent = 'Unidentified User Agent';
			}
			// Tính % điểm ((số câu đúng / (Tổng câu hỏi * điểm đúng)) * 120% kinh doanh)
			$percentage = ($score / (COUNT($right_answer) * config_item('score') )) * config_item('percent');
			$percentage = number_format($percentage);
			$data = array(
				
				'answers' => json_encode($answers_rs,JSON_UNESCAPED_UNICODE),
				'last_response_time' => date('Y-m-d H:i:s'),
				'score' => $score,
				'percentage' => $percentage,
				'browser' => $agent.' | '.$this->agent->platform(),
				'ip_address' => $this->input->ip_address(),
				'error' => '',
				'error_note' => 0,
				'status' => 1
			);
			var_dump($data);
			// Add vào dữ liệu
			//if($this->quizzes_result_m->save($data, $id)){}
		}
	}
	
	function timeout($id_quiz)
	{
		if(isset($id_quiz))
		{
			$this->load->model('attitude_results_m');
			$this->load->model('evaluations_m');
			$answers = $this->quizzes_result_m->quiz_last_list('id = '.$id_quiz, 1);
			if($answers){
				$r_answers = json_decode($answers['right_answer'],true);
				$u_answers = json_decode($answers['answers'],true);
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
			}
			$data = array(
				
				'last_response_time' => date('Y-m-d H:i:s'),
				'score' => $data['score']['score'],
				'percentage' => $rscore,
				'error' => '',
				'error_note' => 0,
				'status' => 1
			);
			// Add vào dữ liệu
			if($id = $this->quizzes_result_m->save($data, $id_quiz)){
				$evaluations = $this->evaluations_m->get_by("status = 1", 1);
				$evaluations = $evaluations[0];
				$userdata = $this->session->userdata();
				$att_user = $this->user_m->get_by("id = ".$userdata['id'], 1);
				$user = $att_user[0];
				if($user['replay'] == 0){
					$data_ar = array(
						'uid' => $userdata['id'],
						'code_team_leader' => $user['code_team_leader'],	
						'code_sales_sup' => $user['code_sales_sup'],	
						'code_rsm' => $user['code_rsm'],
						'eval_id' => $evaluations['eid'],
						'a_value' => '',
						'score' => 0,
						'rated_day' => '',
						'rsm_comment' => '',
						'ss_comment' => '',
						'confirm_day' => '',
						'status' => 'review',
					);
					if($this->attitude_results_m->save($data_ar, NULL)){
						$this->user_m->save(array( 'attit' => 0 ), $id);
					}
				}
			}else{
				echo 0;
			}
		}
	}
	
}
