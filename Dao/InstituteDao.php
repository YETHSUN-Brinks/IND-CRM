<?php
include 'pathDao.php';
require_once ("BaseDao.php");
require_once ($path."BL/DynamicTabCommonFuncManager.php");
class InstituteDao extends BaseDao
{
	private $dbConn;
	private $objDynamicTabCommonFuncManager;

	function __construct()
	{
		$this->objDynamicTabCommonFuncManager = new DynamicTabCommonFuncManager();
	}
	
	
}
?>	