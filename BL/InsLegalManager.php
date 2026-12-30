<?php
include 'pathManager.php';

require_once ($path."Dao/InsLegalDao.php");
require_once ("BaseManager.php");

class InsLegalManager extends BaseManager
{
	public function InsertUpdateCourt($arrData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->InsertUpdCourt($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetCourtData($arrSrch)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetCourtsData($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetDistinctCountry($arrSrch)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetDistinctCountrys($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetDistinctState($arrSrch)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetDistinctStates($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetDistinctDistrict($arrSrch)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetDistinctDistricts($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function DeleteCourtData($arrDelData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->DelCourtData($arrDelData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateAdvocate($arrAdvData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->InsertUpdAdvocateData($arrAdvData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetAdvocateOrgData($arrSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvOrganizationData($arrSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetAdvocateOrgSerchData($arrOgrSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvocateOrgSerchData($arrOgrSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetAdvocateData($arrAdSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvocateDetails($arrAdSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}	
	public function GetAdvOrgDistinctCountry($arrSrch=array())
	{
		try
		{
			//echo '<pre>'; print_r($arrSrch); 
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvOrgDistinctCountrys($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetAdvOrgDistinctState($arrSrch=array())
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvOrgDistinctStates($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetAdvOrgDistinctDistrict($arrSrch=array())
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvOrgDistinctDistricts($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetAdvocateOrgByParentInsId($arrAdSrch=array())
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvocateOrganiztionByParentInsId($arrAdSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function DeleteLegalAdvocateData($arrDelData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->DelLegalAdvocateData($arrDelData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateParties($arrData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->InsertUpdPartiesData($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetAdvocateByParInstituteId($arrAdSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvocateByParInsId($arrAdSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateCaseData($arrData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->InsertUpdCaseData($arrData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetPartiesData($arrSearch)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetPartyData($arrSearch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetLegalCasesData($arrSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetLegalCaseData($arrSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetCaseHearingDataByInsId($arrCseHearData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetCaseHearingsDataByInsId($arrCseHearData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateHearingData($arrInsertHearingData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->InsertUpdHearingData($arrInsertHearingData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertUpdateInstCaseBill($arrBillData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->InsertUpdInstCaseBill($arrBillData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetAdvocateBillingPaymentId($arrSrchBillPayData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvocateBillingsPaymentId($arrSrchBillPayData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetAdvocateFeeDetails($arrSrchBillPayData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetAdvocateFeeData($arrSrchBillPayData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function InsertPayInstAdvocateFee($arrInstAdvocatePayBill)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->InsertPayInstAdvocateFees($arrInstAdvocatePayBill);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetDistinctYearFromBilling()
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetDistinctYearsFromBilling();
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function GetBillingWisePaymentByInsIdYrInvoice($arrSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetBillingWisePaymentsByInsIdYrInvoice($arrSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetPaymentByInsIdYrInvoice($arrBillSrchPay)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetPaymentsByInsIdYrInvoice($arrBillSrchPay);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	public function DeleteLegalPartyData($arrDelData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->DelLegalPartyData($arrDelData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function DeleteHearingByHearingIdCaseIdInsId($arrCHdelData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->DeleteHearingByHearingIdCaseIdInsId($arrCHdelData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function DeleteBill($arrInstAdvocatePayBill)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->DeleteBill($arrInstAdvocatePayBill);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}
	
	public function GetLegalHomeData($arrSrch)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetLegalHomeData($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function GetUsersData($arrSrch)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetUsersData($arrSrch);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function DeleteParty($arrDelete)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->DeleteParty($arrDelete);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function DeleteCases($arrDelData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->DeleteCases($arrDelData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function GetLegalCasesNotice($arrSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetLegalCasesNotice($arrSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}


	public function GetPartyInfo($arrSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetPartyInfo($arrSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}

	public function GetTypeOfCases($arrSrchData)
	{
		try
		{
			$objInsLegalDao = new InsLegalDao();
			return $objInsLegalDao->GetTypeOfCases($arrSrchData);
		}
		catch(Exception $e)
		{
			throw $e;
		}
	}


}
?>