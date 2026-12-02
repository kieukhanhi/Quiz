<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class UserGroup_M extends ESC_Model
{
	
	protected $_table_name = 'users_group';
	protected $_order_by = 'gid';
	protected $_random_or_view = '';
	
	function __construct ()
	{
		parent::__construct();
	}
	
	public function get_group ($group_name)
	{
		return $this->get_by(array( 'code' => $group_name ), '', TRUE);
	}
	
	public function get_in ($group_name)
	{
		return $this->get_by($group_name, '', TRUE);
	}
}