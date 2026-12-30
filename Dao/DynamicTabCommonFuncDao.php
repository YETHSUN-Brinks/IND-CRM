<?php
include 'pathDao.php';
require_once ("BaseDao.php");
class DynamicTabCommonFuncDao extends BaseDao
{
	private $dbConn;
	private $objDynamicTabCommonFuncManager;

	function __construct()
	{
		$this->objDynamicTabCommonFuncManager = new DynamicTabCommonFuncManager();
	}
	
	
	



}
?>	

