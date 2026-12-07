<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quizzes_cate extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		$this->load->model('quizzes_cate_m');
		$this->data['title'] = 'quizzes_cate';
		$this->data['menu_active'] = 'quizzes_cate';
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
			$where .= " category_name LIKE ".$this->db->escape('%'.$keyword.'%');
				    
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
		$data['sortUrl'] = base_url().'admin/quizzes_cate'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->quizzes_cate_m->fetch("*", $where, 'cid', 'ASC', '', ''));
        
        $config['base_url'] = base_url().'admin/quizzes_cate'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['quizzes_cate'] = $this->quizzes_cate_m->fetch("*", $where, 'cid', 'ASC', $config['cur_page'], $config['per_page']);
		
    	$this->data['main'] = 'admin/quizzes_cate/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
	public function view($id) {
		
		$this->data['quizzes_cate'] = $this->quizzes_cate_m->get_by("cid = ".(int) $id, 1);
		$this->data['quizzes_cate'] = $this->data['quizzes_cate'][0];
		if($this->input->post('submit')){
			if($this->quizzes_cate_m->save(array('category_name' => $this->input->post('category_name'),'status' => (int)$this->input->post('category_status')), $id)){
				$this->session->set_userdata('alert','Chỉnh sửa thành công');
				$this->session->set_userdata('alert_type','success');
			}else{
				$this->session->set_userdata('alert','Chỉnh sửa không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/quizzes_cate/view/'.$this->data['quizzes_cate']['cid'],'refresh');
		}
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['main'] = 'admin/quizzes_cate/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function add() {
		if($this->input->post('submit')){
			$check = false;
			$arr_status = $this->input->post('category_status');
			$arr_cate = $this->input->post('category_name');
			foreach($arr_cate as $key=>$item) {
				if($item){
					if(!$check) {
						$check = true;	
					}
					$this->quizzes_cate_m->save(array('category_name' => $item,'status' => $arr_status[$key]), NULL);
				}
			}
			if($check) {		
				$this->data['error'] = 'Thêm chủ đề thành công!';
				$this->data['error_type'] = 'success';
			}
		}
		$this->data['main'] = 'admin/quizzes_cate/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function delete() {
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				$this->quizzes_cate_m->delete_cate($id);
			}
			$this->session->set_userdata('alert','Xóa thành công');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'/admin/quizzes_cate', 'refresh');
		}
	}
	
	public function publish($id) {
		$item = $this->quizzes_cate_m->get_by("cid = ".(int) $id, 1);
		if($item){
			if($item[0]['status']){
				$data = array("status" => 0);
				$this->quizzes_cate_m->update($id,$data);
			}
			else {
				$data = array("status" => 1);
				$this->quizzes_cate_m->update($id,$data);
			}
			$this->session->set_userdata('alert','Thay đổi trạng thái thành công');
			$this->session->set_userdata('alert_type','success');
		}
	}
}