<?php
$daoFile = "/var/www/html/mafatlaltrack.com/Dao/DynamicTabCommonFuncDao.php";
if (file_exists($daoFile)) 
{
	require_once ("/var/www/html/mafatlaltrack.com/Dao/DynamicTabCommonFuncDao.php");
} 
else 
{
	include 'pathManager.php';
	require_once ($path."Dao/DynamicTabCommonFuncDao.php");
}
require_once ("BaseManager.php");
require_once ("CryptedPassword.inc.php"); 

class DynamicTabCommonFuncManager extends BaseManager
{

	public function DecryptPassword($strData, $myKey)
	{
		$objEncryptManager = new CryptedPassword();
		return $objEncryptManager->LinDecrypt($strData, $myKey);
	}

	public function EncryptPassword($strData, $myKey) 
	{
		$objEncryptManager = new CryptedPassword();
		return $objEncryptManager->LinEncrypt($strData, $myKey);
	}
	
	public function MakeRandomKey($len)
	{
		$objEncryptManager = new CryptedPassword();
		return $objEncryptManager->makeRandomPassword($len);
	}



	private function Encrypt($strData, $myKey)
	{
		$objEncryptManager = new CryptedPassword();
		return $objEncryptManager->LinEncrypt($strData, $myKey);
	}

	private function Decrypt($strData, $myKey)
	{
		$objEncryptManager = new CryptedPassword();
		return $objEncryptManager->LinDecrypt($strData, $myKey);
	}

	private function GeneratePassword($len)
	{
		$objEncryptManager = new CryptedPassword();
		return $objEncryptManager->GetEncryptedPass($len);
	}

	private function MakeRandomPass($len)
	{
		$objEncryptManager = new CryptedPassword();
		return $objEncryptManager->makeRandomPassword($len);
	}
	
	public function ApexCountDao($variable)
	{
		$count = 0;
		if(function_exists("is_countable"))
		{
			if(is_countable($variable))
			{
				$count = count($variable);
			}
		}
		else
		{
			$count = count($variable);
		}
		return $count;
	}


}
?>

