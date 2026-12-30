<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/ConstantArray.php');
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/InsLegalManager.php');
$objInsLegalManager=new InsLegalManager();
$objUserManager = new UserManager();

$pageName="Legal Case Billing";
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

if($paramArray['VIEW_TYPE']=='Report')
{
	$_SESSION['VIEW_TYPE'] = 'Report';
}
else
{
	$_SESSION['VIEW_TYPE'] = '';
}


$arrSrch=array();
$arrAdvData=$objInsLegalManager->GetAdvocateByParInstituteId($arrSrch);
$arrCourtData=$objInsLegalManager->GetCourtData($arrSrch);
$arrPartiesData=$objInsLegalManager->GetPartiesData($arrSeach);
//echo "<pre>"; print_r($arrPartiesData); die;


switch($action)
{	
	case 'Insert':
	if($_SESSION['Add'] == 'Yes')
	{
		//echo '<pre>';print_r($paramArray);
		//echo '<pre>';print_r($_POST);
		
		$intLegalCaseId=$paramArray['intLegalCaseId'];
		$intLegalAdvocateOrgId=$paramArray['intLegalAdvocateOrgId'];
		$strLegaladvocateName=$paramArray['strLegaladvocateName'];
		$strLegaladvocateOrgName=$paramArray['strLegaladvocateOrgName'];
		$strCaseNo=$paramArray['strCaseNo'];
		$courtName=$paramArray['courtName'];
		$caseStatus=$paramArray['caseStatus'];
		$caseBy=$paramArray['caseBy'];
		
		
		$intCaseInvoiceNo=$_POST['caseInvoiceNo'];
		$intCaseBillDate=$_POST['CaseBillDate'];
		$intCaseBillAmount=$_POST['CaseBillAmt'];
		$intCaseBillTaxAmount=$_POST['CaseBillTaxAmount'];
		$intCaseBillTotalAmount=$_POST['caseBillTotalAmount'];
		
		$arrBillData=array('intLegalCaseId'=>$intLegalCaseId, 'intLegalAdvocateOrgId'=>$intLegalAdvocateOrgId,'intCaseInvoiceNo'=>$intCaseInvoiceNo,
		'intCaseBillDate'=>$intCaseBillDate, 'intCaseBillAmount'=>$intCaseBillAmount,
		'intCaseBillTaxAmount'=>$intCaseBillTaxAmount, 'intCaseBillTotalAmount'=>$intCaseBillTotalAmount);
		
		//echo '<pre>';print_r($arrBillData);die;
		$intLegalCaseBillingRetId=$objInsLegalManager->InsertUpdateInstCaseBill($arrBillData);
		if($intLegalCaseBillingRetId>0)
		{
			$msg='added';
			header("location:InsLegalBillCaseDetails.php?urlstring=".EncryptURL('action=&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&strLegaladvocateName='.$strLegaladvocateName.'&strLegaladvocateOrgName='.$strLegaladvocateOrgName.'&strCaseNo='.$strCaseNo.'&courtName='.$courtName."&msg=Legal case billing ".$msg." successfully".'&caseStatus='.$caseStatus.'&caseBy='.$caseBy));
			
		}
		else
		{
			header("location:InsLegalBillCaseDetails.php?urlstring=".EncryptURL('action=&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&strLegaladvocateName='.$strLegaladvocateName.'&strLegaladvocateOrgName='.$strLegaladvocateOrgName.'&strCaseNo='.$strCaseNo.'&courtName='.$courtName."&msg=error".'&caseStatus='.$caseStatus.'&caseBy='.$caseBy));
		}
		
	}
	break;
	

	case 'DeleteBill':
		//echo '<pre>';print_r($paramArray);
		$intLegalCaseId=$paramArray['intLegalCaseId'];
		$intLegalAdvocateOrgId=$paramArray['intLegalAdvocateOrgId'];
		$strLegaladvocateName=$paramArray['strLegaladvocateName'];
		$strLegaladvocateOrgName=$paramArray['strLegaladvocateOrgName'];
		$strCaseNo=$paramArray['strCaseNo'];
		$courtName=$paramArray['courtName'];
		$caseStatus=$paramArray['caseStatus'];
		$caseBy=$paramArray['caseBy'];
		$legalCaseBillId=$paramArray['legalCaseBillId'];
		
		
		$arrInstAdvocatePayBill=array('legalCaseBillId'=>$legalCaseBillId);
		//echo '<pre>';print_r($arrInstAdvocatePayBill);die;

		$delBill=$objInsLegalManager->DeleteBill($arrInstAdvocatePayBill);
		if($delBill>0)
		{
			
			header("location:InsLegalBillCaseDetails.php?urlstring=".EncryptURL('action=&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&strLegaladvocateName='.$strLegaladvocateName.'&strLegaladvocateOrgName='.$strLegaladvocateOrgName.'&strCaseNo='.$strCaseNo.'&courtName='.$courtName."&msg=Legal case billing deleted successfully".'&caseStatus='.$caseStatus.'&caseBy='.$caseBy));
			
		}
		else
		{
			header("location:InsLegalBillCaseDetails.php?urlstring=".EncryptURL('action=&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&strLegaladvocateName='.$strLegaladvocateName.'&strLegaladvocateOrgName='.$strLegaladvocateOrgName.'&strCaseNo='.$strCaseNo.'&courtName='.$courtName."&msg=error".'&caseStatus='.$caseStatus.'&caseBy='.$caseBy));
		}

	break;
	
	case 'InsertPayBill':
		//echo '<pre>';print_r($_POST);die;
		$intInstParentId=$_POST['instituteParentId'];
		$intInstituteId=$_POST['instituteId'];
		$intLegalCaseId=$_POST['legalCaseId'];
		$intLegaladvocateOrgId=$_POST['legalAdvocateOrgId'];
		$intLegalCaseBillingId=$_POST['legalCaseBillingId'];
		$intCashDate=$_POST['cashDate'];
		$intCashAmt=$_POST['cashAmt'];
		$intCashTaxAmt=$_POST['cashTaxAmt'];
		$intCashTotalAmt=$_POST['cashTotalAmt'];
		$strCashBillPaymentMode=$_POST['BillDetails'];
		$intChequeNo=$_POST['chequeNo'];
		$intDDNo=$_POST['dDNo'];
		$intBankId=$_POST['bankId'];
		$intBankBranchId=$_POST['bankBranchId'];
		$bankBranchAccountId=$_POST['bankBranchAccountId'];
		$TransactionNo=$_POST['TransactionNo'];
		$arrInstAdvocatePayBill=array('intInstParentId'=>$intInstParentId,'intInstituteId'=>$intInstituteId,'intLegalCaseId'=>$intLegalCaseId,'intLegaladvocateOrgId'=>$intLegaladvocateOrgId,'intLegalCaseBillingId'=>$intLegalCaseBillingId,'intCashDate'=>$intCashDate,'intCashAmt'=>$intCashAmt,'intCashTaxAmt'=>$intCashTaxAmt,'intCashTotalAmt'=>$intCashTotalAmt,'strCashBillPaymentMode'=>$strCashBillPaymentMode,'intChequeNo'=>$intChequeNo,'intDDNo'=>$intDDNo,'intBankId'=>$intBankId,'intBankBranchId'=>$intBankBranchId,'bankBranchAccountId'=>$bankBranchAccountId,'TransactionNo'=>$TransactionNo);
		//echo '<pre>';print_r($arrInstAdvocatePayBill);die;

		$arrInstPayAdvocateBill=$objIntituteLegalManager->InsertPayInstAdvocateFee($arrInstAdvocatePayBill);
				if($arrInstPayAdvocateBill > 0)// if document created successfully
			{
				header("location:InsLegalBillCaseDetails.php?urlstring=". EncryptURL('action=&intLegalCaseId='.$intLegalCaseId.'&intLegaladvocateOrgId='.$intLegaladvocateOrgId.'&msg=Pay'));
			}
			else	
				header("location:InsLegalBillCaseDetails.php?urlstring=". EncryptURL("msg=insertFail"));




	break;
}	

?>
<div class="content-wrapper">
	<section class="content-header" style="padding-top:50px;">
		<?php
		if($msg!="")
		{
			if($msg!='error')
			{
				if($paramArray['color']!='')
				{
					//$color=$paramArray['color'];
				}	
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong style="color:<?php echo $color;?>"><?php echo $msg; ?></strong>.
				</div>
				<?php
			}
			else 
			{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occured</strong>.
				</div>
				<?php
			}
		}
		if($action=='')
		{
			//echo "<pre>"; print_r($paramArray); die;
			$intLegalCaseId=$paramArray['intLegalCaseId'];
			$intLegalAdvocateOrgId=$paramArray['intLegalAdvocateOrgId'];
			$strLegaladvocateName=$paramArray['strLegaladvocateName'];
			$strLegaladvocateOrgName=$paramArray['strLegaladvocateOrgName'];
			$strCaseNo=$paramArray['strCaseNo'];
			$courtName=$paramArray['courtName'];
			$caseStatus=$paramArray['caseStatus'];
			$caseBy=$paramArray['caseBy'];
		
			$arrSrchBillPayData=array('intLegalCaseId'=>$intLegalCaseId, 'intLegalAdvocateOrgId'=>$intLegalAdvocateOrgId);
			$arrInstPayBillDetails=$objInsLegalManager->GetAdvocateFeeDetails($arrSrchBillPayData);
			//echo '<pre>';print_r($arrInstPayBillDetails);die;
			$legalCaseBillingId=$arrInstPayBillDetails[0]->LEGAL_CASE_BILLING_ID;
			
			
			//echo '<pre>';print_r($arrBillPaymentData);
			//echo '<pre>';print_r($arrBillPaymentData);
			?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Case Details</font></h4>
								
								</div>
								
								<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
									<tr class="table-subHeading">
										<th>Case By</th>
										<th>Case No</th>
										<th>Court Name</th>
										<th>Case Status</th>
										<th>Advocate Name</th>
									</tr>
									<tr>
										<td ><?php echo $caseBy; ?></td>
										<td ><?php echo $strCaseNo; ?></td>
										<td ><?php echo $courtName; ?></td>
										<td ><?php echo $caseStatus; ?></td>
										<td ><?php echo $strLegaladvocateName; ?></td>
									</tr>
								</table>	
							
						</div>
					</section>
					</aside>
				</div>	
			</div>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Advocate Bill Details </font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes' && $_SESSION['VIEW_TYPE']=='')
									{
									?>
									<a class="btn btn-info btn-sm"  href="InsLegalBillCaseDetails.php?urlstring=<?php echo EncryptURL('action=AddEdit&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&strLegaladvocateName='.$strLegaladvocateName.'&strLegaladvocateOrgName='.$strLegaladvocateOrgName.'&strCaseNo='.$strCaseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&caseBy='.$caseBy); ?>" style="color:#FFFFFF" title="Add Advocate Bill Details"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									
		
									?>
								</span>
								
								<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
									<tr width="100%" class="table-heading" >
										<th>#</th>
										<th>Case Title</th>
										<th>Bill Date</th>
										<th>Total Amt</th>
										<th>Case Status</th>
										<th>Action</th>
									</tr>
									<?php
									$count=1;
									if(ApexCount($arrInstPayBillDetails)>0)
									{
										
										foreach($arrInstPayBillDetails as $arrInstPayBillValues)
										{
											//echo '<pre>';print_r($arrInstPayBillValues);
											
											
											$arrSrchBillPayData=array('intLegalCaseId'=>$intLegalCaseId, 
											'intLegalAdvocateOrgId'=>$intLegalAdvocateOrgId, 
											'legalCaseBillingId'=>$arrInstPayBillValues->LEGAL_CASE_BILLING_ID);	
											//echo '<pre>';print_r($arrSrchBillPayData);die;
											$arrBillPaymentData=$objInsLegalManager->GetAdvocateBillingPaymentId($arrSrchBillPayData);
											?>
											<tr>
												<td><?php echo $count++; ?></td>
												
												<td><?php echo $arrInstPayBillValues->CASE_TITLE; ?></td>
												
												<td><?php echo $arrInstPayBillValues->CASE_BILL_DATE; ?></td>
												<td><?php echo $arrInstPayBillValues->CASE_BILL_TOTAL_AMT;?></td>
												<td><?php echo $arrInstPayBillValues->STATUS; ?></td>
												<?php 
												if($arrInstPayBillValues->LEGAL_CASE_BILLING_ID ==$arrBillPaymentData[0]->LEGAL_CASE_BILLING_ID)
												{
													?>
													<td width="32%" style="text-align:left">Fees has been Paid.</td>
													<?php 
												}
												else
												{
													?>
													<td>
													
												<?php
												
												if($_SESSION['VIEW_TYPE']=='')
												{
												
													if($_SESSION['Add'] == 'Yes')
													{
													?>
													
														
															<a class="btn btn-warning btn-sm"  href="#" onclick="AddAdvocateBillPay('<?php  echo $strCaseNo;?>','<?php  echo $arrInstPayBillValues->CASE_TITLE;?>','<?php  echo $strLegaladvocateName;?>','<?php echo  $arrInstPayBillValues->CASE_BILL_DATE;?>','<?php echo $arrInstPayBillValues->STATUS;?>','<?php echo $arrInstPayBillValues->CASE_BILL_AMT;?>','<?php echo $arrInstPayBillValues->CASE_BILL_AMT;?>','<?php echo $arrInstPayBillValues->CASE_BILL_TAX_AMT;?>', '<?php echo $arrInstPayBillValues->CASE_BILL_TOTAL_AMT;?>', '<?php echo $intLegalCaseId;?>',  '<?php echo $intLegalAdvocateOrgId;?>', '<?php echo $arrInstPayBillValues->LEGAL_CASE_BILLING_ID;?>')" style="color:#FFFFFF" target="_blank" style="color:#FFFFFF"> Pay Bill</a>
															
													<?php
													}
													if($_SESSION['Delete'] == 'Yes')
													{
													?>
															
																	<a class="btn btn-danger btn-sm"  href="InsLegalBillCaseDetails.php?urlstring=<?php echo EncryptURL('action=DeleteBill&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&strLegaladvocateName='.$strLegaladvocateName.'&strLegaladvocateOrgName='.$strLegaladvocateOrgName.'&strCaseNo='.$strCaseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&caseBy='.$caseBy.'&legalCaseBillId='.$arrInstPayBillValues->LEGAL_CASE_BILLING_ID); ?>" style="color:#FFFFFF" title="Add Advocate Bill Details"><i class="fa fa-trash"></i></a>
														</td>
														<?php 
													}	
												}		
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
											<th colspan="8" style="color:#FF0000">No Advocate Fees Found.</th>
										</tr>
										<?php
									}
									?>	
								</table>
								
					</section>
					</aside>
				</div>	
			</div>
			</div>
			<link rel="stylesheet" href="../../css/tinystyle.css" />
			<script type="text/javascript" src="../../js/tinybox.js"></script>
			<script>
			function AddAdvocateBillPay(caseNo, caseTitle, strAdvocateName, intBillAmt,  billDate, strBillStatus, billAmt, billTaxtAmt, totBillAmt, intLegalCaseId, intLegalAdvocateOrgId, intLegalCaseBillingId)
			{				
				TINY.box.show({iframe:'AdvocateBillPay.php?caseNo='+caseNo+'&caseTitle='+caseTitle+'&caseTitle='+strAdvocateName+'&strAdvocateName='+billDate+'&strBillStatus='+strBillStatus+'&billAmt='+billAmt+'&billTaxtAmt='+billTaxtAmt+'&totBillAmt='+totBillAmt+'&intLegalCaseId='+intLegalCaseId+'&intLegalAdvocateOrgId='+intLegalAdvocateOrgId+'&intLegalCaseBillingId='+intLegalCaseBillingId,boxid:'frameless',width:1000,height:550,fixed:false,maskid:'bluemask',maskopacity:40,closejs:function(){closeJS()}});
			}
			
			function myFunction(payid) {
			//alert(payid);
				callAjax("myDIV","../Ajax/getInstPayIdDetails.php", 
				{
				params:"payid="+payid,
				meth:"get",
				async:true,
				startfunc:"s_function('myDIV')",
				endfunc:"e_function()",
				errorfunc:"ajaxError()" 
				}
				);
			
			}
			function getFeesById(Fees) {
			//alert(Fees);
				callAjax("ShowFeesDetails","../Ajax/getInstAdvocateFeeDetails.php", 
				{
				params:"Fees="+Fees,
				meth:"get",
				async:true,
				startfunc:"s_function('ShowFeesDetails')",
				endfunc:"e_function()",
				errorfunc:"ajaxError()" 
				}
				);
			}
			function validatePay(theForm)
			{ //alert("Hello");
				var PaymentMode = document.getElementById("BillDetails").value;
				var fistInput = document.getElementById("cashAmt").value;
				var secondInput = document.getElementById("cashTaxAmt").value;
				var thirdInput = document.getElementById("cashTotalAmt").value;
				//alert(fistInput);
				//alert(secondInput);
				//alert(thirdInput);
				var TotalAmt=Number(fistInput) + Number(secondInput);
				if (document.getElementById('cashTotalAmt').value=="")
				{
					alert('Total Bill Amount  must be filled !');
					return false;
				}
				if (thirdInput > TotalAmt) 
				{
					alert('Cash Total Amount sholud be equal or less  !');
					return false;
				}
				if (PaymentMode == "") 
				{
					alert('At Least Select one Payemnt Mode');
					return false;
				} 
			}
			</script>
			<?php
		}
		if($action=='AddEdit')
		{
			//echo "<pre>"; print_r($paramArray); die;
			$intLegalCaseId=$paramArray['intLegalCaseId'];
			$intLegalAdvocateOrgId=$paramArray['intLegalAdvocateOrgId'];
			$strLegaladvocateName=$paramArray['strLegaladvocateName'];
			$strLegaladvocateOrgName=$paramArray['strLegaladvocateOrgName'];
			$strCaseNo=$paramArray['strCaseNo'];
			$courtName=$paramArray['courtName'];
			$caseStatus=$paramArray['caseStatus'];
			$caseBy=$paramArray['caseBy'];
			
			?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Case Details</font></h4>
								
								</div>
								
								<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
									<tr class="table-subHeading">
										<th>Case By</th>
										<th>Case No</th>
										<th>Court Name</th>
										<th>Case Status</th>
									</tr>
									<tr>
										<td ><?php echo $caseBy; ?></td>
										<td ><?php echo $strCaseNo; ?></td>
										<td ><?php echo $courtName; ?></td>
										<td ><?php echo $caseStatus; ?></td>
									</tr>
								</table>	
							
						</div>
					</section>
					</aside>
				</div>	
			</div>
			
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Add/Edit Advocate Bill Details</font></h4>
								</div>
								<form class="cmxform form-horizontal" id="commentForm" method="post" action="InsLegalBillCaseDetails.php?urlstring=<?php echo EncryptURL('action=Insert&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&strLegaladvocateName='.$strLegaladvocateName.'&strLegaladvocateOrgName='.$strLegaladvocateOrgName.'&strCaseNo='.$strCaseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&caseBy='.$caseBy);?>" enctype="multipart/form-data" name="addForm" onSubmit="return validationForm()">
										<div class="box-body" >
											
											<div class="row">	
												<div class="colo-md-3 col-sm-3">
												   <div class="form-group has-feedback" >
														<label for="Objective">Advocate Organization</label>
														<input type="text"  name="strAdOrg" id="strAdOrg" class="form-control"  value="<?php echo $strLegaladvocateOrgName;?>" readonly>
													</div>
												</div>
												
												
												<div class="colo-md-3 col-sm-3">
												   <div class="form-group has-feedback" >
														<label for="Objective">Advocate Name</label>
														<input type="text"  name="strAdOrg" id="strAdOrg" class="form-control"  value="<?php echo $strLegaladvocateName;?>" readonly>
													</div>
												</div>
												
												<div class="colo-md-3 col-sm-3">
												   <div class="form-group has-feedback" >
														<label for="Objective">Case No.<span style="color:#FF0000">*</span></label>
														<input type="text"  name="strCaseNo" id="strCaseNo" class="form-control"  value="<?php echo $strCaseNo;?>" readonly>
													</div>
												</div>
												
												<div class="colo-md-3 col-sm-3">
												   <div class="form-group has-feedback" >
														<label for="Objective">Case Invoice No<span style="color:#FF0000">*</span></label>
														<input type="text"  name="caseInvoiceNo" id="caseInvoiceNo" class="form-control" onkeypress="return isNumberKey(event)" required>
													</div>
												</div>
												
												<div class="colo-md-3 col-sm-3">
												   <div class="form-group has-feedback" >
														<label for="Objective">Case Bill Date<span style="color:#FF0000">*</span></label>
														<input type="date" name="CaseBillDate" id="CaseBillDate" class="form-control"  required>
													</div>
												</div>
												
												<div class="colo-md-3 col-sm-3">
												   <div class="form-group has-feedback" >
														<label for="Objective">Case Bill Amount<span style="color:#FF0000">*</span></label>
														<input type="number" min="0" name="CaseBillAmt" id="CaseBillAmt" class="form-control input value1"  required>
													</div>
												</div>
												
												<div class="colo-md-3 col-sm-3">
												   <div class="form-group has-feedback" >
														<label for="Objective">Case Bill Tax Amount<span style="color:#FF0000">*</span></label>
														<input type="number" min="0" name="CaseBillTaxAmount" id="CaseBillTaxAmount" class="form-control input value2"  required placeholder="0">
													</div>
												</div>
												
												<div class="colo-md-3 col-sm-3">
												   <div class="form-group has-feedback" >
														<label for="Objective">Case Bill Total Amount<span style="color:#FF0000">*</span></label>
														<input type="number" min="0" name="caseBillTotalAmount" id="result" class="form-control"  required>
													</div>
												</div>
												<?php
												if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
												{
												?>
												<div class="row">
													<div class="colo-md-12 col-sm-12" style="margin-left:10px">
														<div class="form-group has-feedback" >
															<button type="submit" class="btn btn-submit btn-xs">Submit</button>
															<button type="reset" class="btn btn-reset btn-xs">Reset</button>
															<a href="InsLegalBillCaseDetails.php"><button type="button" class="btn btn-cancel btn-xs">Cancel</button></a>
														</div>
													</div>
												</div>
												<?php
												}
												?>
											</div>	
										</div>	
									</form>
							</div>
					</section>
					</aside>
				</div>	
			</div>						
			<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
			<script type="text/javascript" src="../js/tiny_mce/tiny_mce.js"></script>	
			<script>
				$(document).ready(function(){
					$(".input").keyup(function(){
						  var val1 = +$(".value1").val();
						  var val2 = +$(".value2").val();
						  $("#result").val(val1+val2);
					});
				});
				
				function validate(theForm)
				{ //alert("Hello");
					
					if (document.getElementById('caseInvoiceNo').value=="")
					{
						alert('Case Invoice Number  must be filled !');
						return false;
					}
						if (document.getElementById('CaseBillDate').value=="")
					{
						alert('Case Bill Date  must be filled !');
						return false;
					}
					if (document.getElementById('caseBillAmount').value=="")
					{
						alert('Case Bill Amount  must be filled !');
						return false;
					}
					if (document.getElementById('CaseBillTaxAmount').value=="")
					{
						alert('Case Bill Tax Amount must be filled !');
						return false;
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
