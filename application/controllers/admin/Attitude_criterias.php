<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attitude_criterias extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		$this->load->model('attitude_m');
		$this->load->model('attitude_criterias_m');
		$this->load->model('attitude_results_m');
		
		$this->data['title'] = 'attitude_criterias';
		$this->data['menu_active'] = 'attitude';
		$this->data['submenu_active'] = 'attitude_criterias';
		$this->data['session'] = $this->session->userdata();
    }

    public function index() {
    	
		//var_dump($this->session->userdata());
    	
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
            $keyword = $getVar['keyword'];
			
			$sortUrl .= '/keyword/'.urldecode($getVar['keyword']);
			$pageUrl .= '/keyword/'.urldecode($getVar['keyword']);
			$where .= " question LIKE '%".urldecode($getVar['keyword'])."%'";
				    
		}
        #If sort
		if($getVar['sort'] != FALSE && trim($getVar['sort']) != '')
		{
			switch(strtolower($getVar['sort']))
			{
				case 'question':
				    $pageUrl .= '/sort/question';
				    $sort .= "question";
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
		$data['sortUrl'] = base_url().'admin/attitude_criterias'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->attitude_criterias_m->fetch("*", $where, 'id', 'ASC', '', ''));
        
        $config['base_url'] = base_url().'admin/attitude_criterias'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['criterias'] = $this->attitude_criterias_m->fetch("*", $where, 'id', 'ASC', $config['cur_page'], $config['per_page']);
		
    	$this->data['main'] = 'admin/attitude_criterias/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
	public function view($id) {
		
		$this->data['criterias'] = $this->attitude_criterias_m->get_by("id = ".$id, 1);
		$this->data['criterias'] = $this->data['criterias'][0];
		
		$this->data['arr_q_value'] = json_decode($this->data['criterias']['q_value'], true);
		
		if($this->input->post('submit')){
			
			$json = array();
			$json[1] = $this->input->post('q_value')[0];
			$json[2] = $this->input->post('q_value')[1];
			$json[3] = $this->input->post('q_value')[2];
			$json[4] = $this->input->post('q_value')[3];
			$q_value = json_encode($json,JSON_UNESCAPED_UNICODE);
			
			$data = array(
				'question' => $this->input->post('question'),
				'detail' => $this->input->post('detail'),
				'q_value' => $q_value,
				'status' => $this->input->post('status'),
			);
			
			if($this->attitude_criterias_m->save($data, $id)){
				$this->session->set_userdata('alert','Chỉnh sửa thành công');
				$this->session->set_userdata('alert_type','success');
			}else{
				$this->session->set_userdata('alert','Chỉnh sửa không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/attitude_criterias/view/'.$this->data['criterias']['id'],'refresh');
		}
		
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['main'] = 'admin/attitude_criterias/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function add() {
		$this->data['quizzes_cate'] = $this->attitude_criterias_m->get();
		if($this->input->post('submit')){
			
			$json = array();
			$json[1] = $this->input->post('q_value')[0];
			$json[2] = $this->input->post('q_value')[1];
			$json[3] = $this->input->post('q_value')[2];
			$json[4] = $this->input->post('q_value')[3];
			$q_value = json_encode($json,JSON_UNESCAPED_UNICODE);
			
			$data = array(
				'question' => $this->input->post('question'),
				'detail' => $this->input->post('detail'),
				'q_value' => $q_value,
				'status' => $this->input->post('status')
			);
			
			if($this->attitude_criterias_m->save($data, NULL)){
				$this->data['error'] = 'Thêm tiêu chí thành công!';
				$this->data['error_type'] = 'success';
			}else{
				$this->data['error'] = 'Thêm tiêu chí không thành công!';
				$this->data['error_type'] = 'warning';
			}
		}
		$this->data['main'] = 'admin/attitude_criterias/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function delete() {
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				$this->attitude_criterias_m->delete_cate($id);
			}
			$this->session->set_userdata('alert','Xóa thành công');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'/admin/attitude_criterias', 'refresh');
		}
	}
	
	public function publish($id) {
		$item = $this->attitude_criterias_m->get_by("id = $id",1);
		if($item){
			if($item[0]['status']){
				$data = array("status" => 0);
				$this->attitude_criterias_m->update($id,$data);
			}
			else {
				$data = array("status" => 1);
				$this->attitude_criterias_m->update($id,$data);
			}
			$this->session->set_userdata('alert','Thay đổi trạng thái thành công');
			$this->session->set_userdata('alert_type','success');
		}
	}
	
}