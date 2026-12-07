<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quizzes_bank extends Admin_Controller {


    private function storeSafeImage($field, $directory)
    {
        if (!isset($_FILES[$field]) || (int) $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }
        $file = $_FILES[$field];
        if ((int) $file['error'] !== UPLOAD_ERR_OK || !isset($file['tmp_name'])
            || !is_uploaded_file($file['tmp_name']) || (int) $file['size'] > 5242880) {
            show_error('Ảnh tải lên không hợp lệ hoặc vượt 5 MB.', 422);
        }
        $info = @getimagesize($file['tmp_name']);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $allowed = array('image/png' => 'png', 'image/jpeg' => 'jpg');
        if (!$info || !isset($allowed[$mime]) || $info['mime'] !== $mime
            || $info[0] <= 0 || $info[1] <= 0 || $info[0] * $info[1] > 4000000) {
            show_error('Chỉ cho phép PNG/JPEG hợp lệ, tối đa 4 triệu điểm ảnh.', 422);
        }
        $directory = rtrim($directory, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($directory) || !is_writable($directory)) {
            show_error('Thư mục lưu ảnh chưa được cấu hình an toàn.', 500);
        }
        $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $directory . $name)) {
            show_error('Không thể lưu ảnh.', 500);
        }

        return $name;
    }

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
			
			$uploads = array();
            foreach (array('question_images', 'image_1', 'image_2', 'image_3', 'image_4') as $field) {
                $uploads[$field] = $this->storeSafeImage($field, config_item('target_dir'));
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
				'question_images' => $uploads['question_images'] !== '' ? $uploads['question_images'] : (isset($this->data['quizzes_bank']['question_images']) ? $this->data['quizzes_bank']['question_images'] : ''),
				'qvalue_1' => $uploads['image_1'] !== '' ? $uploads['image_1'] : (isset($this->data['quizzes_bank']['qvalue_1']) ? $this->data['quizzes_bank']['qvalue_1'] : ''),
				'qvalue_2' => $uploads['image_2'] !== '' ? $uploads['image_2'] : (isset($this->data['quizzes_bank']['qvalue_2']) ? $this->data['quizzes_bank']['qvalue_2'] : ''),
				'qvalue_3' => $uploads['image_3'] !== '' ? $uploads['image_3'] : (isset($this->data['quizzes_bank']['qvalue_3']) ? $this->data['quizzes_bank']['qvalue_3'] : ''),
				'qvalue_4' => $uploads['image_4'] !== '' ? $uploads['image_4'] : (isset($this->data['quizzes_bank']['qvalue_4']) ? $this->data['quizzes_bank']['qvalue_4'] : ''),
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
				
				$uploads = array();
            foreach (array('question_images', 'image_1', 'image_2', 'image_3', 'image_4') as $field) {
                $uploads[$field] = $this->storeSafeImage($field, config_item('target_dir'));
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
					'question_images' => $uploads['question_images'],
					'qvalue_1' => $uploads['image_1'],
					'qvalue_2' => $uploads['image_2'],
					'qvalue_3' => $uploads['image_3'],
					'qvalue_4' => $uploads['image_4'],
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
        if ($this->input->post('submit')) {
            $file = isset($_FILES['myfile']) ? $_FILES['myfile'] : null;
            if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2097152
                || !is_uploaded_file($file['tmp_name']) || strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv') {
                show_error('Chỉ chấp nhận file CSV hợp lệ tối đa 2 MB.', 422);
            }
            $category = (int) $this->input->post('question_category');
            $level = (string) $this->input->post('level');
            if ($category <= 0 || !in_array($level, array('0', '1'), true)
                || !$this->db->get_where('quiz_category', array('cid' => $category, 'status' => 1))->num_rows()) {
                show_error('Chủ đề hoặc độ khó không hợp lệ.', 422);
            }
            $handle = fopen($file['tmp_name'], 'r');
            if (!$handle) {
                show_error('Không đọc được tệp CSV.', 422);
            }
            $rows = array();
            try {
                while (($parts = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                    if (count($parts) !== 7 || count($rows) >= 1000
                        || !mb_check_encoding(implode('', $parts), 'UTF-8')) {
                        show_error('Dòng CSV sai định dạng hoặc vượt quá 1000 dòng.', 422);
                    }
                    $question = trim($parts[1]);
                    $answer = trim($parts[2]);
                    if ($question === '' || strlen($question) > 10000
                        || !in_array($answer, array('1', '2', '3', '4', 'A', 'B', 'C', 'D'), true)) {
                        show_error('Nội dung câu hỏi hoặc đáp án không hợp lệ.', 422);
                    }
                    $options = array(1 => $parts[3], 2 => $parts[4], 3 => $parts[5], 4 => $parts[6]);
                    if (in_array('', array_map('trim', $options), true)) {
                        show_error('Câu hỏi phải có bốn lựa chọn.', 422);
                    }
                    $rows[] = array(
                        'question' => $question,
                        'q_value' => json_encode($options, JSON_UNESCAPED_UNICODE),
                        'answers' => $answer,
                        'description' => '',
                        'level' => $level,
                        'quiz_cid' => $category,
                        'ugid' => $this->session->userdata('group'),
                        'status' => 1
                    );
                }
            } finally {
                fclose($handle);
            }
            if (count($rows) === 0) {
                show_error('File CSV không có câu hỏi.', 422);
            }
            $this->db->trans_begin();
            $ok = true;
            foreach ($rows as $data) {
                if (!$this->quizzes_bank_m->save($data, NULL)) {
                    $ok = false;
                    break;
                }
            }
            if (!$ok || $this->db->trans_status() === false) {
                $this->db->trans_rollback();
                show_error('Import thất bại; đã hủy toàn bộ bản ghi của lô này.', 422);
            }
            $this->db->trans_commit();
            $this->session->set_userdata('alert', 'Import thành công ' . count($rows) . ' câu hỏi.');
            $this->session->set_userdata('alert_type', 'success');
            redirect(base_url().'admin/quizzes_bank/importExcel', 'refresh');
        }

        $question_category = $this->db->query("SELECT cid, category_name FROM eapp_quiz_category");
        $this->data['question_category'] = $question_category->result_array();
        $this->data['error'] = @$this->data['session']['alert'];
        $this->data['error_type'] = @$this->data['session']['alert_type'];
        $this->session->unset_userdata('alert');
        $this->session->unset_userdata('alert_type');
        $this->data['main'] = 'admin/quizzes_bank/import';
        $this->smarty->view('admin/layout_main.tpl', $this->data);
    }
}
