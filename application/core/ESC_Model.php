<?php
class ESC_Model extends CI_Model {
	
	protected $_table_name = '';
	protected $_primary_key = 'id';
	protected $_primary_filter = 'intval';
	protected $_order_by = '';
	protected $_random_or_view = 'ASC';
	public $rules = array();
	protected $_timestamps = FALSE;
	
	function __construct() {
		parent::__construct();
	}
	
	public function array_from_post($fields){
		$data = array();
		foreach ($fields as $field) {
			$data[$field] = $this->input->post($field);
		}
		return $data;
	}
	
	public function get($id = NULL, $single = FALSE){
		
		if ($id != NULL) {
			$filter = $this->_primary_filter;
			$id = $filter($id);
			$this->db->where($this->_primary_key, $id);
			$method = 'row';
		}
		elseif($single == TRUE) {
			$method = 'row';
		}
		else {
			$method = 'result_array';
		}
		
		if (!count(@$this->db->ar_orderby)) {
			$this->db->order_by($this->_order_by, $this->_random_or_view);
		}
		return $this->db->get($this->_table_name)->$method();
	}
	
	public function get_by($where, $limit = '', $single = FALSE){
		$this->db->where($where);
		if($limit){
			$this->db->limit($limit);
		}
		return $this->get(NULL, $single);
	}
	
	function fetch($select = "*", $where = "", $order = "id", $by = "DESC", $start = -1, $limit = 0, $group='')
	{
        $this->db->cache_off();
		$this->db->select($select);
		if($where && $where != "")
		{
			$this->db->where($where, NULL, false);
		}
		if($order && $order != "" && $by && ($by == "DESC" || $by == "ASC" || $by == "RANDOM"))
		{
            $this->db->order_by($order, $by, FALSE);
		}
		if($group && $group != "")
		{
            $this->db->group_by($group);
		}
		if((int)$start >= 0 && $limit && (int)$limit > 0)
		{
			$this->db->limit($limit, $start);
		}
		#Query
		$query = $this->db->get($this->_table_name);
		$result = $query->result_array();
		$query->free_result();
		$this->db->close();
		return $result;
	}
	
	function fetch_join($TableDB, $select = "*", $join, $table, $on, $where = "", $order = "id", $by = "DESC", $start = -1, $limit = 0, $group='', $distinct = false)
	{
        $this->db->cache_off();
		$this->db->select($select);
		if($join && ($join == "INNER" || $join == "LEFT" || $join == "RIGHT") && $table && $table != "" && $on && $on != "")
		{
			$this->db->join($table, $on, $join);
		}
		if($where && $where != "")
		{
			$this->db->where($where, NULL, false);
		}
		if($order && $order != "" && $by && ($by == "DESC" || $by == "ASC"))
		{
            $this->db->order_by($order, $by);
		}
		if($group && $group != "")
		{
            $this->db->group_by($group);
		}
		if((int)$start >= 0 && $limit && (int)$limit > 0)
		{
			$this->db->limit($limit, $start);
		}
		if($distinct && $distinct == true)
		{
			$this->db->distinct();
		}
		#Query
		$query = $this->db->get($TableDB);
		$result = $query->result_array();
		$query->free_result();
		$this->db->close();
		return $result;
	}
	function fetch_join_multi_order($TableDB, $select = "*", $join, $table, $on, $where = "", $order = "", $start = -1, $limit = 0, $group='', $distinct = false)
	{
        $this->db->cache_off();
		$this->db->select($select);
		if($join && ($join == "INNER" || $join == "LEFT" || $join == "RIGHT") && $table && $table != "" && $on && $on != "")
		{
			$this->db->join($table, $on, $join);
		}
		if($where && $where != "")
		{
			$this->db->where($where, NULL, false);
		}
		if($order && $order != "")
		{
            $this->db->order_by($order);
		}
		if($group && $group != "")
		{
            $this->db->group_by($group);
		}
		if((int)$start >= 0 && $limit && (int)$limit > 0)
		{
			$this->db->limit($limit, $start);
		}
		if($distinct && $distinct == true)
		{
			$this->db->distinct();
		}
		#Query
		$query = $this->db->get($TableDB);
		$result = $query->result_array();
		$query->free_result();
		$this->db->close();
		return $result;
	}
	
	function fetch_join_muti($TableDB, $select = "*", $join, $table, $on, $join1='', $table1='', $on1='', $join2='', $table2='', $on2='', $where = "", $order = "id", $by = "DESC", $start = -1, $limit = 0, $group='', $distinct = false)
	{
        $this->db->cache_off();
		$this->db->select($select);
		if($join && ($join == "INNER" || $join == "LEFT" || $join == "RIGHT") && $table && $table != "" && $on && $on != "")
		{
			$this->db->join($table, $on, $join);
		}
		if($table1 != '')
		{
			//var_dump($on1);die();
			$this->db->join($table1, $on1, $join1);
		}
		if($table2 != '')
		{
			$this->db->join($table2, $on2, $join2);
		}
		if($where && $where != "")
		{
			$this->db->where($where, NULL, false);
		}
		if($order && $order != "" && $by && ($by == "DESC" || $by == "ASC"))
		{
            $this->db->order_by($order, $by);
		}
		if($group && $group != "")
		{
            $this->db->group_by($group);
		}
		if((int)$start >= 0 && $limit && (int)$limit > 0)
		{
			$this->db->limit($limit, $start);
		}
		if($distinct && $distinct == true)
		{
			$this->db->distinct();
		}
		#Query
		$query = $this->db->get($TableDB);
		$result = $query->result_array();
		$query->free_result();
		$this->db->close();
		return $result;
	}
	
	public function save($data, $id = NULL, $where = NULL){
		$this->db->initialize();
		// Set timestamps
		if ($this->_timestamps == TRUE) {
			$now = date('Y-m-d H:i:s');
			$id || $data['created'] = $now;
			$data['modified'] = $now;
		}
		
		// Insert
		if ($id === NULL) {
			!isset($data[$this->_primary_key]) || $data[$this->_primary_key] = NULL;
			$this->db->set($data);
			$this->db->insert($this->_table_name);
			$id = $this->db->insert_id();
		}
		// Update
		else {
			$filter = $this->_primary_filter;
			$id = $filter($id);
			$this->db->set($data);
			if($where === NULL){$this->db->where($this->_primary_key, $id);}else{$this->db->where($where, $id);}
			$this->db->update($this->_table_name);
		}
		
		return $id;
	}
	
	public function delete($id){
		$filter = $this->_primary_filter;
		$id = $filter($id);
		
		if (!$id) {
			return FALSE;
		}
		$this->db->where($this->_primary_key, $id);
		$this->db->limit(1);
		$this->db->delete($this->_table_name);
	}
	
	public function update($id,$data){
		$this->db->where($this->_primary_key, $id);
		$this->db->update($this->_table_name, $data); 
	}
}