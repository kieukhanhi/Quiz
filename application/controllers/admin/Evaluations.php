<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluations extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		$this->load->model('evaluations_m');
		$this->data['title'] = 'evaluations';
		$this->data['menu_active'] = 'evaluations';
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
			$where .= " evaluation_name LIKE '%".$getVar['keyword']."%'";
				    
		}
        #If sort
		if($getVar['sort'] != FALSE && trim($getVar['sort']) != '')
		{
			switch(strtolower($getVar['sort']))
			{
				case 'evaluation_name':
				    $pageUrl .= '/sort/evaluation_name';
				    $sort .= "evaluation_name";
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
		$data['sortUrl'] = base_url().'admin/evaluations'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->evaluations_m->fetch("*", $where, 'eid', 'ASC', '', ''));
        
        $config['base_url'] = base_url().'admin/evaluations'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 5; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['evaluations'] = $this->evaluations_m->fetch("*", $where, 'eid', 'ASC', $config['cur_page'], $config['per_page']);
		
    	$this->data['main'] = 'admin/evaluations/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
	public function view($id) {
		
		$this->data['evaluations'] = $this->evaluations_m->get_by("eid = ".$id, 1);
		$this->data['evaluations'] = $this->data['evaluations'][0];
		if($this->input->post('submit')){
			if($this->evaluations_m->save(array('evaluation_name' => $this->input->post('evaluation_name'),'status' => (int)$this->input->post('category_status')), $id)){
				$this->session->set_userdata('alert','Chỉnh sửa thành công');
				$this->session->set_userdata('alert_type','success');
			}else{
				$this->session->set_userdata('alert','Chỉnh sửa thành công');
				$this->session->set_userdata('alert_type','success');
			}
			redirect(base_url().'/admin/evaluations/view/'.$this->data['evaluations']['eid'],'refresh');
		}
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['main'] = 'admin/evaluations/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function add() {
		if($this->input->post('submit')){
			$check = false;
			$arr_status = $this->input->post('status');
			$arr_cate = $this->input->post('evaluation_name');
			foreach($arr_cate as $key=>$item) {
				if($item){
					if(!$check) {
						$check = true;	
					}
					$this->evaluations_m->save(array('evaluation_name' => $item,'status' => $arr_status[$key]), NULL);
				}
			}
			if($check) {		
				$this->data['error'] = 'Thêm đợt đánh giá thành công!';
				$this->data['error_type'] = 'success';
			}
		}
		$this->data['main'] = 'admin/evaluations/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function delete() {
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				$this->evaluations_m->delete_cate($id);
			}
			$this->session->set_userdata('alert','Xóa thành công');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'/admin/evaluations', 'refresh');
		}
	}
	
	public function publish($id) {
		$item = $this->evaluations_m->get_by("eid = $id",1);
		if($item){
			if($item[0]['status']){
				$data = array("status" => 0);
				$this->evaluations_m->update($id,$data);
			}
			else {
				$data = array("status" => 1);
				$this->evaluations_m->update($id,$data);
			}
			$this->session->set_userdata('alert','Thay đổi trạng thái thành công');
			$this->session->set_userdata('alert_type','success');
		}
	}
}