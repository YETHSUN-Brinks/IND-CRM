<?php
include 'pathManager.php';
require_once ($path."Dao/MasterDao.php");
require_once ("BaseManager.php");
require_once ("CryptedPassword.inc.php"); 

class MasterManager extends BaseManager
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
	public function GetDivisionDataBySearch($arrSearch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetDivisionDetailsBySearch($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateDepartment($arrInsertUpdate)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->InsertUpdateDepartments($arrInsertUpdate);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetDepartmentDataBySearch($arrSearch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetDepartmentDetailsBySearch($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function DeleteDepartmentById($arrDelete)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->DeleteDepartmentByIds($arrDelete);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateDesignation($arrInsertUpdate)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->InsertUpdateDesignations($arrInsertUpdate);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetDesignationDataBySearch($arrSearch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetDesignationDetailsBySearch($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function DeleteDesignationById($arrDelete)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->DeleteDesignationByIds($arrDelete);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetDivisionDetails($arrSearch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetDivisionData($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetMasterMenuModuleBtn($arrSwHwTrackSrch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return  $objMasterDao->GetMasterMenuModuleBtnData($arrSwHwTrackSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateUserDetails($arrUserData,$arrModuleMenu)
	{
		try
		{
			//echo '<pre>'; print_r($arrUserData);
			
			$myKey = $this->MakeRandomPass(32);
			$strPassword = $this->MakeRandomPass(8);
			$enPassword = $this->Encrypt($strPassword, $myKey);
			
			//echo '<pre>'; print_r($myKey); 
			//echo '<pre>'; print_r($enPassword); 
			
			$arrUserData['myKey']=$myKey;
			$arrUserData['enPassword']=$enPassword;
			
			$objMasterDao = new MasterDao();
			return  $objMasterDao->InsertUpdateUserData($arrUserData,$arrModuleMenu);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetUserDataBySearch($arrSerch)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			$arrData=$objMasterDao->GetUserDetailsBySearch($arrSerch);
			if($arrSerch['flag']=='ResetPass')
			{
				//echo '<pre>'; print_r($arrData);die;
				if(ApexCount($arrData['arrMasterUserData'])>0)
				{
					foreach($arrData['arrMasterUserData'] as $key=>$val)
					{
						$decPass='';
						if($val->PASSWORD!='' && $val->PASSWORD_KEY!='')
						{
							$decPass=$this->Decrypt($val->PASSWORD, $val->PASSWORD_KEY);
						}
						unset($val->USER_PASSWORD);	
						unset($val->USER_PASSWORD_KEY);	
						$arrData['arrMasterUserData'][$key]->USER_PASSWORD_ORIGINAL=$decPass;
					}
				}
				
			}
			
			return $arrData;
			
			
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function DeleteUser($arrDelData)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->DeleteUserData($arrDelData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateMasterMatrixData($arrInsertUpdate)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->InsertUpdateMasterMatrixDetails($arrInsertUpdate);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetMatrixDataBySearch($arrSearch)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->GetMatrixDetailsBySearch($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateNatureOfContract($arrInsertUpdate)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->InsertUpdateNatureOfContracts($arrInsertUpdate);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetNatureOfContractDataBySearch($arrSrch)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->GetNatureOfContractDetailsBySearch($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function DeleteNatureOfContractById($arrDelete)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->DeleteNatureOfContractByIds($arrDelete);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetCompanyDetailsBySearch($arrSrch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetCompanyDataBySearch($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function InsertUpdateDocument($arrInsertUpdate)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->InsertUpdateDocuments($arrInsertUpdate);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetDocumentCategoryDataBySearch($arrSearch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetDocumentCategoryDetailsBySearch($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateInputFields($arrInputFieldsData)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->InsertUpdateInputFieldsInfo($arrInputFieldsData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	
	public function GetInputFieldsData($arrSearch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetInputFieldsDetails($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
    public function DeleteDocumentData($arrDelete)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->DeleteDocumentDetails($arrDelete);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
    public function DeleteInputFieldsById($arrDelete)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->DeleteInputFieldsInfoById($arrDelete);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetModuleDetailByLink($menuLinkUrl)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->GetModuleDetailByLinks($menuLinkUrl);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function CheckUserModulePermission($intModMenuId, $masterUserId)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return  $objMasterDao->CheckUserModulePermissions($intModMenuId, $masterUserId);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetContractMatrixDataBySearch($arrSearch)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->GetContractMatrixDetailsBySearch($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetMasterSettingSearch($arrSearch)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->GetMasterSettingBySearch($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function UpdateMasterDetails($arrSearch)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->UpdateMasterData($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertDirectNotifications($arrSearch)
	{
		try
		{
		
			$objMasterDao = new MasterDao();
			return  $objMasterDao->InsertDirectNotification($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetNotificationUndeliveredData($arrSrch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetNotificationUndeliveredDetails($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function UpdateSelectedNotification($arrData)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->UpdateSelectedNotifications($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function UpdateNotificationStatus($arrData)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->UpdateNotificationsStatus($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
    public function DeleteMatrixById($arrDelete)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->DeleteMatrixByIds($arrDelete);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetCompanyDetailsFromRowBySearch($arrSrch)
	{
		try
		{
			$objMasterDao = new MasterDao();
			return $objMasterDao->GetCompanyDetailsFromRowBySearchs($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
}
?>

