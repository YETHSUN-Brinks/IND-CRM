<?php
include 'pathDao.php';
require_once ("BaseDao.php");
require_once ($path."BL/DynamicTabCommonFuncManager.php");
class CRMDao extends BaseDao
{
	private $dbConn;
	private $objDynamicTabCommonFuncManager;

	function __construct()
	{
		$this->objDynamicTabCommonFuncManager = new DynamicTabCommonFuncManager();
	}
	
	public function InsertUpdateContractData($arrCompData,$arrContractData,$arrMatrixData,$arrDocumentDetails)
	{
		try		 
		{
			$this->dbConn = parent::BeginTransaction();
			
			if(ApexCount($arrCompData)>0)
			{
				$strCompanyDetailsQuery="INSERT INTO company(company_name,company_code,website,type,created_by,created_on,updated_on)VALUES
				('".$arrCompData['strCompanyName']."','".$arrCompData['strCompanyCode']."','".$arrCompData['strCompanyWebsite']."',
				'".$arrCompData['strCompanyType']."','".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."',
				'".date('Y-m-d H:i:s')."')";
				
				$intCompanyId = parent::insert($strCompanyDetailsQuery, false,$this->dbConn);
				
				$strCompanyLocationQuery="INSERT INTO company_location(company_id,address,email,contact_no,locality,country,state,district,
				created_by,created_on,updated_on)VALUES
				('".$intCompanyId."','".$arrCompData['strCompanyAddress']."','".$arrCompData['strCompanyEmail']."',
				'".$arrCompData['strCompanyPhone']."','".$arrCompData['strLocality']."','".$arrCompData['strCountry']."','".$arrCompData['strState']."',
				'".$arrCompData['strDistrict']."','".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."',
				'".date('Y-m-d H:i:s')."')";
				
				$intCompanyLocId = parent::insert($strCompanyLocationQuery, false,$this->dbConn);
			}
			else
			{
				$intCompanyId=$arrContractData['intCompanyId'];
			}
			if($arrContractData['flag']=='Extend')
			{
				if(ApexCount($arrContractData)>0)
				{
					$strContractQuery="INSERT INTO contract(parent_contract_id,division,nature_of_contract,type,company_id,contact_person_name,
					contact_person_email,contact_person_phone,sun_account_code,summary,start_date,end_date,
					renewal_type,value_per_anum,total_contract_value,margin,contract_type,created_by,created_on,status,contract_given_to,sales_enquiry_id)VALUES
					('".$arrContractData['intContractId']."','".$arrContractData['intDivisionId']."','".$arrContractData['intNatureOfContractId']."','".$arrContractData['strContractFor']."',
					'".$intCompanyId."','".$arrContractData['strContactPersonName']."','".$arrContractData['strContactPersonEmail']."',
					'".$arrContractData['strContactPersonMobile']."','".$arrContractData['strSUNAccNo']."',
					'".$arrContractData['strContractSumm']."','".$arrContractData['strContractStartDate']."',
					'".$arrContractData['strContractEndDate']."','".$arrContractData['strAutoRenewal']."',
					'".$arrContractData['strAutoContractValue']."','".$arrContractData['strAutoContractTotValue']."',
					'".$arrContractData['strAutoContractMargin']."','".$arrContractData['strContractType']."',
					'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','Draft','".$arrContractData['strServiceGivenToName']."','".$arrContractData['intEnquirySalesId']."')";
					
					$intContractId = parent::insert($strContractQuery, false,$this->dbConn);
					
					$arrHistoryJson=array("arrCompData"=>$arrCompData,"arrContractData"=>$arrContractData,"arrMatrixData"=>$arrMatrixData);
					$arrHistoryJson=json_encode($arrHistoryJson);
					
					$strContractHistory="INSERT INTO history(contract_id,comment,contract_changes,created_by,created_on,status)VALUES
					('".$intContractId."','Contract Added','".$arrHistoryJson."','".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','Under-Review')";
					
					
					if($arrContractData['intEnquirySalesId']>0 && $intContractId>0)
					{
						$strUpdateSalesQuery=" UPDATE tbl_sales_enquiry SET contract_id='".$intContractId."' WHERE sales_enquiry_id=".$arrContractData['intEnquirySalesId']." ";
						parent::insert($strUpdateSalesQuery, false,$this->dbConn);
					}
					
					
					$intContractHistoryId = parent::insert($strContractHistory, false,$this->dbConn);
					
				}
				if(ApexCount($arrMatrixData)>0)
				{
					foreach($arrMatrixData as $data)
					{
						$strQuery = "INSERT INTO contract_matrix(contract_id,order_no,division_id,role,department_id,responsible_person_ids,
						created_by,created_on,updated_on)VALUES
						('".$intContractId."','".$data['strOrder']."','".$data['intDivisionId']."',
						'".$data['intRole']."','".$data['intDepartmentId']."','".$data['strUsers']."',
						'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."'
						)";
						$intId = parent::insert($strQuery,false,$this->dbConn);
					}
				}
				if(ApexCount($arrDocumentDetails)>0)
				{
					foreach($arrDocumentDetails as $docs)
					{
						if($docs['intDocumentId']=="")
						{
							$strInsertDoc="INSERT INTO document(document_category_id,contract_id,document_file_name,document_file_ext,
							created_by,created_on,updated_on)VALUES
							('".$docs['intDocCatId']."','".$intContractId."','".$docs['strDocFileName']."','".$docs['strDocExt']."',
							'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."'
							)";
							$intDocId = parent::insert($strInsertDoc,false,$this->dbConn);
							
							if($docs['strDocTempName']!='')
							{
								$filePath=CONTRACT_DOCS.$intContractId.'_'.$intDocId.'.'.$docs['strDocExt'];
								move_uploaded_file($docs['strDocTempName'],$filePath);
							}
						}
						else
						{
							$strUpdateDoc="UPDATE document SET document_file_name='".$docs['strDocFileName']."' , document_file_ext='".$docs['strDocExt']."',
							updated_on='".date('Y-m-d H:i:s')."'
							WHERE document_id='".$docs['intDocumentId']."' AND document_category_id='".$docs['intDocCatId']."'";
							$intDocId = parent::insert($strUpdateDoc,false,$this->dbConn);
							
							if($docs['strDocTempName']!='')
							{
								$filePath=CONTRACT_DOCS.$intContractId.'_'.$docs['intDocumentId'].'.'.$docs['strDocExt'];
								move_uploaded_file($docs['strDocTempName'],$filePath);
							}
						}
					}
				}
			}
			else
			{
				if(ApexCount($arrContractData)>0)
				{
					if($arrContractData['intContractId']!='' && $arrContractData['intContractId']>0)
					{
						$strContractQuery="UPDATE contract SET division='".$arrContractData['intDivisionId']."',
						nature_of_contract='".$arrContractData['intNatureOfContractId']."',type='".$arrContractData['strContractFor']."',
						company_id='".$intCompanyId."',contact_person_name='".$arrContractData['strContactPersonName']."',
						contact_person_email='".$arrContractData['strContactPersonEmail']."',contact_person_phone='".$arrContractData['strContactPersonMobile']."',
						sun_account_code='".$arrContractData['strSUNAccNo']."',summary='".$arrContractData['strContractSumm']."',
						start_date='".$arrContractData['strContractStartDate']."',end_date='".$arrContractData['strContractEndDate']."',
						renewal_type='".$arrContractData['strAutoRenewal']."',value_per_anum='".$arrContractData['strAutoContractValue']."',
						total_contract_value='".$arrContractData['strAutoContractTotValue']."',margin='".$arrContractData['strAutoContractMargin']."',
						contract_type='".$arrContractData['strContractType']."',contract_given_to='".$arrContractData['strServiceGivenToName']."',
						updated_by='".$_SESSION['USER_ID']."',updated_on='".date('Y-m-d H:i:s')."' 
						WHERE contract_id='".$arrContractData['intContractId']."'";
						
						$intRetId = parent::insert($strContractQuery, false,$this->dbConn);
						$intContractId=$arrContractData['intContractId'];
					}
					else
					{
						$strContractQuery="INSERT INTO contract(division,nature_of_contract,type,company_id,contact_person_name,
						contact_person_email,contact_person_phone,sun_account_code,summary,start_date,end_date,
						renewal_type,value_per_anum,total_contract_value,margin,contract_type,created_by,created_on,status,contract_given_to,sales_enquiry_id)VALUES
						('".$arrContractData['intDivisionId']."','".$arrContractData['intNatureOfContractId']."','".$arrContractData['strContractFor']."',
						'".$intCompanyId."','".$arrContractData['strContactPersonName']."','".$arrContractData['strContactPersonEmail']."',
						'".$arrContractData['strContactPersonMobile']."','".$arrContractData['strSUNAccNo']."',
						'".$arrContractData['strContractSumm']."','".$arrContractData['strContractStartDate']."',
						'".$arrContractData['strContractEndDate']."','".$arrContractData['strAutoRenewal']."',
						'".$arrContractData['strAutoContractValue']."','".$arrContractData['strAutoContractTotValue']."',
						'".$arrContractData['strAutoContractMargin']."','".$arrContractData['strContractType']."',
						'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','Draft','".$arrContractData['strServiceGivenToName']."','".$arrContractData['intEnquirySalesId']."')";
						
						$intContractId = parent::insert($strContractQuery, false,$this->dbConn);
						
						$arrHistoryJson=array("arrCompData"=>$arrCompData,"arrContractData"=>$arrContractData,"arrMatrixData"=>$arrMatrixData);
						$arrHistoryJson=json_encode($arrHistoryJson);
						
						$strContractHistory="INSERT INTO history(contract_id,comment,contract_changes,created_by,created_on,status)VALUES
						('".$intContractId."','Contract Added','".$arrHistoryJson."','".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','Under-Review')";
						
						$intContractHistoryId = parent::insert($strContractHistory, false,$this->dbConn);
						
						if($arrContractData['intEnquirySalesId']>0 && $intContractId>0)
						{
							$strUpdateSalesQuery=" UPDATE tbl_sales_enquiry SET contract_id='".$intContractId."' WHERE sales_enquiry_id=".$arrContractData['intEnquirySalesId']." ";
							parent::insert($strUpdateSalesQuery, false,$this->dbConn);
						}
					
					}
					
				}
				if(ApexCount($arrMatrixData)>0)
				{
					foreach($arrMatrixData as $data)
					{
						$strQuery = "INSERT INTO contract_matrix(contract_id,order_no,division_id,role,department_id,responsible_person_ids,
						created_by,created_on,updated_on)VALUES
						('".$intContractId."','".$data['strOrder']."','".$data['intDivisionId']."',
						'".$data['intRole']."','".$data['intDepartmentId']."','".$data['strUsers']."',
						'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."'
						)";
						$intId = parent::insert($strQuery,false,$this->dbConn);
					}
				}
				if(ApexCount($arrDocumentDetails)>0)
				{
					foreach($arrDocumentDetails as $docs)
					{
						if($docs['intDocumentId']=="")
						{
							$strInsertDoc="INSERT INTO document(document_category_id,contract_id,document_file_name,document_file_ext,
							created_by,created_on,updated_on)VALUES
							('".$docs['intDocCatId']."','".$intContractId."','".$docs['strDocFileName']."','".$docs['strDocExt']."',
							'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."'
							)";
							$intDocId = parent::insert($strInsertDoc,false,$this->dbConn);
							
							if($docs['strDocTempName']!='')
							{
								$filePath=CONTRACT_DOCS.$intContractId.'_'.$intDocId.'.'.$docs['strDocExt'];
								move_uploaded_file($docs['strDocTempName'],$filePath);
							}
						}
						else
						{
							$strUpdateDoc="UPDATE document SET document_file_name='".$docs['strDocFileName']."' , document_file_ext='".$docs['strDocExt']."',
							updated_on='".date('Y-m-d H:i:s')."'
							WHERE document_id='".$docs['intDocumentId']."' AND document_category_id='".$docs['intDocCatId']."'";
							$intDocId = parent::insert($strUpdateDoc,false,$this->dbConn);
							
							if($docs['strDocTempName']!='')
							{
								$filePath=CONTRACT_DOCS.$intContractId.'_'.$docs['intDocumentId'].'.'.$docs['strDocExt'];
								move_uploaded_file($docs['strDocTempName'],$filePath);
							}
						}
					}
				}
			}
			
			if(($arrContractData['flag']=='Extend' || $arrContractData['intContractId']==''))
			{
				$strEmailQuery="select a.contract_matrix_id,b.user_id,b.email,b.mobile,b.user_name,c.*,d.company_name,
				e.name as nature_of_cont,f.name as division_name
				from contract_matrix a
			    left join users b on a.responsible_person_ids=user_id
				left join contract c on a.contract_id=c.contract_id
				left join company d on c.company_id=d.company_id
				left join nature_of_contract e on c.nature_of_contract=e.nature_of_contract_id
				left join division f on c.division=f.division_id
				WHERE a.contract_id='".$intContractId."'";
				
				$arrData=parent::executeQuery($strEmailQuery,false,$this->dbConn);
			}
			else
			{
				$arrData=$intContractId;
			}
			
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
	public function GetContractDataBySearch($arrSrch)
	{
		try		 
		{
			if($arrSrch['intContractId']!='' && $arrSrch['intContractId']>0)
			{
				$strContractIdWhereClause=" AND a.contract_id='".$arrSrch['intContractId']."' ";
			}
			if($arrSrch['strContractType']!='')
			{
				$strContractTypeWhereClause=" AND CONVERT(VARCHAR(MAX), a.type)='".$arrSrch['strContractType']."' ";
			}
			if($_SESSION['USER_TYPE']=="Employee")
			{
				$strUserIdWhereClause=" AND responsible_person_ids='".$_SESSION['USER_ID']."' ";
			}
			
			if($arrSrch['intDivisionId']!='')
			{
				$strDivisionIdWhereClause=" AND CONVERT(VARCHAR(MAX), a.division)='".$arrSrch['intDivisionId']."' ";
			}
			if($arrSrch['intNatureOfContractId']!='')
			{
				$strNatureOfContractIdWhereClause=" AND CONVERT(VARCHAR(MAX), a.nature_of_contract)='".$arrSrch['intNatureOfContractId']."' ";
			}
			if($arrSrch['intCompanyId']!='')
			{
				$strCompanyIdWhereClause=" AND CONVERT(VARCHAR(MAX), a.company_id)='".$arrSrch['intCompanyId']."' ";
			}
			if($arrSrch['strStatus']!='')
			{
				$strStatusWhereClause=" AND CONVERT(VARCHAR(MAX), a.status)='".$arrSrch['strStatus']."' ";
			}
			if($arrSrch['strSUNNumber']!='')
			{
				$strSUNNumberWhereClause=" AND CONVERT(VARCHAR(MAX), a.sun_account_code)='".$arrSrch['strSUNNumber']."' ";
			}
			if($arrSrch['strStartMonth']!='')
			{
				$strStartMonthWhereClause=" AND CONVERT(VARCHAR,start_date, 23)>='".$arrSrch['strStartMonth']."-01' ";
			}
			if($arrSrch['strEndMonth']!='')
			{
				$strEndMonthWhereClause=" AND CONVERT(VARCHAR,end_date, 23)<='".$arrSrch['strEndMonth']."-31' ";
			}
			
			$strQuery = "SELECT distinct a.*,b.name AS division_name,c.name AS nature_of_contract_name,d.company_name FROM contract a LEFT JOIN division b ON a.division=b.division_id LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id LEFT JOIN company d on a.company_id=d.company_id LEFT JOIN contract_matrix e on e.contract_id=a.contract_id WHERE a.contract_id>0 ".$strContractIdWhereClause.$strContractTypeWhereClause.$strUserIdWhereClause.
			$strDivisionIdWhereClause.$strNatureOfContractIdWhereClause.$strCompanyIdWhereClause.$strStatusWhereClause.
			$strSUNNumberWhereClause.$strStartMonthWhereClause.$strEndMonthWhereClause;
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			if($arrSrch['flag']=='Details')
			{
				$arrContract=array();
				if(ApexCount($arrData)>0)
				{
					foreach($arrData as $data)
					{
						$arrContract[$data->DIVISION."@_@".$data->DIVISION_NAME][$data->CONTRACT_ID]=$data;
						
						$strNextStep="SELECT TOP 1 b.user_id,b.user_name,b.user_type,c.name as dept_name,a.contract_matrix_id
						FROM contract_matrix a
						LEFT JOIN users b ON b.user_id IN(a.responsible_person_ids)
						LEFT JOIN department c ON a.department_id=c.department_id
						WHERE a.status='0' AND a.contract_id='".$data->CONTRACT_ID."'
						ORDER BY a.order_no ASC";
						
						$this->dbConn = parent::BeginTransaction();
						$arrNextData = parent::executeQuery($strNextStep,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
						
						if(ApexCount($arrNextData)>0)
						{
							$arrNextStep[$data->CONTRACT_ID]=$arrNextData[0];
						}
					}
				}
				$arrReturn=array("arrContract"=>$arrContract,"arrNextStep"=>$arrNextStep);
				//echo '<pre>'; print_r($arrReturn);die;
				return $arrReturn;
			}
			elseif($arrSrch['flag']=='Mail')
			{
				$arrContract=array();
				$arrNextStep=array();
				if(ApexCount($arrData)>0)
				{
					foreach($arrData as $data)
					{
						$arrContract=$data;
						
						$strNextStep="SELECT TOP 1 b.user_id,b.user_name,b.email,b.user_type,c.name as dept_name,a.contract_matrix_id
						FROM contract_matrix a
						LEFT JOIN users b ON b.user_id IN(a.responsible_person_ids)
						LEFT JOIN department c ON a.department_id=c.department_id
						WHERE a.status='0' AND a.contract_id='".$data->CONTRACT_ID."'
						ORDER BY a.order_no ASC";
						
						$this->dbConn = parent::BeginTransaction();
						$arrNextData = parent::executeQuery($strNextStep,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
						
						if(ApexCount($arrNextData)>0)
						{
							$arrNextStep=$arrNextData[0];
						}
					}
				}
				$arrReturn=array("arrContract"=>$arrContract,"arrNextStep"=>$arrNextStep);
				//echo '<pre>'; print_r($arrReturn);die;
				return $arrReturn;
			}
			else
			{
				return $arrData;
			}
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
	public function UpdateContractInputField($arrInsertData)
	{
		try		 
		{
			$strQuery = "UPDATE contract SET input_fields_value='".$arrInsertData['arrInputFields']."',status='Under-Review'
			WHERE contract_id>0 AND contract_id='".$arrInsertData['intContractId']."'";
			//echo '<pre>'; print_r($strQuery); 
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::execute($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			//echo '<pre>P='; print_r($arrData); die;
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
	public function UpdateContractsReviewUpdate($arrInsertData)
	{
		try		 
		{
			if($arrInsertData['SubmitBtn']=="Update")
			{
				$strQuery="INSERT INTO history_matrix_comment(contract_id,contract_matrix_id,comment,created_on,created_by)VALUES
				('".$arrInsertData['intContractId']."','".$arrInsertData['intContractMatrixId']."','".$arrInsertData['strObComment']."',
				'".date('Y-m-d H:i:s')."','".$_SESSION['USER_ID']."')";
				
				$this->dbConn = parent::BeginTransaction();
				$intReturnId = parent::insert($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				//echo 'R <pre>'; print_r($intReturnId); die;
			}
			elseif($arrInsertData['SubmitBtn']=="Approve")
			{
				$strQuery="INSERT INTO history_matrix_comment(contract_id,contract_matrix_id,comment,created_on,created_by)VALUES
				('".$arrInsertData['intContractId']."','".$arrInsertData['intContractMatrixId']."','".$arrInsertData['strObComment']."',
				'".date('Y-m-d H:i:s')."','".$_SESSION['USER_ID']."')";
				
				$this->dbConn = parent::BeginTransaction();
				$intReturnId = parent::insert($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if($intReturnId)
				{
					$strCheckQuery="SELECT COUNT(contract_matrix_id) as tot_count
					FROM contract_matrix WHERE contract_id='".$arrInsertData['intContractId']."' AND status='0'";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckData = parent::executeQuery($strCheckQuery,false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
					$strQuery="UPDATE contract_matrix SET status='1' WHERE contract_matrix_id='".$arrInsertData['intContractMatrixId']."'";
					$this->dbConn = parent::BeginTransaction();
					$arrData = parent::insert($strQuery,false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
					if($arrCheckData[0]->TOT_COUNT==1)
					{
						$strQuery="UPDATE contract_matrix SET status='2' WHERE contract_matrix_id='".$arrInsertData['intContractMatrixId']."'";
						$this->dbConn = parent::BeginTransaction();
						$arrData = parent::insert($strQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
						
						$strQuery="UPDATE contract SET status='Approved',updated_by='".$_SESSION['USER_ID']."',
						updated_on='".date('Y-m-d H:i:s')."' WHERE contract_id='".$arrInsertData['intContractId']."'";
						$this->dbConn = parent::BeginTransaction();
						$arrData = parent::insert($strQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
					}
				}
			}
			elseif($arrInsertData['SubmitBtn']=="Reject")
			{
				$strQuery="INSERT INTO history_matrix_comment(contract_id,contract_matrix_id,comment,created_on,created_by)VALUES
				('".$arrInsertData['intContractId']."','".$arrInsertData['intContractMatrixId']."','".$arrInsertData['strObComment']."',
				'".date('Y-m-d H:i:s')."','".$_SESSION['USER_ID']."')";
				
				$this->dbConn = parent::BeginTransaction();
				$intReturnId = parent::insert($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if($intReturnId)
				{
					
					$strQuery="UPDATE contract_matrix SET status='3' WHERE contract_matrix_id='".$arrInsertData['intContractMatrixId']."'";
					$this->dbConn = parent::BeginTransaction();
					$arrData = parent::insert($strQuery,false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
					$strQuery="UPDATE contract SET status='Rejected',updated_by='".$_SESSION['USER_ID']."',
					updated_on='".date('Y-m-d H:i:s')."' WHERE contract_id='".$arrInsertData['intContractId']."'";
					$this->dbConn = parent::BeginTransaction();
					$arrData = parent::insert($strQuery,false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
				}
			}
			
			return true;			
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
	public function GetContractConverstionData($arrSrch)
	{
		try		 
		{
			if($arrSrch['intContractId']!='' && $arrSrch['intContractId']>0)
			{
				$strContractIdWhereClause=" AND a.contract_id='".$arrSrch['intContractId']."' ";
			}
			
			$strQuery = "SELECT a.*,b.role,c.name AS dept_name,d.user_name
			FROM history_matrix_comment a
			LEFT JOIN contract_matrix b ON a.contract_matrix_id=b.contract_matrix_id
			LEFT JOIN department c ON b.department_id=c.department_id
			LEFT JOIN users d ON a.created_by=d.user_id
			WHERE a.contract_id>0 ".$strContractIdWhereClause."
			ORDER BY a.created_on ASC";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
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
	public function GetContractDBMoreData($arrSrch)
	{
		try		 
		{
			$this->dbConn = parent::BeginTransaction();
			
			if($arrSrch['flag']=="Status")
			{
				$strDivisionNatureWise="SELECT COUNT(CASE WHEN a.status='Draft' THEN 1 END) AS tot_draft,
				COUNT(CASE WHEN a.status='Under-Review' THEN 1 END) AS tot_ur,
				COUNT(CASE WHEN a.status='Approved' THEN 1 END) AS tot_approve,
				COUNT(CASE WHEN a.status='Rejected' THEN 1 END) AS tot_reject,
				b.division_id,b.name
				FROM contract a
				LEFT JOIN division b ON a.division=b.division_id 
				LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id 
				LEFT JOIN company d on a.company_id=d.company_id 
				WHERE a.contract_id>0 
				GROUP BY b.division_id,b.name";
				
				$arrOverallWise= parent::executeQuery($strDivisionNatureWise,false,$this->dbConn);
			}
			elseif($arrSrch['flag']=="Value")
			{
				$strDivisionAmtWise="SELECT sum(a.value_per_anum) as value_per_anum,
				sum(a.total_contract_value) as total_contract_value,b.division_id,b.name
				FROM contract a 
				LEFT JOIN division b ON a.division=b.division_id 
				LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id 
				LEFT JOIN company d on a.company_id=d.company_id 
				WHERE a.contract_id>0 AND a.status='Approved'
				GROUP BY b.division_id,b.name";
				$arrOverallWise= parent::executeQuery($strDivisionAmtWise,false,$this->dbConn);
			}
			
			parent::EndTransaction($this->dbConn);
			
			return $arrOverallWise;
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


