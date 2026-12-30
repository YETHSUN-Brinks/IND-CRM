<?php
include 'pathDao.php';
require_once ($path."BL/DynamicTabCommonFuncManager.php");
require_once ("BaseDao.php");
class InsLegalDao extends BaseDao
{
	private $dbConn;
	private $objDynamicTabCommonFuncManager;

	function __construct()
	{
		$this->objDynamicTabCommonFuncManager = new DynamicTabCommonFuncManager();
	}
	public function InsertUpdCourt($arrData)
	{
		try
		{	
			$this->dbConn = parent::BeginTransaction();
			if($this->objDynamicTabCommonFuncManager->ApexCountDao($arrData)>0)
			{
				if($arrData['intLegalCourtId']!='')
				{
					$intLegalCourtId=$arrData['intLegalCourtId'];
					
					$strQuery="UPDATE tbl_legal_court SET 
					court_name='".$arrData['strCourtName']."', 
					court_type='".$arrData['strCourtType']."',
					country='".$arrData['strCountryName']."',
					state='".$arrData['strStateName']."', 
					district='".$arrData['strDistrictName']."',
					court_address='".$arrData['strCourtAddress']."'
					WHERE legal_court_id='".$intLegalCourtId."'";
					$intLegalCourtRetId = parent::insert($strQuery, false,$this->dbConn);
				}
				else
				{
					$strQuery="INSERT tbl_legal_court(court_name, court_type, country, state, district, court_address) 
					Values('".$arrData['strCourtName']."', '".$arrData['strCourtType']."', '".$arrData['strCountryName']."', '".$arrData['strStateName']."',
					'".$arrData['strDistrictName']."', '".$arrData['strCourtAddress']."')";
					$intLegalCourtId = parent::insert($strQuery, false,$this->dbConn);
				}		
			}
			parent::EndTransaction($this->dbConn);	
			return $intLegalCourtId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetCourtsData($arrSrch)
	{
		try
		{	
			$intLegalCourtId=$arrSrch['intLegalCourtId'];
			$strCourtName=$arrSrch['strCourtName'];
				
			$strLegalCourtIdWhereClause='';
			$strStrCourtNameWhereClause='';
			
			if($intLegalCourtId!='')
				$strLegalCourtIdWhereClause=" AND legal_court_id='".$intLegalCourtId."'";
		
			if($strCourtName!='')
				$strStrCourtNameWhereClause=" AND court_name='".$strCourtName."'";
				
			$strQuery="SELECT * FROM tbl_legal_court where legal_court_id>0".$strLegalCourtIdWhereClause.$strStrCourtNameWhereClause;
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function GetDistinctCountrys($arrSrch)
	{
		try
		{	
			$strQuery="SELECT DISTINCT(country) FROM tbl_legal_court";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function GetDistinctStates($arrSrch)
	{
		try
		{	
			$strQuery="SELECT DISTINCT(state) FROM tbl_legal_court";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function GetDistinctDistricts($arrSrch)
	{
		try
		{	
			$strQuery="SELECT DISTINCT(district) FROM tbl_legal_court";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function DelCourtData($arrDelData)
	{
		try		
		{
			$intLegalCourtId=$arrDelData['intLegalCourtId'];
			$strQuery="DELETE FROM tbl_legal_court WHERE legal_court_id='".$intLegalCourtId."'";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::execute($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function InsertUpdAdvocateData($arrAdvData)
	{
		
		try
		{	
			//echo "<pre>";print_r($arrAdvData);die;
			$this->dbConn = parent::BeginTransaction();
			if($arrAdvData['strAdvocateOrg']>0)
			{
				$intLegalAdvoOrgcateId = $arrAdvData['strAdvocateOrg'];
				$strAdvOrgQuery="UPDATE tbl_legal_advocate_org SET 
				advocate_office_name='".$arrAdvData['strAdOfficeName']."',
				advocate_office_country='".$arrAdvData['strCountryName']."',
				advocate_office_state='".$arrAdvData['strStateName']."',
				advocate_office_district='".$arrAdvData['strDistrictName']."',
				advocate_office_address='".$arrAdvData['txtAdOfficeAddress']."',
				advocate_office_email='".$arrAdvData['strOfficeEmail']."',
				advocate_office_ph_no='".$arrAdvData['strOfficePhoneNo']."',
				advocate_office_gst_no='".$arrAdvData['strOfficeGstNo']."',
				advocate_office_pan_no='".$arrAdvData['strOfficePanNo']."'
				WHERE legal_advocate_org_id='".$arrAdvData['strAdvocateOrg']."'  ";	
				
				//echo '<pre>1='; print_r($strAdvOrgQuery); 
				
				parent::insert($strAdvOrgQuery, false,$this->dbConn);
			}
			else
			{
				$strAdvOrgQuery="INSERT tbl_legal_advocate_org(
				advocate_office_name,
				advocate_office_country,
				advocate_office_state,
				advocate_office_district,
				advocate_office_address,
				advocate_office_email,
				advocate_office_ph_no,
				advocate_office_gst_no,
				advocate_office_pan_no) 
				Values(
				'".$arrAdvData['strAdOfficeName']."',
				'".$arrAdvData['strCountryName']."',
				'".$arrAdvData['strStateName']."',
				'".$arrAdvData['strDistrictName']."',
				'".$arrAdvData['txtAdOfficeAddress']."',
				'".$arrAdvData['strOfficeEmail']."',
				'".$arrAdvData['strOfficePhoneNo']."',
				'".$arrAdvData['strOfficeGstNo']."',
				'".$arrAdvData['strOfficePanNo']."')";
				//echo '<pre>2='; print_r($strAdvOrgQuery); 
				$intLegalAdvoOrgcateId = parent::insert($strAdvOrgQuery, false,$this->dbConn);
			}
			
			
				
			
			if($arrAdvData['intLegalAdvocateId']>0 && $intLegalAdvoOrgcateId>0)
			{
				$intLegalAdvocateId = $arrAdvData['intLegalAdvocateId'];
				$strUpdateQuery="UPDATE tbl_legal_advocate SET 
				advocate_name='".$arrAdvData['strAdvoName']."', 
				advocate_qualification='".$arrAdvData['strAdvoQualifi']."',
				advocate_address='".$arrAdvData['strAdvocateAdd']."',
				advocate_email	='".$arrAdvData['strEmail']."', 
				advocate_ph_no='".$arrAdvData['strPhoneNumber']."',
				legal_advocate_org_id='".$intLegalAdvoOrgcateId."'
				WHERE legal_advocate_id='".$intLegalAdvocateId."'";
				//echo '<pre>3='; print_r($strUpdateQuery); 
				
				parent::insert($strUpdateQuery, false,$this->dbConn);	
			}
			else
			{
				$strAdvQuery="INSERT tbl_legal_advocate(
				legal_advocate_org_id,
				advocate_name,
				advocate_qualification,
				advocate_address,
				advocate_email,
				advocate_ph_no) 
				Values(
				'".$intLegalAdvoOrgcateId."',
				'".$arrAdvData['strAdvoName']."',
				'".$arrAdvData['strAdvoQualifi']."',
				'".$arrAdvData['strAdvocateAdd']."',
				'".$arrAdvData['strEmail']."',
				'".$arrAdvData['strPhoneNumber']."')";
				//echo '<pre>4='; print_r($strAdvQuery); 
				$intLegalAdvocateId = parent::insert($strAdvQuery, false,$this->dbConn);
			}
								
			parent::EndTransaction($this->dbConn);
			
		   return $intLegalAdvocateId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	
	public function GetAdvOrganizationData($arrSrchData)
	{
		try
		{	
			$arrRet=array();
			$intAdvocateId=$arrSrchData['intAdvocateId'];
			$intLegalAdvocateOrgId=$arrSrchData['intOrgaId'];
			
			$strAdvoCateIdWhereClause='';
			$strLegalAdvocateOrgIdWhereClause='';
			if($intLegalAdvocateOrgId!='')
			{
				$strLegalAdvocateOrgIdWhereClause=" AND lao.legal_advocate_org_id='".$intLegalAdvocateOrgId."'";
			}
			
			if($intAdvocateId!='')
				$strLegalAdvocateIdWhereClause=" AND la.legal_advocate_id='".$intAdvocateId."'";
				
			$strQuery = "SELECT lao.*
			FROM tbl_legal_advocate_org lao
			WHERE lao.legal_advocate_org_id>0".$strLegalAdvocateOrgIdWhereClause;
			//echo "<pre>"; print_r($strQuery);
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn); 
			
			if($arrSrchData['strFlagSerch']=="OrgaWise")
			{
				if($this->objDynamicTabCommonFuncManager->ApexCountDao($arrData)>0)
				{
					foreach($arrData as $data)
					{
						if($data->LEGAL_ADVOCATE_ORG_ID!='' && !empty($data->ADVOCATE_OFFICE_NAME))
						{
							$strAdvOrgNameId=$data->ADVOCATE_OFFICE_NAME."@_@".$data->LEGAL_ADVOCATE_ORG_ID;
						}
						else
						{
							$strAdvOrgNameId="All ";
						}
						$arrRet[$strAdvOrgNameId][]=$data;
					}
				}
			}
			else
			{
				$arrRet=$arrData;
			}
			return $arrRet;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}	
	}
	
	public function GetAdvocateOrgSerchData($arrOgrSrchData)
	{
		try
		{	
			$strQuery = "SELECT advocate_office_name,legal_advocate_org_id 
			FROM tbl_legal_advocate_org  WHERE legal_advocate_org_id>0";
			//echo "<pre>"; print_r($strQuery);die;
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			//echo "<pre>"; print_r($arrData);
			parent::EndTransaction($this->dbConn); 
						
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}	
	}
	
	public function GetAdvocateDetails($arrAdSrchData)
	{
		try
		{	
			//echo "<pre>";print_r($arrAdSrchData);		
			if($arrAdSrchData['intAdvOrgId']!='')
			{
				$strLegalAdvocateOrgIdWhereClause=" AND lao.legal_advocate_org_id='".$arrAdSrchData['intAdvOrgId']."'";
			}	
			if($arrAdSrchData['intAdvocateId']!='')
			{
				$strLegalAdvocateIdWhereClause=" AND la.legal_advocate_id='".$arrAdSrchData['intAdvocateId']."'";
			}
			
			$strQuery = "SELECT la.*,lao.advocate_office_name,lao.advocate_office_country,lao.advocate_office_state,
			lao.advocate_office_district,lao.advocate_office_address,lao.advocate_office_email,lao.advocate_office_ph_no,
			lao.advocate_office_gst_no,lao.advocate_office_pan_no
			FROM tbl_legal_advocate la 
			LEFT JOIN tbl_legal_advocate_org lao ON la.legal_advocate_org_id=lao.legal_advocate_org_id
			WHERE la.legal_advocate_id>0".$strLegalAdvocateOrgIdWhereClause.$strLegalAdvocateIdWhereClause.
			" ORDER BY la.legal_advocate_id";
			
			//echo "<pre>"; print_r($strQuery);
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);			
			parent::EndTransaction($this->dbConn); 
			
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}	
	}
	
	public function GetAdvOrgDistinctCountrys($arrSrch)
	{
		try
		{	
		
			
			if($arrSrch['flag']=='Party_ORG')
				$strQuery="SELECT DISTINCT(organization_country) as advocate_office_country FROM tbl_legal_party where organization_country!='' ";
			elseif($arrSrch['flag']=='Party_IND')
				$strQuery="SELECT DISTINCT(individual_country) as advocate_office_country FROM tbl_legal_party where individual_country!='' ";
			else
				$strQuery="SELECT DISTINCT(advocate_office_country) as advocate_office_country FROM tbl_legal_advocate_org where advocate_office_country!='' ";	
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function GetAdvOrgDistinctStates($arrSrch)
	{
		try
		{	
			if($arrSrch['flag']=='Party_ORG')
				$strQuery="SELECT DISTINCT(organization_state) as advocate_office_state FROM tbl_legal_party  where organization_state!='' ";
			elseif($arrSrch['flag']=='Party_IND')
				$strQuery="SELECT DISTINCT(individual_state) as advocate_office_state FROM tbl_legal_party where individual_state!='' ";
			else	
				$strQuery="SELECT DISTINCT(advocate_office_state) as advocate_office_state FROM tbl_legal_advocate_org where advocate_office_state!='' ";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function GetAdvOrgDistinctDistricts($arrSrch)
	{
		try
		{	
			if($arrSrch['flag']=='Party_ORG')
				$strQuery="SELECT DISTINCT(organization_district) as advocate_office_district FROM tbl_legal_party where organization_district!=''  ";
			elseif($arrSrch['flag']=='Party_IND')
				$strQuery="SELECT DISTINCT(individual_district) as advocate_office_district FROM tbl_legal_party where individual_district!='' ";
			else	
			$strQuery="SELECT DISTINCT(advocate_office_district) FROM tbl_legal_advocate_org where advocate_office_district!='' ";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function GetAdvocateOrganiztionByParentInsId($arrAdSrch=array())
	{	
		try
		{	
			$intLegalPartyId=$arrAdSrch['intLegalPartyId'];
			$strQuery="SELECT * FROM tbl_legal_advocate_org WHERE legal_advocate_org_id='".$intLegalPartyId."'";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function DelLegalAdvocateData($arrDelData)
	{
		try		
		{
			$intLegalAdvocateId=$arrDelData['intAdvocateId'];
			echo $strQuery="DELETE FROM tbl_legal_advocate WHERE legal_advocate_id='".$intLegalAdvocateId."'";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::execute($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function InsertUpdPartiesData($arrData)
	{
		//echo "<pre>"; print_r($arrData);die;
		try
		{	
			$this->dbConn = parent::BeginTransaction();
			if($this->objDynamicTabCommonFuncManager->ApexCountDao($arrData)>0)
			{
				foreach($arrData as $val)
				{
					if($val['intLegalPartyId']!='')
					{
						$intLegalPartyId=$val['intLegalPartyId'];
						
						$strQuery="UPDATE tbl_legal_party SET 
						[user_id]='".$val['intUserId']."',
						organization_name='".$val['strOrgName']."',
						organization_country='".$val['strOrgCountryName']."',
						organization_state='".$val['strOrgStateName']."', 
						organization_district='".$val['strOrgDistrictName']."',
						organization_address='".$val['txtOrgAddress']."',
						organization_email='".$val['strOrgEmail']."',
						organization_ph_no='".$val['orgPhoneNum']."', 
						organization_contact_person_name='".$val['strOrgContactPersonName']."',
						organization_contact_person_designation='".$val['strOrgContactPersonDesignation']."',
						organization_contact_person_email='".$val['strOrgContactPersonEmail']."',
						organization_contact_person_ph_no='".$val['strOrgContactPersonPhone']."', 
						individual_contact_person_name='".$val['strIndiviContactPersonName']."',
						individual_country='".$val['strIndiviCountryName']."',
						individual_state='".$val['strIndiviStateName']."',
						individual_district='".$val['strIndiviDistrictName']."', 
						individual_address='".$val['txtIndiviAddress']."',
						individual_email='".$val['strIndiviContactPersonEmail']."',
						individual_ph_no='".$val['strIndividualPhone']."'
						WHERE legal_party_id='".$intLegalPartyId."'";
						//echo "<pre>"; print_r($strQuery); die;
						$strQuery = str_replace("''", 'NULL', $strQuery);
						$intLegalPartyRetId = parent::insert($strQuery, false,$this->dbConn);
					}
					else
					{
						
						$strQuery="INSERT INTO tbl_legal_party (party_type,[user_id], organization_name,
						organization_country, organization_state, organization_district, organization_address, 																							                        organization_email, organization_ph_no,organization_contact_person_name,
						organization_contact_person_designation, organization_contact_person_email,                        organization_contact_person_ph_no,individual_contact_person_name, individual_country, 
						individual_state,individual_district, individual_address, individual_email, individual_ph_no) 

						Values('".$val['strPartyType']."',
						'".$val['intUserId']."', 
						'".$val['strOrgName']."',
						'".$val['strOrgCountryName']."', 
						'".$val['strOrgStateName']."', 
						'".$val['strOrgDistrictName']."', 
						'".$val['txtOrgAddress']."',
						'".$val['strOrgEmail']."',
						'".$val['orgPhoneNum']."',
						'".$val['strOrgContactPersonName']."',
						'".$val['strOrgContactPersonDesignation']."',
						'".$val['strOrgContactPersonEmail']."',
						'".$val['strOrgContactPersonPhone']."', 
						'".$val['strIndiviContactPersonName']."',
						'".$val['strIndiviCountryName']."',
						'".$val['strIndiviStateName']."', 
						'".$val['strIndiviDistrictName']."', 
						'".$val['txtIndiviAddress']."',
						'".$val['strIndiviContactPersonEmail']."',
						'".$val['strIndividualPhone']."')";
						
						//echo "<pre>"; print_r($strQuery);
						$strQuery = str_replace("'NULL'", 'NULL', $strQuery);
						$strQuery = str_replace("''", 'NULL', $strQuery);
						$intLegalPartyId = parent::insert($strQuery, false,$this->dbConn);
						
					   //echo "<pre>"; print_r($intLegalPartyId);die;

					}
				}			
			}
			parent::EndTransaction($this->dbConn);	
			return $intLegalPartyId;
		}
		
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetPartyData($arrSearch)
	{
		try
		{	
			$arrPartype=array();
		   //echo "<pre>";print_r($arrSearch);
			$strPartyType=$arrSearch['strPartyType'];
			$intLegalPartyId=$arrSearch['intLegalPartyId'];
			$flag=$arrSearch['flag'];
			
			
			$strPartyTypeWhereClause='';
			$strLegalPartyIdWhereClause='';
			if($strPartyType!='')
				$strPartyTypeWhereClause=" AND tlp.party_type='".$strPartyType."'";

			if($intLegalPartyId>0)
				$strLegalPartyIdWhereClause=" AND tlp.legal_party_id='".$intLegalPartyId."'";
			
				
			
						
			$strQuery = "SELECT tlp.*,u.user_name
			FROM tbl_legal_party tlp
			LEFT JOIN users u ON tlp.user_id = u.user_id
			WHERE tlp.legal_party_id>0".$strPartyTypeWhereClause.$strLegalPartyIdWhereClause;
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn); 
		
			if($flag=='Edit')
				return $arrData;
		
			$arrPartype=array();
			if(ApexCount($arrData)>0)			
			{
				foreach($arrData as $arrDataVal)
				{
					$arrPartype[$arrDataVal->PARTY_TYPE][]=$arrDataVal;
					
				}
			}			
					
			return $arrPartype;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}	
	}
	
	public function GetUsersData($arrSrch)
	{
		try
		{	
		
		   //echo "<pre>";print_r($arrSearch);
			
			$strQuery = "SELECT * FROM users WHERE user_id>0";
			
		    //echo "<pre>"; print_r($strQuery);
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			//echo "<pre>"; print_r($arrData);die;
			parent::EndTransaction($this->dbConn); 
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}	
	}
	
	
	public function GetAdvocateByParInsId($arrAdSrchData)
	{
		try
		{	
			
			$strQuery = "SELECT legal_advocate_id, advocate_name,advocate_email FROM tbl_legal_advocate ";
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			
			parent::EndTransaction($this->dbConn); 
			
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}	
	}
	public function InsertUpdCaseData($arrData)
	{
		try
		{	
		
			$currentDate=date("Y-m-d H:i:s");
			$this->dbConn = parent::BeginTransaction();
			if($this->objDynamicTabCommonFuncManager->ApexCountDao($arrData)>0)
			{
				foreach($arrData as $val)
				{
					if($val['intLegalCaseId']!='')
					{
						$intLegalCaseId=$val['intLegalCaseId'];
						
						$strQuery="UPDATE tbl_legal_case SET 
						case_by='".$val['CaseBy']."',
						legal_advocate_id='".$val['intAdvocateId']."'
						,legal_party_id='".$val['partyType']."',
						legal_party_advocate_org_name='".$val['strLegalPartyOrgName']."',
						legal_party_advocate_name='".$val['strLegalPartyAdvocateName']."',
						legal_party_advocate_email='".$val['strLegalPartyAdvocateEmail']."',
						legal_party_advocate_ph='".$val['intLegalPartyAdvocatePhone']."',
						case_registration_date='".$val['registrationDate']."',
						legal_court_id='".$val['intCourtId']."',
						case_no='".$val['caseNo']."',
						court_department_name='".$val['courtDepartment']."',
						court_unit_name='".$val['courtUnitName']."',
						court_office_name='".$val['courtOfficeName']."',
						court_government='".$val['courtGoverment']."',
						case_title='".$val['caseTitle']."',
						case_details='".$val['strCaseDetails']."',
						case_ins_file_no='".$val['caseFileNo']."',
						case_ins_department_id='".$val['intDepartmentId']."',
						case_ins_responsiable_person_id='".$val['resonableEmployeeId']."',
						case_ins_approve_person1_id='".$val['caseApprovePerson1']."',
						case_ins_approve_person1_status='".$val['statusPerson1']."',
						case_ins_approve_person1_action_date='".$val['dateApprovePerson1']."',
						case_ins_approve_person2_id='".$val['caseApprovePerson2']."',
						case_ins_approve_person2_status='".$val['statusPerson2']."',
						case_ins_approve_person2_action_date='".$val['dateApprovePerson2']."',
						case_scan_doc_ext='".$val['ext']."',
						last_update_date='".$currentDate."',
						[status]='".$val['strStatus']."',
						[name_of_authority]='".$val['name_of_authority']."',
						[case_type]='".$val['caseType']."',
						[type_of_cases]='".$val['type_of_cases']."',
						[sub_type_of_cases]='".$val['sub_type_of_cases']."',
						[compalain]='".$val['compalain']."',
						[opponent]='".$val['opponent']."',
						[incident_date]='".$val['incident_date']."',
						[complaint_date]='".$val['complaint_date']."',
						[response_due_date]='".$val['response_due_date']."',
						[place]='".$val['place']."',
						[region]='".$val['region']."',
						[agreement]='".$val['agreement']."',
						[liability]='".$val['liability']."',
						[department_responsible_id]='".$val['department_responsible_id']."',
						[Comments]='".$val['Comments']."'
						WHERE legal_case_id='".$intLegalCaseId."'";
						//echo '<pre>'; print_r($strQuery);die;
						
						$intLegalCaseRetId = parent::execute($strQuery, false,$this->dbConn);
						//echo "<pre>"; print_r($strQuery);die; arrNotice
					}
					else
					{
						$strQuery="INSERT INTO tbl_legal_case(
						case_by,
						legal_advocate_id,
						legal_party_id,
						legal_party_advocate_org_name,
						legal_party_advocate_name,
						legal_party_advocate_email, 
						legal_party_advocate_ph,
						case_registration_date,
						legal_court_id,
						case_no, 
						court_department_name,  
						court_unit_name,
						court_office_name,
						court_government, 
						case_title, 
						case_details, 
						case_ins_file_no, 
						case_ins_responsiable_person_id,
						case_ins_approve_person1_id, 
						case_ins_approve_person1_status, 
						case_ins_approve_person1_action_date,
						case_ins_approve_person2_id,
						case_ins_approve_person2_status,
						case_ins_approve_person2_action_date,
						case_scan_doc_ext,
						created_by,
						entry_date,
						last_update_date,
						[status],
						[name_of_authority],
						[case_type]
						,[type_of_cases]
						,[sub_type_of_cases]
						,[compalain]
						,[opponent]
						,[incident_date]
						,[complaint_date]
						,[response_due_date]
						,[place]
						,[region]
						,[agreement]
						,[liability]
						,[department_responsible_id]
						,[Comments]
						)
						VALUES (
						'".$val['CaseBy']."',
						'".$val['intAdvocateId']."',
						'".$val['partyType']."',
						'".$val['strLegalPartyOrgName']."',
						'".$val['strLegalPartyAdvocateName']."',
						'".$val['strLegalPartyAdvocateEmail']."',
						'".$val['intLegalPartyAdvocatePhone']."',
						'".$val['registrationDate']."',
						'".$val['intCourtId']."',
						'".$val['caseNo']."',
						'".$val['courtDepartment']."',
						'".$val['courtUnitName']."',
						'".$val['courtOfficeName']."',
						'".$val['courtGoverment']."',
						'".$val['caseTitle']."',
						'".$val['strCaseDetails']."',
						'".$val['caseFileNo']."',
						'".$val['resonableEmployeeId']."',
						'".$val['caseApprovePerson1']."',
						'".$val['statusPerson1']."',
						'".$val['dateApprovePerson1']."',
						'".$val['caseApprovePerson2']."',
						'".$val['statusPerson2']."',
						'".$val['dateApprovePerson2']."',
						'".$val['ext']."',
						'".$val['intUserId']."',
						'".$currentDate."',
						'".$currentDate."',
						'".$val['strStatus']."',
						'".$val['name_of_authority']."',
						'".$val['caseType']."',
						'".$val['type_of_cases']."',
						'".$val['sub_type_of_cases']."',
						'".$val['compalain']."',
						'".$val['opponent']."',
						'".$val['incident_date']."',
						'".$val['complaint_date']."',
						'".$val['response_due_date']."',
						'".$val['place']."',
						'".$val['region']."',
						'".$val['agreement']."',
						'".$val['liability']."',
						'".$val['department_responsible_id']."',
						'".$val['Comments']."'
						)";
						

						$strQuery = str_replace("'NULL'", 'NULL', $strQuery);
						
						//echo '<pre>'; print_r($strQuery);die;
						$intLegalCaseId = parent::insert($strQuery, false,$this->dbConn);
					}
					
					if($intLegalCaseId>0)
					{	
						$arrNotice=$val['arrNotice'];
						if(ApexCount($arrNotice)>0)
						{
							foreach($arrNotice as $vales)
							{
								if($vales['reply_id']>0)
								{
									$strQuery=" UPDATE [tbl_case_notice_reply] SET
										[reply]='".$vales['reply']."',
										[under_section_act]='".$vales['under_section_act']."',
										[date_of_reply]='".$vales['date_of_reply']."',
										[period_of_days_replied]='".$vales['period_of_days_replied']."',
										[doc_ext]='".$vales['doc_ext']."'
										,[amt_involved]='".$vales['amount_involved']."'
										,[case_id]='".$vales['case_id']."'
										,[provision_made]='".$vales['provision_made']."'
										WHERE reply_id='".$vales['reply_id']."' ";
									//echo '<pre>'; print_r($strQuery);
									parent::insert($strQuery, false,$this->dbConn);
									$intNoticeId =$vales['reply_id'];	
								}
								else
								{
									$strQuery="INSERT INTO  [tbl_case_notice_reply]
									([reply]
									,[under_section_act]
									,[date_of_reply]
									,[period_of_days_replied]
									,[doc_ext]
									,[legal_case_id]
									,[amt_involved]
									,[case_id]
									,[provision_made]
									)
									VALUES(
										'".$vales['reply']."',
										'".$vales['under_section_act']."',
										'".$vales['date_of_reply']."',
										'".$vales['period_of_days_replied']."',
										'".$vales['doc_ext']."',
										'".$intLegalCaseId."',
										'".$vales['amount_involved']."',
										'".$vales['case_id']."',
										'".$vales['provision_made']."'
									)";
									
									//echo '<pre>'; print_r($strQuery);
									$intNoticeId = parent::insert($strQuery, false,$this->dbConn);
								}
								
								
								if($intNoticeId>0)
								{
									$filePathNotice=LEGAL_CASE_NOTICE;
									
									if(!file_exists($filePathNotice))
									{	
										mkdir($filePathNotice, 0777, true);
									}
									
									$target_file = LEGAL_CASE_NOTICE.$intNoticeId.'.'.$vales['doc_ext']; 
									
									move_uploaded_file($vales['doc_ext_temp'],$target_file);
								}
								
							}
						}
						
					}
					
				}			
			}
			
			parent::EndTransaction($this->dbConn);	
			return $intLegalCaseId;
		}
		catch(ADODB_Exception $ae)
		{
			parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetLegalCaseData($arrSrchData)
	{
		try
		{	
			$intLegalCaseId=$arrSrchData['intLegalCaseId'];
			
			$strInstituteIdWhereClause='';
			$strLegalCaseIdWhereClause='';
			
			
			if($intLegalCaseId!='')
			{
				$strLegalCaseIdIdWhereClause=" AND tlg.legal_case_id='".$intLegalCaseId."' ";
			}
			
			$statusWhereClause="";
			if($arrSrchData['status']!='')
				$statusWhereClause=" AND  [status]='".$arrSrchData['status']."' "; 
				
			$caseNoWhereClause="";
			if($arrSrchData['CaseNo']!='')
				$caseNoWhereClause=" AND  [case_no]='".$arrSrchData['CaseNo']."' ";
				
				
			$courtNameWhereClause="";
			if($arrSrchData['courtName']!='')
				$courtNameWhereClause=" AND  tlc.court_name='".$arrSrchData['courtName']."' ";
	
			$yearWhereClause="";
			if($arrSrchData['year']!='')
				$yearWhereClause=" AND  YEAR(tlg.case_registration_date)='".$arrSrchData['year']."' ";

			
			$intEmployeeId=$arrSrchData['intEmployeeId'];
			$dueDate=$arrSrchData['dueDate'];
			$caseType=$arrSrchData['caseType'];
			$CaseBy=$arrSrchData['CaseBy'];
			
			
			
			$intEmployeeIdWhereClause='';
			if($intEmployeeId!='')
				$intEmployeeIdWhereClause=" AND tlg.case_ins_responsiable_person_id='".$intEmployeeId."' ";
				
			$dueDateWhereClause='';
			if($dueDate!='')
				$dueDateWhereClause=" AND (convert(VARCHAR, case_registration_date,23))='".$dueDate."' ";


			$caseTypeWhereClause='';
			if($caseType!='')
				$caseTypeWhereClause=" AND [case_type]='".$caseType."' ";
	
			$CaseByWhereClause='';
			if($CaseBy!='')
				$CaseByWhereClause=" AND [case_by]='".$CaseBy."'  ";

			
			$strQuery = "SELECT tlg.*,tlc.court_name, tla.advocate_name, alo.legal_advocate_org_id, alo.advocate_office_name,
			tla.advocate_address,tla.advocate_email,tla.advocate_ph_no
			FROM tbl_legal_case tlg
			LEFT JOIN tbl_legal_court tlc ON tlc.legal_court_id=tlg.legal_court_id 
			LEFT JOIN tbl_legal_advocate tla ON tla.legal_advocate_id=tlg.legal_advocate_id 
			LEFT JOIN tbl_legal_advocate_org alo ON alo.legal_advocate_org_id=tla.legal_advocate_org_id 
			WHERE legal_case_id>0 ".$strLegalCaseIdIdWhereClause.$statusWhereClause.$caseNoWhereClause.$courtNameWhereClause.$yearWhereClause.$intEmployeeIdWhereClause.$dueDateWhereClause.$caseTypeWhereClause.$CaseByWhereClause;
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			//echo "<pre>"; print_r($arrData);
			parent::EndTransaction($this->dbConn); 
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}	
	}
	public function GetCaseHearingsDataByInsId($arrCseHearData)
	{	
		try
		{
			$intLegalCaseId=$arrCseHearData['intLegalCaseId'];
			$strLegalCaseIdWhereClause='';
			
			if($intLegalCaseId!='')
			{
				$strLegalCaseIdWhereClause=" AND legal_case_id='".$intLegalCaseId."'";
			}
			
			$strSelectHearingQuery="SELECT legal_case_hearing_history_id,legal_case_hearing_time,legal_case_next_hearing_date,
			legal_case_next_hearing_time,legal_case_hearing_details,legal_case_hearing_scan_doc_ext,legal_case_id,legal_case_hearing_date
			FROM tbl_legal_case_hearing_history 
			WHERE legal_case_hearing_history_id>0 ".$strLegalCaseIdWhereClause.
			" ORDER BY legal_case_hearing_history_id DESC ";
			
			//echo '<pre>'; print_r($strSelectHearingQuery);
			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strSelectHearingQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			
			$strMaxQuery=" select MAX([legal_case_hearing_date]) AS MAX_HEARING_DATE,MAX(legal_case_next_hearing_date)AS MAX_HEARING_DATE_NEXT
			from [tbl_legal_case_hearing_history] 
			where [legal_case_id]='".$intLegalCaseId."' ";
			
			//echo '<pre>'; print_r($strSelectHearingQuery);
			$this->dbConn = parent::BeginTransaction();
			$arrMaxData= parent::executeQuery($strMaxQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			if(ApexCount($arrData)>0)
			{
				$arrData['DateCheck']=array('MAX_HEARING_DATE'=>$arrMaxData[0]->MAX_HEARING_DATE,'MAX_HEARING_DATE_NEXT'=>$arrMaxData[0]->MAX_HEARING_DATE_NEXT);
			}
			
			
			//echo '<pre>'; print_r($arrData); die;
			
			return $arrData;
				
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	} 
	public function InsertUpdHearingData($arrInsertHearingData)
	{	
		try
		{		
			$this->dbConn = parent::BeginTransaction();
			
			if($arrInsertHearingData['intLegalCaseHearingHistroyId']!='')
			{
				$intLegalCaseHearingHistroyId=$arrInsertHearingData['intLegalCaseHearingHistroyId'];
				
				$strUpdateHearingQuery="UPDATE tbl_legal_case_hearing_history SET 
				legal_case_hearing_date='".$arrInsertHearingData['intHearingDate']."',
				legal_case_hearing_time='".$arrInsertHearingData['intHearingTime']."',
				legal_case_next_hearing_date='".$arrInsertHearingData['intNextHearingDate']."',
				legal_case_next_hearing_time='".$arrInsertHearingData['intNextHearingTime']."',
				legal_case_hearing_details='".$arrInsertHearingData['strHearingCaseDetails']."',
				legal_case_hearing_scan_doc_ext='".$arrInsertHearingData['ext']."'
				WHERE legal_case_id='".$arrInsertHearingData['intLegalCaseId']."' 
				AND legal_case_hearing_history_id='".$intLegalCaseHearingHistroyId."'";
				
				
				//echo '<pre>'; print_r($strUpdateHearingQuery);die;
				
				$intLegalCaseHearingHistroyRetId = parent::execute($strUpdateHearingQuery, false,$this->dbConn);
			}
			else
			{	
				$strInsertHearingQuery="INSERT INTO tbl_legal_case_hearing_history (legal_case_id,
				legal_case_hearing_date,legal_case_hearing_time,legal_case_next_hearing_date,legal_case_next_hearing_time,
				legal_case_hearing_details,legal_case_hearing_scan_doc_ext) 
				VALUES('".$arrInsertHearingData['intLegalCaseId']."',
				'".$arrInsertHearingData['intHearingDate']."',
				'".$arrInsertHearingData['intHearingTime']."',
				'".$arrInsertHearingData['intNextHearingDate']."',
				'".$arrInsertHearingData['intNextHearingTime']."',
				'".$arrInsertHearingData['strHearingCaseDetails']."',
				'".$arrInsertHearingData['ext']."')";
				$strInsertHearingQuery = str_replace("'NULL'", 'NULL', $strInsertHearingQuery);
				
				//echo '<pre>'; print_r($strInsertHearingQuery);die;
				$intLegalCaseHearingHistroyId= parent::insert($strInsertHearingQuery, false,$this->dbConn);
			}	
			parent::EndTransaction($this->dbConn);
			return $intLegalCaseHearingHistroyId;
				
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function InsertUpdInstCaseBill($arrBillData)
	{	
		try
		{
		
			$strQuery="INSERT INTO tbl_legal_case_billing(
			legal_case_id, 
			legal_advocate_org_id, 
			legal_case_invoice_no,
			case_bill_date, 
			case_bill_amt, 
			case_bill_tax_amt, 
			case_bill_total_amt)
			VALUES (
			'".$arrBillData['intLegalCaseId']."',
			'".$arrBillData['intLegalAdvocateOrgId']."',
			'".$arrBillData['intCaseInvoiceNo']."',
			'".$arrBillData['intCaseBillDate']."',
			'".$arrBillData['intCaseBillAmount']."',
			'".$arrBillData['intCaseBillTaxAmount']."',
			'".$arrBillData['intCaseBillTotalAmount']."')";
			$this->dbConn = parent::BeginTransaction();
			$strQuery = str_replace("'NULL'", 'NULL', $strQuery);
			$intCaseBillingId= parent::insert($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intCaseBillingId;
				
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}  
	public function GetAdvocateFeeData($arrSrchBillPayData)
	{	
		try
		{
			$intLegalCaseId=$arrSrchBillPayData['intLegalCaseId'];
			$intLegalAdvocateOrgId=$arrSrchBillPayData['intLegalAdvocateOrgId'];
			
			$strQuery="SELECT case_title,case_registration_date,[status],lcb.case_bill_amt,
			lcb.case_bill_tax_amt,lcb.case_bill_total_amt,lcb.legal_case_billing_id,case_bill_date
			FROM tbl_legal_case_billing lcb
			LEFT JOIN tbl_legal_case lc ON lc.legal_case_id=lcb.legal_case_id
			WHERE  lcb.legal_case_id='".$intLegalCaseId."' AND 
			lcb.legal_advocate_org_id='".$intLegalAdvocateOrgId."' group by case_title,case_registration_date,[status],lcb.case_bill_amt,
			lcb.case_bill_tax_amt,lcb.case_bill_total_amt,lcb.legal_case_billing_id,case_bill_date ";
			
			//echo '<pre>'; print_r($strQuery);die;
			
			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
				
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	} 
	
	public function GetAdvocateBillingsPaymentId($arrSrchBillPayData)	
	{	
		try
		{
			$intLegalCaseId=$arrSrchBillPayData['intLegalCaseId'];
			$intLegalIdAdvocateId=$arrSrchBillPayData['intLegalIdAdvocateId'];
			$legalCaseBillingId=$arrSrchBillPayData['legalCaseBillingId'];
			
			$strGetAdvocateFeeById="SELECT LEGAL_CASE_BILLING_ID 
			FROM tbl_legal_case_billing_payment
			WHERE legal_case_id='".$intLegalCaseId."' AND  legal_case_billing_id='".$legalCaseBillingId."' ";
			
			$this->dbConn = parent::BeginTransaction();
			$intlegalCaseBillingId= parent::executeQuery($strGetAdvocateFeeById, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intlegalCaseBillingId;
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	} 
	
	public function InsertPayInstAdvocateFees($arrInstAdvocatePayBill)
	{	
		try
		{		
			$strInsertPayInstAdvocateFeeQuery="INSERT INTO tbl_legal_case_billing_payment(
			legal_case_id,
			legal_advocate_org_id,
			legal_case_billing_id, 
			case_bill_payment_date, 
			case_bill_payment_amt, 
			case_bill_payment_tax_amt,
			case_bill_payment_total_amt, 
			case_bill_payment_mode,
			cheque_no, 
			dd_no,
			bank_id,
			bank_branch_id,
			bank_branch_account_id,
			transaction_no) 
			VALUES(
			'".$arrInstAdvocatePayBill['intLegalCaseId']."',
			'".$arrInstAdvocatePayBill['intLegaladvocateOrgId']."','".$arrInstAdvocatePayBill['intLegalCaseBillingId']."','".$arrInstAdvocatePayBill['intCashDate']."',
			'".$arrInstAdvocatePayBill['intCashAmt']."','".$arrInstAdvocatePayBill['intCashTaxAmt']."','".$arrInstAdvocatePayBill['intCashTotalAmt']."',
			'".$arrInstAdvocatePayBill['strCashBillPaymentMode']."','".$arrInstAdvocatePayBill['intChequeNo']."','".$arrInstAdvocatePayBill['intDDNo']."',
			'".$arrInstAdvocatePayBill['intBankId']."','".$arrInstAdvocatePayBill['intBankBranchId']."','".$arrInstAdvocatePayBill['bankBranchAccountId']."',
			'".$arrInstAdvocatePayBill['TransactionNo']."')";
			$this->dbConn = parent::BeginTransaction();
			$legalCaseBillingPaymentId= parent::insert($strInsertPayInstAdvocateFeeQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $legalCaseBillingPaymentId;
				
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	} 
	public function GetDistinctYearsFromBilling()	
	{	
		try
		{
			$strQuery="SELECT DISTINCT (YEAR(case_bill_date)) AS yr FROM tbl_legal_case_billing ";
			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
				
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	} 
	public function GetBillingWisePaymentsByInsIdYrInvoice($arrSrchData)
	{
		try
		{
			$intYearWhereClause='';
			$strInvoiceNoWhereClause='';
			$intCaseNoWhereClause='';
			$intAdvocateIdWhereClause='';
			$strStatusWhereClause='';
			//echo "<pre>"; print_r($arrSrchData);
			
			$intParentInsId=$arrSrchData['intParentInsId'];
			$intInstituteId=$arrSrchData['intInstituteSrchId'];
			$startYear=$arrSrchData['year'];
			$caseNo=$arrSrchData['CaseNo'];
			$invoiceNo=$arrSrchData['InvoiceNo'];
			$strCaseStatus=$arrSrchData['strCaseStatus'];
			$intAdvocateId=$arrSrchData['intAdvocateId'];
	

			if($startYear!='')
			{
				$intYearWhereClause=" AND (SELECT DISTINCT (YEAR (lcb.case_bill_date)))='".$startYear."' ";
			}
			
			if($invoiceNo!='')
			{
				$strInvoiceNoWhereClause=" AND lcb.legal_case_invoice_no LIKE='%".$invoiceNo."%' ";
			}
			
			if($caseNo!='')
			{
				$intCaseNoWhereClause=" AND lc.case_no='".$caseNo."' ";
			}
			
			if($intAdvocateId!='')
			{
			$intAdvocateIdWhereClause=" AND la.legal_advocate_id='".$intAdvocateId."' ";
			}
			
			if($strCaseStatus!='')
			{
				$strStatusWhereClause=" AND lc.status='".$strCaseStatus."' ";
			}
			
			$strQuery="SELECT lcb.*,lc.case_by,lc.case_no,lc.case_registration_date,lc.[status],lao.advocate_office_address,
			lao.advocate_office_name,lao.advocate_office_ph_no,la.advocate_name,lp.party_type
			FROM tbl_legal_case_billing lcb
			LEFT JOIN tbl_legal_case lc ON lc.legal_case_id=lcb.legal_case_id
			LEFT JOIN tbl_legal_advocate_org lao ON lao.legal_advocate_org_id=lcb.legal_advocate_org_id
			LEFT JOIN tbl_legal_advocate la ON la.legal_advocate_id=lc.legal_advocate_id
			LEFT JOIN tbl_legal_party lp ON lp.legal_party_id=lc.legal_party_id
			WHERE lcb.legal_case_billing_id>0 ".$intYearWhereClause.$strInvoiceNoWhereClause.$intCaseNoWhereClause.$intAdvocateIdWhereClause.$strStatusWhereClause;
			//echo '<pre>'; print_r($strQuery); 
			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			//echo '<pre>'; print_r($arrData); die;
			return $arrData;
				
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	} 
	public function GetPaymentsByInsIdYrInvoice($arrBillSrchPay)
	{	
		try
		{
		
			$intParentInsId=$arrBillSrchPay['intParentInsId'];
			$intInstituteId=$arrBillSrchPay['intInstituteSrchId'];
			$intLegalCaseId=$arrBillSrchPay['intLegalCaseId'];
			$intLegalOrgId=$arrBillSrchPay['intLegalAdvocateOrgId'];
			$intLegalBillingId=$arrBillSrchPay['intLegalCaseBillingId'];
			
			$strQuery="SELECT lcbp.*
			FROM tbl_legal_case_billing_payment lcbp
			WHERE legal_case_id='".$intLegalCaseId."' 
			AND legal_advocate_org_id='".$intLegalOrgId."' AND legal_case_billing_id='".$intLegalBillingId."'";
			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
				
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	} 
	public function DelLegalPartyData($arrDelData)
	{
		try		
		{
			$intLegalPartyId=$arrDelData['intLegalPartyId'];
			$strQuery="DELETE FROM tbl_legal_party WHERE legal_party_id='".$intLegalPartyId."'";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::execute($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function DeleteHearingByHearingIdCaseIdInsId($arrCHdelData)
	{
		try		
		{
			$intHearingId=$arrCHdelData['intHearingId'];
			$intLegalCaseId=$arrCHdelData['intLegalCaseId'];
			
			$strQuery="DELETE FROM tbl_legal_case_hearing_history WHERE legal_case_hearing_history_id='".$intHearingId."' AND  
			legal_case_id='".$intLegalCaseId."'"; 
			
			$this->dbConn = parent::BeginTransaction();
			$intId = parent::execute($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function DeleteBill($arrInstAdvocatePayBill)
	{
		try		
		{
			$legalCaseBillId=$arrInstAdvocatePayBill['legalCaseBillId'];
			
			
			  $strQuery="DELETE FROM tbl_legal_case_billing WHERE legal_case_billing_id='".$legalCaseBillId."' ";
			
			$this->dbConn = parent::BeginTransaction();
			$intId = parent::execute($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function GetLegalHomeData($arrSrch)
	{
		try		
		{
		
			//echo '<pre>'; print_r($arrSrch); die;
			
			$arrTotalCaseData=$arrTotalCourtData=$arrTotalAdvocateData=$arrTotalPartyData=$arrTotalCaseStatusWiseData=$arrTotalCasePartyTypeWiseData=$arrTotalCaseLocationWiseData=$arrTotalCaseAdvocateWiseData=$arrTotalCaseCourtWiseData=$arrTotalHearingPartyTypeWiseData=$arrTotalHearingLocationWiseData=$arrTotalHearingAdvocateWiseData=$arrTotalHearingCourtWiseData=$arrTotalHearingDateWiseData=array();
			if($arrSrch['intUserId']>0)
			{
				
					$currentMonth=date('m');
				
				$strTotalCaseQuery=$strTotalCourtQuery=$strTotalAdvocateQuery=$strTotalPartyQuery=$strTotalCaseStatusWiseQuery=$strTotalCasePartyTypeWiseQuery=$strTotalCaseLocationWiseQuery=$strTotalCaseAdvocateWiseQuery=$strTotalCaseCourtWiseQuery=$strTotalHearingPartyTypeWiseQuery=$strTotalHearingLocationWiseQuery=$strTotalHearingAdvocateWiseQuery=$strTotalHearingCourtWiseQuery=$strTotalHearingDateWiseQuery='';
				
				$strTotalCaseQuery="SELECT COUNT(legal_case_id) TOTAL_CASE from tbl_legal_case";
				
				$strTotalCourtQuery="SELECT COUNT(legal_court_id) AS TOTAL_COURT  FROM tbl_legal_court ";
				
				$strTotalAdvocateQuery="SELECT COUNT(legal_advocate_id) as TOTAL_ADVOCATE FROM tbl_legal_advocate";
				
				$strTotalPartyQuery="SELECT COUNT(legal_party_id) as TOTAL_PARTY FROM tbl_legal_party";
				
				
				$strTotalCaseStatusWiseQuery="SELECT COUNT(legal_case_id) TOTAL_CASE_STATUS_WISE,[status] 
				FROM tbl_legal_case
				GROUP BY [status] ";
				
				
				$strTotalCasePartyTypeWiseQuery="SELECT COUNT(lc.legal_case_id) AS TOTAL_CASE_PARTY_TYPE_WISE, lp.party_type
				FROM tbl_legal_case lc
				LEFT JOIN tbl_legal_party lp ON CHARINDEX(CAST(lp.legal_party_id AS VARCHAR(MAX)), lc.legal_party_id) >0
				GROUP BY lp.party_type ";
				
				/*$strTotalCasePartyTypeWiseQuery="SELECT COUNT(lc.legal_case_id) TOTAL_CASE_PARTY_TYPE_WISE,party_type 
				FROM tbl_legal_case lc
				LEFT JOIN tbl_legal_party lp ON lp.legal_party_id=lc.legal_party_id
				GROUP BY [party_type] "; */
				
				
				$strTotalCaseLocationWiseQuery="SELECT COUNT(lc.legal_case_id) TOTAL_CASE_LOCATION_WISE,individual_district 
				FROM tbl_legal_case lc
				LEFT JOIN tbl_legal_party lp ON CHARINDEX(CAST(lp.legal_party_id AS VARCHAR(MAX)), lc.legal_party_id) >0
				GROUP BY [individual_district] ";
				
				
				$strTotalCaseAdvocateWiseQuery="SELECT COUNT(lc.legal_case_id) TOTAL_CASE_ADVOCATE_WISE,advocate_name
				FROM tbl_legal_case lc
				LEFT JOIN tbl_legal_advocate la ON la.legal_advocate_id=lc.legal_advocate_id
				GROUP BY lc.legal_advocate_id ,advocate_name ";
				
				
				$strTotalCaseCourtWiseQuery=" SELECT COUNT(lc.legal_case_id) TOTAL_CASE_COURT_WISE,court_name
				FROM tbl_legal_case lc
				LEFT JOIN tbl_legal_court lco ON lco.legal_court_id=lc.legal_court_id
				GROUP BY lc.legal_court_id ,court_name ";
				
				
				$strTotalHearingPartyTypeWiseQuery=" SELECT COUNT(hh.legal_case_hearing_history_id) TOTAL_HEARING_PARTY_TYPE_WISE,party_type 
				FROM tbl_legal_case_hearing_history hh
				LEFT JOIN tbl_legal_case lc ON lc.legal_case_id=hh.legal_case_id
				LEFT JOIN tbl_legal_party lp ON lp.legal_party_id=lc.legal_party_id
				WHERE (MONTH(legal_case_hearing_date)>=".$currentMonth." OR MONTH(legal_case_next_hearing_date)>=".$currentMonth." )
				GROUP BY party_type ";
				
				//echo $strTotalHearingPartyTypeWiseQuery; 
				
				
				
				$strTotalHearingLocationWiseQuery=" SELECT COUNT(hh.legal_case_hearing_history_id) TOTAL_HEARING_LOCATION_WISE,individual_district 
				FROM tbl_legal_case_hearing_history hh
				LEFT JOIN tbl_legal_case lc ON lc.legal_case_id=hh.legal_case_id
				LEFT JOIN tbl_legal_party lp ON lp.legal_party_id=lc.legal_party_id
				WHERE (MONTH(legal_case_hearing_date)>=".$currentMonth." OR MONTH(legal_case_next_hearing_date)>=".$currentMonth.")
				GROUP BY individual_district";
				
				
			 	$strTotalHearingAdvocateWiseQuery="SELECT COUNT(hh.legal_case_hearing_history_id) TOTAL_HEARING_ADVOCATE_WISE,advocate_name 
				FROM tbl_legal_case_hearing_history hh
				LEFT JOIN tbl_legal_case lc ON lc.legal_case_id=hh.legal_case_id
				LEFT JOIN tbl_legal_advocate la ON la.legal_advocate_id=lc.legal_advocate_id
				WHERE (MONTH(legal_case_hearing_date)>=".$currentMonth." OR MONTH(legal_case_next_hearing_date)>=".$currentMonth." )
				GROUP BY advocate_name,lc.legal_advocate_id";
				
				
				
				$strTotalHearingCourtWiseQuery="SELECT COUNT(hh.legal_case_hearing_history_id) TOTAL_HEARING_COURT_WISE,court_name 
				FROM tbl_legal_case_hearing_history hh
				LEFT JOIN tbl_legal_case lc ON lc.legal_case_id=hh.legal_case_id
				LEFT JOIN tbl_legal_court lca ON lca.legal_court_id=lc.legal_court_id
				WHERE (MONTH(legal_case_hearing_date)>=".$currentMonth." OR MONTH(legal_case_next_hearing_date)>=".$currentMonth." )
				GROUP BY court_name,lca.legal_court_id ";
				
				
				$strTotalHearingDateWiseQuery="SELECT COUNT(hh.legal_case_hearing_history_id) DAY_WISE_HEARING,legal_case_next_hearing_date 
				FROM tbl_legal_case_hearing_history hh
				WHERE MONTH(legal_case_next_hearing_date)=".$currentMonth." 
				GROUP BY legal_case_next_hearing_date ";

			
				$this->dbConn = parent::BeginTransaction();
				
				$arrTotalCaseData= parent::executeQuery($strTotalCaseQuery, false,$this->dbConn);
				$arrTotalCourtData= parent::executeQuery($strTotalCourtQuery, false,$this->dbConn);
				$arrTotalAdvocateData= parent::executeQuery($strTotalAdvocateQuery, false,$this->dbConn);
				$arrTotalPartyData= parent::executeQuery($strTotalPartyQuery, false,$this->dbConn);
				
				$arrTotalCaseStatusWiseData= parent::executeQuery($strTotalCaseStatusWiseQuery, false,$this->dbConn);
				$arrTotalCasePartyTypeWiseData= parent::executeQuery($strTotalCasePartyTypeWiseQuery, false,$this->dbConn);
				$arrTotalCaseLocationWiseData= parent::executeQuery($strTotalCaseLocationWiseQuery, false,$this->dbConn);
				$arrTotalCaseAdvocateWiseData= parent::executeQuery($strTotalCaseAdvocateWiseQuery, false,$this->dbConn);
				$arrTotalCaseCourtWiseData= parent::executeQuery($strTotalCaseCourtWiseQuery, false,$this->dbConn);
				
				$arrTotalHearingPartyTypeWiseData= parent::executeQuery($strTotalHearingPartyTypeWiseQuery, false,$this->dbConn);
				$arrTotalHearingLocationWiseData= parent::executeQuery($strTotalHearingLocationWiseQuery, false,$this->dbConn);
				$arrTotalHearingAdvocateWiseData= parent::executeQuery($strTotalHearingAdvocateWiseQuery, false,$this->dbConn);
				$arrTotalHearingCourtWiseData= parent::executeQuery($strTotalHearingCourtWiseQuery, false,$this->dbConn);
				$arrTotalHearingDateWiseData= parent::executeQuery($strTotalHearingDateWiseQuery, false,$this->dbConn);
				
				
				
				parent::EndTransaction($this->dbConn);
				
			}
		
			
			return array($arrTotalCaseData,$arrTotalCourtData,$arrTotalAdvocateData,$arrTotalPartyData,$arrTotalCaseStatusWiseData,$arrTotalCasePartyTypeWiseData,$arrTotalCaseLocationWiseData,$arrTotalCaseAdvocateWiseData,$arrTotalCaseCourtWiseData,$arrTotalHearingPartyTypeWiseData,$arrTotalHearingLocationWiseData,$arrTotalHearingAdvocateWiseData,$arrTotalHearingCourtWiseData,$arrTotalHearingDateWiseData);
			
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function DeleteParty($arrDelete)
	{
		try		
		{
				$intLegalPartyId=$arrDelete['intLegalPartyId'];
			  $strQuery="DELETE FROM tbl_legal_party WHERE legal_party_id='".$intLegalPartyId."' ";
			
			$this->dbConn = parent::BeginTransaction();
			$intId = parent::execute($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	
	public function DeleteCases($arrDelData)
	{
		try		
		{
			$intLegalCaseId=$arrDelData['intLegalCaseId'];
			$intLegalAdvocateOrgId=$arrDelData['intLegalAdvocateOrgId'];
			
			$strBillQuery="select COUNT(*) as TOT_COUNT from tbl_legal_case_billing where legal_case_id='".$intLegalCaseId."'   ";
			$strHireQuery="select COUNT(*) as TOT_COUNT from tbl_legal_case_hearing_history where legal_case_id='".$intLegalCaseId."'   ";
			$this->dbConn = parent::BeginTransaction();
			$billData = parent::executeQuery($strBillQuery, false,$this->dbConn);
			$hearData = parent::executeQuery($strHireQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);

			//echo '<pre>'; print_r($billData);
			//echo '<pre>'; print_r($hearData);
			
			if($billData[0]->TOT_COUNT==0 && $hearData[0]->TOT_COUNT==0)
			{
				$strQuery="DELETE FROM tbl_legal_case WHERE legal_case_id='".$intLegalCaseId."' ";
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::execute($strQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				return 1;
			}
			//die;
			return 2;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function GetLegalCasesNotice($arrSrchData)
	{
		try		
		{
			$intLegalCaseId=$arrSrchData['intLegalCaseId'];
			$strQuery="select * from tbl_case_notice_reply where [legal_case_id]='".$intLegalCaseId."'   ";
			$this->dbConn = parent::BeginTransaction();
			$data = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $data;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function GetPartyInfo($arrSrchData)
	{
		try		
		{
			$intLegalPartyId=$arrSrchData['intLegalPartyId'];
			$strQuery="select * from [tbl_legal_party] where legal_party_id IN(".$intLegalPartyId.")  ORDER BY [party_type] ";
			$this->dbConn = parent::BeginTransaction();
			$data = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			$returnData=array();
			if(ApexCount($data)>0)
			{
				foreach($data as $vale)
				{
					$returnData[$vale->PARTY_TYPE][]=$vale;
				}
			}
			
			return $returnData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}

	public function GetTypeOfCases($arrSrchData)
	{
		try		
		{
			$strQuery="  select type_of_cases
			from tbl_legal_case
			WHERE type_of_cases!='null' AND type_of_cases!=''
			group by type_of_cases";
			$this->dbConn = parent::BeginTransaction();
			$data = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $data;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}

}
?>