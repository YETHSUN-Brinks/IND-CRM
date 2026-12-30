<?php
ob_start();

ini_set('display_errors',0);
include ('../Includes/Functions.php');
include ('../Includes/ConstantArray.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');
require_once ('../../BL/SalesManager.php');
$objMasterManager=new MasterManager();
$objUserManager = new UserManager();
$objSalesManager = new SalesManager();

$pageName="Sales Leads";
$intUserId=$_SESSION['USER_ID'];
$strUserType=$_SESSION['USER_TYPE'];
$strUserName=$_SESSION['USER_NAME'];
$strUserEmailId=$_SESSION['EMAIL'];
$intUserMobileNo=$_SESSION['MOBILE'];
$strUserStatus=$_SESSION['USER_STATUS']; 
$isEmailVarified=$_SESSION['IS_EMAIL_VERIFIED'];  
$strImg=$_SESSION['USER_IMAGE'];
$isAdmin=$_SESSION['IS_ADMIN'];

$paramArray = GetQueryStringParameters();
(isset($paramArray['action']))? $action=$paramArray['action'] : $action="";
(isset($paramArray['msg']))? $msg=$paramArray['msg'] : $msg="";

$IsSuperAdmin = false;
if($strUserType=='SuperAdmin')
{
	$IsSuperAdmin = true; 
	$_SESSION['Add'] = 'Yes';
	$_SESSION['Edit'] = 'Yes';
	$_SESSION['Delete'] = 'Yes';
}
else
{
	$currentPagePerm = CheckPermission();
}

$strTypeUser='Customer';
$arrSrch=array('strType'=>$strTypeUser,'flag'=>'Parent');
$arrEnquiryStatus=$objSalesManager->GetEnquiryStatus($arrSrch);
$arrSearchData=array();
$arrProductData=$objSalesManager->GetDivisionWiseContract($arrSearchData);


$arrSearch = array("strEnquiryType"=>'Customer',"intDivisionId"=>$intDivisionId);
$arrSalesLeads=$objSalesManager->GetSalesLeadsData($arrSearch);
$arrUserDetails = $objSalesManager->GetUserInformation($arrSearch);	
switch($action)
{
  case 'Search':

  	$searchBy=(isset($paramArray['searchBy']))? $paramArray['searchBy'] : $_POST['searchBy'];
	$startDate=(isset($paramArray['startDate']))? $paramArray['startDate'] : $_POST['startDate'];
	$endDate=(isset($paramArray['endDate']))? $paramArray['endDate'] : $_POST['endDate'];
	$strEnquiryFrom=(isset($paramArray['strEnquiryFrom']))? $paramArray['strEnquiryFrom'] : $_POST['strEnquiryFrom'];
	$intDivisionId=(isset($paramArray['intDivisionId']))? $paramArray['intDivisionId'] : $_POST['intDivisionId'];
	$intNatureOfContractId=(isset($paramArray['intNatureOfContractId']))? $paramArray['intNatureOfContractId'] : $_POST['intNatureOfContractId'];
	$intEnquiryStatusId=(isset($paramArray['intEnquiryStatusId']))? $paramArray['intEnquiryStatusId'] : $_POST['intEnquiryStatusId'];
	$subEnquiryId=(isset($paramArray['subEnquiryId']))? $paramArray['subEnquiryId'] : $_POST['subEnquiryId'];
	$strCompanyName=(isset($paramArray['strCompanyName']))? $paramArray['strCompanyName'] : $_POST['strCompanyName'];
	$followUpByUserId=(isset($paramArray['followUpByUserId']))? $paramArray['followUpByUserId'] : $_POST['followUpByUserId'];
	$strRequestBy=(isset($paramArray['strRequestBy']))? $paramArray['strRequestBy'] : $_POST['strRequestBy'];
	$strRefBy=(isset($paramArray['strRefBy']))? $paramArray['strRefBy'] : $_POST['strRefBy'];
  
  
	$arrSearch = array(
	"strEnquiryType"=>'Customer',
	"searchBy"=>$searchBy,
	"startDate"=>$startDate,
	"endDate"=>$endDate,
	"strEnquiryFrom"=>$strEnquiryFrom,
	"intDivisionId"=>$intDivisionId,
	"intNatureOfContractId"=>$intNatureOfContractId,
	"intEnquiryStatusId"=>$intEnquiryStatusId,
	"subEnquiryId"=>$subEnquiryId,
	"strCompanyName"=>$strCompanyName,
	"followUpByUserId"=>$followUpByUserId,
	"strRequestBy"=>$strRequestBy,
	"strRefBy"=>$strRefBy
	);
	
	$arrSalesLeads=$objSalesManager->GetSalesLeadsData($arrSearch);
	
	
	$action='';
  break;
  
  case 'InsertUpdate':
      
		$intEnquirySalesId=$_POST['intEnquirySalesId'];
		list($strCompanyName,$strCompanySun)=explode('@_@',$_POST['strCompanyName']);
		
		$strCompanyAddress=$_POST['strCompanyAddress'];
		$strCountryName=$_POST['strCountryName'];
		$strstateName=$_POST['strstateName'];		
		$strZipCode=$_POST['strZipCode'];
		$intPhoneNumber=$_POST['intPhoneNumber'];
		$strActionDetails=$_POST['strActionDetails'];
		$strRequestName=$_POST['strRequestName'];
		$strRequestDesig=$_POST['strRequestDesig'];
		$strEmail=$_POST['strEmail'];
		$intMobileNo=$_POST['intMobileNo'];
		$strRefrenceName=$_POST['strRefrenceName'];
		$strRefrenceCompanyName=$_POST['strRefrenceCompanyName'];
		$strRefrenceEmail=$_POST['strRefrenceEmail'];
		$strRefrenceMobileNo=$_POST['strRefrenceMobileNo'];
		$strEnquiryFrom=$_POST['strEnquiryFrom'];
		$strEnquiryType=$_POST['strEnquiryType'];
		$intVendorCompanyId=$_POST['intVendorCompanyId'];
		list($intResponsibleUserId,$responsibleUserName)=explode('@@',$_POST['intResponsibleUserId']);
		
		$strResponsibleRemark=$_POST['strResponsibleRemark'];
		$strLastActivityDate=$_POST['strLastActivityDate'];
		$intLastPartnerStatusId=$_POST['intLastPartnerStatusId'];
		$intLastSalesStatusId=$_POST['intLastSalesStatusId'];
		
		list($intEnquiryParentStatusId,$intEnquiryStatusId,$parentSts,$childSts)=explode('@@',$_POST['intEnquiryStatusId']);
		
		$strCurrency=$_POST['strCurrency'];
		$performance=$_POST['performance'];
		
		
		
		if($_FILES['strContractAttachment']['name']!='')
		{
		   $strQustionnarExt=pathinfo($_FILES['strContractAttachment']['name'],PATHINFO_EXTENSION);
		   $strQustionnarTempdir = $_FILES['strContractAttachment']['tmp_name'];
		}
		else
		{
			$strQustionnarExt=$_POST['strContractAttachmentOld'];
		}
		
	
		
		
		$arrDivisionId=$_POST['divisionId'];
		$arrData=array();
		foreach($arrDivisionId as $divisionId)
		{
			if(ApexCount($_POST['nocId_'.$divisionId])>0)
			{
				foreach($_POST['nocId_'.$divisionId] as $nocId)
				{
					$arrData[]=array('divisionId'=>$divisionId,'nocId'=>$nocId,'remark'=>$_POST['nocRemark_'.$divisionId.'_'.$nocId]); 
				}
			}
			else
			{
				$arrData[]=array('divisionId'=>$divisionId,'nocId'=>'','remark'=>'');
			}
		}
		
		
		$intEnquiryStatusId=$_POST['intEnquiryStatusId'];
		
		list($last_sales_enquiry_status_id,$last_parent_sales_enquiry_status_id)=explode('@@',$intEnquiryStatusId);
		
		$intCompanyId=$_POST['intCompanyId'];
		if($intCompanyId=='AddNew')
		{
			
			
			if($strCompanyName=='Add New')
			{
				$strCompanyName=$_POST['strCompanyNameNew'];
			}
			
		}	
		
		$expected_revenue_monthly=$_POST['expected_revenue_monthly'];
		$expected_revenue_one_off=$_POST['expected_revenue_one_off'];
		$project_start_date=$_POST['project_start_date'];
		$project_end_date=$_POST['project_end_date'];	
			
			
			//echo '<pre>'; print_r($_POST); 
				//echo '<pre>'; print_r($paramArray); die;
			
		
		$arrSalesData=array( 
		'strCompanyName'=>$strCompanyName,
		'strCompanyAddress'=>$strCompanyAddress,
		'strCountryName'=>$strCountryName,
		'strstateName'=>$strstateName,
		'strZipCode'=>$strZipCode,
		'intPhoneNumber'=>$intPhoneNumber,
		'strActionDetails'=>$strActionDetails,
		'strRequestName'=>$strRequestName,
		'strRequestDesig'=>$strRequestDesig,
		'strEmail'=>$strEmail,
		'intMobileNo'=>$intMobileNo,
		'strRefrenceName'=>$strRefrenceName,
		'strRefrenceCompanyName'=>$strRefrenceCompanyName,
		'strRefrenceEmail'=>$strRefrenceEmail,
		'strRefrenceMobileNo'=>$strRefrenceMobileNo,
		'strEnquiryFrom'=>$strEnquiryFrom,
		'strEnquiryType'=>$strEnquiryType,
		'intVendorCompanyId'=>$intVendorCompanyId,
		'intResponsibleUserId'=>$intResponsibleUserId,
		'strResponsibleRemark'=>$strResponsibleRemark,
		'strLastActivityDate'=>$strLastActivityDate,
		'last_parent_sales_enquiry_status_id'=>$last_parent_sales_enquiry_status_id,
		'last_sales_enquiry_status_id'=>$last_sales_enquiry_status_id,
		'strQustionnarExt'=>$strQustionnarExt,
		'strQustionnarTempdir'=>$strQustionnarTempdir,
		'intCompanyId'=>$intCompanyId,
		'strCompanyCode'=>$_POST['strCompanyCode'],
		'strGSTNumber'=>$_POST['strGSTNumber'],
		'strTANNumber'=>$_POST['strTANNumber'],
		'strCINNumber'=>$_POST['strCINNumber'],
		'strPanNumber'=>$_POST['strPanNumber'],
		'strTradeLicense'=>$_POST['strTradeLicense'],
		'strCompanyWebsite'=>$_POST['strCompanyWebsite'],
		'strCompanyType'=>$_POST['strCompanyType'],
		'strCompanyAddress'=>$_POST['strCompanyAddress'],
		'strCompanyEmail'=>$_POST['strCompanyEmail'],
		'strCompanyPhone'=>$_POST['strCompanyPhone'],
		'strPincode'=>$_POST['strPincode'],
		'strCountry'=>$_POST['strCountry'],
		'strState'=>$_POST['strState'],
		'strDistrict'=>$_POST['strDistrict'],
		'strLocality'=>$_POST['strLocality'],
		'strCustomerOldNew'=>$_POST['strCustomerOldNew'],
		'strOpportunity'=>$_POST['strOpportunity'],
		'strOpportunityCat'=>$_POST['strOpportunityCat'],
		'strOpportunityDetail'=>$_POST['strOpportunityDetail'],
		'strContactValue'=>$_POST['strContactValue'],
		'strContactMargin'=>$_POST['strContactMargin'],
		'dtContractStartDate'=>$_POST['dtContractStartDate'],
		'dtContractEndDate'=>$_POST['dtContractEndDate'],
		'strContract'=>$_POST['strContract'],
		'strContractExt'=>$strContractExt,
		'strContractTempdir'=>$strContractTempdir,
		'intEnquirySalesId'=>$intEnquirySalesId,
		'cCode'=>$_POST['cCode'],
		'strCurrency'=>$strCurrency,
		'teamMember1'=>$_POST['teamMember1'],
		'teamMember2'=>$_POST['teamMember2'],
		'teamMember3'=>$_POST['teamMember3'],
		'performance'=>$performance,
		'performance_comment'=>$_POST['performance_comment'],
		'expected_revenue_monthly'=>$_POST['expected_revenue_monthly'],
		'expected_revenue_one_off'=>$_POST['expected_revenue_one_off'],
		'project_start_date'=>$project_start_date,
		'project_end_date'=>$_POST['project_end_date']
		);
		
		
		
		
		$intSalesId=$objSalesManager->InsertUpdateSalesLeadsData($arrData,$arrSalesData);
	    //
	
		
		//echo '<pre>svsvsvsv'; print_r($arrSalesData); die;
		
		$page="ListSalesLeads.php";	
		if($strEnquiryType=='Vendor')
			$page="ListSalesLeadsVendor.php";	
	    //echo "<pre>";print_r($arrData);die;
		if($intSalesId!='')
		{
			$msg="added";
			if($intEnquirySalesId!='')	
				$msg="Updated";
				
				
			if($intEnquirySalesId=='') ///email initial leads mail
			{
				
				//$arrSrch=array('departmentName'=>'Sales');
				//$arrSalesData=$objSalesManager->GetSalesPersonForMail($arrSrch);
				
				//$arrSrch=array('intEnquirySalesId'=>'');
				//$arrSalesData=$objUserManager->GetApprovalList($arrSrch);
				
				$arrSrch=array('strType'=>$strEnquiryType,'flag'=>'ApproverList' ,'intEnquirySalesId'=>'');
				$arrSalesData=$objSalesManager->GetStageData($arrSrch);
				
				
				
				//disvisionId
				
				//echo '<pre>divisionId='; print_r($divisionId); 
				//echo '<pre>'; print_r($arrSalesData); 
				
				$arrInsertNoti=array();
				if(ApexCount($arrSalesData)>0)
				{
					foreach($arrSalesData as $stage=>$ArryVales)
					{
						foreach($ArryVales as $vales)
						{
						
								$arrDivision=array();
								$arrZonesAdded=array();
								
								if($vales->DIVISION_ID!='')
									$arrDivision=explode(',',$vales->DIVISION_ID);
									
								if($vales->ZONES!='')
									$arrZonesAdded=explode(',',$vales->ZONES);
								
								if(!in_array($_SESSION['ZONE'],$arrZonesAdded))
									continue;
									
								if(!in_array($divisionId,$arrDivision))
									continue;
						
						
						
						
							$message='';
							$message="Dear ".$vales->USER_NAME.",
							
							<br>The sales lead generated on ".date('Y-m-d').". Please look into it.";
							$message.='
								<table border="1" cellpadding="0" cellspacing="5" >
									<tr>
										<td>Company :'.$strCompanyName.'</td>
										<td>Company Address :'.$strCompanyAddress.'</td>
										<td>Mobile # :'.$intPhoneNumber.'</td>
										<td>Lead Sources :'.$strEnquiryFrom.'</td>
										<td>Enquiry Type :'.$strEnquiryType.'</td>
									
									</tr>
									<tr>
										<td>Refresh By :'.$strRefrenceName.'</td>
										<td>Refresh By Compnay:'.$strRefrenceCompanyName.'</td>
										<td>Refresh By Email :'.$strRefrenceEmail.'</td>
										<td>Refresh By Mobile :'.$strRefrenceMobileNo.'</td>
										<td>Request By :'.$strRequestName.'</td>
									</tr>
									
									<tr>
										<td>
										Enquiry ID :'.$intSalesId.'
										Lead Sources :'.$strEnquiryFrom.'</td>
										<td>Created By:'.$responsibleUserName.'</td>
										<td>Date of Creation:'.$_POST['strLastActivityDate'].'</td>
										<td colspan="2">Enquiry Status :'.$parentSts.' ('.$childSts.')'.'</td>
									</tr>
								</table>';
							$message.='<br/><br/><a href="https://crm.brinksindia.com/ui/loginuser.php" target="blank">Click here to login</a><br/>
							<p>Thanks & Regrads.</p>';
				
							
							$subject="Regarding Sales Leads Generation.";
							$to_email=$vales->EMAIL;
							
							
							$arrInsertNoti[]=array("TO_MAIL"=>$to_email,"SUBJECT"=>$subject,"MESSAGE"=>$message,'flag'=>'Multi');
						}
					}	
				}
				
				//echo '<pre>'; print_r($arrInsertNoti); die;
				$intNotiId=$objMasterManager->InsertDirectNotifications($arrInsertNoti);	
			}	
				
				
			$filePath=SALES_ATTACHMENT_EXT;
			if(!file_exists($filePath))
			{	
				mkdir($filePath, 0777, true);
			}	
			
			if($strQustionnarTempdir!='')
			{
				$target_file1 = SALES_ATTACHMENT_EXT.$intSalesId.'.'.$strQustionnarExt; 
				move_uploaded_file($strQustionnarTempdir,$target_file1);
			}

			
			
				
					
			header("location:".$page."?urlstring=".EncryptURL("action=&msg="."Sales leads ".$msg." successfully"));	
								
		}
		else 
		{
			header("location:".$page."?urlstring=".EncryptURL("action=&msg="."error"));	
		}
		
	 $action='';
	break;	
	
	
	
	case 'StatusUpdate':
		//echo "<pre>";print_r($_POST);
		//echo "<pre>";print_r($paramArray);
		
		
		$checkClicked=$_POST['checkClicked'];
		
		$intEnquirySalesId=$paramArray['intEnquirySalesId'];
		$strType=$paramArray['strType'];
		$remarks=$_POST['remarks'.$checkClicked];
		$approve_status=$_POST['approve_status'.$checkClicked];
		$approve_id=$_POST['approve_id'.$checkClicked];
		$sales_stage_id=$_POST['sales_stage_id'.$checkClicked];
		
		
		
		$arrData=array('intEnquirySalesId'=>$intEnquirySalesId,'remarks'=>$remarks,'approve_status'=>$approve_status,'intUserId'=>$intUserId,'currentDate'=>date("Y-m-d H:i:s"),'approve_id'=>$approve_id,'sales_stage_id'=>$sales_stage_id);
		//echo "<pre>";print_r($arrData);die;
		
		$intId=$objSalesManager->UpdateStatusOfEnquiry($arrData);
		if($intId)
		{
		
			
			header("location:ListSalesLeads.php?urlstring=".EncryptURL('action=ApproveLead&msg=Action has been done successfully.&intEnquirySalesId='.$intEnquirySalesId."&strType=".$strType));
				
								
		}
		else 
		{
				header("location:".$page."?urlstring=".EncryptURL("action=FollowUp&msg="."error".'&intEnquirySalesId='.$intEnquirySalesId.'&strType='.$strType));
							header("location:ListSalesLeads.php?urlstring=".EncryptURL('action=ApproveLead&msg=error&intEnquirySalesId='.$intEnquirySalesId."&strType=".$strType));

		}
		
		
		

	break;
	
	
	case 'InsertUpdateFollowUp':
      
	  	//echo "<pre>";print_r($_POST);
		//echo "<pre>";print_r($paramArray);
		$strType=$_POST['strType'];
		$intEnquiryStatusId=$_POST['intEnquiryStatusId'];
		list($childStatusId,$parentStatusId,$status)=explode('@@',$intEnquiryStatusId);
		$intEnquirySalesId=$_POST['intEnquirySalesId'];
		$salesEnquiryFollowUpId=$paramArray['salesEnquiryFollowUpId'];
		
		$follow_up_date=$_POST['follow_up_date'];
		$follow_up_time=$_POST['follow_up_time'];
		$follow_up_remark=$_POST['follow_up_remark'];
		
		
		if($_POST['next_follow_up']=='Yes')
		{
			$next_follow_up_date=$_POST['next_follow_up_date'];
			$next_follow_up_time=$_POST['next_follow_up_time'];
			$next_follow_up_remark=$_POST['next_follow_up_remark'];
			$next_follow_up_remark=trim($next_follow_up_remark);
			$next_follow_up_by_com_user_id=$intUserId;

		}		
	
		$follow_up_remark=trim($follow_up_remark);
		
		$arrFollowUpData=array(
		'intEnquirySalesId'=>$intEnquirySalesId,
		'childStatusId'=>$childStatusId,
		'parentStatusId'=>$parentStatusId,
		'follow_up_date'=>$follow_up_date,
		'follow_up_time'=>$follow_up_time,
		'follow_up_time'=>$follow_up_time,
		'follow_up_remark'=>$follow_up_remark,
		'follow_up_by_com_user_id'=>$intUserId,
		'intEnquirySalesFollowUpId'=>$salesEnquiryFollowUpId,
		'strType'=>$strType,
		'next_follow_up_date'=>$next_follow_up_date,
		'next_follow_up_time'=>$next_follow_up_time,
		'next_follow_up_remark'=>$next_follow_up_remark,
		'next_follow_up_by_com_user_id'=>$next_follow_up_by_com_user_id
		);

		//echo "<pre>arrSalesDatas=";print_r($arrSalesData);die;
		//echo "<pre>";print_r($arrFollowUpData);		
		$intFollowId=$objSalesManager->InsertUpdateSalesFollowUp($arrFollowUpData);
		
		
		if($intFollowId!='')
		{
			$msg="added";
			if($intEnquirySalesFollowUpId!='')	
				$msg="updated";
				
			if($status=='Win')
			{
			
				$arrSrch=array('strType'=>$strType,'flag'=>'FinalNotification' ,'intEnquirySalesId'=>'');
				$approverList=$objSalesManager->GetStageData($arrSrch);
				$arrSearch = array("strEnquiryType"=>'',"intDivisionId"=>'','sales_enquiry_id'=>$intEnquirySalesId,'flag'=>'');
				$arrSalesData=$objSalesManager->GetSalesLeadsData($arrSearch);
				
				
				
				$arrInsertNoti=array();
				if(ApexCount($approverList)>0)
				{
					foreach($approverList as $vales)
					{
					
					
							/*$arrDivision=array();
							$arrZonesAdded=array();
							
							if($vales->DIVISION_ID!='')
								$arrDivision=explode(',',$vales->DIVISION_ID);
								
							if($vales->ZONES!='')
								$arrZonesAdded=explode(',',$vales->ZONES);
							
							if(!in_array($_SESSION['ZONE'],$arrZonesAdded))
								continue;
								
							if(!in_array($divisionId,$arrDivision))
								continue;*/
					
					
					
					
						$message='';
						$message="Dear ".$vales->USER_NAME.",
						
						<br>The sales lead has been won on ".date('Y-m-d').". Please look into it.";
						$message.='
							<table border="1" cellpadding="0" cellspacing="5" >
								<tr>
									
									<td>Company :'.$arrSalesData[$intEnquirySalesId][0]->COMPANY_NAME.'</td>
									<td>Company Address :'.$arrSalesData[$intEnquirySalesId][0]->COMPANY_ADDRESS.'</td>
									<td>Mobile # :'.$arrSalesData[$intEnquirySalesId][0]->COMPANY_PHONE_NUM.'</td>
									<td>Contract Value :'.$arrSalesData[$intEnquirySalesId][0]->VALUE_OF_THE_CONTRACT.'</td>
								</tr>
								
								<tr>
									<td>Division:'.$arrSalesData[$intEnquirySalesId][0]->DIVISION_NAME.'</td>
									<td>Lead Sources :'.$arrSalesData[$intEnquirySalesId][0]->ENQUIRY_FROM.'</td>
									<td>Enquiry Type :'.$arrSalesData[$intEnquirySalesId][0]->ENQUIRY_TYPE.'</td>
									<td>Enquiry Status :'.$arrSalesData[$intEnquirySalesId][0]->PARENT_ENQUIRY_STATUS_NAME.' ('.$arrSalesData[$intEnquirySalesId][0]->CHILD_ENQUIRY_STATUS_NAME.')'.'</td>
								</tr>
							</table>';
						$message.='<br/><br/><a href="https://crm.brinksindia.com/ui/loginuser.php" target="blank">Click here to login</a><br/>
						<p>Thanks & Regrads.</p>';
			
						
						$subject="Regarding Sales Leads Win.";
						$to_email=$vales->EMAIL;
						
						
						$arrInsertNoti[]=array("TO_MAIL"=>$to_email,"SUBJECT"=>$subject,"MESSAGE"=>$message,'flag'=>'Multi');
					}	
				}
				
				//echo '<pre>'; print_r($arrInsertNoti); die;
				$intNotiId=$objMasterManager->InsertDirectNotifications($arrInsertNoti);
			}	
				
				
				
				
			
			header("location:".$page."?urlstring=".EncryptURL("action=FollowUp&msg="." Follow Up  ".$msg." successfully ".'&intEnquirySalesId='.$intEnquirySalesId.'&strType='.$strType));
				
			//header("location:ListSalesLeads.php?urlstring=".EncryptURL("action=&msg="."Sales followup ".$msg." successfully"));	
								
		}
		else 
		{
				header("location:".$page."?urlstring=".EncryptURL("action=FollowUp&msg="."error".'&intEnquirySalesId='.$intEnquirySalesId.'&strType='.$strType));
		}
		
	 $action='';
	break;	
	
	
	
	
	
	case 'DeletefromListing':
		$intEnquirySalesId=$paramArray['intEnquirySalesId'];
		$arrData=array('intEnquirySalesId'=>$intEnquirySalesId);
		$intDeleteReturnId=$objSalesManager->DeleteSalesData($arrData);
		
		if($intDeleteReturnId!='')
		{
			header("location:ListSalesLeads.php?urlstring=".EncryptURL("action=Search&msg="." Enquiry deteled successfully "));
										
		}
		else
		{
			header("location:ListSalesLeads.php?urlstring=".EncryptURL("action=Search&msg=error"));
		}
		
	 $action='';
	break;
	
	
	
	
	case 'DeleteFollowUp':
		$intEnquirySalesId=$paramArray['intEnquirySalesId'] ; 
		$strType=$paramArray['strType'];
		$salesEnquiryFollowUpId=$paramArray['salesEnquiryFollowUpId'];
		
		$arrData=array('salesEnquiryFollowUpId'=>$salesEnquiryFollowUpId);
		$intDeleteReturnId=$objSalesManager->DeleteSalesFollowUpDetails($arrData);
		
		$page="ListSalesLeads.php";	

		if($intDeleteReturnId!='')
		{
			header("location:".$page."?urlstring=".EncryptURL("action=FollowUp&msg="." Follow Up  deteled successfully ".'&intEnquirySalesId='.$intEnquirySalesId.'&strType='.$strType));
										
		}
		else
		{
			header("location:".$page."?urlstring=".EncryptURL("action=FollowUp&msg="."error".'&intEnquirySalesId='.$intEnquirySalesId.'&strType='.$strType));
		}
		
	 $action='';
	break;
	case "ExportData":
	
		
		$arrSrchJson=json_decode($paramArray['arrSrchJson'],true);
		$arrSalesLeads=$objSalesManager->GetSalesLeadsData($arrSrchJson);
		
		
		$body='';
		$body.='
		<table border="1" cellpadding="2" cellspacing="0">
			<tr>
				<th>#</th>
				<th>Enquiry Id</th>
				<th>Division</th>
				<th>Nature of Contract</th>
				<th>Company</th>
				<th>Pincode</th>
				<th>Phone #</th>
				<th>Opportunity Name</th>
				<th>Customer</th>
				<th>Opportunity</th>
				<th>Opportunity Category</th>
				<th>Detail</th>
				<th>Purposal Submission Date</th>
				<th>Value of Contract</th>
				<th>Expected Margin</th>
				<th>Contract Start Date</th>
				<th>Contract End Date</th>
				<th>Contract</th>
				<th>Requested By</th>
				<th>Designation</th>
				<th>Email Id</th>
				<th>Mobile No.</th>
				<th>Refered By Name</th>
				<th>Refered By Company</th>
				<th>Refered By Email Id</th>
				<th>Refered By Mobile No</th>
			</tr>
		';
		if(ApexCount($arrSalesLeads)>0)
		{
			$i=1;
			foreach($arrSalesLeads as $arrLevel1)
			{
				foreach($arrLevel1 as $arrLevel2)
				{
					$body.='<tr>
							<td>'.$i++.'</td>
							<td>'.$arrLevel2->SALES_ENQUIRY_ID.'</td>
							<td>'.$arrLevel2->DIVISION_NAME.'</td>
							<td>'.$arrLevel2->NATURE_OF_CONTRACT.'</td>
							<td>'.$arrLevel2->COMPANY_NAME.'</td>
							<td>'.$arrLevel2->PIN_CODE.'</td>
							<td>'.$arrLevel2->CONTACT_NO.'</td>
							<td>'.$arrLevel2->OPPORTUNITY_NAME.'</td>
							<td>'.$arrLevel2->CUSTOMER_OLD_NEW.'</td>
							<td>'.$arrLevel2->OPPORTUNITY.'</td>
							<td>'.$arrLevel2->OPPORTUNITY_CATEGORY.'</td>
							<td>'.$arrLevel2->OPPORTUNITY_DETAILS.'</td>
							<td>'.$arrLevel2->PROPOSAL_SUBMISSION_DATE.'</td>
							<td>'.$arrLevel2->VALUE_OF_THE_CONTRACT.'</td>
							<td>'.$arrLevel2->EXPECTED_MARGIN.'</td>
							<td>'.$arrLevel2->CONTRACT_START_DATE.'</td>
							<td>'.$arrLevel2->CONTRACT_END_DATE.'</td>
							<td>'.$arrLevel2->CONTRACT.'</td>
							<td>'.$arrLevel2->REQUEST_BY_NAME.'</td>
							<td>'.$arrLevel2->REQUEST_BY_DESIGNATION.'</td>
							<td>'.$arrLevel2->REQUEST_BY_EMAIL.'</td>
							<td>'.$arrLevel2->REQUEST_BY_MOB_NUM.'</td>
							<td>'.$arrLevel2->REFERENCE_BY_NAME.'</td>
							<td>'.$arrLevel2->REFERENCE_BY_COMPANY_NAME.'</td>
							<td>'.$arrLevel2->REFERENCE_BY_EMAIL.'</td>
							<td>'.$arrLevel2->REFERENCE_BY_MOB_NUM.'</td>
					</tr>
					';
				}
			}
		}
		//echo '<pre>'; print_r($arrSalesLeads);
		$fileName='SalesLead.xls';
		excelReport($body,$fileName);
		exit();
		//echo '<pre>'; print_r($body); die;
	break;
}
$arrSrchJson=json_encode($arrSearch);	
?>
<div class="content-wrapper">
	<section class="content-header" style="padding-top:50px;">
		<?php
		if($msg!="")
		{
			if($msg=='error')
			{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occured</strong>
				</div>
				<?php
			}
			else
			{
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong><?php echo $msg; ?></strong>
				</div>
				<?php
			}
		}
		if($action=='')
		{
		
		?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<form action="ListSalesLeads.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="POST" enctype="multipart/form-data" 
					id="Search" name="Search">
						<aside class="db-info-block">
						  <section class="db-info-title">
						   <div>
							 <div class="db-box-title">
								  <h4><font color="#67757c" size="4">Search</font></h4>
							 </div> 
							<div class="row">
								<div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback"> 
									   <label for="Objective">Search By </label>
										<select name="searchBy" id="searchBy" class="form-control"  onchange="searchByFilter(this.value)">
											<option value="" >Select</option>
											<option value="Enquiry Entry Date" <?php if($searchBy=='Enquiry Entry Date'){ echo 'selected';} ?>>Enquiry Entry Date</option>
											<option value="Follow Up Date" <?php if($searchBy=='Follow Up Date'){ echo 'selected';} ?> >Follow Up Date</option>
											<option value="Upcoming Follow Up" <?php if($searchBy=='Upcoming Follow Up'){ echo 'selected';} ?>>Upcoming Follow Up</option>
										  </select>
									   </div>
								  </div>
								  
								 
								  
								  
								  
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">Start Date <span id="sId" style="color:<?php if($searchBy=='Enquiry Entry Date' || $searchBy=='Follow Up Date'){ echo '#FF0000;';}else{ echo 'white';} ?>">*</span></label>
										<input type="date" name="startDate" id="startDate" class="form-control"  value="<?php echo $startDate; ?>" <?php if($searchBy=='Enquiry Entry Date' || $searchBy=='Follow Up Date'){ echo 'required';}?> />
									</div>
								</div>
								
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">End Date <span id="eId" style="color:<?php if($searchBy=='Enquiry Entry Date' || $searchBy=='Follow Up Date'){ echo '#FF0000;';}else{ echo 'white';} ?>" >*</span></label>
										<input type="date" name="endDate" id="endDate" class="form-control"  value="<?php echo $endDate; ?>"  <?php if($searchBy=='Enquiry Entry Date' || $searchBy=='Follow Up Date'){ echo 'required';}?>/>
									</div> 
								</div>
								
								<div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback">
									   <label for="Objective">Lead Sources</label>
										<select name="strEnquiryFrom" id="strEnquiryFrom" class="form-control" >
											<option value="">Select</option>
											<option value="Website" <?php if($strEnquiryFrom=='Website') echo 'selected';?>>Website</option>
											<option value="Soft Call" <?php if($strEnquiryFrom=='Soft Call') echo 'selected';?>>Soft Call</option>
											<option value="Hard Call" <?php if($strEnquiryFrom=='Hard Call') echo 'selected';?>>Hard Call</option>
											<option value="Reference" <?php if($strEnquiryFrom=='Reference') echo 'selected';?>>Reference</option>
											<option value="Email" <?php if($strEnquiryFrom=='Email') echo 'selected';?>>Email</option>
											<option value="Facebook" <?php if($strEnquiryFrom=='Facebook') echo 'selected';?>>Facebook</option> 
											<option value="LinkedIn" <?php if($strEnquiryFrom=='LinkedIn') echo 'selected';?>>LinkedIn</option>
											<option value="Printed Media" <?php if($strEnquiryFrom=='Printed Media') echo 'selected';?> >Printed Media</option>
											<option value="Partner" <?php if($strEnquiryFrom=='Partner') echo 'selected';?>>Partner</option>
										  </select>
									   </div>
								  </div>								  
								 
								  
							
								 <div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback"> 
									   <label for="Objective">Division</label>
										<select name="intDivisionId" id="intDivisionId" class="form-control"  onchange="getNatureOfContract(this.value)">
											<option value="" >Select</option>
											<?php
											if(ApexCount($arrProductData)>0)
											{
												foreach($arrProductData as $divisionVal=>$arrNocVal)
												{
												
													list($divisionName,$divisionId)=explode('@@',$divisionVal);
													?>
													<option value="<?php echo $divisionId; ?>" <?php if($divisionId==$intDivisionId){ echo 'selected';} ?> ><?php echo $divisionName; ?></option>
													<?php
												}
											}		
											?>
										  </select>
									   </div>
								  </div> 
								  
								  <div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback"> 
									   <label for="Objective">Nature of Contract</label>
									   <div id="nocId">
									   <?php
										if($intDivisionId>0)
										{
											$arrSerch=array('intDivisionId'=>$intDivisionId);
											$arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
										}
									
										?>
											<select name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" >
												<option value="">Select</option>
												<?php 
												if(ApexCount($arrNatureOfContractData)>0)
												{
													foreach($arrNatureOfContractData as $nature)
													{
														?>
														<option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>" <?php if($nature->NATURE_OF_CONTRACT_ID==$intNatureOfContractId){ echo 'selected';} ?>><?php echo $nature->NAME; ?></option>
														<?php
													}
												}
												?>
											</select>
									   </div>
								  </div>
								</div>		  
								 <?php
									$arrSearch=array('strType'=>'Customer');
									$arrEnquiryData=$objSalesManager->GetEnquiryStatsData($arrSearch);
								  ?>
								 <div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback">
									   <label for="Objective"> Enquiry Status</label>
									 
											<select name="intEnquiryStatusId" id="intEnquiryStatusId" class="form-control" onchange='getChildEnquiryStatus(this.value,"Customer")'>
												<option value="">Select</option>
												<?php
												foreach($arrEnquiryData[0] as $arrParentVal)
												{
													
													?>
														<option value="<?php echo $arrParentVal->SALES_ENQUIRY_STATUS_ID;?>" <?php if($arrParentVal->SALES_ENQUIRY_STATUS_ID==$intEnquiryStatusId){ echo 'selected';} ?>>
														<?php echo $arrParentVal->ENQUIRY_STATUS_NAME;?></option>
													
													<?php
														
												}
												?>
											  </select>
										
									 </div>
								  </div>		
								  
								  
								  <div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback">
									   <label for="Objective">Sub Enquiry Status</label>
									   <div id="childStatusId">
											<select name="subEnquiryId" id="subEnquiryId" class="form-control" <?php echo $flagReq;?> >
												<option value="">Select</option>
												<?php 
												if(ApexCount($arrEnquiryData[$intEnquiryStatusId])>0)
												{
													foreach($arrEnquiryData[$intEnquiryStatusId] as $subEnquiry)
													{
														?>
														<option value="<?php echo $subEnquiry->SALES_ENQUIRY_STATUS_ID; ?>" <?php if($subEnquiry->SALES_ENQUIRY_STATUS_ID==$subEnquiryId){ echo 'selected';} ?> ><?php echo $subEnquiry->ENQUIRY_STATUS_NAME; ?></option>
														<?php
													}
												}
												?>
											</select>
										</div>
									 </div>
								  </div>		
										  
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">Company Name</label>
										<input type="text" name="strCompanyName" id="strCompanyName" class="form-control"  value="<?php echo $strCompanyName; ?>"/>
									</div>
								</div>
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">Follow Up By</label>
										<select name="followUpByUserId" id="followUpByUserId" class="form-control">
											<option value="">Select</option>
											<?php
											foreach($arrUserDetails as $arrUserDetailsVal)
											{
											?>
											  <option value="<?php echo $arrUserDetailsVal->USER_ID;?>" <?php if($followUpByUserId==$arrUserDetailsVal->USER_ID) echo 'selected';?>><?php echo $arrUserDetailsVal->USER_NAME;?></option>
											<?php
											}
											?>
			
									  </select>
									</div>
								</div>
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">Request By</label>
										<input type="text" name="strRequestBy" id="strRequestBy" class="form-control"  value="<?php echo $strRequestBy; ?>"/>
									</div>
								</div>
								<div class="colo-md-2 col-sm-2">
									<div class="form-group has-feedback"> 
										<label for="Objective">Ref By </label>
										<input type="text" name="strRefBy" id="strRefBy" class="form-control"  value="<?php echo $strRefBy; ?>"/>
									</div>
								</div>
								
								
								
								  
								<div class="colo-md-1 col-sm-1">
									<div class="form-group has-feedback">
										<label for="Objective"></label>
										<button type="submit"  class="btn btn-info btn-sm"  title="Search"  
										style="margin-top:25px;margin-down:25px"><i class="fa fa-search"></i></button>
									</div>
								</div>
								</div>	
							</div>
					   </section>
					   </aside>
					</form>
				</div>	
				<script src="../../js/func_ajax.js"></script>	

				<script>
				 function searchByFilter(val)
				  {
						if(val=='Enquiry Entry Date' || val=='Follow Up Date')
						{
							document.getElementById('startDate').required=true;
							document.getElementById('endDate').required=true;
							document.getElementById('sId').style.color='#FF0000';
							document.getElementById('eId').style.color='#FF0000';
						}
						else
						{
							document.getElementById('startDate').required=false;
							document.getElementById('endDate').required=false;
							document.getElementById('sId').style.color='white';
							document.getElementById('eId').style.color='white';
						}
				  
				  }
				  
				  
				function getNatureOfContract(divIdName)
				{
					callAjax('nocId', "../Ajax/getNatureOfContractByDivisionId.php", 
					{
					params:"intDivisionId="+divIdName+"&flagReq=No",
					meth:"get",
					async:true,
					startfunc:"s_function('nocId')",
					endfunc:"e_function()",
					errorfunc:"ajaxError()"
					}
				  );
				}	
				
				
				function getChildEnquiryStatus(parentEnqStatusId,strType)
				{
					callAjax('childStatusId', "../Ajax/getChildEnquiryStatus.php", 
					{
					params:"parentEnqStatusId="+parentEnqStatusId+"&strType="+strType,
					meth:"get",
					async:true,
					startfunc:"s_function('childStatusId')",
					endfunc:"e_function()",
					errorfunc:"ajaxError()"
					}
				  );
				}	
				
				
				 
				</script>	
				
									
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Customer Enquiry Leads Details</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="ListSalesLeads.php?urlstring=<?php echo EncryptURL("action=AddEdit&strType=Customer");?>" title="Add Sales Leads"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
                                    <a title="Export" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=ExportData&arrSrchJson='.$arrSrchJson); ?>"><img src="../../images/excel.png" width="30" height="30" /></a>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
											<tr width="100%" class="table-heading" >
												<th rowspan="2" width="5%">#</th>
												<th rowspan="2" width="6%">Company/Customer Information</th>												
												<th rowspan="2" width="6%">Request/Opportunity Information</th>
												<th rowspan="2" width="6%">Refrence Information</th>												
												<th rowspan="2" width="6%">Enquiry Information</th>
												<th colspan="2" width="6%" style="text-align:center">Enquiry For</th>
												<th rowspan="2"  width="6%">Action</th>								
											</tr>
											<tr width="100%" class="table-heading">
												<th width="6%">Divison </th>
												<th width="6%">Nature of Contract</th>
											</tr>
											<?php
											$i=1;	
											//echo "<pre>";print_r($arrSalesLeads);die;					
											if(ApexCount($arrSalesLeads)>0)
											{
											   foreach($arrSalesLeads as $intSalesEnquiry=>$arrSalesLeads)
											   {
													 $rowSpan=ApexCount($arrSalesLeads);
													?>
													<tr>																								
														<td rowspan="<?php echo $rowSpan;?>"><?php echo $i++?></td>							
														<td rowspan="<?php echo $rowSpan;?>">	
															<strong style="font-weight:600">Enquiry ID  :</strong> <?php echo $intSalesEnquiry;?>	
															<?php echo "<br>";?>
																							
															<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->COMPANY_NAME;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Address :</strong> <?php echo $arrSalesLeads[0]->ADDRESS;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Country :</strong> <?php echo $arrSalesLeads[0]->COUNTRY;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">State :</strong> <?php echo $arrSalesLeads[0]->STATE;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Zip-Code :</strong> <?php echo $arrSalesLeads[0]->CONTACT_NO;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Phone No. :</strong> <?php echo $COUNTRY_CODE.' '.$arrSalesLeads[0]->CONTACT_NO;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Comment :</strong> <?php echo $arrSalesLeads[0]->COMMENTS_QUESTIONS;?>
														</td>
														<td rowspan="<?php echo $rowSpan;?>">										
															<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_NAME;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Designation :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_DESIGNATION;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Email :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_EMAIL;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Mo.No :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_MOB_NUM;?>
															
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow Date :</strong> <?php echo $arrSalesLeads[0]->FOLLOW_UP_DATE;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow Time :</strong> <?php echo $arrSalesLeads[0]->FOLLOW_UP_TIME;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow By :</strong> <?php echo $arrSalesLeads[0]->USER_NAME;?>
															
															<?php echo "<br>";?>	<?php echo "<br>";?>
															<h6 style="font_weight:600px; text-decoration:underline;">Opportunity Details :</h6>
															<strong style="font-weight:600">Expected Monthly Revenue :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_REVENUE_MONTHLY;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Expected Yearly Revenue :</strong> <?php echo $arrSalesLeads[0]->VALUE_OF_THE_CONTRACT;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">One Off Revenue :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_REVENUE_ONE_OFF;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">Project Start Date :</strong> <?php echo $arrSalesLeads[0]->PROJECT_START_DATE;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">Project End Date :</strong> <?php echo $arrSalesLeads[0]->PROJECT_END_DATE;?>
														
															
														</td>
														<td rowspan="<?php echo $rowSpan;?>">										
															<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_NAME;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Company :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_COMPANY_NAME;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Email :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_EMAIL;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Mo.No :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_MOB_NUM;?>
															
															<?php echo "<br>";?>
															<strong style="font-weight:600">Next Last Follow Date :</strong> <?php if($arrSalesLeads[0]->NEXT_USER_NAME!=''){echo $arrSalesLeads[0]->NEXT_FOLLOW_UP_DATE;}else { echo 'NA';}?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Next Last Follow Time :</strong> <?php echo $arrSalesLeads[0]->NEXT_FOLLOW_UP_TIME;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Next Last Follow By :</strong> <?php echo $arrSalesLeads[0]->NEXT_USER_NAME;?>
															
														</td>
														<td rowspan="<?php echo $rowSpan;?>">
															
															<strong style="font-weight:600">Created By :</strong> <?php echo $arrSalesLeads[0]->CREATED_BY;?>
															<?php echo "<br>";?>	
														<strong style="font-weight:600">Zone :</strong> <?php echo $arrSalesLeads[0]->ZONE;?>
															<?php echo "<br>";?>										
															<strong style="font-weight:600">Lead Sources :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_FROM;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Enquiry Type :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_TYPE;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Date Of Creation :</strong> <?php echo $arrSalesLeads[0]->LAST_ACTIVITY_DATE;?>
															
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Stage :</strong> <?php echo $arrSalesLeads[0]->PARENT_ENQUIRY_STATUS_NAME.' ('.$arrSalesLeads[0]->CHILD_ENQUIRY_STATUS_NAME.')';?>
														
														</td>									
															<?php
															$j=1;
															//echo "<pre>";print_r($arrSalesLeadsData);
															foreach($arrSalesLeads as $salesLeadsVal)
															{
															?>
															   <td><?php echo $salesLeadsVal->DIVISION_NAME;?></td>
															   <td><?php echo $salesLeadsVal->NATURE_OF_CONTRACT;?></td>												
																<?php
																if($j==1)
																{
																?>
																<?php
																//echo "<pre>";print_r($arrProductQuantityVal);
																?>
																<td rowspan="<?php echo $rowSpan;?>">
																	<?php
																									
																	if($_SESSION['Edit'] == 'Yes')
																	{
																	?>
																	
																	<a class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=AddEdit&intEnquirySalesId='.$intSalesEnquiry."&strType=Customer"); ?>" style="color:#FFFFFF">&nbsp;<i class="fa fa-edit"></i>
																	</a>	<br/>
																	<?php
																	}
																	if($_SESSION['Delete'] == 'Yes')
																	{
																	?>																							
																	<a onClick="return confirm('Are you sure you want to Delete it?\n Click OK To Continue, Cancel To Stop')" class="btn btn-danger btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=DeletefromListing&intEnquirySalesId='.$intSalesEnquiry."&strType=Customer"); ?>" style="color:#FFFFFF">&nbsp;<i class="fa fa-trash"></i></a> <br/>	
																	<?php
																	}
																	if($_SESSION['Edit'] == 'Yes')
																	{

																	?>
																	
																	<a class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=FollowUp&intEnquirySalesId='.$intSalesEnquiry."&strType=Customer"); ?>" style="color:#FFFFFF" title="Follow Up ">&nbsp;<i class="fa fa-arrow-up"></i>
																	
																	</a>
																	
																	
																	<a class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=ApproveLead&intEnquirySalesId='.$intSalesEnquiry."&strType=Customer"); ?>" style="color:#FFFFFF" title="Approve Leads ">&nbsp;<i class="fa fa-check-circle" aria-hidden="true"></i>
																	
																	</a>
																	
																	<?php
																	}
																	?>
																	<a class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=FollowUp&intEnquirySalesId='.$intSalesEnquiry."&strType=Customer&flag=view"); ?>" style="color:#FFFFFF" title="View Leads ">&nbsp;<i class="fa fa-eye"></i>
																	
																	</a>		
																</td>
																<?php
																}
																?>
															</tr>
														<tr>
														<?php
													  $j++;									
													 }									
													?>
													</tr>
												<?php
												}
											}
											else
											{
											?>
												<tr>
													<td colspan="100%" style="color:#AA070A;padding-left:25px">No Data Found</td>
												</tr>
											<?php
											}
											?>
										</table>
									</div>
								</div>
							</div>
						</section>
					</aside>
				</div>
			</div>
		<?php
		}
		elseif($action=="ApproveLead")
		{
			//echo "<pre>"; print_r($paramArray);
			$intEnquirySalesId=$paramArray['intEnquirySalesId'];
			$strType=$paramArray['strType'];
			
			
			if($_SESSION['ZONE']=='')
			{
				?>
					<p style="text-align:center;font-weight:700;">You do not have any zone.Please contact to admin to assign zone to you.</p>
				<?php
			}
			else
			{
				$arrSrch=array('intEnquirySalesId'=>$intEnquirySalesId);
				$arrApprovalList=$objUserManager->GetApprovalList($arrSrch);
				
				$arrSrch=array('strType'=>$strType,'flag'=>'ApproverList' ,'intEnquirySalesId'=>$intEnquirySalesId);
				$arrApprovalList=$objSalesManager->GetStageData($arrSrch);
				//echo '<pre>'; print_r($arrApprovalList);die;
				
				
				$arrSearch = array("strEnquiryType"=>$strType,"intDivisionId"=>'','sales_enquiry_id'=>$intEnquirySalesId,'flag'=>'');
				$arrSalesData=$objSalesManager->GetSalesLeadsData($arrSearch);
				
				//echo "<pre>"; print_r($arrSalesData);
				
				?>
				<aside class="db-info-block">
				  <section class="db-info-title">
						<div style="min-height:400px;">
							<div class="db-box-title">						
								<h4><font color="#2a2a2a" size="3">Enquiry Leads Details</font></h4>
							</div>
							
							<div class="box-body db-padding-5">
								<div class="box-body table-responsive no-padding">
									<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
										<tr width="100%" class="table-heading" >
											<th rowspan="2" width="5%">#</th>
											<th rowspan="2" width="6%">Company Information</th>												
											<th rowspan="2" width="6%">Request/Opportunity Information</th>
											<th rowspan="2" width="6%">Refrence Information</th>												
											<th rowspan="2" width="6%">Enquiry Information</th>
											<th colspan="2" width="6%" style="text-align:center">Enquiry For</th>
										</tr>
										<tr width="100%" class="table-heading">
											<th width="6%">Divison </th>
											<th width="6%">Nature of Contract</th>
										</tr>
										<?php
										$i=1;	
										//echo "<pre>";print_r($arrSalesData);
										
										$leadDivision='';
										$leadZone='';	
										$lastActivityById='';				
										if(ApexCount($arrSalesData)>0)
										{
										   foreach($arrSalesData as $intSalesEnquiry=>$arrSalesLeads)
										   {
												 $rowSpan=ApexCount($arrSalesLeads);
												 
													 $leadDivision=$arrSalesLeads[0]->DIVISION_ID;
													$leadZone=$arrSalesLeads[0]->ZONE;	
													
													
													$lastActivityById=$arrSalesLeads[0]->LAST_ACTIVITY_BY_COM_USER_ID;		
												 
												?>
												<tr>																								
													<td rowspan="<?php echo $rowSpan;?>"><?php echo $i++?></td>							
													<td rowspan="<?php echo $rowSpan;?>">	
														<strong style="font-weight:600">Enquiry ID  :</strong> <?php echo $arrSalesLeads[0]->SALES_ENQUIRY_ID;?>	
															<?php echo "<br>";?>									
														<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->COMPANY_NAME;?>	
														<?php echo "<br>";?>
														<strong style="font-weight:600">Address :</strong> <?php echo $arrSalesLeads[0]->COMPANY_ADDRESS;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Country :</strong> <?php echo $arrSalesLeads[0]->COMPANY_COUNTRY;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">State :</strong> <?php echo $arrSalesLeads[0]->COMPANY_STATE;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Zip-Code :</strong> <?php echo $arrSalesLeads[0]->COMPANY_ZIP_CODE;?>	
														<?php echo "<br>";?>
														<strong style="font-weight:600">Phone No. :</strong> <?php echo $arrSalesLeads[0]->COMPANY_PHONE_NUM;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Comment :</strong> <?php echo $arrSalesLeads[0]->COMMENTS_QUESTIONS;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Zone :</strong> <?php echo $arrSalesLeads[0]->ZONE;?>
													</td>
													<td rowspan="<?php echo $rowSpan;?>">										
														<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_NAME;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Designation :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_DESIGNATION;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Email :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_EMAIL;?>	
														<?php echo "<br>";?>
														<strong style="font-weight:600">Mo.No :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_MOB_NUM;?>
														<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow Date :</strong> <?php echo $arrSalesLeads[0]->FOLLOW_UP_DATE;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow Time :</strong> <?php echo $arrSalesLeads[0]->FOLLOW_UP_TIME;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow By :</strong> <?php echo $arrSalesLeads[0]->USER_NAME;?>
															
																<?php echo "<br>";?>	<?php echo "<br>";?>
																<h6 style="font_weight:600px; text-decoration:underline;">Opportunity Details :</h6>
																<strong style="font-weight:600">Expected Monthly Revenue :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_REVENUE_MONTHLY;?>
																<?php echo "<br>";?>
																<strong style="font-weight:600">Expected Yearly Revenue :</strong> <?php echo $arrSalesLeads[0]->VALUE_OF_THE_CONTRACT;?>
																	<?php echo "<br>";?>
																<strong style="font-weight:600">One Off Revenue :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_REVENUE_ONE_OFF;?>
																	<?php echo "<br>";?>
																<strong style="font-weight:600">Project Start Date :</strong> <?php echo $arrSalesLeads[0]->PROJECT_START_DATE;?>
																	<?php echo "<br>";?>
																<strong style="font-weight:600">Project End Date :</strong> <?php echo $arrSalesLeads[0]->PROJECT_END_DATE;?>s
															
																
													</td>
													<td rowspan="<?php echo $rowSpan;?>">										
														<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_NAME;?>	
														<?php echo "<br>";?>
														<strong style="font-weight:600">Company :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_COMPANY_NAME;?>	
														<?php echo "<br>";?>
														<strong style="font-weight:600">Email :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_EMAIL;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Mo.No :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_MOB_NUM;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Next Last Follow Date :</strong> <?php if($arrSalesLeads[0]->NEXT_USER_NAME!=''){echo $arrSalesLeads[0]->NEXT_FOLLOW_UP_DATE;}else { echo 'NA';}?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Next Last Follow Time :</strong> <?php echo $arrSalesLeads[0]->NEXT_FOLLOW_UP_TIME;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Next Last Follow By :</strong> <?php echo $arrSalesLeads[0]->NEXT_USER_NAME;?>
													</td>
													<td rowspan="<?php echo $rowSpan;?>">
													<strong style="font-weight:600">Created By :</strong> <?php echo $arrSalesLeads[0]->CREATED_BY;?>
															<?php echo "<br>";?>											
														<strong style="font-weight:600">Lead Sources :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_FROM;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Enquiry Type :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_TYPE;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Last Activity :</strong> <?php echo $arrSalesLeads[0]->LAST_ACTIVITY_DATE;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Remark :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_RESPONSIBLE_REMARK;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Last Stage :</strong> <?php echo $arrSalesLeads[0]->PARENT_ENQUIRY_STATUS_NAME.' ('.$arrSalesLeads[0]->CHILD_ENQUIRY_STATUS_NAME.')';?>
													  
													  
													  
													  <?php echo "<br>";?>
														<strong style="font-weight:600">Customer Account :</strong> <?php echo $arrSalesLeads[0]->CUSTOMER_OLD_NEW;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Opportunity Type  :</strong> <?php echo $arrSalesLeads[0]->OPPORTUNITY;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Category  :</strong> <?php echo $arrSalesLeads[0]->OPPORTUNITY_CATEGORY;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Currency Type  :</strong> <?php echo $arrSalesLeads[0]->CURRENCY;?>
														
														<?php echo "<br>";?>
														<strong style="font-weight:600">Expected Revenue  :</strong> <?php echo $arrSalesLeads[0]->VALUE_OF_THE_CONTRACT;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Expected Margin (In %)  :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_MARGIN;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Proposal Date  :</strong> <?php echo $arrSalesLeads[0]->CONTRACT_START_DATE;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Closing Date  :</strong> <?php echo $arrSalesLeads[0]->CONTRACT_END_DATE;?>
														
															<?php echo "<br>";?>
														<strong style="font-weight:600">Contract :</strong> <?php echo $arrSalesLeads[0]->CONTRACT;?>
														
															<?php echo "<br>";?>
														<strong style="font-weight:600">Performance:</strong> <?php echo $arrSalesLeads[0]->PERFORMANCE;?>
														
													</td>									
														<?php
														$j=1;
														//echo "<pre>";print_r($arrSalesLeadsData);
														foreach($arrSalesLeads as $salesLeadsVal)
														{
														?>
														   <td><?php echo $salesLeadsVal->DIVISION_NAME;?></td>
														   <td><?php echo $salesLeadsVal->NATURE_OF_CONTRACT;?></td>												
															
														</tr>
													<tr>
													<?php
												  $j++;									
												 }									
												?>
												</tr>
											<?php
											}
										}
										else
										{
										?>
											<tr>
												<td colspan="100%" style="color:#AA070A;padding-left:25px">No Data Found</td>
											</tr>
										<?php
										}
										
										
										
										$arrSearch = array("lastActivityById"=>$lastActivityById,'strType'=>$strType,);
										$arrCheckStage=$objSalesManager->GetFromWhichStageAddedEnquiry($arrSearch);

										//echo '<pre>'; print_r($arrCheckStage);
										
										$stagePriority=$arrCheckStage[0]->PRIORITY;
										?>
									</table>
								</div>
							</div>
						</div>
					</section>
				</aside>
				
				
				<aside class="db-info-block">
				  <section class="db-info-title">
						<div style="min-height:400px;">
							<div class="db-box-title">						
								<h4><font color="#2a2a2a" size="3">Approval List</font></h4>
							</div>
							
							<div class="box-body db-padding-5">
								<div class="box-body table-responsive no-padding">
								<form action="ListSalesLeads.php?urlstring=<?php echo EncryptURL("action=StatusUpdate&intEnquirySalesId=".$intEnquirySalesId.'&strType='.$strType);?>" method="POST" >
									<input type="hidden" name="checkClicked" id="checkClicked" value=""/>
								
									<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
										<tr width="100%" class="table-heading" >
											<th >#</th>
											<th >Name</th>												
											<th >Designation</th>
											<th >Email</th>												
											<th >Mobile</th>
											<th >Remarks</th>
											<th >Status</th>
											<th >Action</th>
										</tr>
										
										
										
										<?php
										$i=1;	
										//echo "<pre>";print_r($arrApprovalList);				
										if(ApexCount($arrApprovalList)>0)
										{
											$k=1;
											$arrCheckApprove[0][]='Yes';
											
											
											
										   foreach($arrApprovalList as $stageName=>$StageVal)
										   {
										   
												if($StageVal[0]->PRIORITY<$stagePriority)
													continue;
												
										   		?>
												<tr width="100%" >
													<th  colspan='100%' style="font-weight:600"><?php echo $StageVal[0]->STAGE_NAME; ?></th>
												</tr>
												<?php
												
												
											
												
												
												
												foreach($StageVal as $val)
												{
													$checkApproveStageWise='Yes';
													if($val->APPROVE_STATUS!='Approved')	
														$checkApproveStageWise='No'; 
													
													
														
														
														
														
													$arrDivision=array();
													$arrZonesAdded=array();
													
													if($val->DIVISION_ID!='')
														$arrDivision=explode(',',$val->DIVISION_ID);
														
													if($val->ZONES!='')
														$arrZonesAdded=explode(',',$val->ZONES);
													
													if(!in_array($leadZone,$arrZonesAdded))
														continue;
													if(!in_array($leadDivision,$arrDivision))
														continue;	
																			
															$arrCheckApprove[$k][]=$checkApproveStageWise;					
														
												?>
													<tr>
														<td ><?php echo $i++; ?></td>
														<td ><?php  echo $val->USER_NAME;?></td>												
														<td ><?php  echo $val->DESIGNATION_NAME;?></td>
														<td ><?php  echo $val->EMAIL;?></td>												
														<td ><?php  echo $val->MOBILE;?></td>
														<td >
															<?php 
															$checkArray=array();
															if(ApexCount($arrCheckApprove[$k-1])>0)
																 $checkArray=$arrCheckApprove[$k-1];
															
															
															if($val->USER_ID==$_SESSION['USER_ID'] && (!in_array('No',$checkArray) || $k==1))
															{
															?>
																<textarea name="remarks<?php echo $val->USER_ID.'_'.$val->SALES_STAGE_ID; ?>" id="remarks<?php echo $val->USER_ID.'_'.$val->SALES_STAGE_ID; ?>" ><?php  echo $val->REMARKS;?></textarea>
															<?php
															}
															else
															{
																if($val->REMARKS!='')
																	echo $val->REMARKS;	
																else
																	echo 'No Remarks';
																
															}
															?>
														
														</td>
														
														<td >
														<?php 
														
														if($val->APPROVE_STATUS!='')
															echo $val->APPROVE_STATUS.'<br/>Date : '.$val->STATUS_UPDATE_DATE;	
														else
															echo 'Not Approved';	
															
														
														
														?>
														</td>
														
														<td>
														<?php 
															
															if($val->USER_ID==$_SESSION['USER_ID'])
															{
																$statusNew='';
																$name='';
																$class="btn btn-submit btn-xs";
																if($val->APPROVE_STATUS=='Approved')
																{
																	$statusNew='Cancelled';
																	$name='Cancel';	
																	$class="btn btn-danger btn-xs";
																	
																}	
																else
																{
																	$statusNew='Approved';
																	$name='Approve';
																
																	
																}	
															?>
																<input type="hidden" name="approve_status<?php echo $val->USER_ID.'_'.$val->SALES_STAGE_ID; ?>" value="<?php echo $statusNew; ?>"/>
																<input type="hidden" name="sales_stage_id<?php echo $val->USER_ID.'_'.$val->SALES_STAGE_ID; ?>" value="<?php echo $val->SALES_STAGE_ID; ?>"/>
																
																<?php
																
																
																if(!in_array('No',$checkArray)  || $k==1)
																{
																	?>	
																
																<button type="submit" class="<?php echo $class; ?>"  name="btn" value="<?php echo $val->USER_ID.'_'.$val->SALES_STAGE_ID; ?>" onclick="loadValues('<?php echo $val->USER_ID.'_'.$val->SALES_STAGE_ID; ?>')"><?php echo $name; ?></button>
																
																	<?php	
																}
																else
																{	
																	echo '<span style="color:red">Previous stage not approved.</span>';	
																}
																?>
																
																<input type="hidden" name="approve_id<?php echo $val->USER_ID.'_'.$val->SALES_STAGE_ID; ?>" value="<?php echo $val->SALES_APPROVE_ID; ?>"/>
												
															
															
																
															<?php
															}
															else
															{
																echo $val->APPROVE_STATUS;
															}
															?>
														
														</td>
													</tr>
												<?php
												}
												
												
													$k++;
											 }
										}
										else
										{
										?>
											<tr>
												<td colspan="100%" style="color:#AA070A;padding-left:25px">No Data Found</td>
											</tr>
										<?php
										}
										
										//echo "<pre>";print_r($arrCheckApprove);
										?>
									</table>
								</form>	
								</div>
							</div>
						</div>
					</section>
				</aside>
				<script>
				function  loadValues(val)
				{
					document.getElementById('checkClicked').value=val;
				}
						 		
				
				</script>
				
				<?php
				
				
			}
			
		}
		elseif($action=="AddEdit")
		{	
			$r=1;
			//echo "<pre>"; print_r($paramArray);
			$intEnquirySalesId=$paramArray['intEnquirySalesId'];
			$strType=$paramArray['strType'];
			$EditVal=array();
			if($intEnquirySalesId!='')
			{
				$arrSearch = array("strEnquiryType"=>$strType,"intDivisionId"=>'','sales_enquiry_id'=>$intEnquirySalesId,'flag'=>'Edit');
				$arrSalesData=$objSalesManager->GetSalesLeadsData($arrSearch);
				$EditVal=$arrSalesData[0];
				
				//$filePath=$EditVal[0]->
				
				$filePath=SALES_ATTACHMENT_EXT.$intEnquirySalesId.'.'.$EditVal->QUESTIONNARE_EXT;
				
			}
			
			$intCompanyId=$EditVal->SALES_COMPANY_ID;
			
			$arrDivision=array();
			$arrRemarkDivision=array();
			//echo "<pre>"; print_r($arrSalesData);
			if(ApexCount($arrSalesData)>0)
			{
				foreach($arrSalesData as $vale)
				{
					$arrDivision[$vale->DIVISION_ID][]=	$vale->NATURE_OF_CONTRACT_ID;	
					$arrRemarkDivision[$vale->NATURE_OF_CONTRACT_ID]=	$vale->REMARK;	
				}
			}
			//echo "<pre>"; print_r($arrSalesData);
		  ?>
		  
			<form action="ListSalesLeads.php?urlstring=<?php echo EncryptURL("action=InsertUpdate");?>" method="POST" enctype="multipart/form-data"name="insertUpdate"
			 id="insertUpdate">
			 <input type="hidden" name="intEnquirySalesId" id="intEnquirySalesId" value="<?php echo $intEnquirySalesId;?>" clss="form-control">
             <div class="row">
                <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                    <h4 style="text-align:center">Add/Edit Sales Leads</h4>
                    <div class="heading-line"></div>
                </div>
				
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                   <aside class="db-info-block">
                     <section class="db-info-title">
                        <div>
                           <div class="db-box-title">						
                              <h4><font color="#67757c" size="3">Enquiry Information</font></h4>
                           </div>
                           <div class="row">
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Lead Sources<span style="color:#FF0000">*</span></label>
                                    <select name="strEnquiryFrom" id="strEnquiryFrom" required class="form-control" >
                                        <option value="">Select</option>
                                        <option value="Website" <?php if($EditVal->ENQUIRY_FROM=='Website') echo 'selected';?>>Website</option>
                                        <option value="Soft Call" <?php if($EditVal->ENQUIRY_FROM=='Soft Call') echo 'selected';?>>Soft Call</option>
                                        <option value="Hard Call" <?php if($EditVal->ENQUIRY_FROM=='Hard Call') echo 'selected';?>>Hard Call</option>
                                        <option value="Reference" <?php if($EditVal->ENQUIRY_FROM=='Reference') echo 'selected';?>>Reference</option>
                                        <option value="Email" <?php if($EditVal->ENQUIRY_FROM=='Website') echo 'selected';?>>Email</option>
                                        <option value="Facebook" <?php if($EditVal->ENQUIRY_FROM=='Facebook') echo 'selected';?>>Facebook</option> 
                                        <option value="LinkedIn" <?php if($EditVal->ENQUIRY_FROM=='LinkedIn') echo 'selected';?>>LinkedIn</option>
                                        <option value="Printed Media" <?php if($EditVal->ENQUIRY_FROM=='Printed Media') echo 'selected';?> >Printed Media</option>
                                        <option value="Partner" <?php if($EditVal->ENQUIRY_FROM=='Partner') echo 'selected';?>>Partner</option>
                                      </select>
                                   </div>
                              </div>
                                  <input type="hidden" name="strEnquiryType" id="strEnquiryType" value="<?php echo $strType;?>" />
                              <?php
                                
                               /* if($strType=='Vendor')
                                {
                                    $arrSearch = array("type"=>'Vendor');
                                    $arrComapnyDetails = $objSalesManager->GetCompanyInformation($arrSearch);				  
                                  ?>
                                     <div class="colo-md-3 col-sm-3">
                                       <div class="form-group has-feedback">
                                           <label for="Objective">Vendor </label>
                                            <select name="intVendorCompanyId" id="intVendorCompanyId" class="form-control">
                                                <option value="">Select</option>
                                                <?php
                                                foreach($arrComapnyDetails as $arrComapnyDetailsVal)
                                                {
                                                ?>
                                                  <option value="<?php echo $arrComapnyDetailsVal->COMPANY_ID;?>" <?php if($EditVal->COMPANY_ID==$arrComapnyDetailsVal->COMPANY_ID) echo 'selected';?>><?php echo $arrComapnyDetailsVal->COMPANY_NAME;?></option>
                                                <?php
                                                }
                                                ?>
                                              </select>
                                       </div>
                                      </div>
                                  <?php 
                                }*/
                             ?>
                             <?php /*?><div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Created By</label>
                                    <select name="intResponsibleUserId" id="intResponsibleUserId" class="form-control">
                                        <option value="">Select</option>
                                        <?php
                                        foreach($arrUserDetails as $arrUserDetailsVal)
                                        {
                                        ?>
                                          <option value="<?php echo $arrUserDetailsVal->USER_ID.'@@'.$arrUserDetailsVal->USER_NAME;?>" <?php if($EditVal->ENQUIRY_RESPONSIBLE_COM_USER_ID==$arrUserDetailsVal->USER_ID) echo 'selected';?>><?php echo $arrUserDetailsVal->USER_NAME;?></option>
                                        <?php
                                        }
                                        ?>
        
                                      </select>
                               </div>
                              </div><?php */?>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Date of Creation</label>
                                    <input type="date" name="strLastActivityDate" id="strLastActivityDate"  value="<?php if($EditVal->LAST_ACTIVITY_DATE=='' && $EditVal->LAST_ACTIVITY_DATE=='0000-00-00') echo date('Y-m-d'); else echo $EditVal->LAST_ACTIVITY_DATE;?>" class="form-control"/>
                                   </div>
                              </div>
                            <?php /*?> <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Responsible Remark</label>
                                    <input type="text"  name="strResponsibleRemark" id="strResponsibleRemark" value="<?php echo $EditVal->ENQUIRY_RESPONSIBLE_REMARK;?>"class="form-control"/>
                                   </div>
                              </div><?php */?>
                              <?php
                                $arrSearch=array('strType'=>$strType);
                                $arrEnquiryData=$objSalesManager->GetEnquiryStatsData($arrSearch);
                              ?>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Enquiry Status</label>
                                    <select name="intEnquiryStatusId" id="intEnquiryStatusId" class="form-control" required onchange="CheckStatus(this.value)">
                                        <option value="">Select</option>
                                        <?php
                                        foreach($arrEnquiryData[0] as $arrParentVal)
                                        {
                                            if($arrEnquiryData[$arrParentVal->SALES_ENQUIRY_STATUS_ID]==0)
                                                continue;
                                            ?>
                                              <optgroup label="<?php echo $arrParentVal->ENQUIRY_STATUS_NAME;?>" style="font-weight:900">
                                                <?php
                                                foreach($arrEnquiryData[$arrParentVal->SALES_ENQUIRY_STATUS_ID] as $arrChildVal)
                                                {
                                                    ?>
                                                        <option value="<?php echo $arrChildVal->SALES_ENQUIRY_STATUS_ID.'@@'.$arrChildVal->SALES_ENQUIRY_STATUS_PARENT_ID.'@@'.$arrChildVal->ENQUIRY_STATUS_NAME.'@@'.$arrChildVal->ENQUIRY_STATUS_NAME;?>" <?php if($EditVal->LAST_SALES_ENQUIRY_STATUS_ID.'@@'.$EditVal->LAST_PARENT_SALES_ENQUIRY_STATUS_ID==$arrChildVal->SALES_ENQUIRY_STATUS_ID.'@@'.$arrChildVal->SALES_ENQUIRY_STATUS_PARENT_ID) echo 'selected';?>><?php echo $arrChildVal->ENQUIRY_STATUS_NAME;?></option>
                                                    
                                                    <?php
                                                }
                                                ?>
                                              </optgroup>
                                        <?php
                                        }
                                        ?>
                                      </select>
                                 </div>
                              </div>					  
                           </div>
                        </div>
                    </section>
                  </aside>
                </div>
				
				
				
                <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                   <aside class="db-info-block">
                     <section class="db-info-title">
                        <div>
                           <div class="db-box-title">						
                              <h4><font color="#67757c" size="3">Company/<?php echo $strType; ?> Information</font></h4>
                           </div>
                           <div class="row">
                            <?php
                            $arrSerch=array('strContractFor'=>$strType);
                            $arrCompanyData=$objMasterManager->GetCompanyDetailsBySearch($arrSerch);
                            //echo "<pre>";print_r($arrCompanyData); die;
                            ?>
                            <div class="colo-md-3 col-sm-3">
                                <div class="form-group has-feedback" >
                                    <label for="Objective">Company/<?php echo $strType; ?><span style="color:#FF0000">*</span></label>
                                    <div id="CompanyDiv">
                                    <select name="intCompanyId" id="intCompanyId" onChange="CheckAddNewCompany(this.value,'<?php echo $strType; ?>')" class="form-control custom-search" 
									required>
                                        <option value="">Select</option>
                                        <option value="AddNew">New</option>
                                        <?php 
                                        if(ApexCount($arrCompanyData)>0)
                                        {
                                            foreach($arrCompanyData as $comp)
                                            {
                                                ?>
                                                <option value="<?php echo $comp->COMPANY_ID; ?>" <?php if($comp->COMPANY_NAME==$EditVal->COMPANY_NAME) echo 'selected'; ?>><?php echo $comp->COMPANY_NAME; ?></option>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                            </div>
                            </div>
                            <div class="row">
                                <div class="colo-md-12 col-sm-12">
                                    <div class="row" id="CustomerInfoDiv" style="display:<?php if($intCompanyId==''){ echo 'none';} ?>">
									
										<?php
										if($intCompanyId!='' && $intCompanyId>0)
										{
											$arrSrchCont=array('intCompanyId'=>$intCompanyId,'flag'=>'OtherInfo');
											$arrContData=$objMasterManager->GetCompanyDetailsBySearch($arrSrchCont);
											$arrCustomerData=$arrContData[0];
										}
											
										if($intCompanyId=='')
										{
										?>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <?php
                                                    $arrSrch=array('strType'=>$strType);
                                                    $arrCust=$objMasterManager->GetCompanyDetailsFromRowBySearch($arrSrch);
                                                ?>
                                                <label for="Objective">Company/<?php echo $strType; ?> <span style="color:#FF0000">*</span></label>
                                                <select name="strCompanyName" id="strCompanyName" class="form-control custom-search" 
												<?php if($intEnquirySalesId==''){ echo 'required';}?>
												
												>
                                                    <option value="">Select</option>
                                                    <?php
                                                    foreach($arrCust as $cust)
                                                    {
														if($strType=='Customer')
														{
														?>
														<option value="<?php echo $cust->CUSTOMER_NAME."@_@".$cust->CUSTOMER_CODE;?>"><?php echo $cust->CUSTOMER_NAME." (".$cust->CUSTOMER_CODE.")"; ?></option>
														<?php	
														}
														if($strType=='Vendor')
														{
														?>
														<option value="<?php echo $cust->VENDOR_NAME."@_@".$cust->VENDOR_CODE;?>"><?php echo $cust->VENDOR_NAME." (".$cust->VENDOR_CODE.")"; ?></option>
														<?php	
														}
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
										
										<?php
										}
										?>
										
										
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">SUN Number</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strCompanyCode')" name="strCompanyCode" id="strCompanyCode" class="form-control" value="<?php echo $arrCustomerData->COMPANY_CODE; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">GST Number</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strGSTNumber')" name="strGSTNumber" id="strGSTNumber" class="form-control" value="<?php echo $arrCustomerData->GST_NO; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">TAN Number</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strTANNumber')" name="strTANNumber" id="strTANNumber" class="form-control" value="<?php echo $arrCustomerData->TAN_NO; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">CIN Number</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strCINNumber')" name="strCINNumber" id="strCINNumber" class="form-control" value="<?php echo $arrCustomerData->CIN_NO; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">PAN Number</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strPanNumber')" name="strPanNumber" id="strPanNumber" class="form-control" value="<?php echo $arrCustomerData->PAN_NO; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Trade License</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strTradeLicense')" name="strTradeLicense" id="strTradeLicense" class="form-control" value="<?php echo $arrCustomerData->TRADE_LICENSE; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Website</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strCompanyWebsite')" name="strCompanyWebsite" id="strCompanyWebsite" class="form-control"  value="<?php echo $arrCustomerData->WEBSITE; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Type<span style="color:#FF0000">*</span></label>
                                                <input type="text" readonly onKeyPress="checkSpecialChar('strCompanyType')" name="strCompanyType" id="strCompanyType" class="form-control" required value="<?php echo $strType; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Address</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strCompanyAddress')" name="strCompanyAddress" id="strCompanyAddress" class="form-control" value="<?php echo $arrCustomerData->ADDRESS; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Email Id</label>
                                                <input type="email" onKeyPress="checkSpecialChar('strCompanyEmail')" name="strCompanyEmail" id="strCompanyEmail" class="form-control" value="<?php echo $arrCustomerData->EMAIL; ?>"/>
                                            </div>
                                        </div>
										
										 <div class="colo-md-1 col-sm-1">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Code <span style="color:#FF0000">*</span></label>
												<select name="cCode" id="cCode"  class="form-control" >
												<option value="">Country Code</option>
												<?php
													if(ApexCount($countryArray)>0)
													{
														foreach($countryArray as $name=>$Cvale)
														{
															?>
																<option value="<?php echo $Cvale['code'];  ?>" <?php if($arrCustomerData->COUNTRY_CODE==$Cvale['code']){ echo 'selected';}?> ><?php echo $name.'('.$Cvale['code'].')';  ?></option>
															<?php 
														}
													}
												?>
                                               </select> 
                                            </div>
                                        </div>
										
                                        <div class="colo-md-2 col-sm-2">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Contact #</label>
                                                <input type="text" maxlength="10" onKeyPress="return isNumberKey(event)" name="strCompanyPhone" id="strCompanyPhone" class="form-control" value="<?php echo $arrCustomerData->CONTACT_NO; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Pincode<span style="color:#FF0000">*</span></label>
                                                <input maxlength="6" type="text" onKeyPress="return isNumberKey(event)" onKeyUp="GetDetailsByPincode(this.value)" name="strPincode" id="strPincode" class="form-control" value="<?php echo $arrCustomerData->PIN_CODE; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Country<span style="color:#FF0000">*</span></label>
                                                <input type="text" readonly onKeyPress="checkSpecialChar('strCountry')" name="strCountry" id="strCountry" class="form-control" required value="<?php echo $arrCustomerData->COUNTRY; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">State<span style="color:#FF0000">*</span></label>
                                                <input type="text" readonly onKeyPress="checkSpecialChar('strState')" name="strState" id="strState" class="form-control" required value="<?php echo $arrCustomerData->STATE; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">District<span style="color:#FF0000">*</span></label>
                                                <input type="text" readonly onKeyPress="checkSpecialChar('strDistrict')" name="strDistrict" id="strDistrict" class="form-control" required value="<?php echo $arrCustomerData->DISTRICT; ?>"/>
                                            </div>
                                        </div>
                                        <div class="colo-md-3 col-sm-3">
                                            <div class="form-group has-feedback" >
                                                <label for="Objective">Locality</label>
                                                <input type="text" onKeyPress="checkSpecialChar('strLocality')" name="strLocality" id="strLocality" class="form-control" value="<?php echo $arrCustomerData->LOCALITY; ?>"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
								
								
								 <div class="colo-md-12 col-sm-12">
									<div style="border-top: 1px solid #abd6fc;">						
									  <h4><font color="#67757c" size="3">Customer Contact person</font></h4>
									 
								   </div>
								   <div class="row">
									 <div class="colo-md-3 col-sm-3">
									   <div class="form-group has-feedback">
										   <label for="Objective">Name<span style="color:#FF0000">&nbsp;*</span></label>
											<input type="text" name="strRequestName" id="strRequestName"  value="<?php echo $EditVal->REQUEST_BY_NAME;?>" class="form-control" required/>
										   </div>
									  </div>
									 <div class="colo-md-3 col-sm-3">
									   <div class="form-group has-feedback">
										   <label for="Objective">Designation</label>
											<input type="text" name="strRequestDesig" id="strRequestDesig"  value="<?php echo $EditVal->REQUEST_BY_DESIGNATION;?>" class="form-control" />
										   </div>
									  </div>
									 <div class="colo-md-3 col-sm-3">
									   <div class="form-group has-feedback">
										   <label for="Objective">Email<span style="color:#FF0000">&nbsp;*</span></label>
											<input type="text" name="strEmail" id="strEmail"  value="<?php echo $EditVal->REQUEST_BY_EMAIL;?>" class="form-control" required/>
										   </div>
									  </div>
									 <div class="colo-md-3 col-sm-3">
									   <div class="form-group has-feedback">
										   <label for="Objective">Mobile Number<span style="color:#FF0000">&nbsp;*</span></label>
											<input type="text" onkeypress="return isNumberKey(event)" onblur="checkFirstDigitNotZero(this.value,'intMobileNo')" name="intMobileNo" id="intMobileNo" maxlength="10" value="<?php echo $EditVal->REQUEST_BY_MOB_NUM;?>" class="form-control" required/>
										   </div>
									  </div>
								   </div>
								 </div>
								
                            </div>
                     </div>
                    </section>
                  </aside>
                </div>
                
				<script>
				function ChangeNameOfDate(val)
				{
					console.log(val);
					var optionName="Proposal Submission Date";
					if(val=='Yearly')
					{
						optionName="Proposal Clouser Date";
					}
					else if(val=='Renewal')
					{
						optionName="Proposal Renewal Date";
					}
					
					document.getElementById('ppName').innerHTML=optionName;
					
				}
				</script> 
				
				
				
                
                <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                   <aside class="db-info-block">
                     <section class="db-info-title">
                        <div>
                           <div class="db-box-title">						
                              <h4><font color="#67757c" size="3">Opportunity Details</font></h4>
                           </div>
                           <div class="row">
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Customer Account<span style="color:#FF0000">&nbsp;*</span></label>
									<select name="strCustomerOldNew" id="strCustomerOldNew" class="form-control" required>
                                    	<option value="">Select</option>
                                    	<option value="Existing" <?php if($EditVal->CUSTOMER_OLD_NEW=='Existing') echo 'selected'; ?>>Existing</option>
                                    	<option value="New" <?php if($EditVal->CUSTOMER_OLD_NEW=='New') echo 'selected'; ?>>New</option>
                                    </select>
                                   </div>
                              </div>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Opportunity Type<span style="color:#FF0000">&nbsp;*</span></label>
									<select name="strOpportunity" id="strOpportunity" class="form-control" required onchange="ChangeNameOfDate(this.value)">
                                    	<option value="">Select</option>
                                    	<option value="Temporary" <?php if($EditVal->OPPORTUNITY=='Temporary') echo 'selected'; ?>>Temporary</option>
                                    	<option value="Adhoc" <?php if($EditVal->OPPORTUNITY=='Adhoc') echo 'selected'; ?>>Adhoc</option>
                                    	<option value="Yearly" <?php if($EditVal->OPPORTUNITY=='Yearly') echo 'selected'; ?>>Yearly</option>
										<option value="Renewal" <?php if($EditVal->OPPORTUNITY=='Renewal') echo 'selected'; ?>>Renewal</option>
                                    </select>
                                   </div> 
                              </div>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Category<span style="color:#FF0000">&nbsp;*</span></label>
									<select name="strOpportunityCat" id="strOpportunityCat" class="form-control" required>
                                    	<option value="">Select</option>
                                    	<option value="Local" <?php if($EditVal->OPPORTUNITY_CATEGORY=='Local') echo 'selected'; ?>>Local</option>
                                    	<option value="Bulk" <?php if($EditVal->OPPORTUNITY_CATEGORY=='Bulk') echo 'selected'; ?>>Bulk</option>
                                    	<option value="Pan India" <?php if($EditVal->OPPORTUNITY_CATEGORY=='Pan India') echo 'selected'; ?>>Pan India</option>
                                    </select>
                                   </div>
                              </div>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Opportunity Details<span style="color:#FF0000">&nbsp;*</span></label>
                                   	<textarea onKeyPress="checkSpecialChar('strOpportunityDetail')" required name="strOpportunityDetail" id="strOpportunityDetail" class="form-control"><?php echo $EditVal->OPPORTUNITY_DETAILS; ?></textarea>
                                   </div>
                              </div>
							  <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Currency Type<span style="color:#FF0000" id="strCurrencyId">&nbsp;*</span></label>
                                   	<input type="text" onKeyPress="checkSpecialChar('strCurrency')" required name="strCurrency" id="strCurrency" class="form-control" value="<?php echo $EditVal->CURRENCY; ?>"/>
                                   </div>
                              </div>
							  <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Expected Revenue Monthly<span style="color:#FF0000"  id="expected_revenue_monthly_id">&nbsp;*</span></label>
                                   	<input type="text" onKeyPress="checkSpecialChar('expected_revenue_monthly')" required name="expected_revenue_monthly" id="expected_revenue_monthly" class="form-control" value="<?php echo $EditVal->EXPECTED_REVENUE_MONTHLY; ?>"/>
                                   </div>
                              </div>
							  
                             <div class="colo-md-3 col-sm-3"> 
                               <div class="form-group has-feedback">
                                   <label for="Objective">Expected Revenue Yealry<span style="color:#FF0000"  id="strContactValueId">&nbsp;*</span></label>
                                   	<input type="text" onKeyPress="checkSpecialChar('strContactValue')" required name="strContactValue" id="strContactValue" class="form-control" value="<?php echo $EditVal->VALUE_OF_THE_CONTRACT; ?>"/>
                                   </div>
                              </div>
							  
							   <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">One Off Revenue<span style="color:#FF0000"  id="expected_revenue_one_off_id">&nbsp;*</span></label>
                                   	<input type="text" onKeyPress="checkSpecialChar('expected_revenue_one_off')" required name="expected_revenue_one_off" id="expected_revenue_one_off" class="form-control" value="<?php echo $EditVal->EXPECTED_REVENUE_ONE_OFF; ?>"/> 
                                   </div>
                              </div>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Expected Margin (In %)<span style="color:#FF0000" id="strContactMarginId">&nbsp;*</span></label>
                                   	<input type="text" onKeyPress="checkSpecialChar('strContactMargin')" name="strContactMargin" id="strContactMargin" class="form-control" value="<?php echo $EditVal->EXPECTED_MARGIN; ?>"/>
                                   </div>
                              </div>
							  
							  
								<?php
								 $optionName="Proposal Submission Date";
								if($EditVal->OPPORTUNITY_CATEGORY=='Yearly')
								{
									$optionName="Proposal Clouser Date";
								}
								else if($EditVal->OPPORTUNITY_CATEGORY=='Renewal')
								{
									$optionName="Proposal Renewal Date";
								}
							  
							  ?>
							  
							  
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective" id="ppName"><?php echo $optionName; ?></label><span style="color:#FF0000" id="dtContractStartDateId">&nbsp;*</span>
                                   	<input type="date" name="dtContractStartDate" id="dtContractStartDate" required class="form-control" value="<?php echo $EditVal->CONTRACT_START_DATE; ?>"/>
                                   </div>
                              </div>
							  
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Expected Closing Date</label>
                                   	<input type="date" name="dtContractEndDate" id="dtContractEndDate" class="form-control" value="<?php echo $EditVal->CONTRACT_END_DATE; ?>"/>
                                   </div>
                              </div>
							  
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
							   	
									<?php 
										$required='';
									if($EditVal->QUESTIONNARE_EXT=='')
										$required='required';
									
									
									?>
									
							   
                                   <label for="Objective">Costing Sheet Attachement</label><span style="color:#FF0000" id="strContractAttachmentId">&nbsp;*</span>
                                   	<input type="file" name="strContractAttachment"  id="strContractAttachment" class="form-control" <?php echo $required;?>/>
									 	<input type="hidden" name="strContractAttachmentOld"  id="strContractAttachmentOld" value="<?php echo $EditVal->QUESTIONNARE_EXT;?>"/>
									
									<?php 
									if(@file_exists($filePath))
									{
										?>
											<a href="<?php echo $filePath; ?>" target="_blank">View</a>
										<?php
										
									}
									?>
									
									
                                   </div>
                              </div>
							  
							  
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Contract<span style="color:#FF0000" id="strContractId">&nbsp;*</span></label>
									<select name="strContract" id="strContract" class="form-control" required>
                                    	<option value="">Select</option>
                                    	<option value="Standard" <?php if($EditVal->CONTRACT=='Standard') echo 'selected'; ?>>Standard</option>
                                    	<option value="Non Standard" <?php if($EditVal->CONTRACT=='Non Standard') echo 'selected'; ?>>Non Standard</option>
                                    </select>
                                   </div>
                              </div>
							  
							  <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">How did you perform</label>
									<select name="performance" id="performance" class="form-control" onchange="checkPerformance(this.value)">
                                    	<option value="">Select</option>
                                    	<option value="Win" <?php if($EditVal->PERFORMANCE=='Win') echo 'selected'; ?>>Win</option>
                                    	<option value="Loss" <?php if($EditVal->PERFORMANCE=='Loss') echo 'selected'; ?>>Loss</option>
                                    </select>
                                   </div>
                              </div>
							  
							  
    						 <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Project Start Date</label>
                                   	<input type="date" name="project_start_date" id="project_start_date" class="form-control" value="<?php echo $EditVal->PROJECT_START_DATE; ?>"/>
                                   </div>
                              </div>
							  
							   <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Project End Data</label>
                                   	<input type="date" name="project_end_date" id="project_end_date" class="form-control" value="<?php echo $EditVal->PROJECT_END_DATE; ?>"/>
                                   </div>
                              </div>
							  
							  
                           </div>
						   
							<div id="performance_comment_id" style="display:<?php if($EditVal->PERFORMANCE==''){ echo 'none';} ?>">
							   <div class="colo-md-12 col-sm-12">
								   <div class="form-group has-feedback">
									   <label for="Objective">Perform Comment</label>
										<textarea name="performance_comment" id="performance_comment" class="form-control" >
										<?php echo $EditVal->PERFORMANCE_COMMENT; ?></textarea>
											
									   </div>
								  </div>
							</div>  
						   
                     </div>
                    </section>
                  </aside>
                </div>
                
                <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                   <aside class="db-info-block">
                     <section class="db-info-title">
                        <div>
                           <div class="db-box-title">						
                              <h4><font color="#67757c" size="3">Division & Nature of Contract</font></h4>
                           </div> 
                        <?php
                        
                        //echo "<pre>"; print_r($arrDivision);
                        
                        ?>
                        <div class="row">	
                            <?php
                            if(ApexCount($arrProductData)>0)
                            {
                                foreach($arrProductData as $divisionVal=>$arrNocVal)
                                {
                                
                                    list($divisionName,$divisionId)=explode('@@',$divisionVal);
                                    ?>
                                    <div class="colo-md-12 col-sm-12">
                                      <aside class="db-info-block" style="margin-top:20px;">
                                       <section class="db-info-title" style="padding-top: 9px;">
                                         
                                                &nbsp; &nbsp;<input type="checkbox" id="divisionId_<?php echo $divisionId; ?>" name="divisionId[]" class="form-control"  value="<?php echo $divisionId; ?>" <?php if(ApexCount($arrDivision[$divisionId])>0) { echo 'checked';}?> onchange="enableDivision(this.value,this)"/>
                                                <label for="divisionId_<?php echo $divisionId; ?>" style="font-weight:900"><?php echo $divisionName; ?></label>
                                                
                                        </section>
                                        </aside>
                                    </div>
                                    <br/><br/>
                                    <div class="colo-md-12 col-sm-12">
                                        <div class="row" style="padding-top:8px">
                                            <?php
                                            if(ApexCount($arrNocVal)>0)
                                            {
                                                foreach($arrNocVal as $val)
                                                {
                                                    ?>
                                                        <div class="colo-md-4 col-sm-4">
                                                            &nbsp;&nbsp;<input type="checkbox" id="nocId_<?php echo $divisionId; ?>_<?php echo $val->NATURE_OF_CONTRACT_ID; ?>" name="nocId_<?php echo $divisionId; ?>[]" class="form-control"  value="<?php echo $val->NATURE_OF_CONTRACT_ID; ?>"
                                                            
                                                            <?php
                                                            if(ApexCount($arrDivision[$divisionId])>0) 
                                                            { 
                                                                if(in_array($val->NATURE_OF_CONTRACT_ID,$arrDivision[$divisionId]))
																{
                                                                    echo 'checked'; 
																}	
                                                                	
                                                            }
                                                            else
                                                            {
                                                                echo 'disabled'; 	
                                                            }
                                                            
                                                            ?>
                                                            onclick="checkRemark(this.value,'<?php echo $val->NAME; ?>','<?php echo $divisionId; ?>',this)"
															
                                                            
                                                            />
                                                            <label for="nocId_<?php echo $divisionId; ?>_<?php echo $val->NATURE_OF_CONTRACT_ID; ?>"><?php echo $val->NAME; ?></label>
															<input type="text" name="nocRemark_<?php echo $divisionId; ?>_<?php echo $val->NATURE_OF_CONTRACT_ID; ?>" id="nocRemark_<?php echo $divisionId; ?>_<?php echo $val->NATURE_OF_CONTRACT_ID; ?>"  placeholder='Enter Comments'  class="form-control"
															
															 <?php
                                                            if(ApexCount($arrDivision[$divisionId])>0) 
                                                            { 
                                                                if(in_array($val->NATURE_OF_CONTRACT_ID,$arrDivision[$divisionId]) && $val->NAME=='Others with Comments')
																{
                                                                    echo 'style="display:block"';
																}	
                                                                else
																{
                                                                    echo 'style="display:none"';
																}	
                                                            }
                                                            else
                                                            {
                                                                echo 'style="display:none"';
                                                            }
                                                            
                                                            ?>
															
															value="<?php echo $arrRemarkDivision[$val->NATURE_OF_CONTRACT_ID]; ?>"
															
															/>
                                                        </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                            ?>				
                        </div>	
                        </div>
                    </section>
                  </aside>
                </div>
				
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                   <aside class="db-info-block">
                     <section class="db-info-title">
                        <div>
                           <div class="db-box-title">						
                              <h4><font color="#67757c" size="3">Team Members</font></h4>
                           </div>
                           <div class="row">
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Manager</label>
                                    <input type="text" name="strRefrenceName" id="strRefrenceName"  value="<?php echo $EditVal->REFERENCE_BY_NAME;?>" class="form-control" />
                                   </div>
                              </div>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Team Member 1</label>
                                    <input type="text" name="teamMember1" id="teamMember1"  value="<?php echo $EditVal->TEAM_MEMBER_ONE;?>" class="form-control"  />
                                   </div>
                              </div>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Team Member 2</label>
                                      <input type="text" name="teamMember2" id="teamMember2"  value="<?php echo $EditVal->TEAM_MEMBER_TWO;?>" class="form-control"  />
                                   </div>
                              </div>
                             <div class="colo-md-3 col-sm-3">
                               <div class="form-group has-feedback">
                                   <label for="Objective">Team Member 3</label>
                                     <input type="text" name="teamMember3" id="teamMember3"  value="<?php echo $EditVal->TEAM_MEMBER_THREE;?>" class="form-control"  />
                                   </div>
                              </div>
                           </div>
                     </div>
                    </section>
                  </aside>
                </div>
				
              </div>
			  
			  
			  
			  <?php
			if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
			{
			  ?>
			  <div class="row" style="text-align:right;margin-top:5px">
				<div class="col-md-12 col-sm-12">
				   <div class="form-group has-feedback">
					 <div>	
						  <button type="submit" class="btn btn-submit btn-xs">Submit</button>
						  <button type="reset" class="btn btn-reset btn-xs">Reset</button>
						 <a href="ListSalesLeads.php" class="btn btn-cancel btn-xs" onClick="return confirm('Are you sure you want to Cancel? \n Click OK to Continue, Cancel to Stop');">Cancel</a>
					  </div>
				   </div>
				</div>
			  </div>
			<?php
			}
			?>	  
			</form>
		   
			<script src="../ckeditor/ckeditor.js"></script>
			<script src="../ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>
			<script src="../ckeditor/adapters/jquery.js"></script>
			<script src="../../js/func_ajax.js"></script>	
			<script>
			
				function CheckStatus(val)
				{
					console.log(val);
					
					var statusVal =val.split('@@');
					console.log(statusVal);
					
					if(statusVal[3]=='Initial Discussion')
					{
						document.getElementById('strCurrency').required=false;
						document.getElementById('strContactValue').required=false;
						document.getElementById('strContactMargin').required=false;
						document.getElementById('dtContractStartDate').required=false;
						document.getElementById('strContract').required=false;
						document.getElementById('expected_revenue_one_off').required=false;
						document.getElementById('expected_revenue_monthly').required=false;
						document.getElementById('strContractAttachment').required=false;
						
						
						
						document.getElementById('strCurrencyId').innerHTML='';
						document.getElementById('strContactValueId').innerHTML='';
						document.getElementById('strContactMarginId').innerHTML='';
						document.getElementById('dtContractStartDateId').innerHTML='';
						document.getElementById('strContractId').innerHTML='';
						document.getElementById('expected_revenue_one_off_id').innerHTML='';
						document.getElementById('expected_revenue_monthly_id').innerHTML='';
						document.getElementById('strContractAttachmentId').innerHTML='';

					}
					else
					{
						document.getElementById('strCurrency').required=true;
						document.getElementById('strContactValue').required=true;
						document.getElementById('strContactMargin').required=true;
						document.getElementById('dtContractStartDate').required=true;
						document.getElementById('strContract').required=true;
						document.getElementById('expected_revenue_one_off').required=true;
						document.getElementById('expected_revenue_monthly').required=true;
						document.getElementById('strContractAttachment').required=true;
						
						document.getElementById('strCurrencyId').innerHTML='*';
						document.getElementById('strContactValueId').innerHTML='*';
						document.getElementById('strContactMarginId').innerHTML='*';
						document.getElementById('dtContractStartDateId').innerHTML='*';
						document.getElementById('strContractId').innerHTML='*';
						document.getElementById('expected_revenue_one_off_id').innerHTML='*';
						document.getElementById('expected_revenue_monthly_id').innerHTML='*';
						document.getElementById('strContractAttachmentId').innerHTML='*';
						
						


					}
					
				}
			
				function checkRemark(id,name,divisionId,val)
				{
					console.log(id,name,divisionId)
				
					if(name=='Others with Comments' && val.checked==true)
					{
						document.getElementById('nocRemark_'+divisionId+'_'+id).style.display="block"; 		
					}
					else
					{
						document.getElementById('nocRemark_'+divisionId+'_'+id).style.display="none"; 
						document.getElementById('nocRemark_'+divisionId+'_'+id).value=""; 
					}
				}
			
			
			
				function checkFirstDigitNotZero(val,id)
				{
					console.log(val,id)
					int_length = (''+val).length;
					
					if(int_length==1)
					{
						console.log('ggggg')
						if(Number(val)==0)
						{
							alert("Mobile number can not be start with zero digit");
							document.getElementById(id).value='';
						}
					}
				}
				function GetSunNumber(val)
				{
				
					if(val=='Add New')
					{
					
						document.getElementById('strCompanyNameNew').style.display="block"; 
						document.getElementById('strCompanyNameNew').required=true;	
						
					}
					else
					{
						var text=val;
						const arrSun=text.split("@_@");
						console.log(arrSun);
						document.getElementById('strCompanyCode').value=arrSun[1]; 
						document.getElementById('strCompanyNameNew').style.display="none"; 
						document.getElementById('strCompanyNameNew').required=false;
						document.getElementById('strCompanyNameNew').value=""; 
					}
	
				}
			
				function CheckAddNewCompany(val,strType)
				{
					document.getElementById('CustomerInfoDiv').style.display="";
					
					callAjax('CustomerInfoDiv', "../Ajax/getCustomerInfoByIdSales.php", 
					{
						params:"CustomerId="+val+'&strType='+strType,
						meth:"get",
						async:true,
						startfunc:"s_function('CustomerInfoDiv')",
						endfunc:"e_function('CustomerInfoDiv')",
						errorfunc:"ajaxError()"
					}
					);
				}
				function GetDetailsByPincode(pincode) 
				{
					var length=pincode.length;
					if(length>=5)
					{
						//alert(length+"=>"+pincode);
						$.ajax({
							url:"https://api.postalpincode.in/pincode/"+pincode,
							method:"GET",
							dataType:"json",
							data: "",
							mimeType: 'multipart/form-data',
							contentType: false,
							cache: false,
							processData: false,
							success: function(data) 
							{
								//alert(data);
								//console.log(data[0].PostOffice);
								document.getElementById('strCountry').value=data[0].PostOffice[0].Country;
								document.getElementById('strState').value=data[0].PostOffice[0].State;
								document.getElementById('strDistrict').value=data[0].PostOffice[0].District;
							},
						});
					}
				}
				function enableDivision(divisionId, val)
				{
				
					arrDiv=document.getElementsByName('nocId_'+divisionId+'[]');
					arrDivDiv=document.getElementsByName('divisionId[]');
					var flag='No';
					
					for(var j=0;j<arrDivDiv.length;j++)
					{
					
					
						if(document.getElementById('divisionId_'+arrDivDiv[j].value).checked==true && Number(arrDivDiv[j].value)!=Number(divisionId))
							flag='Yes';
					
						
					}
					
					
					if(flag=='Yes')
					{
						alert("Sorry ! You can select only one division in one enquiry.");
						val.checked=false;
						return false;
					}
					
					
					for(var i=0;i<arrDiv.length;i++)
					{
					
						if(val.checked)
						{
							document.getElementById('nocId_'+divisionId+'_'+arrDiv[i].value).disabled=false;
						}	
						else
						{
							document.getElementById('nocId_'+divisionId+'_'+arrDiv[i].value).disabled=true;	
							document.getElementById('nocId_'+divisionId+'_'+arrDiv[i].value).checked=val.checked;	
						}
					}
				}

				function checkVendor(val)
				{
					console.log(val,'ddddd');
					if(val=='Customer')
					document.getElementById('intVendorCompanyId').disabled=true;
					else
					document.getElementById('intVendorCompanyId').disabled=false;
				}
				
				function getStateByCountry(countryName)
				{
					callAjax('StateDiv', "../Ajax/getStateByCountryName.php", 
					{
					params:"countryName="+countryName+"&flag=flagNotAddNewState",
					meth:"get",
					async:true,
					startfunc:"s_function('StateDiv')",
					endfunc:"e_function()",
					errorfunc:"ajaxError()"
					}
				  );
				}			
				function GetDistrictByStateName(val)
				{
					//var DistrictDiv,
					callAjax('DistrictDiv',"../Ajax/getDistrictByStateName.php", 
					{
					params:"state="+val,
					meth:"get",
					async:true,
					startfunc:"",
					endfunc:"e_function()",
					errorfunc:"ajaxError()" 
					}
				  );		
				}
				
				
				function checkPerformance(val)
				{
					if(val!='')
						document.getElementById('performance_comment_id').style.display='block';
					else
						document.getElementById('performance_comment_id').style.display='none';	
						
				}
			  
				
			</script>
					
		 <?php		
		}
		elseif($action=="FollowUp")
		{	
			$r=1;
			//echo "<pre>"; print_r($paramArray);
			$intEnquirySalesId=$paramArray['intEnquirySalesId'];
			$strType=$paramArray['strType'];
			$salesEnquiryFollowUpId=$paramArray['salesEnquiryFollowUpId'];
			
			$flag=$paramArray['flag']; ///view
			
			
			
			$contractUrl='ContractVendor.php';
			if($strType=='Customer')
			{
				$contractUrl='Contract.php';
			}
			
			
		
			$EditVal=array();
			$arrFollowUpData=array();
			if($intEnquirySalesId!='')
			{
				$arrSearch = array("strEnquiryType"=>$strType,"intDivisionId"=>'','sales_enquiry_id'=>$intEnquirySalesId,'flag'=>'');
				$arrSalesData=$objSalesManager->GetSalesLeadsData($arrSearch);
				$arrFollowUpData=$objSalesManager->GetSalesFollowupData($arrSearch);
				
			}
			//echo "<pre>"; print_r($arrSalesData); 
			//echo "<pre>"; print_r($arrFollowUpData); 
		  ?>
		
			<aside class="db-info-block">
			  <section class="db-info-title">
					<div style="min-height:400px;">
						<div class="db-box-title">						
							<h4><font color="#2a2a2a" size="3">Enquiry Leads Details</font></h4>
						</div>
						
						<div class="box-body db-padding-5">
							<div class="box-body table-responsive no-padding">
								<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
									<tr width="100%" class="table-heading" >
										<th rowspan="2" width="5%">#</th>
										<th rowspan="2" width="6%">Company Information</th>												
										<th rowspan="2" width="6%">Request/Opportunity Information</th>
										<th rowspan="2" width="6%">Refrence Information</th>												
										<th rowspan="2" width="6%">Enquiry Information</th>
										<th colspan="2" width="6%" style="text-align:center">Enquiry For</th>
									</tr>
									<tr width="100%" class="table-heading">
										<th width="6%">Divison </th>
										<th width="6%">Nature of Contract</th>
									</tr>
									<?php
									$i=1;	
									//echo "<pre>";print_r($arrComapnyDetails);die;					
									if(ApexCount($arrSalesData)>0)
									{
									   foreach($arrSalesData as $intSalesEnquiry=>$arrSalesLeads)
									   {
											 $rowSpan=ApexCount($arrSalesLeads);
											?>
											<tr>																								
												<td rowspan="<?php echo $rowSpan;?>"><?php echo $i++?></td>							
												<td rowspan="<?php echo $rowSpan;?>">	
													<strong style="font-weight:600">Enquiry ID  :</strong> <?php echo $arrSalesLeads[0]->SALES_ENQUIRY_ID;?>	
													<?php echo "<br>";?>												
													<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->COMPANY_NAME;?>	
													<?php echo "<br>";?>
													<strong style="font-weight:600">Address :</strong> <?php echo $arrSalesLeads[0]->COMPANY_ADDRESS;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Country :</strong> <?php echo $arrSalesLeads[0]->COMPANY_COUNTRY;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">State :</strong> <?php echo $arrSalesLeads[0]->COMPANY_STATE;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Zip-Code :</strong> <?php echo $arrSalesLeads[0]->COMPANY_ZIP_CODE;?>	
													<?php echo "<br>";?>
													<strong style="font-weight:600">Phone No. :</strong> <?php echo $arrSalesLeads[0]->COMPANY_PHONE_NUM;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Comment :</strong> <?php echo $arrSalesLeads[0]->COMMENTS_QUESTIONS;?>
												</td>
												<td rowspan="<?php echo $rowSpan;?>">										
													<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_NAME;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Designation :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_DESIGNATION;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Email :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_EMAIL;?>	
													<?php echo "<br>";?>
													<strong style="font-weight:600">Mo.No :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_MOB_NUM;?>
													<?php echo "<br>";?>
														<strong style="font-weight:600">Last Follow Date :</strong> <?php echo $arrSalesLeads[0]->FOLLOW_UP_DATE;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Last Follow Time :</strong> <?php echo $arrSalesLeads[0]->FOLLOW_UP_TIME;?>
														<?php echo "<br>";?>
														<strong style="font-weight:600">Last Follow By :</strong> <?php echo $arrSalesLeads[0]->USER_NAME;?>
														
															<?php echo "<br>";?>	<?php echo "<br>";?>
															<h6 style="font_weight:600px; text-decoration:underline;">Opportunity Details :</h6>
															<strong style="font-weight:600">Expected Monthly Revenue :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_REVENUE_MONTHLY;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Expected Yearly Revenue :</strong> <?php echo $arrSalesLeads[0]->VALUE_OF_THE_CONTRACT;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">One Off Revenue :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_REVENUE_ONE_OFF;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">Project Start Date :</strong> <?php echo $arrSalesLeads[0]->PROJECT_START_DATE;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">Project End Date :</strong> <?php echo $arrSalesLeads[0]->PROJECT_END_DATE;?>s
														
															
												</td>
												<td rowspan="<?php echo $rowSpan;?>">										
													<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_NAME;?>	
													<?php echo "<br>";?>
													<strong style="font-weight:600">Company :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_COMPANY_NAME;?>	
													<?php echo "<br>";?>
													<strong style="font-weight:600">Email :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_EMAIL;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Mo.No :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_MOB_NUM;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Next Last Follow Date :</strong> <?php if($arrSalesLeads[0]->NEXT_USER_NAME!=''){echo $arrSalesLeads[0]->NEXT_FOLLOW_UP_DATE;}else { echo 'NA';}?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Next Last Follow Time :</strong> <?php echo $arrSalesLeads[0]->NEXT_FOLLOW_UP_TIME;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Next Last Follow By :</strong> <?php echo $arrSalesLeads[0]->NEXT_USER_NAME;?>
												</td>
												<td rowspan="<?php echo $rowSpan;?>">	
												<strong style="font-weight:600">Created By :</strong> <?php echo $arrSalesLeads[0]->CREATED_BY;?>
															<?php echo "<br>";?>										
													<strong style="font-weight:600">Lead Sources :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_FROM;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Enquiry Type :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_TYPE;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Last Activity :</strong> <?php echo $arrSalesLeads[0]->LAST_ACTIVITY_DATE;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Remark :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_RESPONSIBLE_REMARK;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Last Stage :</strong> <?php echo $arrSalesLeads[0]->PARENT_ENQUIRY_STATUS_NAME.' ('.$arrSalesLeads[0]->CHILD_ENQUIRY_STATUS_NAME.')';?>
												  
												  
												  
												  <?php echo "<br>";?>
													<strong style="font-weight:600">Customer Account :</strong> <?php echo $arrSalesLeads[0]->CUSTOMER_OLD_NEW;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Opportunity Type  :</strong> <?php echo $arrSalesLeads[0]->OPPORTUNITY;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Category  :</strong> <?php echo $arrSalesLeads[0]->OPPORTUNITY_CATEGORY;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Currency Type  :</strong> <?php echo $arrSalesLeads[0]->CURRENCY;?>
													
													<?php echo "<br>";?>
													<strong style="font-weight:600">Expected Revenue  :</strong> <?php echo $arrSalesLeads[0]->VALUE_OF_THE_CONTRACT;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Expected Margin (In %)  :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_MARGIN;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Proposal Date  :</strong> <?php echo $arrSalesLeads[0]->CONTRACT_START_DATE;?>
													<?php echo "<br>";?>
													<strong style="font-weight:600">Closing Date  :</strong> <?php echo $arrSalesLeads[0]->CONTRACT_END_DATE;?>
													
														<?php echo "<br>";?>
													<strong style="font-weight:600">Contract :</strong> <?php echo $arrSalesLeads[0]->CONTRACT;?>
													
														<?php echo "<br>";?>
													<strong style="font-weight:600">Performance:</strong> <?php echo $arrSalesLeads[0]->PERFORMANCE;?>
													
												</td>									
													<?php
													$j=1;
													//echo "<pre>";print_r($arrSalesLeadsData);
													foreach($arrSalesLeads as $salesLeadsVal)
													{
													?>
													   <td><?php echo $salesLeadsVal->DIVISION_NAME;?></td>
													   <td><?php echo $salesLeadsVal->NATURE_OF_CONTRACT;?></td>												
														
													</tr>
												<tr>
												<?php
											  $j++;									
											 }									
											?>
											</tr>
										<?php
										}
									}
									else
									{
									?>
										<tr>
											<td colspan="100%" style="color:#AA070A;padding-left:25px">No Data Found</td>
										</tr>
									<?php
									}
									?>
								</table>
							</div>
						</div>
					</div>
				</section>
			</aside>
			
			<aside class="db-info-block">
			  <section class="db-info-title">
					<div style="min-height:200px;">
						<div class="db-box-title">						
							<h4><font color="#2a2a2a" size="3">Follow Up Information </font></h4>
						</div>
						
						<div class="box-body db-padding-5">
							<div class="box-body table-responsive no-padding">
								<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
									<tr width="100%" class="table-heading" >
										<th rowspan="2" width="5%">#</th>
										<th colspan='3'>Follow Up Information</th>
										<th colspan='3'>Next Follow Up Information</th>
										<th rowspan="2" width="5%">Status</th>
										<th rowspan="2" width="5%">Action</th>
									</tr>
									
									<tr width="100%" class="table-heading" >
										<th>Date/Time</th>
										<th>By</th>
										<th>Remarks</th>
										
										<th>Date/Time</th>
										<th>By</th>
										<th>Remarks</th>
									</tr>
									
									
									<?php
									
									//echo '<pre>'; print_r($arrFollowUpData);
									
									$lastStatus='';
									$lastParentSts='';
								
									
									if(ApexCount($arrFollowUpData)>0)
									{
										$lastStatus=$arrFollowUpData[ApexCount($arrFollowUpData)-1]->ENQUIRY_STATUS_NAME;
										$lastParentSts=$arrFollowUpData[ApexCount($arrFollowUpData)-1]->PARENT_ENQUIRY_STATUS_NAME;
										
									}
									
									//echo '<pre>lastStatus='; print_r($lastStatus);	
											
									if(ApexCount($arrFollowUpData)>0)
									{
										$k=1;
									   foreach($arrFollowUpData as $arrFollowUpVal)
									   {
											?>
											
											<tr width="100%" class="table-heading" >
												<td><?php echo $k++; ?></td>
												<td><?php echo $arrFollowUpVal->FOLLOW_UP_DATE.'/'.$arrFollowUpVal->FOLLOW_UP_TIME; ?></td>
												<td><?php echo $arrFollowUpVal->USER_NAME; ?></td>
												<td><?php echo $arrFollowUpVal->FOLLOW_UP_REMARK; ?></td>
												
												<td><?php if($arrFollowUpVal->NEXT_USER_NAME!=''){echo $arrFollowUpVal->NEXT_FOLLOW_UP_DATE.'/'.$arrFollowUpVal->NEXT_FOLLOW_UP_TIME; } else { echo 'NA';}?></td>
												<td><?php echo $arrFollowUpVal->NEXT_USER_NAME; ?></td>
												
											
												<td><?php echo $arrFollowUpVal->NEXT_FOLLOW_UP_REMARK; ?></td>
												<td><?php echo $arrFollowUpVal->PARENT_ENQUIRY_STATUS_NAME.' ('.$arrFollowUpVal->ENQUIRY_STATUS_NAME.')'; ?></td>
												<td>
												
											
												
												<?php
												if($flag!='view')
												{
													if(strtotime($arrFollowUpVal->NEXT_FOLLOW_UP_DATE)>=strtotime(date('Y-m-d')))
													{
													?>
														<a class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=FollowUp&intEnquirySalesId='.$intEnquirySalesId."&strType=".$strType."&salesEnquiryFollowUpId=".$arrFollowUpVal->SALES_ENQUIRY_FOLLOW_UP_ID); ?>" style="color:#FFFFFF" title="update status">&nbsp;<i class="fa fa-reply"></i></a>	
													
												
													
													<?php
													}
													if($arrFollowUpVal->ACTION_COMPLETE_FLAG==0)
													{	
													?>
																																			
													<a onClick="return confirm('Are you sure you want to Delete it?\n Click OK To Continue, Cancel To Stop')" class="btn btn-danger btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=DeleteFollowUp&intEnquirySalesId='.$intEnquirySalesId."&strType=".$strType."&salesEnquiryFollowUpId=".$arrFollowUpVal->SALES_ENQUIRY_FOLLOW_UP_ID); ?>" style="color:#FFFFFF" >&nbsp;<i class="fa fa-trash"></i></a>
													
													<?php
													}
												}
												
												if($arrSalesData[$intEnquirySalesId][0]->CONTRACT_ID>0)
												{
													?>
																																		
												<a class="btn btn-info btn-xs" href="../CRM/<?php echo $contractUrl; ?>?urlstring=<?php echo EncryptURL('action=Search&intContractId='.$arrSalesData[$intEnquirySalesId][0]->CONTRACT_ID."&strContractFor=".$strType); ?>" style="color:#FFFFFF" >View Contract</a>
												<?php
												
												}
												elseif($arrFollowUpVal->PARENT_ORDER=='2' && $flag!='view')
												{
												?>
																																		
												<a onClick="return confirm('Are you sure you want to generate contract it?\n Click OK To Continue, Cancel To Stop')" class="btn btn-info btn-xs" href="../CRM/<?php echo $contractUrl; ?>?urlstring=<?php echo EncryptURL('action=AddEdit&intEnquirySalesId='.$intEnquirySalesId."&strContractFor=".$strType); ?>" style="color:#FFFFFF" >Generate Contract</a>
												<?php	
												
												
												}
												?>
												
												
												</td>
											</tr>
										<?php
										}
									}
									else
									{
									?>
										<tr>
											<td colspan="100%" style="color:#AA070A;padding-left:25px">No Data Found</td>
										</tr>
									<?php
									}
									?>
								</table>
							</div>
						</div>
					</div>
				</section>
			</aside>
			
			<br/><br/>
			<?php
			
			$EditVal=array();
			if($salesEnquiryFollowUpId>0)
			{
				$arrSearch = array("strEnquiryType"=>'',"intDivisionId"=>'','sales_enquiry_id'=>$intEnquirySalesId,'flag'=>'','salesEnquiryFollowUpId'=>$salesEnquiryFollowUpId);
					
				$EditVal=$objSalesManager->GetSalesFollowupData($arrSearch);
			}
			
			//echo '<pre>'; print_r($arrFollowUpData); 
			
			
			if($flag!='view' && $lastStatus!='Loss' && $lastParentSts!='Stage 2')
			{
			?>
			<form action="ListSalesLeads.php?urlstring=<?php echo EncryptURL("action=InsertUpdateFollowUp&salesEnquiryFollowUpId=".$salesEnquiryFollowUpId);?>" method="POST" enctype="multipart/form-data"name="insertUpdate"
			 id="insertUpdate">
			 <input type="hidden" name="intEnquirySalesId" id="intEnquirySalesId" value="<?php echo $intEnquirySalesId;?>" clss="form-control">
			  <input type="hidden" name="strType" id="strType" value="<?php echo $strType;?>" clss="form-control">
			   <aside class="db-info-block">
				 <section class="db-info-title">
					<div>
					   <div class="db-box-title">						
						  <h4><font color="#67757c" size="3"></font><?php if($salesEnquiryFollowUpId>0){ echo 'Next Follow Up Status Change';}else{ echo 'Add Follow Up';}?> </font></h4>
					   </div>
					   <div class="row">
					   
					   	<?php
						  	$arrSearch=array('strType'=>$strType);
							
							
							$arrEnquiryData=$objSalesManager->GetEnquiryStatsData($arrSearch);
							//echo '<pre>'; print_r($arrEnquiryData);
						  ?>
						 <div class="colo-md-4 col-sm-4">
						   <div class="form-group has-feedback">
							   <label for="Objective">Current Enquiry Status</label>
								<select name="intEnquiryStatusId" id="intEnquiryStatusId" class="form-control" required>
									<option value="">Select</option>
									<?php
									foreach($arrEnquiryData[0] as $arrParentVal)
									{
										if($arrEnquiryData[$arrParentVal->SALES_ENQUIRY_STATUS_ID]==0)
											continue;
											
											if($lastStatus=='Win' && $arrParentVal->ENQUIRY_STATUS_NAME!='Stage 2')
													continue;
										?>
										  <optgroup label="<?php echo $arrParentVal->ENQUIRY_STATUS_NAME;?>" style="font-weight:900">
										  	<?php
											foreach($arrEnquiryData[$arrParentVal->SALES_ENQUIRY_STATUS_ID] as $arrChildVal)
											{
											
												
												
												?>
													<option value="<?php echo $arrChildVal->SALES_ENQUIRY_STATUS_ID.'@@'.$arrChildVal->SALES_ENQUIRY_STATUS_PARENT_ID.'@@'.$arrChildVal->ENQUIRY_STATUS_NAME;?>" <?php if($EditVal[0]->SALES_ENQUIRY_STATUS_ID==$arrChildVal->SALES_ENQUIRY_STATUS_ID) echo 'selected';?>><?php echo $arrChildVal->ENQUIRY_STATUS_NAME;?></option>
												
												<?php
											}
											?>
										  </optgroup>
									<?php
									}
									?>
								  </select>
							 </div>
						  </div>	
					   <td>
					   
						<div class="colo-md-4 col-sm-4">
							<div class="form-group has-feedback">
								<label for="Objective">Follow Up Date<span style="color:#FF0000">&nbsp;*</span></label>
								<input type="date" name="follow_up_date" id="follow_up_date"  value="<?php echo $EditVal[0]->NEXT_FOLLOW_UP_DATE;?>" class="form-control" required <?php if($salesEnquiryFollowUpId>0){ echo 'disabled';}?>/>
							</div>
						</div>
						<div class="colo-md-4 col-sm-4">
							<div class="form-group has-feedback">
								<label for="Objective">Follow Up Time<span style="color:#FF0000">&nbsp;*</span></label>
								<input type="time" name="follow_up_time" id="follow_up_time"  value="<?php echo $EditVal[0]->NEXT_FOLLOW_UP_TIME;?>" class="form-control" required <?php if($salesEnquiryFollowUpId>0){ echo 'disabled';}?>/>
							</div>
						</div>
						
							
												
						
						
						
						 <div class="col-md-8 col-sm-8">
								<div class="form-group has-feedback">
									<label for="Objective">Remarks</label><span style="color:#FF0000">*</span>										
										<textarea id="follow_up_remark" name="follow_up_remark" 
										class="form-control aquestion ckeditor"  required>
										<?php echo $EditVal[0]->NEXT_FOLLOW_UP_REMARK;?>
										</textarea>
								</div>
							</div>
						 
						 <div class="col-md-4 col-sm-4" style=" <?php if($salesEnquiryFollowUpId>0){ echo 'display:none';} ?>">
								<div class="form-group has-feedback" style="padding-top:25px">
									<input type="checkbox" name="next_follow_up" id="next_follow_up" onclick="nextFollowUp(this)" value="Yes"/>
								
									<label for="next_follow_up" style="font-weight:600">Add Next Follow Up</label>										
										
								</div>
							</div>
					   </div>
				 </div>
				</section>
			  </aside>
			  
			  	
				<div id="nextFollowupId" style="display:none">
					<aside class="db-info-block">
						 <section class="db-info-title">
							<div>
							   <div class="db-box-title">						
								  <h4><font color="#67757c" size="3">Add Next Follow Up</font></h4>
							   </div>
							   <div class="row">
								<div class="colo-md-4 col-sm-4">
									<div class="form-group has-feedback">
										<label for="Objective">Next Follow Up Date<span style="color:#FF0000">&nbsp;*</span></label>
										<input type="date" name="next_follow_up_date" id="next_follow_up_date"  value="<?php echo '';?>" class="form-control" />
									</div>
								</div>
								<div class="colo-md-4 col-sm-4">
									<div class="form-group has-feedback">
										<label for="Objective">Next Follow Up Time<span style="color:#FF0000">&nbsp;*</span></label>
										<input type="time" name="next_follow_up_time" id="next_follow_up_time"  value="<?php echo '';?>" class="form-control" />
									</div>
								</div>
								
								 <div class="col-md-12 col-sm-12"> 
										<div class="form-group has-feedback">
											<label for="Objective">Remarks<span style="color:#FF0000">&nbsp;*</span></label>								
												<textarea id="next_follow_up_remark" name="next_follow_up_remark" 
												class="form-control aquestion ckeditor" >
												</textarea>
										</div> 
									</div>
								 
							   </div>
						 </div>
						</section>
					  </aside>
				</div>
			 <?php
			if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
			{
			?>

			  <div class="row" style="text-align:right;margin-top:5px">
				<div class="col-md-12 col-sm-12">
				   <div class="form-group has-feedback">
					 <div>	
						  <button type="submit" class="btn btn-submit btn-xs">Submit</button>
						  <button type="reset" class="btn btn-reset btn-xs">Reset</button>
						 <a href="ListSalesLeads.php" class="btn btn-cancel btn-xs" onClick="return confirm('Are you sure you want to Cancel? \n Click OK to Continue, Cancel to Stop');">Cancel</a>
					  </div>
				   </div>
				</div>
			  </div>
			<?php
			}
			?>  
			</form>
		   	<?php
			}
			?>
		   
			
			<script src="../../js/func_ajax.js"></script>	
			<script>
				function nextFollowUp(val)
				{
					if(val.checked) 
					{
						document.getElementById('nextFollowupId').style.display='block';
						document.getElementById('next_follow_up_date').required=true;
						document.getElementById('next_follow_up_time').required=true;
						document.getElementById('next_follow_up_remark').required=true;
					}
					else
					{
						document.getElementById('nextFollowupId').style.display='none';
						document.getElementById('next_follow_up_date').required=false;
						document.getElementById('next_follow_up_time').required=false;
						document.getElementById('next_follow_up_remark').required=false;

					}	
					
				}
			 
			</script>
					
		 <?php		
		}
		?>
	</section>     
</div> 
    
<?php
$pagetitle = $title." : ".$pageName;
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
