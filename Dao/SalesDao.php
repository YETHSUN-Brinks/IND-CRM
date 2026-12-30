<?php
include 'pathDao.php';
require_once ("BaseDao.php");
require_once ($path."BL/DynamicTabCommonFuncManager.php");
class SalesDao extends BaseDao
{
	private $dbConn;
	private $objDynamicTabCommonFuncManager;
	
	function __construct()
	{
		$this->objDynamicTabCommonFuncManager = new DynamicTabCommonFuncManager();
	}
	
	
	
	public function GetEnquiryStatus($arrSrch)
	{
		try
		{
			//echo '<pre>'; print_r($arrSrch); 
			$strType=$arrSrch['strType'];
			$intEnquiryParentId=$arrSrch['intEnquiryParentId'];
			$flag=$arrSrch['flag'];
			$intEnquiryStatusId=$arrSrch['intEnquiryStatusId'];
			$strEnquiryStatusIdWhereClause='';
			
			$strParentChildWhereClause='';
			$strTypeWhereClause="";
			if($strType!='')
				$strTypeWhereClause=" AND enquiry_type='".$strType."' ";
			
			
			if($intEnquiryStatusId!='')
				$strEnquiryStatusIdWhereClause=" AND sales_enquiry_status_id='".$intEnquiryStatusId."' ";

			
			if($flag=='Parent')
			{
				$strParentChildWhereClause=" AND sales_enquiry_status_parent_id=0 ";	
			}
			elseif($flag=='Child')
			{
				$strParentChildWhereClause=" AND sales_enquiry_status_parent_id='".$intEnquiryParentId."' ";
			}
			
			$strQuery="SELECT *
			FROM tbl_sales_enquiry_status
			WHERE sales_enquiry_status_id>0 ".$strTypeWhereClause.$strParentChildWhereClause.$strEnquiryStatusIdWhereClause."  ORDER BY [order] ";
			
			//echo "<pre>"; print_r($strQuery);
			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
			
			//echo "<pre>"; print_r($arrData);die;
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
	public function InsertUpdateStage($arrData)
	{
		try
		{
		
			$currentDate=date('Y-m-d H:i:s');
			//echo "<pre>"; print_r($arrData); 
			$strStatus=$arrData['strStatus'];
			$strStatusCode=$arrData['strStatusCode'];
			$order=$arrData['order'];
			$strEnquiryType=$arrData['strEnquiryType'];
			$strHeadCatId=$arrData['strHeadCatId'];
			$strDes=$arrData['strDes'];
			$intEnquiryStatusId=$arrData['intEnquiryStatusId'];
			
			
			
			//echo '<pre>'; print_r($arrData); die;
			if($intEnquiryStatusId=='')
			{
					
				$strQuery="INSERT INTO tbl_sales_enquiry_status (
				enquiry_status_name,
				enquiry_status_code,
				remark,
				sales_enquiry_status_parent_id,
				[order],
				enquiry_type,
				entry_date,
				last_update_date)
				VALUES('".$strStatus."',
				'".$strStatusCode."',
				'".$strDes."',
				'".$strHeadCatId."',
				'".$order."',
				'".$strEnquiryType."',
				'".$currentDate."',
				'".$currentDate."')";
				

			}
			else
			{
				$strQuery="UPDATE  tbl_sales_enquiry_status SET 
				enquiry_status_name='".$strStatus."',
				enquiry_status_code='".$strStatusCode."',
				remark='".$strDes."',
				sales_enquiry_status_parent_id='".$strHeadCatId."',
				[order]='".$order."',
				enquiry_type='".$strEnquiryType."',
				last_update_date='".$currentDate."'
				WHERE sales_enquiry_status_id='".$intEnquiryStatusId."'";
			}
		     //echo '<pre>'; print_r($strQuery); die;
			$this->dbConn = parent::BeginTransaction();
			$intId= parent::insert($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intId;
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
	
	public function DeleteEnquiryStatus($arrDelData)
	{
		try
		{
			
			$strQuery="DELETE 
			FROM tbl_sales_enquiry_status
			WHERE sales_enquiry_status_id='".$arrDelData['intEnquiryStatusId']."' ";
			$this->dbConn = parent::BeginTransaction();
			$intId= parent::execute($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intId;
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
	
	public function GetDistinctCountryStateData($arrSrch)
	{
		try
		{
			
			$fields='';
			$whereClauseName='';
			if($arrSrch['flag']=='COUNTRY')
			{
				$fields=' DISTINCT(country) AS  country ';	
			}
			elseif($arrSrch['flag']=='STATE')
			{
				$fields=' DISTINCT(state) AS  state ';	
				$whereClauseName=" AND country='".$arrSrch['country']."' ";
			}
			elseif($arrSrch['flag']=='DISTRICT')
			{
				$fields=' DISTINCT(district) AS  district ';
				$whereClauseName=" AND state='".$arrSrch['state']."' ";	
			}

			$arrData=array();
			if($fields!='')
			{
				$strQuery="SELECT  ".$fields."
				FROM tbl_country_state_district
				WHERE country_state_district_id>0 ".$whereClauseName;
				$this->dbConn = parent::BeginTransaction();
				$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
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
	
	public function GetCompanyInformation($arrSearch)
	{
		try
		{
			$strQuery="select *
			from company
			where type='".$arrSearch['type']."'";
			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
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

	public function GetUserInformation($arrSearch)
	{
		try
		{
			$strQuery="select user_id,user_name,user_type from users ";

			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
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
	
	
	public function GetEnquiryStatsData($arrSearch)
	{
		try
		{
			$strType=$arrSearch['strType'];
			
			$strTypeWhereClause='';
			if($strType!='')
				$strTypeWhereClause=" AND [enquiry_type]='".$strType."' ";
		
			$strQuery=" select * from tbl_sales_enquiry_status WHERE sales_enquiry_status_id>0 ".$strTypeWhereClause;


			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			$arrReturnData=array();
			if(ApexCount($arrData)>0)
			{
				foreach($arrData as $val)
				{
				
					$arrReturnData[$val->SALES_ENQUIRY_STATUS_PARENT_ID][]=$val;
						
				}
			}
			
			//echo '<pre>'; print_r($arrReturnData); die;
			return $arrReturnData;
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
	
	public function GetDivisionWiseContract($arrSearchData)
	{
		try
		{
			$strQuery="  select noc.nature_of_contract_id,noc.division_id,noc.[name],dv.[name] as division_name
			from nature_of_contract noc
			left join division dv on dv.division_id=noc.division_id
			order by noc.division_id";


			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			$arrReturnData=array();
			if(ApexCount($arrData)>0)
			{
				foreach($arrData as $val)
				{
				
					$arrReturnData[$val->DIVISION_NAME.'@@'.$val->DIVISION_ID][]=$val;
						
				}
			}
			
			//echo '<pre>'; print_r($arrReturnData); die;
			return $arrReturnData;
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

	public function InsertUpdateSalesLeadsData($arrData,$arrSalesData)
	{
		try
		{
			$currentDate=date('Y-m-d H:i:s');
			
			if($arrSalesData['intCompanyId']=="AddNew")
			{
				
				$strCompanyQuery="INSERT INTO company(company_name,company_code,website,type,created_by,created_on,updated_on,
				gst_no,tan_no,cin_no,pan_no,trade_license)VALUES
				('".$arrSalesData['strCompanyName']."','".$arrSalesData['strCompanyCode']."','".$arrSalesData['strCompanyWebsite']."',
				'".$arrSalesData['strCompanyType']."','".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."',
				'".date('Y-m-d H:i:s')."','".$arrSalesData['strGSTNumber']."','".$arrSalesData['strTANNumber']."','".$arrSalesData['strCINNumber']."',
				'".$arrSalesData['strPanNumber']."','".$arrSalesData['strTradeLicense']."')";
				
			//	echo "<pre>A"; print_r($strCompanyQuery); 
				
				$this->dbConn = parent::BeginTransaction();
				$intCompanyId= parent::insert($strCompanyQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				
				
				$strCompanyLocationQuery="INSERT INTO company_location(company_id,address,email,contact_no,locality,country,state,district,
				created_by,created_on,updated_on,pin_code,country_code)VALUES
				('".$intCompanyId."','".$arrSalesData['strCompanyAddress']."','".$arrSalesData['strCompanyEmail']."',
				'".$arrSalesData['strCompanyPhone']."','".$arrSalesData['strLocality']."','".$arrSalesData['strCountry']."','".$arrSalesData['strState']."',
				'".$arrSalesData['strDistrict']."','".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."',
				'".date('Y-m-d H:i:s')."','".$arrSalesData['strPincode']."','".$arrSalesData['cCode']."')";
				
				//echo "<pre>B"; print_r($strCompanyLocationQuery); 
				
				$this->dbConn = parent::BeginTransaction();
				$intCompanyLocId = parent::insert($strCompanyLocationQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			else
			{
				$intCompanyId=$arrSalesData['intCompanyId'];
				
				$strCompanyQuery="UPDATE company SET
				company_code='".$arrSalesData['strCompanyCode']."',
				website='".$arrSalesData['strCompanyWebsite']."',
				type='".$arrSalesData['strCompanyType']."',
				gst_no='".$arrSalesData['strGSTNumber']."',
				tan_no='".$arrSalesData['strTANNumber']."',
				cin_no='".$arrSalesData['strCINNumber']."',
				pan_no='".$arrSalesData['strPanNumber']."',
				trade_license='".$arrSalesData['strTradeLicense']."'
				WHERE [company_id]='".$intCompanyId."' ";
			
			
				//echo "<pre>C"; print_r($strCompanyQuery); 
			
				$this->dbConn = parent::BeginTransaction();
				parent::insert($strCompanyQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				
				
				$strCompanyLocationQuery="UPDATE  company_location SET 
				address='".$arrSalesData['strCompanyAddress']."',
				email='".$arrSalesData['strCompanyEmail']."',
				contact_no='".$arrSalesData['strCompanyPhone']."',
				locality='".$arrSalesData['strLocality']."',
				country='".$arrSalesData['strCountry']."',
				state='".$arrSalesData['strState']."',
				district='".$arrSalesData['strDistrict']."',
				pin_code='".$arrSalesData['strPincode']."',
				country_code='".$arrSalesData['cCode']."'
				WHERE [company_id]='".$intCompanyId."' ";
				//echo "<pre>"; print_r($strCompanyQuery); 
				//echo "<pre>"; print_r($strCompanyLocationQuery); 
				//echo "<pre>D"; print_r($strCompanyLocationQuery); 
				
				$this->dbConn = parent::BeginTransaction();
				parent::insert($strCompanyLocationQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
			}
			
			if($arrSalesData['intEnquirySalesId']>0)
			{
				$strLeadsQuery="UPDATE  tbl_sales_enquiry SET
				[company_name]='".$arrSalesData['strCompanyName']."',
				[company_address]='".$arrSalesData['strCompanyAddress']."',
				[company_country]='".$arrSalesData['strCountryName']."',
				[company_state]='".$arrSalesData['strstateName']."',
				[company_zip_code]=	'".$arrSalesData['strZipCode']."',
				[company_phone_num]='".$arrSalesData['intPhoneNumber']."',
				[request_by_name]='".$arrSalesData['strRequestName']."',
				[request_by_designation]='".$arrSalesData['strRequestDesig']."',
				[request_by_email]='".$arrSalesData['strEmail']."',
				[request_by_mob_num]='".$arrSalesData['intMobileNo']."',
				[comments_questions]='".$arrSalesData['strActionDetails']."',
				[questionnare_ext]='".$arrSalesData['strQustionnarExt']."',
				[enquiry_from]='".$arrSalesData['strEnquiryFrom']."',
				[reference_by_name]='".$arrSalesData['strRefrenceName']."',
				[enquiry_type]='".$arrSalesData['strEnquiryType']."',
				[enquiry_responsible_remark]='".$arrSalesData['strResponsibleRemark']."',
				[last_activity_date]='".$arrSalesData['strLastActivityDate']."',
				[last_parent_sales_enquiry_status_id]='".$arrSalesData['last_parent_sales_enquiry_status_id']."',
				[last_sales_enquiry_status_id]='".$arrSalesData['last_sales_enquiry_status_id']."',
				[last_update_date]='".$currentDate."',
				[company_id]='".$intCompanyId."',
				[customer_old_new]='".$arrSalesData['strCustomerOldNew']."',
				[opportunity]='".$arrSalesData['strOpportunity']."',
				[opportunity_category]='".$arrSalesData['strOpportunityCat']."',
				[opportunity_details]='".$arrSalesData['strOpportunityDetail']."',
				[proposal_submission_date]='".$currentDate."',
				[value_of_the_contract]='".$arrSalesData['strContactValue']."',
				[expected_margin]='".$arrSalesData['strContactMargin']."',
				[contract_start_date]='".$arrSalesData['dtContractStartDate']."',
				[contract_end_date]='".$arrSalesData['dtContractEndDate']."',
				[costing_sheet_attachement]='".$arrSalesData['strContractExt']."',
				[contract]='".$arrSalesData['strContract']."',
				[team_member_one]='".$arrSalesData['teamMember1']."',
				[team_member_two]='".$arrSalesData['teamMember2']."',
				[team_member_three]='".$arrSalesData['teamMember3']."',
				[currency]='".$arrSalesData['strCurrency']."',
				[performance]='".$arrSalesData['performance']."',
				[performance_comment]='".$arrSalesData['performance_comment']."',
				[expected_revenue_monthly]='".$arrSalesData['expected_revenue_monthly']."',
				[expected_revenue_one_off]='".$arrSalesData['expected_revenue_one_off']."',
				[project_start_date]='".$arrSalesData['project_start_date']."',
				[project_end_date]='".$arrSalesData['project_end_date']."'
				WHERE [sales_enquiry_id]='".$arrSalesData['intEnquirySalesId']."' ";
			}
			else
			{
				$strLeadsQuery="INSERT INTO tbl_sales_enquiry(
				[company_name]
				,[company_address]
				,[company_country]
				,[company_state]
				,[company_zip_code]
				,[company_phone_num]
				,[request_by_name]
				,[request_by_designation]
				,[request_by_email]
				,[request_by_mob_num]
				,[comments_questions]
				,[questionnare_ext]
				,[enquiry_from]
				,[reference_by_name]
				,[enquiry_type]
				,[enquiry_responsible_com_user_id]
				,[enquiry_responsible_remark]
				,[last_activity_date]
				,[last_activity_by_com_user_id]
				,[last_parent_sales_enquiry_status_id]
				,[last_sales_enquiry_status_id]
				,[entry_date]
				,[last_update_date],
				[company_id],
				[customer_old_new],
				[opportunity],
				[opportunity_category],
				[opportunity_details],
				[proposal_submission_date],
				[value_of_the_contract],
				[expected_margin],
				[contract_start_date],
				[contract_end_date],
				[costing_sheet_attachement],
				[contract],
				[team_member_one],
				[team_member_two],
				[team_member_three],
				[currency],
				[performance],
				[performance_comment],
				[expected_revenue_monthly],
				[expected_revenue_one_off],
				[project_start_date],
				[project_end_date]

				)
				VALUES(
					'".$arrSalesData['strCompanyName']."',
					'".$arrSalesData['strCompanyAddress']."',
					'".$arrSalesData['strCountryName']."',
					'".$arrSalesData['strstateName']."',
					'".$arrSalesData['strZipCode']."',
					'".$arrSalesData['intPhoneNumber']."',
					'".$arrSalesData['strRequestName']."',
					'".$arrSalesData['strRequestDesig']."',
					'".$arrSalesData['strEmail']."',
					'".$arrSalesData['intMobileNo']."',
					'".$arrSalesData['strActionDetails']."',
					'".$arrSalesData['strQustionnarExt']."',
					'".$arrSalesData['strEnquiryFrom']."',
					'".$arrSalesData['strRefrenceName']."',
					'".$arrSalesData['strEnquiryType']."',
					'".$_SESSION['USER_ID']."',
					'".$arrSalesData['strResponsibleRemark']."',
					'".$arrSalesData['strLastActivityDate']."',
					'".$_SESSION['USER_ID']."',
					'".$arrSalesData['last_parent_sales_enquiry_status_id']."',
					'".$arrSalesData['last_sales_enquiry_status_id']."',
					'".$currentDate."',
					'".$currentDate."',
					'".$intCompanyId."',
					'".$arrSalesData['strCustomerOldNew']."',
					'".$arrSalesData['strOpportunity']."',
					'".$arrSalesData['strOpportunityCat']."',
					'".$arrSalesData['strOpportunityDetail']."',
					'".$currentDate."',
					'".$arrSalesData['strContactValue']."',
					'".$arrSalesData['strContactMargin']."',
					'".$arrSalesData['dtContractStartDate']."',
					'".$arrSalesData['dtContractEndDate']."',
					'".$arrSalesData['strContractExt']."',
					'".$arrSalesData['strContract']."',
					'".$arrSalesData['teamMember1']."',
					'".$arrSalesData['teamMember2']."',
					'".$arrSalesData['teamMember3']."',
					'".$arrSalesData['strCurrency']."',
					'".$arrSalesData['performance']."',
					'".$arrSalesData['performance_comment']."',
					'".$arrSalesData['expected_revenue_monthly']."',
					'".$arrSalesData['expected_revenue_one_off']."',
					'".$arrSalesData['project_start_date']."',
					'".$arrSalesData['project_end_date']."'
				)";	
			}
			
		//echo "<pre>E"; print_r($strLeadsQuery); 
			
			$this->dbConn = parent::BeginTransaction();
			$intSalesId= parent::insert($strLeadsQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			if($arrSalesData['intEnquirySalesId']>0)
				$intSalesId=$arrSalesData['intEnquirySalesId'];
		
			
			if($intSalesId>0 && ApexCount($arrData)>0)
			{
				///delete already added division & noc
				$this->dbConn = parent::BeginTransaction();
				$deleteQuery="DELETE FROM tbl_sales_enquiry_nature_of_contract_rel WHERE sales_enquiry_id='".$intSalesId."'";
				//echo '<pre>'; print_r($deleteQuery);
				parent::execute($deleteQuery,false,$this->dbConn);
				

			
				foreach($arrData as $vals)
				{
					$relQuery="insert into [tbl_sales_enquiry_nature_of_contract_rel] (
					[sales_enquiry_id],
					[division_id],
					[nature_of_contract_id],
					[remark],
					[entry_date],
					[last_update_date]
					)VALUES(
					'".$intSalesId."',
					'".$vals['divisionId']."',
					'".$vals['nocId']."',
					'".$vals['remark']."',
					'".$currentDate."',
					'".$currentDate."'
					)";
					//echo '<pre>'; print_r($relQuery);
					parent::insert($relQuery,false,$this->dbConn);
				
				}	
				if($arrSalesData['intEnquirySalesId']=='')
				{
					$strOpportunityName="BIPL/".$arrSalesData['strCompanyCode']."/".$vals['divisionId']."/".date('m')."/".$intSalesId;
					$strUpdateCompanySerial="UPDATE tbl_sales_enquiry SET opportunity_name='".$strOpportunityName."' WHERE sales_enquiry_id='".$intSalesId."' ";
					parent::insert($strUpdateCompanySerial,false,$this->dbConn);
				}
				
				
				
				parent::EndTransaction($this->dbConn);
			}
			//die;
			//echo '<pre>'; print_r($arrReturnData); die;
			return $intSalesId;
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

	public function GetSalesLeadsData($arrSearch)
	{
		try
		{
		
			
		$strEnquiryTypeWhereClause='';
		if($arrSearch['strEnquiryType']!='')
			$strEnquiryTypeWhereClause=" AND se.enquiry_type='".$arrSearch['strEnquiryType']."' ";
		
		$strDivisionIdWhereClause='';
		if($arrSearch['intDivisionId']!='')
			$strDivisionIdWhereClause=" AND rel.division_id='".$arrSearch['intDivisionId']."' "; 
	
		
		$strEnquiryIdWhereClause='';
		if($arrSearch['sales_enquiry_id']!='')
			$strEnquiryIdWhereClause=" AND se.sales_enquiry_id='".$arrSearch['sales_enquiry_id']."' ";

		
		
		$searchBy=$arrSearch['searchBy'];
		$startDate=$arrSearch['startDate'];
		$endDate=$arrSearch['endDate'];
		$strEnquiryFrom=$arrSearch['strEnquiryFrom'];
		$intDivisionId=$arrSearch['intDivisionId'];
		$intNatureOfContractId=$arrSearch['intNatureOfContractId'];
		$intEnquiryStatusId=$arrSearch['intEnquiryStatusId'];
		$subEnquiryId=$arrSearch['subEnquiryId'];
		$strCompanyName=$arrSearch['strCompanyName'];
		
		$followUpByUserId=$arrSearch['followUpByUserId'];
		$strRequestBy=$arrSearch['strRequestBy'];
		$strRefBy=$arrSearch['strRefBy'];
		
		$searchByWhereClasue="";
		if($searchBy=='Enquiry Entry Date')
			$searchByWhereClasue=" AND (convert(VARCHAR, se.entry_date,23)) between '".$startDate."' and '".$endDate."' ";
		elseif($searchBy=='Follow Up Date')
			$searchByWhereClasue=" AND (((convert(VARCHAR, f.follow_up_date,23)) between '".$startDate."' and '".$endDate."' ) OR ((convert(VARCHAR, f.next_follow_up_date,23)) between '".$startDate."' and '".$endDate."' ))";
		elseif($searchBy=='Upcoming Follow Up' &&  $startDate!='' && $endDate!='')
			$searchByWhereClasue=" AND (((convert(VARCHAR, f.follow_up_date,23)) between '".$startDate."' and '".$endDate."' ) OR ((convert(VARCHAR, f.next_follow_up_date,23)) between '".$startDate."' and '".$endDate."' ))";
		elseif($searchBy=='Upcoming Follow Up' &&  $startDate=='' && $endDate=='')
			$searchByWhereClasue=" AND (((convert(VARCHAR, f.follow_up_date,23))>='".date('Y-m-d')."' ) OR ((convert(VARCHAR, f.next_follow_up_date,23))>='".date('Y-m-d')."' ))";
			
			$strEnquiryFromWhereClause="";	
			if($strEnquiryFrom!='')
				$strEnquiryFromWhereClause=" AND se.enquiry_from='".$strEnquiryFrom."' ";
			
			
				
			$strNatureOfContractIdWhereClause="";	
			if($intNatureOfContractId!='')
				$strNatureOfContractIdWhereClause=" AND rel.nature_of_contract_id='".$intNatureOfContractId."' ";
				
				
			$strEnquiryStatusIdWhereClause="";	
			if($intEnquiryStatusId!='')
				$strEnquiryStatusIdWhereClause=" AND se.last_parent_sales_enquiry_status_id='".$intEnquiryStatusId."' ";	
				
			$strSubEnquiryIdWhereClause="";	
			if($subEnquiryId!='')
				$strSubEnquiryIdWhereClause=" AND se.last_sales_enquiry_status_id='".$subEnquiryId."' ";	
	
			$strCompanyNameWhereClause="";	
			if($strCompanyName!='')
				$strCompanyNameWhereClause=" AND se.company_name LIKE '%".$strCompanyName."%' ";	

			$followUpByUserIdWhereClause="";	
			if($followUpByUserId!='')
				$followUpByUserIdWhereClause=" AND (f.follow_up_by_com_user_id='".$followUpByUserId."' OR f.next_follow_up_by_com_user_id='".$followUpByUserId."' ) ";	
	
	
			$strRequestByWhereClause="";	
			if($strRequestBy!='')
				$strRequestByWhereClause=" AND se.request_by_name LIKE '%".$strRequestBy."%' ";	
	
			$strRefByWhereClause="";	
			if($strRefBy!='')
				$strRefByWhereClause=" AND se.reference_by_name LIKE '%".$strRefBy."%' ";	




			$intUserId=$_SESSION['USER_ID'];
			$strUserType=$_SESSION['USER_TYPE'];
		
			$leftjoin=" "; 
			$zoneWhareClause='';
			$leftjoin=" LEFT JOIN [users] ua on ua.[user_id]=se.last_activity_by_com_user_id ";
			
			/*
			$strCheckQuery="SELECT DISTINCT(u.user_id) as user_id
			from [users] u
			left join designation d on d.designation_id=u.designation_id
			where (d.is_mandatory_sales_approve='Yes' OR (u.is_mandate_approve_sales='Yes' AND [zone]='".$_SESSION['ZONE']."'))";
			$this->dbConn = parent::BeginTransaction();
			$arrCheckData= parent::executeQuery($strCheckQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			
			$strApprovalId='';
			
			$arrCheck=array();
			if(ApexCount($arrCheckData)>0)
			{
				foreach($arrCheckData as $val)
				{
					$strApprovalId.=$val->USER_ID.',';
					$arrCheck[]=$val->USER_ID;
				}
			}
			$strApprovalId=ltrim($strApprovalId,',');
			$strApprovalId=rtrim($strApprovalId,',');
			
			if($strApprovalId=='')
				$strApprovalId=0;
			
			if($_SESSION['USER_TYPE']!='SuperAdmin' && !in_array($_SESSION['USER_ID'], $arrCheck))
			{
				$zoneWhareClause=" AND (ua.zone='".$_SESSION['ZONE']."' OR ua.user_id IN (".$strApprovalId.")) ";
			}	*/
			
		//MONU
		
			$strApproverQuery="select division_id,zones,is_approver_initiator
			from sales_approver_stage ap
			left join sales_stage s on s.sales_stage_id=ap.sales_stage_id
			where [user_id]='".$_SESSION['USER_ID']."' and type='".$arrSearch['strEnquiryType']."'
			 and (is_approver_initiator='Approver' OR is_approver_initiator='Both') ";
			
			
			$this->dbConn = parent::BeginTransaction();
			$arrApproverData=parent::executeQuery($strApproverQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			$division_id='';
			$zones='';
			if(ApexCount($arrApproverData)>0)
			{
				foreach($arrApproverData as $vals)
				{
					$division_id.=','.$vals->DIVISION_ID;
					
					$explodeZone=array();
					$explodeZone=explode(',',$vals->ZONES);
					
					foreach($explodeZone as $zon)
					{
						$zones.=",'".$zon."'";
					}
				}
			}
			
			$division_id=ltrim($division_id,',');
			$division_id=rtrim($division_id,',');
		
			$zones=ltrim($zones,',');
			$zones=rtrim($zones,',');
			
			if($division_id=='')
				$division_id=0;
			
			if($zones=='')
				$zones="'A'";

		
		if($_SESSION['USER_TYPE']!='SuperAdmin')
		{
			$zoneWhareClause=" AND  (rel.division_id IN(".$division_id.") AND ua.zone IN(".$zones.") OR se.last_activity_by_com_user_id='".$_SESSION['USER_ID']."') ";
		}
		
	
	
		$strQuery="select rel.sales_enquiry_product_rel_id,se.*,dev.division_id,dev.[name] as division_name,
		noc.nature_of_contract_id,noc.[name] as nature_of_contract,ses.enquiry_status_name as parent_enquiry_status_name,
		sesc.enquiry_status_name as child_enquiry_status_name,
		f.follow_up_date,f.follow_up_remark,f.follow_up_time,f.next_follow_up_date,f.next_follow_up_date,
		f.next_follow_up_time,f.next_follow_up_remark,u.[user_name],un.[user_name] as next_user_name,comp.*,compl.*,
		rel.remark,comp.company_id as sales_company_id,ua.zone,ur.user_name as created_by
		from tbl_sales_enquiry se
		left join tbl_sales_enquiry_nature_of_contract_rel rel on rel.sales_enquiry_id=se.sales_enquiry_id
		left join division dev on dev.division_id=rel.division_id
		left join nature_of_contract noc on noc.nature_of_contract_id=rel.nature_of_contract_id
		left join tbl_sales_enquiry_status ses on ses.sales_enquiry_status_id=se.last_parent_sales_enquiry_status_id 
		AND ses.sales_enquiry_status_parent_id=0
		left join company comp on comp.company_id=se.company_id
		left join company_location compl on compl.company_id=comp.company_id
		left join tbl_sales_enquiry_status sesc on sesc.sales_enquiry_status_id=se.last_sales_enquiry_status_id 
		AND sesc.sales_enquiry_status_parent_id!=0
		left join [tbl_sales_enquiry_follow_up] f on f.sales_enquiry_id=se.sales_enquiry_id AND f.action_complete_flag=0
		LEFT JOIN [users] u on u.[user_id]=f.follow_up_by_com_user_id
		LEFT JOIN [users] un on un.[user_id]=f.next_follow_up_by_com_user_id
		 LEFT JOIN [users] ur on ur.[user_id]=se.enquiry_responsible_com_user_id
		".$leftjoin."
		where se.sales_enquiry_id>0 ".$strEnquiryTypeWhereClause.$strDivisionIdWhereClause.$strEnquiryIdWhereClause.$searchByWhereClasue.$strNatureOfContractIdWhereClause.$strEnquiryFromWhereClause.$strEnquiryStatusIdWhereClause.$strSubEnquiryIdWhereClause.$strCompanyNameWhereClause.$followUpByUserIdWhereClause.$strRequestByWhereClause.$strRefByWhereClause.$zoneWhareClause;
		
		//echo '<pre>'; print_r($strQuery);
			

			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			if($arrSearch['flag']=='Edit')
				return $arrData;
			
			$arrReturnData=array();
			if(ApexCount($arrData)>0)
			{
				foreach($arrData as $val)
				{
				
					$arrReturnData[$val->SALES_ENQUIRY_ID][]=$val;
						
				}
			}
			return $arrReturnData;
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
	
	public function DeleteSalesData($arrData)
	{
		try
		{
			 $strQuery="DELETE FROM [tbl_sales_enquiry_nature_of_contract_rel] where [sales_enquiry_id]='".$arrData['intEnquirySalesId']."'";
			 $strQueryRel="DELETE FROM tbl_sales_enquiry where [sales_enquiry_id]='".$arrData['intEnquirySalesId']."' "; 
			
			$this->dbConn = parent::BeginTransaction();
			parent::execute($strQuery,false,$this->dbConn);
			parent::execute($strQueryRel,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return true;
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
	
	public function InsertUpdateSalesFollowUpData($arrFollowUpData)
	{
		try
		{
			$currentDate=date('Y-m-d H:i:s');
			
			
			///echo '<pre>'; print_r($arrFollowUpData);
			
			
			$strUpdatePre='';
			///echo '<pre>'; print_r($arrFollowUpData);
			$strUpdateEnquiry="UPDATE  [tbl_sales_enquiry]
			SET
			[last_parent_sales_enquiry_status_id]='".$arrFollowUpData['parentStatusId']."', 
			[last_sales_enquiry_status_id]='".$arrFollowUpData['childStatusId']."' 
			WHERE [sales_enquiry_id]='".$arrFollowUpData['intEnquirySalesId']."' ";
			
			
			if($arrFollowUpData['intEnquirySalesFollowUpId']>0)
			{
				$strQuery="UPDATE  tbl_sales_enquiry_follow_up SET
				[sales_enquiry_status_id]='".$arrFollowUpData['childStatusId']."',
				[next_follow_up_remark]='".$arrFollowUpData['follow_up_remark']."',
				[last_update_date]='".$currentDate."'
				WHERE sales_enquiry_follow_up_id='".$arrFollowUpData['intEnquirySalesFollowUpId']."' ";
				
			}
			else
			{
				$strQuery="insert into tbl_sales_enquiry_follow_up (
				[sales_enquiry_id]
				,[sales_enquiry_status_id]
				,[follow_up_date]
				,[follow_up_time]
				,[follow_up_by_com_user_id]
				,[follow_up_remark]
				,[action_complete_flag]
				,[enquiry_type]
				,[entry_date]
				,[last_update_date]
				,[next_follow_up_date]
				,[next_follow_up_time]
				,[next_follow_up_by_com_user_id]
				,[next_follow_up_remark])
				VALUES(
				'".$arrFollowUpData['intEnquirySalesId']."',
				'".$arrFollowUpData['childStatusId']."',
				'".$arrFollowUpData['follow_up_date']."',
				'".$arrFollowUpData['follow_up_time']."',
				'".$arrFollowUpData['follow_up_by_com_user_id']."',
				'".$arrFollowUpData['follow_up_remark']."',
				'0',
				'".$arrFollowUpData['strType']."',
				'".$currentDate."',
				'".$currentDate."',
				'".$arrFollowUpData['next_follow_up_date']."',
				'".$arrFollowUpData['next_follow_up_time']."',
				'".$arrFollowUpData['next_follow_up_by_com_user_id']."',
				'".$arrFollowUpData['next_follow_up_remark']."'
				)";
				
				$strUpdatePre="UPDATE  [tbl_sales_enquiry_follow_up] 
				SET [action_complete_flag]='1'
				WHERE [sales_enquiry_id]='".$arrFollowUpData['intEnquirySalesId']."' ";
			}
			
			
			//echo "<pre>";print_r($strQuery);
			//echo '<pre>'; print_r($strUpdatePre);
			//echo '<pre>'; print_r($strQuery); die;
			$this->dbConn = parent::BeginTransaction();
			
			if($strUpdatePre!='')
				parent::insert($strUpdatePre,false,$this->dbConn);
			
			$intFollowId=parent::insert($strQuery,false,$this->dbConn);
			parent::insert($strUpdateEnquiry,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			if($arrFollowUpData['intEnquirySalesFollowUpId']>0)
				$intFollowId=$arrFollowUpData['intEnquirySalesFollowUpId'];
			
			return $intFollowId;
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
	
	public function GetSalesFollowupData($arrSearch)
	{
		try
		{
		
			$salesEnquiryFollowUpId=$arrSearch['salesEnquiryFollowUpId'];
			
			if($salesEnquiryFollowUpId>0)
				$salesEnquiryFollowUpIdWhereClause=" AND sales_enquiry_follow_up_id='".$salesEnquiryFollowUpId."' ";	
		
			$strQuery="select  sf.* ,ss.enquiry_status_name,ssp.enquiry_status_name as parent_enquiry_status_name,ssp.[order] as parent_order,
			u.[user_name],un.[user_name] as next_user_name
			from [tbl_sales_enquiry_follow_up]  sf
			LEFT JOIN tbl_sales_enquiry_status ss on ss.sales_enquiry_status_id=sf.sales_enquiry_status_id
			LEFT JOIN tbl_sales_enquiry_status ssp on ssp.sales_enquiry_status_id=ss.sales_enquiry_status_parent_id
			LEFT JOIN [users] u on u.[user_id]=sf.follow_up_by_com_user_id
			LEFT JOIN [users] un on un.[user_id]=sf.next_follow_up_by_com_user_id
			WHERE sf.[sales_enquiry_id]='".$arrSearch['sales_enquiry_id']."'".$salesEnquiryFollowUpIdWhereClause;
			
			$this->dbConn = parent::BeginTransaction();
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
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
	
	public function DeleteSalesFollowUpDetails($arrSearch)
	{
		try
		{
		
			$salesEnquiryFollowUpId=$arrSearch['salesEnquiryFollowUpId'];
			
		
		
			$strQuery=" DELETE FROM [tbl_sales_enquiry_follow_up] WHERE sales_enquiry_follow_up_id='".$salesEnquiryFollowUpId."' ";
			
			$this->dbConn = parent::BeginTransaction();
		 	$intId=parent::execute($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intId;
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

	public function GetSalesDBData($arrSearch)
	{
		try
		{
			$arrData=array();
			$this->dbConn = parent::BeginTransaction();
			
			$strUserIdWhereClause='';
			if($_SESSION['IS_ADMIN']=="No")
			{
				$strUserIdWhereClause=" AND (follow_up_by_com_user_id='".$arrSearch['intUserId']."' 
			OR next_follow_up_by_com_user_id='".$arrSearch['intUserId']." ')";
			}
					
			$strQuery="select COUNT(se.sales_enquiry_id) as TOT_ENQUIRY,sr.division_id ,dv.[name] as division_name,
			es.enquiry_status_name
			from tbl_sales_enquiry se
			LEFT JOIN tbl_sales_enquiry_nature_of_contract_rel sr on sr.sales_enquiry_id=se.sales_enquiry_id
			LEFT JOIN division dv on dv.division_id=sr.division_id
			LEFT JOIN tbl_sales_enquiry_status es on es.sales_enquiry_status_id=se.last_parent_sales_enquiry_status_id
			where se.sales_enquiry_id>0
			GROUP by sr.division_id ,dv.[name],es.enquiry_status_name,se.last_parent_sales_enquiry_status_id
			ORDER BY sr.division_id,COUNT(se.sales_enquiry_id) DESC";
			$arrData[]= parent::executeQuery($strQuery,false,$this->dbConn);
			
			$strQuery="select sf.follow_up_date,sf.follow_up_time,sf.next_follow_up_date,sf.next_follow_up_time,enquiry_type
			from tbl_sales_enquiry_follow_up sf
			where sf.sales_enquiry_follow_up_id>0 ".$strUserIdWhereClause."
			AND ((convert(VARCHAR, follow_up_date,23))='".date('Y-m-d')."' OR  (convert(VARCHAR, next_follow_up_date,23))='".date('Y-m-d')."')";
			$arrData[]= parent::executeQuery($strQuery,false,$this->dbConn);
			
			$strQuery="select top 10 sf.follow_up_date,sf.follow_up_time,sf.next_follow_up_date,sf.next_follow_up_time,enquiry_type
			from tbl_sales_enquiry_follow_up sf
			where sf.sales_enquiry_follow_up_id>0 ".$strUserIdWhereClause."
			AND ((convert(VARCHAR, follow_up_date,23))>'".date('Y-m-d')."' OR  (convert(VARCHAR, next_follow_up_date,23))>'".date('Y-m-d')."')
			order by follow_up_date,next_follow_up_date
			";
			$arrData[]= parent::executeQuery($strQuery,false,$this->dbConn);

			$strQuery="select count(se.sales_enquiry_id) as TOT_ENQURY,se.enquiry_type
			from tbl_sales_enquiry se
			group by enquiry_type";
			$arrData[]= parent::executeQuery($strQuery,false,$this->dbConn);


			$strQuery="select count(se.sales_enquiry_id) as TOT_ENQURY,se.enquiry_from
			from tbl_sales_enquiry se
			group by enquiry_from";
			$arrData[]= parent::executeQuery($strQuery,false,$this->dbConn);
			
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
	
	
	public function GetSalesPersonDetails($arrSrch)
	{
		try
		{
			$arrData=array();
			$this->dbConn = parent::BeginTransaction();
			$strQuery="select user_name,email
			from users u
			left join department d on d.department_id=u.department_id
			where name='".$arrSrch['departmentName']."'";
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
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
	
	public function UpdateStatusOfEnquiry($arrData)
	{
		try
		{
			
			$this->dbConn = parent::BeginTransaction();
			
			
			if($arrData['approve_id']>0)
			{
				$strQuery="UPDATE  tbl_sales_approve SET
				remarks='".$arrData['remarks']."',
				updated_on='".$arrData['currentDate']."',
				approve_status='".$arrData['approve_status']."'	,
				sales_stage_id='".$arrData['sales_stage_id']."'	
				WHERE sales_approve_id='".$arrData['approve_id']."' ";
				
			}
			else
			{
				$strQuery="insert into tbl_sales_approve(
				sales_enquiry_id,
				user_id,
				remarks,
				created_on,
				updated_on,
				approve_status,
				sales_stage_id
				)values(
				'".$arrData['intEnquirySalesId']."',
				'".$arrData['intUserId']."',
				'".$arrData['remarks']."',
				'".$arrData['currentDate']."',
				'".$arrData['currentDate']."',
				'".$arrData['approve_status']."',
				'".$arrData['sales_stage_id']."'		
				)";
			}
			//echo "<pre>";print_r($arrData);
			//echo "<pre>";print_r($strQuery);die;
			$id= parent::insert($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			return true;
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
	
	
	public function GetEmployeeForLead($arrSrch)
	{
		try
		{
			$arrData=array();
			$this->dbConn = parent::BeginTransaction();
			$strQuery="select u.[user_id],u.ad_user_name,u.[user_name],u.[zone],d.[name] as designation_name,dept.[name] as dept_name,
			u.designation_id,u.department_id
			from users u
			left join designation d on d.designation_id=u.designation_id
			left join department dept on dept.department_id=u.department_id 
			ORDER BY d.[name]
			";
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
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
	




	public function InsertUpdatesSalesApproverStage($arrData)
	{
		try
		{
			//echo '<pre>'; print_r($arrData);die;
			
			
			if(ApexCount($arrData)>0)
			{
			
				if($arrData[0]['intStageId']>0)
				{
					$strQuery="UPDATE [sales_stage] SET 
					[priority]='".$arrData[0]['priority']."'
					,[stage_name]='".$arrData[0]['stage_name']."'
					,[type]='".$arrData[0]['type']."'
					,[is_final]='".$arrData[0]['is_final']."'
					,[updated_on]='".$arrData[0]['updated_on']."'
					WHERE sales_stage_id='".$arrData[0]['intStageId']."' ";	
				}
				else
				{
					
					$strQuery="INSERT INTO [sales_stage](
					[priority]
					,[stage_name]
					,[type]
					,[is_final]
					,[created_on]
					,[updated_on]
					) VALUES
					(
					'".$arrData[0]['priority']."',
					'".$arrData[0]['stage_name']."',
					'".$arrData[0]['type']."',
					'".$arrData[0]['is_final']."',
					'".$arrData[0]['created_on']."',
					'".$arrData[0]['updated_on']."'
					)";
					
				}
				//echo '<pre>'; print_r($strQuery);
				$this->dbConn = parent::BeginTransaction();
				$intStageId= parent::insert($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				if($arrData[0]['intStageId']>0)
					$intStageId=$arrData[0]['intStageId'];	
			
				if($intStageId>0)
				{
					
					$strDelQuery="DELETE FROM sales_approver_stage WHERE sales_stage_id='".$intStageId."' ";
					//echo '<pre>'; print_r($strDelQuery);
					
					$this->dbConn = parent::BeginTransaction();
					parent::execute($strDelQuery,false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
				
					foreach($arrData as $val)
					{
						$strStageQuery="INSERT INTO [sales_approver_stage](
						[sales_stage_id]
						,[designation_id]
						,[user_id]
						,[division_id]
						,[department_id]
						,[zones]
						,[is_final_notif_to_user]
						,[created_on]
						,[updated_on]
						,[is_approver_initiator]
						) VALUES
						(
						'".$intStageId."'
						,'".$val['designation_id']."'
						,'".$val['user_id']."'
						,'".$val['division_id']."'
						,'".$val['department_id']."'
						,'".$val['zones']."'
						,'".$val['is_final_notif_to_user']."'
						,'".$val['created_on']."'
						,'".$val['updated_on']."'
						,'".$val['is_approver_initiator']."'	
						)";
							
						//echo '<pre>'; print_r($strStageQuery);
						$this->dbConn = parent::BeginTransaction();
						parent::insert($strStageQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
						
					}
				}	
			}
			
			
			
			//die;
			return $intStageId;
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
	
	
	public function GetStageData($arrSrch)
	{
		try
		{
			$arrData=array();
			$this->dbConn = parent::BeginTransaction();
			
			$intStageId=$arrSrch['intStageId'];
			if($intStageId>0)
				$intStageIdWhereClause=" AND ast.sales_stage_id='".$intStageId."' ";
				
			$ApproverListWhereClause='';
			$leftjoin=" "; 
			$fileds=' ';
			if($arrSrch['flag']=='ApproverList')
			{
				$ApproverListWhereClause=" AND (is_approver_initiator='Approver' OR is_approver_initiator='Both') ";
				$leftjoin=" left join tbl_sales_approve a on a.user_id=apps.user_id and apps.sales_stage_id=a.sales_stage_id and a.sales_enquiry_id='".$arrSrch['intEnquirySalesId']."' ";
				
				$fileds=" ,a.remarks,a.sales_approve_id,a.user_id as approval_person_id,a.approve_status,a.updated_on as status_update_date ";
			
			}		
				
			if($arrSrch['flag']=='FinalNotification')
			{
				$ApproverListWhereClause=" AND ast.is_final='Yes' AND apps.[is_final_notif_to_user]='Yes' ";
			}	
				
			
			
			
			$strQuery="SELECT ast.stage_name,ast.[priority],ast.sales_stage_id as stage_id ,ast.[type],ast.[is_final], apps.*,
			u.[user_name],d.[name] as designation_name,u.email,u.email ".$fileds."
			FROM sales_stage ast
			LEFT JOIN sales_approver_stage as apps on apps.sales_stage_id=ast.sales_stage_id
			LEFT JOIN users u on u.[user_id]=apps.[user_id]
			LEFT JOIN designation d on d.[designation_id]=u.designation_id
			".$leftjoin."
			where [type]='".$arrSrch['strType']."' ".$intStageIdWhereClause.$ApproverListWhereClause." ORDER BY ast.[priority] ";
			
			//echo '<pre>'; print_r($strQuery);
			$arrData= parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			$arrStageData=array();
			if(ApexCount($arrData)>0 && ($arrSrch['flag']=='List' ||  $arrSrch['flag']=='ApproverList'))
			{
				foreach($arrData as  $val)
				{
					$arrStageData[$val->STAGE_NAME.'@@'.$val->SALES_STAGE_ID][]=$val;
				}
			}
			else
			{
				$arrStageData=$arrData;
			}
			
			return $arrStageData;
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
	public function DeleteStage($arrDelData)
	{
		try
		{
			$arrData=array();
			$this->dbConn = parent::BeginTransaction();
			
			$intStageId=$arrDelData['intStageId'];
			
			$strDel1=" DELETE FROM sales_stage where sales_stage_id='".$intStageId."' ";
			$strDel2=" DELETE FROM sales_approver_stage where sales_stage_id='".$intStageId."' ";
			
			$intId=parent::execute($strDel1,false,$this->dbConn);
			parent::execute($strDel2,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
		
			
			return $intId;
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
	
	public function GetFromWhichStageAddedEnquiry($arrSearch)
	{
		try
		{
			$arrData=array();
			$this->dbConn = parent::BeginTransaction();
			
			$lastActivityById=$arrSearch['lastActivityById'];
			$strType=$arrSearch['strType'];
			
			$strQuery=" select [priority]
			from sales_approver_stage ap
			left join sales_stage s on s.sales_stage_id=ap.sales_stage_id
			where [user_id]='".$lastActivityById."' and type='".$strType."' group by [priority]
			order by [priority]";
			
		
			$arrData=parent::executeQuery($strQuery,false,$this->dbConn);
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
	
	

}





/*
CREATE TABLE [dbo].[sales_approver_stage](
	[sales_approver_stage_id] [int] IDENTITY(1,1) NOT NULL,
	[priority] [int] NOT NULL,
	[designation_id] [int] NOT NULL,
	[user_id] [int] NOT NULL,
	[division_id] [text] NULL,
	[department_id] [int] NULL,
	[zones] [text] NULL,
	[is_final] [text] NULL,
	[notif_to_user] [text] NULL,
	[created_on] [datetime] NULL,
	[updated_on] [datetime] NULL,
 CONSTRAINT [PK_sales_approver_stage] PRIMARY KEY CLUSTERED 
(
	[sales_approver_stage_id] ASC
)WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON) ON [PRIMARY]
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]


CREATE TABLE [dbo].[sales_stage](
	[sales_stage_id] [int] IDENTITY(1,1) NOT NULL,
	[priority] [int] NOT NULL,
	[stage_name] [text] NOT NULL,
	[created_on] [datetime] NULL,
	[updated_on] [datetime] NULL,
 CONSTRAINT [PK_sales_stage] PRIMARY KEY CLUSTERED 
(
	[sales_stage_id] ASC
)WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON) ON [PRIMARY]
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]

*/

?>	


