<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quizzes_exam extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		$this->load->model('quizzes_exam_m');
		$this->load->model('usergroup_m');
		$this->load->model('quizzes_cate_m');
		$this->load->model('evaluations_m');
		$this->data['title'] = 'Quizzes_exam';
		$this->data['menu_active'] = 'quizzes_exam';
    	$this->data['session'] = $this->session->userdata();
    }

    public function index() {
    	
		//var_dump($this->session->userdata());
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
			$where .= " quizze_name LIKE '%".urldecode($getVar['keyword'])."%'";
				    
		}
        #If sort
		if($getVar['sort'] != FALSE && trim($getVar['sort']) != '')
		{
			switch(strtolower($getVar['sort']))
			{
				case 'quizze_name':
				    $pageUrl .= '/sort/quizze_name';
				    $sort .= "quizze_name";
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
		$data['sortUrl'] = base_url().'admin/quizzes_exam'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->quizzes_exam_m->fetch("*", $where, 'id', 'ASC', '', ''));
        
        $config['base_url'] = base_url().'admin/quizzes_exam'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		
		$this->data['quizzes_exam'] = $this->quizzes_exam_m->fetch("*", $where, 'id', 'ASC', $config['cur_page'], $config['per_page']);
		foreach($this->data['quizzes_exam'] as $key=>$item){
			$evaluation = $this->evaluations_m->get_by("eid = ".$item['eid'], 1);
			$this->data['quizzes_exam'][$key]['evaluation'] = $evaluation[0]['evaluation_name'];
			$this->data['quizzes_exam'][$key]['start_day'] = date("d/m/Y",strtotime($item['start_day']));
			$this->data['quizzes_exam'][$key]['end_day'] = date("d/m/Y",strtotime($item['end_day']));
		}
    	$config['per_page'];
    	$this->data['main'] = 'admin/quizzes_exam/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
	public function view($id) {
		$this->data['error'] = "";
		if($this->input->post('submit')){
			$rules = $this->quizzes_exam_m->rules;
			$this->form_validation->set_rules($rules);
			if ($this->form_validation->run() == TRUE) {
				$gid = implode(",",$this->input->post("gid"));
				$arr_question = array();
				$arr_level = $this->input->post("did");
				$arr_number = $this->input->post("number");
				foreach($this->input->post("cid") as $key=>$cid){
					$arr_question[] = array( 'chude' => $cid , 'level' => $arr_level[$key], 'question' => $arr_number[$key]);
				}
				$data = array(
					'quizze_name' => $this->input->post('quizze_name'),
					'description' => $this->input->post('description'),
					'eid' => $this->input->post('eid'),
					'gid' => $gid = implode(",",$this->input->post("gid")), // 1,2,3,4
					'quizze_cate' => json_encode($arr_question,JSON_UNESCAPED_UNICODE), // JSON: [0] => array( 'chude' => 1, 'level' => 1, 'quesstion' => 15 )
					'quizze_time' => $this->input->post('quizze_time'), // Phút làm bài: 40
					'start_day' => DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("start_day")." 00:00:00")->format('Y-m-d H:i:s'),
					'end_day' => DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("end_day")." 00:00:00")->format('Y-m-d H:i:s'),
					'status' => $this->input->post('status'),
				);
				if($this->quizzes_exam_m->save($data, $id)){
					$this->session->set_userdata('alert','Chỉnh sửa thành công');
					$this->session->set_userdata('alert_type','success');
				}else{
					$this->data['error'] = "Xin lỗi! lỗi không thể nhập liệu.";
					$this->data['error_type'] = 'warning';
				}
				redirect(base_url().'/admin/quizzes_exam/view/'.$id,'refresh');
			}
			else {
				$this->data['error'] = validation_errors();
				$this->data['error_type'] = 'warning';
			}	
		}
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
		$this->data['gid'] = $this->usergroup_m->get_by('level = 0');
		$this->data['quizzes_cate'] = $this->quizzes_cate_m->quiz_list('status = 1',0);
		$this->data['evaluations'] = $this->evaluations_m->quiz_list('status = 1',0);
		
		$this->data['quizzes_exam'] = $this->quizzes_exam_m->get_by("id = ".$id, 1);
		$this->data['quizzes_exam'] = $this->data['quizzes_exam'][0];
		$this->data['quizzes_exam']['quizze_cate'] = json_decode($this->data['quizzes_exam']['quizze_cate'],true);
		$this->data['quizzes_exam']['start_day'] = date("d/m/Y",strtotime($this->data['quizzes_exam']['start_day']));
		$this->data['quizzes_exam']['end_day'] = date("d/m/Y",strtotime($this->data['quizzes_exam']['end_day']));
		
		$gids = explode(",",$this->data['quizzes_exam']['gid']);
		foreach($this->data['gid'] as $key => $gid){
			$check_gid = false;
			foreach($gids as $temp) {
				if($gid['gid'] == $temp){
					$check_gid = true;
					break;
				}
			}
			$this->data['gid'][$key]['check'] = $check_gid;
		}
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		
		$this->data['main'] = 'admin/quizzes_exam/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function add() {
		
		$this->data['error'] = "";
		$this->data['gid'] = $this->usergroup_m->get_by('gid < 800', NULL);
		$this->data['quizzes_cate'] = $this->quizzes_cate_m->quiz_list('status = 1',0);
		$this->data['evaluations'] = $this->evaluations_m->quiz_list('status = 1',0);
		
		if($this->input->post('submit')){
			$rules = $this->quizzes_exam_m->rules;
			$this->form_validation->set_rules($rules);
			if ($this->form_validation->run() == TRUE) {
				$gid = implode(",",$this->input->post("gid"));
				$arr_question = array();
				$arr_level = $this->input->post("did");
				$arr_number = $this->input->post("number");
				foreach($this->input->post("cid") as $key=>$cid){
					$arr_question[] = array( 'chude' => $cid , 'level' => $arr_level[$key], 'question' => $arr_number[$key]);
				}
				$data = array(
					'quizze_name' => $this->input->post('quizze_name'),
					'description' => $this->input->post('description'),
					'eid' => $this->input->post('eid'),
					'gid' => $gid = implode(",",$this->input->post("gid")), // 1,2,3,4
					'quizze_cate' => json_encode($arr_question,JSON_UNESCAPED_UNICODE), // JSON: [0] => array( 'chude' => 1, 'level' => 1, 'quesstion' => 15 )
					'quizze_time' => $this->input->post('quizze_time'), // Phút làm bài: 40
					'start_day' => DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("start_day")." 00:00:00")->format('Y-m-d H:i:s'),
					'end_day' => DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("end_day")." 00:00:00")->format('Y-m-d H:i:s'),
					'status' => $this->input->post('status'),
				);
				if($this->quizzes_exam_m->save($data, NULL)){
					$this->data['error'] = 'Tạo bộ đề thành công!';
					$this->data['error_type'] = 'success';
				}else{
					$this->data['error'] = "Xin lỗi! lỗi không thể nhập liệu.";
					$this->data['error_type'] = 'warning';
				}
			}
			else {
				$this->data['error'] = validation_errors();
				$this->data['error_type'] = 'warning';
			}	
		}
		
		$this->data['main'] = 'admin/quizzes_exam/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function delete() {
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				$this->quizzes_exam_m->delete_cate($id);
			}
			$this->session->set_userdata('alert','Xóa thành công');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'/admin/quizzes_exam', 'refresh');
		}
	}
	
	public function publish($id) {
		$item = $this->quizzes_exam_m->get_by("id = $id",1);
		if($item){
			if($item[0]['status']){
				$data = array("status" => 0);
				$this->quizzes_exam_m->update($id,$data);
			}
			else {
				$data = array("status" => 1);
				$this->quizzes_exam_m->update($id,$data);
			}
			$this->session->set_userdata('alert','Thay đổi trạng thái thành công');
			$this->session->set_userdata('alert_type','success');
		}
	}
}