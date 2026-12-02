<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends Frontend_Controller {

	public function __construct ()
	{
		parent::__construct();
	}
	
	public function index()
    {
        $data['title'] = '.:: Đánh giá năng lực ::.';
        $data['non_quizz'] = false;
		//var_dump($this->session->userdata);
		$id = $this->session->userdata['id'];
		# Show điểm nhân viên
		$answers = $this->quizzes_result_m->quiz_last_list('uid = '.$id.' AND `status` = 1', 1);
		$data['point'] = array(
			'score' => 0,
			'correct' => 0,
			'incorrect' => 0,
			'p_correct' => 0,
			'p_incorrect' => 0,
		);
		if($answers){
			$r_answers = json_decode($answers['right_answer'],true);
			$u_answers = json_decode($answers['answers'],true);
			foreach($u_answers as $key=>$answer) {
				if($answer == $r_answers[$key]){
					$data['point']['correct']++;
				}
				else{
					$data['point']['incorrect']++;
				}
			}
			@$data['point']['p_correct'] = round($data['point']['correct']/($data['point']['correct']+$data['point']['incorrect'])*100);
			$data['point']['p_incorrect'] = 100-$data['point']['p_correct'];
			$data['point']['score'] = $answers['score'];
			$data['point']['total'] = $data['point']['correct']+$data['point']['incorrect'];
		}
		
		$data['session'] = $this->session->userdata;
        $data['error'] = $this->session->userdata('alert');
        $data['error_type'] = $this->session->userdata('alert_type');
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $data['main'] = 'member';
        $this->smarty->view('layout_main.tpl',$data);
    }
	
}
