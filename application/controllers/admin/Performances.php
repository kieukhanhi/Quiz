<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Performances extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		
		// SET View
		if($this->session->userdata('title') == 'RSM' OR $this->session->userdata('title') == 'KAM' OR $this->session->userdata('title') == 'MSM'){
			$this->session->set_userdata('alert','Bạn không có quyền truy cập!');
			$this->session->set_userdata('alert_type','warning');
			redirect(base_url().'/admin','refresh');
		}
		
		$this->load->model('attitude_m');
		$this->load->model('attitude_criterias_m');
		$this->load->model('attitude_results_m');
		$this->load->model('evaluations_m');
		$this->load->model('user_m');
		$this->load->model('user_view_m');
		$this->load->model('quizzes_result_m');
		$this->load->model('quizzes_exam_m');
		$this->load->model('sale_performances_m');
		
		$this->data['title'] = 'Performances';
		$this->data['menu_active'] = 'performances';
		$this->data['submenu_active'] = 'performances';
		$this->data['session'] = $this->session->userdata();
    }
	
	function index(){
		$userdata = $this->session->userdata();
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'MSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'ADM'){
			$where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%' ";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL' ){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%' ";
		}
		$where_set .= " AND (`u`.`gid` < 8 OR `u`.`gid`=11)";
		
		$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
		$evaluations = $this->data['evaluations'][0];
		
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
			$where .= " AND u.name LIKE '%".urldecode($getVar['keyword'])."%' OR u.code LIKE '%".urldecode($getVar['keyword'])."%'";
				    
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
		$data['sortUrl'] = base_url().'admin/performances'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->user_m->fetch_join("users as u", "u.id", 'LEFT', 'attitude_results as a', '`a`.`uid` = `u`.`id` AND `a`.`id` = (SELECT `ar`.`id` FROM eapp_attitude_results AS `ar` WHERE `ar`.`uid` = `u`.`id` ORDER BY `ar`.`id`  DESC LIMIT 1)', $where_set.$where, "u.name", "ASC", '', ''));
        $config['base_url'] = base_url().'admin/performances'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 5; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links(); 
		#END Pagination
		$this->data['performances'] = $this->user_m->fetch_join("users as u", "u.id AS user_id, u.name, u.code, u.title, u.status, s.score", 'LEFT', 'sale_performances as s', '`s`.`code` = `u`.`code`', $where_set.$where, "u.name", "ASC", $config['cur_page'], $config['per_page']);
		
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
    	$this->data['main'] = 'admin/performances/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function view ($id = NULL)
	{
		$this->data['user']=$this->user_m->get_by('id = '.$id,1);
		$this->data['user'] = $this->data['user'][0];
		
		//get Leader
		$this->data['leader'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_team_leader'])."%'", 1);
		if($this->data['leader'] AND trim($this->data['user']['code_team_leader']) != ''){
			$this->data['leader'] = $this->data['leader'][0]['name'];
		}else{
			$this->data['leader'] = '';
		}
		
		//get Supervisor
		$this->data['supervisor'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_sales_sup'])."%'", 1);
		if($this->data['supervisor'] AND trim($this->data['user']['code_sales_sup']) != ''){
			$this->data['supervisor'] = $this->data['supervisor'][0]['name'];
		}else{
			$this->data['supervisor'] = '';
		}
		
		//get manager
		$this->data['manager'] = $this->user_m->get_by("code like '%".trim($this->data['user']['code_rsm'])."%'", 1);
		if($this->data['manager'] AND trim($this->data['user']['code_rsm']) != ''){
			$this->data['manager'] = $this->data['manager'][0]['name'];
		}else{
			$this->data['manager'] = '';
		}
		
		//get sale
		$sale = $this->sale_performances_m->get_by('code LIKE \'%'.$this->data['user']['code'].'%\'', 1);
		if(count($sale)){
			$this->data['sale'] = $sale[0];
		}
		
		//get sale
		$this->data['eid'] = $this->evaluations_m->get();
		
		// Fetch a user or set a new one
		if($this->data['session']['title'] == "HR" || $this->data['session']['title'] == "SC"){			
			// Set up the form
			if($this->input->post()){
				$data = $this->sale_performances_m->array_from_post(array('score', 'eid'));
				$data['code'] = $this->data['user']['code'];
				if(isset($sale)){
					$this->sale_performances_m->save($data,$sale[0]['id']);
				}
				else{
					$this->sale_performances_m->save($data);
				}
				$this->session->set_userdata('alert','Chỉnh sửa thông tin thành công');
				$this->session->set_userdata('alert_type','success');
				redirect(base_url().'admin/performances/view/'.$id);
			}
			
			#END Query
			$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
			$this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
			$this->session->unset_userdata('alert');
			$this->session->unset_userdata('alert_type');
			
			// Load view
			$this->data['main'] = 'admin/performances/edit';
			$this->smarty->view('admin/layout_main.tpl', $this->data);
		}
		else {
			redirect(base_url().'admin/user');
		}
	}
	
	function import(){
		
		$this->data['submenu_active'] = 'performances-import';
		if(isset($_POST["submit"]))
		{
			$this->data['evaluations'] = $this->evaluations_m->get_by("status = 1", 1);
			$evaluations = $this->data['evaluations'][0];
			#================#
			$file = $_FILES['myfile']['tmp_name'];
			$handle = fopen($file, "r");
			$c = 1;
			while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
			{
				// Process the form
				$data = array(
					'code' => $filesop[0], 
					'score' => $filesop[1], 
					'eid' => $evaluations['eid'], 
					'add_date' => date('Y-m-d H:i:s') 
				);
				//var_dump($data);EXIT();
				//var_dump($this->sale_performances_m->save($data, NULL)); EXIT();
				$old_data = $this->sale_performances_m->get_by("code = '".$data['code']."' AND eid = ".$data['eid'] );
				if(count($old_data)){
					if($this->sale_performances_m->save($data, $old_data[0]['id'])){
						$this->session->set_userdata('alert',"Import vào dữ liệu sale performances thành công. Bạn đã nhập ". $c ." recoreds");
						$this->session->set_userdata('alert_type','success');
						flush();
					}else{
						$error = "Xin lỗi! lỗi không thể nhập liệu.";
						$this->session->set_userdata('alert',"Xin lỗi! lỗi không thể nhập liệu.");
						$this->session->set_userdata('alert_type','warning');
						flush();
						break;
					}
				}
				else {
					if($this->sale_performances_m->save($data, NULL)){
					$this->session->set_userdata('alert',"Import vào dữ liệu sale performances thành công. Bạn đã nhập ". $c ." recoreds");
					$this->session->set_userdata('alert_type','success');
					flush();
					}else{
						$error = "Xin lỗi! lỗi không thể nhập liệu.";
						$this->session->set_userdata('alert',"Xin lỗi! lỗi không thể nhập liệu.");
						$this->session->set_userdata('alert_type','warning');
						flush();
						break;
					}
				}
				
				$c++;
			}
			redirect(base_url().'admin/performances');
		}
		
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
    	$this->data['main'] = 'admin/performances/import';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
}