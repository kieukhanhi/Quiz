<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Sale_performances_M extends ESC_Model
{
	protected $_table_name = 'sale_performances';
	protected $_order_by = 'id';
	protected $_random_or_view = 'DESC';

	function __construct ()
	{
		parent::__construct();
	}

}