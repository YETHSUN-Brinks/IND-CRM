<?php
$daoFile = "/var/www/html/lms.apexpie.com/Dao/CommonDao.php";
if (file_exists($daoFile)) 
{
	require_once ("/var/www/html/lms.apexpie.com/Dao/CommonDao.php"); //If path not defined the crontab will fail
} 
else 
{
	include 'pathManager.php';
	require_once ($path."Dao/CommonDao.php");
}

require_once ("BaseManager.php");
require_once ("CryptedPassword.inc.php");

class CommonManager extends BaseManager
{
	public function RemoveSpecialChar($string="")
	{
		try
		{
			$objExaminationDao = new CommonDao();
			return  $objExaminationDao->RemoveSpecialChar($string);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
}
?>
