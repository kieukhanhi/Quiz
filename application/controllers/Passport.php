<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Passport extends Frontend_Controller {

	public function __construct ()
	{
		parent::__construct();		
		$this->load->model('passport_quizz_m');
		$this->load->model('passport_result_m');
		$this->load->model('passport_feedback_m');
		$this->load->model('user_m');
	}
	
	public function index()
    {
        $data['title'] = '.:: Đánh giá năng lực ::.';
		$data["non_quizz"] = true;
		$data['session'] = $this->session->userdata;
		$data['year'] = date("Y");
		$data['time'] = (date("m") < 8 && date("m") > 1)?1:0;
        $gid = $data['session']['group'];
        $data['quizzes'] = $this->passport_quizz_m->fetch("", "status = 1 AND gid like '%\"".$gid."\"%'","id","ASC");
        foreach ($data['quizzes'] as $key => $value) {
        	$where = "uid = ".$data['session']['id']." AND pid = ".$value['id']." AND time = 1 AND year = ".$data['year'];
        	$comment = $this->passport_result_m->fetch("*",$where,"id","DESC",0,1);
			if(count($comment)){
				$data['quizzes'][$key]['time1'] = $comment[0]['status'];
			}
        	$where = "uid = ".$data['session']['id']." AND pid = ".$value['id']." AND time = 2 AND year = ".$data['year'];
        	$comment = $this->passport_result_m->fetch("*",$where,"id","DESC",0,1);
			if(count($comment)){
				$data['quizzes'][$key]['time2'] = $comment[0]['status'];
			}
        }
        $data['count'] = count($data['quizzes']);
        $data['error'] = $this->session->userdata('alert');
        $data['error_type'] = $this->session->userdata('alert_type');
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $data['main'] = 'passport';
        $this->smarty->view('layout_main.tpl',$data);
    }
	
	public function comment($time,$question,$id,$year) {
		$data['session'] = $this->session->userdata;		
		$where = "uid = ".$data['session']['id']." AND pid = ".$id." AND time = ".$time." AND year = ".$year;
        $gid = $data['session']['group'];
		$data['quizz'] = $this->passport_quizz_m->get_by("status = 1 AND gid like '%\"".$gid."\"%' AND id = ".$id);
		$data['quizz']=$data['quizz'][0];
		$data['comment'] = $this->passport_result_m->fetch("*",$where,"id","DESC",0,1);
		if(count($data['comment'])){
			$data['comment'] = $data['comment'][0];
		}
		if($this->input->post('submit')){
			if(trim($this->input->post('taskname')) && trim($this->input->post('date'))){
				$array = array(
					'uid'=>$data['session']['id'],
					'pid'=>$id,
					'taskname'=>trim($this->input->post('taskname')),
					'comment'=>trim($this->input->post('comment')),
					'datecomplete'=>trim($this->input->post('date')),
					'time'=>$time,
					'year'=>$year,
					'status'=>1
				);
				$idup = $data['comment']?$data['comment']['id']:NULL;
				if(count($data['comment'])){
					$array['modify'] = date("d/m/Y H:i:s");
				}
				else {
					$array['created'] = date("d/m/Y H:i:s");
				}
				if($this->passport_result_m->save($array,$idup)){
					$user = $this->user_m->get_by("id = ".$data['session']['id']);
					if(count($user)) {
						$user = $user[0];
						if(trim($user['code_team_leader'])){
							$manager = $this->user_m->get_by("code like '".trim($user['code_team_leader'])."'");
							$manager = $manager[0];
						}
						elseif(trim($user['code_sales_sup'])){
							$manager = $this->user_m->get_by("code like '".trim($user['code_sales_sup'])."'");
							$manager = $manager[0];
						}
						$admin = $this->user_m->get_by("id = ".$data['quizz']['admin_id']);
						$admin = $admin[0];
						if(count($manager)){
							$manager = $manager[0];
							$ci = get_instance(); // CI_Loader instance
							$ci->load->library('email');
							$config['protocol'] = $ci->config->item('protocol');
							$config['smtp_host'] = $ci->config->item('smtp_host');
							$config['smtp_port'] = $ci->config->item('smtp_port');
							$config['smtp_user'] = $ci->config->item('smtp_user'); 
							$config['smtp_pass'] = $ci->config->item('smtp_pass');
							$config['charset'] = $ci->config->item('charset');
							$config['mailtype'] = $ci->config->item('mailtype');
							$config['newline'] = $ci->config->item('newline');
							$ci->email->initialize($config);

							$ci->email->from($ci->config->item('from_email'), $ci->config->item('from_name'));
							//$list = array($admin['email'],$manager['email']);
							$list = array("tuan.ho@fonterra.com","dai.le@fonterra.com");
							$ci->email->to($list);
							$subject="Cập nhật H&S Passport";
							$html = "Dear quản lý!";
							$html.= "<br>Nhân viên: <b>".$user['name']." - ".$user['code']."</b> đã cập nhật H&S passport với nội dung như sau:";
							$html.= "<br><b>Mục ".$question.":</b> ".$data['quizz']['name'];
							$html.= "<br><b>Ngày hoàn thành:</b> ".$array['datecomplete'];
							$html.= "<br><b>Nội dung:</b> ".$array['taskname'];
							$html.= "<br><b>Diễn giải:</b> ".$array['comment'];
							$html.= "<br>Trân trọng!";
							$ci->email->subject($subject);
							$ci->email->message($html);
							$check = $ci->email->send();
						}
					}
					$this->session->set_userdata('alert','Thành công');
					$this->session->set_userdata('alert_type','success');
				}else{
					$this->session->set_userdata('alert','Không thành công');
					$this->session->set_userdata('alert_type','warning');
				}
				
				if(trim($this->input->post('feedback')) && $data['comment']) {
					$feedback = array(
						"uid" => $data['session']['id'],
						"rid" => $data['comment']['id'],
						"feedback" => trim($this->input->post('feedback')),
						"created" => date("d/m/Y H:i:s"),
					);
					if($this->passport_feedback_m->save($feedback)){
						$this->session->set_userdata('alert','Thành công');
						$this->session->set_userdata('alert_type','success');
					}
					else {
						$this->session->set_userdata('alert','Không thành công');
						$this->session->set_userdata('alert_type','warning');
					}
				}
			}
			else {
				$this->session->set_userdata('alert','Không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'passport/comment/'.$time.'/'.$question.'/'.$id.'/'.$year);
		}
		$data['title'] = '.:: Đánh giá năng lực ::.';
		$data["non_quizz"] = true;
		$data['year'] = date("Y");
		$data['time'] = (date("m") < 8 && date("m") > 1)?2:1;
		if($time > 2 || $time < 1 || $time > $data['time'] || !count($data['quizz'])) {
			$this->session->set_userdata('alert','Bạn không có quyền truy cập vào trang này');
			$this->session->set_userdata('alert_type','warning');
			redirect(base_url().'passport');
		}
		$data['save'] = true;
		if(count($data['comment'])){
			$data['feedback_content'] = $this->passport_feedback_m->get_by("rid = ".$data['comment']['id']);
		}
		if($time != $data['time']){
			$data['save'] = false;
		}
		if(count($data['quizz'])) {
			$data['feedback'] = $data['quizz']['feedback']?true:false;
		}
		$data['question'] = $question;
		$data['error'] = $this->session->userdata('alert');
        $data['error_type'] = $this->session->userdata('alert_type');
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $data['main'] = 'comment';
        $this->smarty->view('layout_main.tpl',$data);
	}
}
