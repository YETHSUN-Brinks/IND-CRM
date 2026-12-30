<?php
include 'pathManager.php';
require_once ($path."Dao/CRMDao.php");
require_once ("BaseManager.php");
require_once ("CryptedPassword.inc.php"); 

class CRMManager extends BaseManager
{
	
	public function InsertUpdateContractDetails($arrCompanyDetails,$arrContractDetails,$arrMatrixDetails,$arrDocumentDetails)
	{
		try
		{
			$objCRMDao = new CRMDao();
			return $objCRMDao->InsertUpdateContractData($arrCompanyDetails,$arrContractDetails,$arrMatrixDetails,$arrDocumentDetails);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetContractDetailsBySearch($arrSrch)
	{
		try
		{
			$objCRMDao = new CRMDao();
			return $objCRMDao->GetContractDataBySearch($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function UpdateContractInputFields($arrInsertData)
	{
		try
		{
			$objCRMDao = new CRMDao();
			return $objCRMDao->UpdateContractInputField($arrInsertData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function UpdateContractReviewUpdate($arrInsertData)
	{
		try
		{
			$objCRMDao = new CRMDao();
			return $objCRMDao->UpdateContractsReviewUpdate($arrInsertData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetContractConverstionDetails($arrSrch)
	{
		try
		{
			$objCRMDao = new CRMDao();
			return $objCRMDao->GetContractConverstionData($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetContractDBMoreDetails($arrSrch)
	{
		try
		{
			$objCRMDao = new CRMDao();
			return $objCRMDao->GetContractDBMoreData($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
}
?> 

