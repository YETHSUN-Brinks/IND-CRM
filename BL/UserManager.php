<?php
include 'pathManager.php';
require_once ($path."Dao/UserDao.php");
require_once ("BaseManager.php");
require_once ("CryptedPassword.inc.php"); 

class UserManager extends BaseManager
{
	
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

	public function isSiteAvailible($url)
	{
		if (filter_var($url, FILTER_VALIDATE_URL))
		{
			$curl = curl_init($url);
			curl_setopt_array($curl, [
				CURLOPT_FOLLOWLOCATION => TRUE, /* we need the last redirected url */
				CURLOPT_NOBODY => FALSE, /* we don't need body */
				CURLOPT_HEADER => FALSE, /* we don't need headers */
				CURLOPT_RETURNTRANSFER => TRUE, /* we don't need return transfer */
				CURLOPT_SSL_VERIFYHOST => FALSE, /* we don't need verify host */
				CURLOPT_SSL_VERIFYPEER => FALSE/* we don't need verify peer */
			]);
			/* Get the HTML or whatever is linked in $url. */
			curl_exec($curl);
			$httpCode = curl_getinfo($curl, CURLINFO_EFFECTIVE_URL); /* Try to get the last url */
			$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE); /* Get http status from last url */
			
			//echo "<pre>";print_r(curl_getinfo($curl)); die;
			unset($url);   
			curl_close($curl);
			
			if ($httpCode == 200)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		else
		{
			return false;
		}
	}	
	
	public function GetUserKey($objUser)
	{
		try
		{
			$objUserDao = new UserDao();
			return $objUserDao->GetUserKeyD($objUser);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function LoginUser($arrUserData)
	{
		try
		{
			$arrData=array();
			
			$ApiURL='http://brinksindia.com/BrinksAuthAPI/Api/AuthenticateUser?uid='.$arrUserData['strEmailId'].'&pwd='.$arrUserData['strPassword'].'&GADDays=0&gadchwinval=0';
			
			$CheckURL=$this->isSiteAvailible($ApiURL); //die; patilrm
			
			if($CheckURL)
			{
				$strLoginStatus=json_decode(file_get_contents($ApiURL));
				
				$strStatus=$strLoginStatus->Response[0]->retCode;
				$strStatusMsg=$strLoginStatus->Response[0]->retMessage;
				//echo "<br>P <pre>";print_r($strLoginStatus); die;
				if($strStatus==1 || $strStatus==9)
				{
					$arrMyKey = $this->GetUserKey($arrUserData);
					//echo "<br>A <pre>";print_r($strLoginStatus);
					//echo "<br>B <pre>";print_r($arrMyKey); die;
					if(count($arrMyKey)>0)
					{
						$arrUserData['intUserId']=$arrMyKey[0]->USER_ID;
						$objUserDao = new UserDao();
						$arrData=$objUserDao->ValidateUserLogin($arrUserData);
						
						if($arrData)
						{
							$myKey=$this->MakeRandomPass(32);
							$strPassword = $arrUserData['strPassword'];
							$enPassword = $this->Encrypt($strPassword, $myKey);
							
							$arrUserData['enPassword']=$enPassword;
							$arrUserData['myKey']=$myKey;
							//echo "<pre>";print_r($arrUserData); die;
							$arrPassData=$objUserDao->UpdateUsersPassword($arrUserData);
						}
						
						$arrData['strResMsg']=$strStatusMsg;
						$arrData['strResStatus']=$strStatus;
						
						return $arrData;
					}
					else
					{
						$strStatusMsg="User Not Exist In CRM.";
						return $strStatusMsg;
					}
				}
				else
				{
					return $strStatusMsg;
				}
			}
			else
			{
				$arrMyKey = $this->GetUserKey($arrUserData);
				$arrData=array();
				if(count($arrMyKey)>0)
				{
					$DecPassword = $this->Decrypt($arrMyKey[0]->PASSWORD, $arrMyKey[0]->PASSWORD_KEY);
					if($DecPassword==$arrUserData['strPassword'])
					{
						$arrUserData['intUserId']=$arrMyKey[0]->USER_ID;
						$objUserDao = new UserDao();
						$arrData=$objUserDao->ValidateUserLogin($arrUserData);
						//echo "<pre>";print_r($arrData);die;
						return $arrData;
					}
					else
					{
						return $arrData;
					}
				}
				else
				{
					return $arrData;
				}
			}
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}


	public function GetUserKeyProject($objUser)
	{
		try
		{
			$objUserDao = new UserDao();
			return $objUserDao->GetUserKeyProject($objUser);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function GetCheckUserEmail($arrData)
	{
		try
		{
			$objUserDao = new UserDao();
			return $objUserDao->CheckUserEmailId($arrData);
				
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}



	public function GetInsEmpDetailsByInsId($arrEmpSrchData)
	{
		try
		{
			$objUserDao = new UserDao();
			return $objUserDao->GetInsEmpDataByInsId($arrEmpSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	
	public function GetCRMHomeData($arrSrch)
	{
		try
		{
			$objUserDao = new UserDao();
			return $objUserDao->GetCRMHomeData($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	
	public function GetApprovalList($arrSrch)
	{
		try
		{
			$objUserDao = new UserDao();
			return $objUserDao->GetApprovalList($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}


	

}
?> 

