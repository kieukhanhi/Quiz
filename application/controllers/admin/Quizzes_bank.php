<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quizzes_bank extends Admin_Controller {

    public function __construct(){
        parent::__construct();
		$this->load->model('quizzes_bank_m');
		$this->load->model('quizzes_cate_m');
		$this->data['title'] = 'quizzes_bank';
		$this->data['menu_active'] = 'quizzes_bank';
		$this->data['submenu_active'] = 'quizzes_bank';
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
            $keyword = urldecode($getVar['keyword']);
			$sortUrl .= '/keyword/'.urldecode($getVar['keyword']);
			$pageUrl .= '/keyword/'.urldecode($getVar['keyword']);
			$where .= " question LIKE ".$this->db->escape('%'.$keyword.'%');
				    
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
		$data['sortUrl'] = base_url().'admin/quizzes_bank'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->quizzes_bank_m->fetch("*", $where, 'id', 'ASC', '', ''));
        
        $config['base_url'] = base_url().'admin/quizzes_bank'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		$this->data['quizzes_cate'] = $this->quizzes_cate_m->get();
		
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['quizzes_bank'] = $this->quizzes_bank_m->fetch("*", $where, 'id', 'ASC', $config['cur_page'], $config['per_page']);
		
    	$this->data['main'] = 'admin/quizzes_bank/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
    }
	
	public function view($id) {
		
		$this->data['quizzes_bank'] = $this->quizzes_bank_m->get_by("id = ".(int) $id, 1);
		$this->data['quizzes_cate'] = $this->quizzes_cate_m->get();
		$this->data['quizzes_bank'] = $this->data['quizzes_bank'][0];
		
		$this->data['arr_q_value'] = json_decode($this->data['quizzes_bank']['q_value'], true);
		
		if($this->input->post('submit')){
			
			$target_dir = config_item('target_dir');
			
			if(isset($_FILES['question_images']['name']) AND $_FILES['question_images']['name'] != ''){
				if (file_exists($target_dir . basename($_FILES['question_images']['name']))) { unlink($target_dir . basename($_FILES['question_images']['name'])); }
				$target_file0 = $target_dir . basename($_FILES["question_images"]["name"]);
				move_uploaded_file($_FILES["question_images"]["tmp_name"], $target_file0);
			}
			if(isset($_FILES['image_1']['name']) AND $_FILES['image_1']['name'] != ''){
				if (file_exists($target_dir . basename($_FILES['image_1']['name']))) { unlink($target_dir . basename($_FILES['image_1']['name'])); }
				$target_file1 = $target_dir . basename($_FILES["image_1"]["name"]);
				move_uploaded_file($_FILES["image_1"]["tmp_name"], $target_file1);
			}
			if(isset($_FILES['image_2']['name']) AND $_FILES['image_2']['name'] != ''){
				if (file_exists($target_dir . basename($_FILES['image_2']['name']))) { unlink($target_dir . basename($_FILES['image_2']['name'])); }
				$target_file2 = $target_dir . basename($_FILES["image_2"]["name"]);
				move_uploaded_file($_FILES["image_2"]["tmp_name"], $target_file2);
			}
			if(isset($_FILES['image_3']['name']) AND $_FILES['image_3']['name'] != ''){
				if (file_exists($target_dir . basename($_FILES['image_3']['name']))) { unlink($target_dir . basename($_FILES['image_3']['name'])); }
				$target_file3 = $target_dir . basename($_FILES["image_3"]["name"]);
				move_uploaded_file($_FILES["image_3"]["tmp_name"], $target_file3);
			}
			if(isset($_FILES['image_4']['name']) AND $_FILES['image_4']['name'] != ''){
				if (file_exists($target_dir . basename($_FILES['image_4']['name']))) { unlink($target_dir . basename($_FILES['image_4']['name'])); }
				$target_file4 = $target_dir . basename($_FILES["image_4"]["name"]);
				move_uploaded_file($_FILES["image_4"]["tmp_name"], $target_file4);
			}
			
			$json = array();
			$json[1] = $this->input->post('q_value')[0];
			$json[2] = $this->input->post('q_value')[1];
			$json[3] = $this->input->post('q_value')[2];
			$json[4] = $this->input->post('q_value')[3];
			$q_value = json_encode($json,JSON_UNESCAPED_UNICODE);
			
			$data = array(
				'question' => $this->input->post('question'),
				'q_value' => $q_value,
				'answers' => $this->input->post('answers'),
				'level' => $this->input->post('level'),
				'quiz_cid' => $this->input->post('quiz_cid'),
				'status' => $this->input->post('status'),
				'question_images' => (isset($_FILES['question_images']['name']))?$_FILES['question_images']['name']:'',
				'qvalue_1' => (isset($_FILES['image_1']['name']))?$_FILES['image_1']['name']:'',
				'qvalue_2' => (isset($_FILES['image_2']['name']))?$_FILES['image_2']['name']:'',
				'qvalue_3' => (isset($_FILES['image_3']['name']))?$_FILES['image_3']['name']:'',
				'qvalue_4' => (isset($_FILES['image_4']['name']))?$_FILES['image_4']['name']:'',
			);
			if($this->quizzes_bank_m->save($data, $id)){
				$this->session->set_userdata('alert','Chỉnh sửa thành công');
				$this->session->set_userdata('alert_type','success');
			}else{
				$this->session->set_userdata('alert','Chỉnh sửa không thành công');
				$this->session->set_userdata('alert_type','warning');
			}
			redirect(base_url().'/admin/quizzes_bank/view/'.$id,'refresh');
		}
		
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
        $this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		$this->data['main'] = 'admin/quizzes_bank/edit';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function add() {
		$this->data['quizzes_cate'] = $this->quizzes_cate_m->quiz_list('status = 1',0);
		if($this->input->post('submit')){
			$rules = $this->quizzes_bank_m->rules;
			$this->form_validation->set_rules($rules);
			if ($this->form_validation->run() == TRUE) {
				
				$target_dir = config_item('target_dir');
			
				if(isset($_FILES['question_images']['name']) AND $_FILES['question_images']['name'] != ''){
					if (file_exists($target_dir . basename($_FILES['question_images']['name']))) { unlink($target_dir . basename($_FILES['question_images']['name'])); }
					$target_file0 = $target_dir . basename($_FILES["question_images"]["name"]);
					move_uploaded_file($_FILES["question_images"]["tmp_name"], $target_file0);
				}
				if(isset($_FILES['image_1']['name']) AND $_FILES['image_1']['name'] != ''){
					if (file_exists($target_dir . basename($_FILES['image_1']['name']))) { unlink($target_dir . basename($_FILES['image_1']['name'])); }
					$target_file1 = $target_dir . basename($_FILES["image_1"]["name"]);
					move_uploaded_file($_FILES["image_1"]["tmp_name"], $target_file1);
				}
				if(isset($_FILES['image_2']['name']) AND $_FILES['image_2']['name'] != ''){
					if (file_exists($target_dir . basename($_FILES['image_2']['name']))) { unlink($target_dir . basename($_FILES['image_2']['name'])); }
					$target_file2 = $target_dir . basename($_FILES["image_2"]["name"]);
					move_uploaded_file($_FILES["image_2"]["tmp_name"], $target_file2);
				}
				if(isset($_FILES['image_3']['name']) AND $_FILES['image_3']['name'] != ''){
					if (file_exists($target_dir . basename($_FILES['image_3']['name']))) { unlink($target_dir . basename($_FILES['image_3']['name'])); }
					$target_file3 = $target_dir . basename($_FILES["image_3"]["name"]);
					move_uploaded_file($_FILES["image_3"]["tmp_name"], $target_file3);
				}
				if(isset($_FILES['image_4']['name']) AND $_FILES['image_4']['name'] != ''){
					if (file_exists($target_dir . basename($_FILES['image_4']['name']))) { unlink($target_dir . basename($_FILES['image_4']['name'])); }
					$target_file4 = $target_dir . basename($_FILES["image_4"]["name"]);
					move_uploaded_file($_FILES["image_4"]["tmp_name"], $target_file4);
				}
				
				$json = array();
				$json[1] = $this->input->post('q_value')[0];
				$json[2] = $this->input->post('q_value')[1];
				$json[3] = $this->input->post('q_value')[2];
				$json[4] = $this->input->post('q_value')[3];
				$q_value = json_encode($json,JSON_UNESCAPED_UNICODE);
				$data = array(
					'question' => $this->input->post('question'),
					'q_value' => $q_value,
					'answers' => $this->input->post('answers'),
					'level' => $this->input->post('level'),
					'quiz_cid' => $this->input->post('quiz_cid'),
					'status' => $this->input->post('status'),
					'question_images' => (isset($_FILES['question_images']['name']))?$_FILES['question_images']['name']:'',
					'qvalue_1' => (isset($_FILES['image_1']['name']))?$_FILES['image_1']['name']:'',
					'qvalue_2' => (isset($_FILES['image_2']['name']))?$_FILES['image_2']['name']:'',
					'qvalue_3' => (isset($_FILES['image_3']['name']))?$_FILES['image_3']['name']:'',
					'qvalue_4' => (isset($_FILES['image_4']['name']))?$_FILES['image_4']['name']:'',
				);
				if($this->quizzes_bank_m->save($data, NULL)){
					$this->data['error'] = 'Tạo câu hỏi thành công!';
					$this->data['error_type'] = 'success';
				}
				else{
					$this->data['error'] = "Xin lỗi! lỗi không thể nhập liệu.";
					$this->data['error_type'] = 'warning';
				}
			}
			else{
				$this->data['error'] = validation_errors();
				$this->data['error_type'] = 'warning';
			}
		}
		$this->data['main'] = 'admin/quizzes_bank/add';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	public function delete() {
		if($this->input->post('check')){
			foreach($this->input->post('check') as $id){
				
				$target_dir = config_item('target_dir');
				
				$quizzes_bank = $this->quizzes_bank_m->get_by("id = ".(int) $id, 1);
				$quizzes_bank = $quizzes_bank[0];
				
				if(isset($quizzes_bank['question_images']) AND $quizzes_bank['question_images'] != ''){
					if (file_exists($target_dir . basename($quizzes_bank['question_images']))) { 
						unlink($target_dir . basename($quizzes_bank['question_images']));
					}
				}
				if(isset($quizzes_bank['qvalue_1']) AND $quizzes_bank['qvalue_1'] != ''){
					if (file_exists($target_dir . basename($quizzes_bank['qvalue_1']))) {
						unlink($target_dir . basename($quizzes_bank['qvalue_1']));
					}
				}
				if(isset($quizzes_bank['qvalue_2']) AND $quizzes_bank['qvalue_2'] != ''){
					if (file_exists($target_dir . basename($quizzes_bank['qvalue_2']))) {
						unlink($target_dir . basename($quizzes_bank['qvalue_2']));
					}
				}
				if(isset($quizzes_bank['qvalue_3']) AND $quizzes_bank['qvalue_3'] != ''){
					if (file_exists($target_dir . basename($quizzes_bank['qvalue_3']))) {
						unlink($target_dir . basename($quizzes_bank['qvalue_3']));
					}
				}
				if(isset($quizzes_bank['qvalue_4']) AND $quizzes_bank['qvalue_4'] != ''){
					if (file_exists($target_dir . basename($quizzes_bank['qvalue_4']))) {
						unlink($target_dir . basename($quizzes_bank['qvalue_4']));
					}
				}
				
				$this->quizzes_bank_m->delete_cate($id);
			}
			$this->session->set_userdata('alert','Xóa thành công');
			$this->session->set_userdata('alert_type','success');
			redirect(base_url().'/admin/quizzes_bank', 'refresh');
		}
	}
	
	public function publish($id) {
		$item = $this->quizzes_bank_m->get_by("id = ".(int) $id, 1);
		if($item){
			if($item[0]['status']){
				$data = array("status" => 0);
				$this->quizzes_bank_m->update($id,$data);
			}
			else {
				$data = array("status" => 1);
				$this->quizzes_bank_m->update($id,$data);
			}
			$this->session->set_userdata('alert','Thay đổi trạng thái thành công');
			$this->session->set_userdata('alert_type','success');
		}
	}
	
	function importExcel()
	{
		$this->data['submenu_active'] = 'quizzes_bank_import';
		if($this->input->post('submit'))
		{
			$file = $_FILES['myfile']['tmp_name'];
			$handle = fopen($file, "r");
			$c = 0;
			while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
			{
				$question = $filesop[1];
				$answers = $filesop[2];
				$q_group_id = $this->input->post('question_category');
				
				$json = array();
				$json[1] = $filesop[3];
				$json[2] = $filesop[4];
				$json[3] = $filesop[5];
				$json[4] = $filesop[6];
				$q_value = json_encode($json,JSON_UNESCAPED_UNICODE);
				
				$data = array(
					'question' => $filesop[1], 
					'q_value' => $q_value, 
					'answers' => $filesop[2], 
					'description' => '', 
					'level' => $this->input->post('level'), 
					'quiz_cid' => $q_group_id, 
					'ugid' => $this->session->userdata('group'),
					'status' => 1
				);
				$c = $c + 1;
				if($this->quizzes_bank_m->save($data, NULL)){
					$this->session->set_userdata('alert','Import vào dữ liệu nhân viên thành công. Bạn đã nhập '. $c .' recoreds');
					$this->session->set_userdata('alert_type','success');
				}else{
					$this->session->set_userdata('alert','Lỗi không thể cập nhật dữ liệu!');
					$this->session->set_userdata('alert_type','warning');
					echo $this->db->_error_message();
					echo $this->db->_error_number();
				}
			}
			redirect(base_url().'/admin/quizzes_bank/importExcel','refresh');
		}
		
		$question_category = $this->db->query("SELECT cid, category_name FROM `eapp_quiz_category`");
		
		$this->data['question_category'] = $question_category->result_array();
		
		$this->data['error'] = @$this->data['session']['alert'];
		$this->data['error_type'] = @$this->data['session']['alert_type'];
		$this->session->unset_userdata('alert');
		$this->session->unset_userdata('alert_type');
		$this->data['main'] = 'admin/quizzes_bank/import';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
}