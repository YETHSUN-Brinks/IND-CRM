<?php
include 'pathManager.php';
require_once ($path."Dao/SalesDao.php");
require_once ("BaseManager.php");
require_once ("CryptedPassword.inc.php"); 

class SalesManager extends BaseManager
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
	public function GetEnquiryStatus($arrSrch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetEnquiryStatus($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function InsertUpdatesStage($arrData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->InsertUpdateStage($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function DeleteEnquiryStatus($arrDelData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->DeleteEnquiryStatus($arrDelData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetDistinctCountryStateData($arrSrch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetDistinctCountryStateData($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function GetCompanyInformation($arrSearch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetCompanyInformation($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetUserInformation($arrSearch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetUserInformation($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetEnquiryStatsData($arrSearch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetEnquiryStatsData($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function GetDivisionWiseContract($arrSearchData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetDivisionWiseContract($arrSearchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function InsertUpdateSalesLeadsData($arrData,$arrSalesData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->InsertUpdateSalesLeadsData($arrData,$arrSalesData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetSalesLeadsData($arrSearch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetSalesLeadsData($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function DeleteSalesData($arrData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->DeleteSalesData($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function InsertUpdateSalesFollowUp($arrFollowUpData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->InsertUpdateSalesFollowUpData($arrFollowUpData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}


	public function GetSalesFollowupData($arrSearch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetSalesFollowupData($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	
	public function DeleteSalesFollowUpDetails($arrSearch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->DeleteSalesFollowUpDetails($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function GetSalesDBDetails($arrSearch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetSalesDBData($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetSalesPersonForMail($arrSrch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetSalesPersonDetails($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function UpdateStatusOfEnquiry($arrData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->UpdateStatusOfEnquiry($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetEmployeeForLead($arrSrch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetEmployeeForLead($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	
	public function InsertUpdatesSalesApproverStage($arrData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->InsertUpdatesSalesApproverStage($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetStageData($arrSrch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetStageData($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function DeleteStage($arrDelData)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->DeleteStage($arrDelData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function GetFromWhichStageAddedEnquiry($arrSearch)
	{
		try
		{
			$objSalesDao = new SalesDao();
			return $objSalesDao->GetFromWhichStageAddedEnquiry($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	

}
?>

