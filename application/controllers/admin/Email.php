<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Email extends Admin_Controller
{

	public function __construct ()
	{
		parent::__construct();
		
		$this->load->model('evaluations_m');
		$this->load->model('user_view_m');
		$this->load->model('usergroup_m');
		
		$this->data['title'] = 'User';
		$this->data['menu_active'] = 'email';
		$this->data['session'] = $this->session->userdata();
	}

	public function index ()
	{
		$userdata = $this->session->userdata();
		// SET View
		if($userdata['title'] == 'HR' OR $userdata['title'] == 'SC' OR $userdata['title'] == 'HO'){
			$where_set = "(1)";
		}else if($userdata['title'] == 'RSM' OR $userdata['title'] == 'KAM' OR $userdata['title'] == 'MSM'){
			$where_set = "`u`.`code_rsm` LIKE '%".$userdata['code']."%'";
		}else if($userdata['title'] == 'SS' OR $userdata['title'] == 'KAS' OR $userdata['title'] == 'KATL' ){
			$where_set = "`u`.`code_sales_sup` LIKE '%".$userdata['code']."%'";
		}
		$where_set .= ' AND `g`.`level` = 0 ';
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
            $keyword = urldecode($getVar['keyword']);
			$sortUrl .= '/keyword/'.$keyword;
			$pageUrl .= '/keyword/'.$keyword;
			$where .= "AND (u.name LIKE '%".$keyword."%' OR u.code LIKE '%".$keyword."%')";
				    
		}
		if($getVar['status'] != FALSE && trim($getVar['status']) != '')
		{
            $status = urldecode($getVar['status']);
			switch($status){
				case 1:{
					if($getVar['keyword']!="all"){
						$where .= " AND u.send_email = 0";
					}
					else {
						$where .= " OR u.send_email = 0";
					}
					break;
				}
				case 2:{
					if($getVar['keyword']!="all"){
						$where .= " AND u.send_email = 1";
					}
					else {
						$where .= " OR u.send_email = 1";
					}
					break;
				}
				case 3:{
					if($getVar['keyword']!="all"){
						$where .= " AND u.received = 0";
					}
					else {
						$where .= " OR u.received = 0";
					}
					break;
				}
				case 4:{
					if($getVar['keyword']!="all"){
						$where .= " AND u.received = 1";
					}
					else {
						$where .= " OR u.received = 1";
					}
					break;
				}
			}
			$sortUrl .= '/status/'.$status;
			$pageUrl .= '/status/'.$status;
			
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
		$data['sortUrl'] = base_url().'admin/email'.$sortUrl.'/sort/';
		$data['pageSort'] = $pageSort;
		#END Create link sort
	    #BEGIN: Pagination
		$this->load->library('pagination');
		#Count total record
		$totalRecord = count($this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`',$where_set.$where, "u.id", "ASC", '', ''));
        $config['base_url'] = base_url().'admin/email'.$pageUrl.'/page/';
		$config['total_rows'] = $totalRecord;
		$config['per_page'] = $this->data['session']['limit'];  // Hiển thị dòng
		$config['num_links'] = 2; // Số link phân trang
		$config['cur_page'] = $start;
		$this->pagination->initialize($config);
		$this->data['linkPage'] = $this->pagination->create_links();
		#END Pagination
		
		$this->data['email'] = $this->user_m->fetch_join("eapp_users as u", "u.*", 'INNER', 'users_group as g', '`g`.`gid` = `u`.`gid`',$where_set.$where, "u.id", "ASC", $config['cur_page'], $config['per_page']);
				
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		
		$this->data['group'] = $this->usergroup_m->get_by("level != 2");
		
		// Load view
		$this->data['submenu_active'] = 'email-list';
		$this->data['main'] = 'admin/email/index';
    	$this->smarty->view('admin/layout_main.tpl', $this->data);
	}
	
	function send(){
		if($this->input->post('email_subject')){
			
			$this->load->library('email');
		
			$user = $this->user_m->get_by("gid = ".$this->input->post('level')." AND send_email = 0 AND status = 'active'", $this->input->post('email_quantity'));
			
			$i = 1;
			foreach($user as $items){
				$this->email->clear();
				$this->email->set_mailtype('html');
				$this->email->from('your@example.com', 'Your Name');
				//$this->email->to($items['email']);
				$this->email->to('chuong@esc.vn');

				$this->email->subject($this->input->post('email_subject'));
				
				$username = $items['code'];
				$password = $items['passport'];
				
				$allowedTitles = array('SD', 'HR', 'SC', 'RSM', 'KAM', 'SS', 'KAS', 'KATL', 'MCM');
				if (in_array($items['title'], $allowedTitles) == TRUE) {
					$link = 'http://joblinks.idn.vn/admin';
				}else{
					$link = 'http://joblinks.idn.vn';
				}
				
				$html = '
					<table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<th colspan="2" scope="col">LOGO FONTERRA</th>
						</tr>
						<tr>
							<th colspan="2" scope="col">'.$this->input->post('email_body').'</th>
						</tr>
						<tr>
							<td scope="col">User name: </td>
							<td scope="col">'.$username.'</td>
						</tr>
						<tr>
							<td scope="col">Password: </td>
							<td scope="col">'.$password.'</td>
						</tr>
						<tr>
							<td scope="col">Link: </td>
							<td scope="col">'.$link.'</td>
						</tr>
						<tr>
							<td scope="col">Hướng dẫn: </td>
							<td scope="col">'.$link.'</td>
						</tr>
						<tr>
							<th colspan="2" scope="col">FOOTER FONTERRA</th>
						</tr>
					</table>
					<img src="http://joblinks.idn.vn/check/'.$items['id'].'" title="FONTERRA" />
				';
				
				$this->email->message($html);

				if($this->email->send()){
					if($this->user_m->save(array( 'send_email' => 1 ), $items['id'])){
						$this->session->set_userdata('alert',"Đã gửi thành công ".$i." nhân viên.");
						$this->session->set_userdata('alert_type','success');
					}
					$i++;
				}else{
					$this->session->set_userdata('alert',"Xin lỗi! lỗi không thể nhập liệu.");
					$this->session->set_userdata('alert_type','warning');
				}
			}
		}
		
		#END Query
		$this->data['error'] = isset($this->data['session']['alert'])?$this->data['session']['alert']:"";
        $this->data['error_type'] = isset($this->data['session']['alert_type'])?$this->data['session']['alert_type']:"";
		redirect(base_url().'admin/email');
	}
}