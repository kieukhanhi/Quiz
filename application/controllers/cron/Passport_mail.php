<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Passport_mail extends Cron_Controller {

    public function __construct(){
        parent::__construct();
		if($this->session->userdata('title') == 'RSM' OR $this->session->userdata('title') == 'KAM'){
			$this->session->set_userdata('alert','Bạn không có quyền truy cập!');
			$this->session->set_userdata('alert_type','warning');
			redirect(base_url().'/admin','refresh');
		}
        $this->load->model('user_m');
		$this->load->model('usergroup_m');
		$this->load->model('user_view_m');
		$this->load->model('passport_quizz_m');
		$this->load->model('passport_result_m');
		$this->load->model('passport_feedback_m');
		$this->data['session'] = $this->session->userdata();
	}

	public function index() {
		$time = (date("M")>6)?2:1;
		if(date("d/m") == '16/06' || date("d/m") == '16/12'){
			$year = date("Y");
			$deadline = ($time==1)?"31/06/":"31/12/";
			$deadline .= date("Y");
			$where = "mail_hs != '".$time."-".$year."'";
			$users = $this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.title, u.code, u.gid", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`',$where.' AND `g`.`level` = 0 AND `g`.`status` = 1', "u.id", "ASC", 0, 10);
			foreach ($users as $key => $item) {
				$array = array('mail_hs' => $time."-".$year);
				if($this->user_m->save($array,$item['user_id'])){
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
					$list = array($item['email']);
					$ci->email->to($list);
					$subject = "Thông báo cập nhật H&S passport";
					$html = "Dear ".$item['name']." - ".$item['code']."!";
					$html .= "<br>Hệ thống H&S Passport xin thông báo đợt đánh giá lần ".$time." năm ".$year." sẽ kết thúc vào ngày ".$deadline.".";
					$html .= "<br>Nếu bạn chưa hoàn thành đánh giá mong mau chóng hoàn thành trước thời điểm kết thúc.";
					$html .= "<br>Cảm ơn!";
					$ci->email->subject($subject);
					$ci->email->message($html);
					$check = $ci->email->send();
				}
			}
		}
	}
}