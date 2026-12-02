<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Help_M extends ESC_Model
{
	
	protected $_table_name = 'help';
	protected $_order_by = 'id';
	protected $_random_or_view = '';
	
	function __construct ()
	{
		parent::__construct();
	}
}