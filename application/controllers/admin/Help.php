<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Help extends Admin_Controller
{

	public function __construct ()
	{
		parent::__construct();
		
		$this->load->model('help_m');
		
		$this->data['title'] = 'Help';
		$this->data['menu_active'] = 'help';
		$this->data['session'] = $this->session->userdata();
	}

	public function index ()
	{
		$this->data['submenu_active'] = 'help-list';
		$userdata = $this->session->userdata();
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'MCM' OR $userdata['title'] == 'ADM'){
			$where_set = "`gid` = 2";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL' ){
			$where_set = "`gid` = 1";
		}
		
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
			$where .= " title LIKE '%".$keyword."%'";
				    
		}
		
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
		$data['sortUrl'] = base_url().'admin/help'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->help_m->fetch("id", $where_set.$where, "id", "DESC", '', ''));
        $config['base_url'] = base_url().'admin/help'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		
		$this->data['help'] = $this->help_m->fetch("*", $where_set.$where, "id", "DESC", $config['cur_page'], $config['per_page']);
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		
		// Load view
		$this->data['main'] = 'admin/help/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	function add($id = null){
		
		if($id === null){
			$help = array(
				'title' => '',
				'video' => '',
				'gid' => '',
				'note' => ''
			);
			$txt_er = 'Thêm';
		}else{
			$help = $this->help_m->get_by("id = ".$id, 1);
			$help = $help[0];
			$txt_er = 'Sửa';
		}
		
		
		if($this->input->post('submit')){
			
			$target_dir = config_item('video_dir');
			
			if(isset($_FILES['video']['name']) AND $_FILES['video']['name'] != ''){
				
				if (file_exists($target_dir . basename($_FILES['video']['name']))) {
					unlink($target_dir . basename($_FILES['video']['name']));
				}
				$target_file0 = $target_dir . basename($_FILES["video"]["name"]);
				move_uploaded_file($_FILES["video"]["tmp_name"], $target_file0);
			}
			$data = array(
				'title' => $this->input->post('title'),
				'gid' => $this->input->post('group'),
				'note' => $this->input->post('note'),
				'add_date' => date('Y-m-d H:i:s')
			);
			if(isset($_FILES['video']['name']) AND $_FILES['video']['name'] != ''){
				$data['video'] = $_FILES['video']['name'];
			}
			if($this->help_m->save($data, $id)){
				$this->session->set_userdata('alert',$txt_er.' video thành công');
				$this->session->set_userdata('alert_type','success');
			}else{
				$this->session->set_userdata('alert',$txt_er.' video không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/help','refresh');
		}
		
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		
		// Load view
		$this->data['help'] = $help;
		$this->data['main'] = 'admin/help/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	function delete(){
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				
				$target_dir = config_item('video_dir');
				
				$help = $this->help_m->get_by("id = ".$id, 1);
				$help = $help[0];
				
				if(isset($help['video']) AND $help['video'] != ''){
					if (file_exists($target_dir . basename($help['video']))) { 
						unlink($target_dir . basename($help['video']));
					}
				}
				$this->help_m->delete($id);
			}
			$this->session->set_userdata('alert','Xóa thành công');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'/admin/help', 'refresh');
		}
	}
	
}