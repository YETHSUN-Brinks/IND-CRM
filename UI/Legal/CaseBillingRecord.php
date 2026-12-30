<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/InsLegalManager.php');
$objInsLegalManager=new InsLegalManager();
$objMasterManager = new MasterManager();

$pageName="Department";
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


$arrAdvData=$objInsLegalManager->GetAdvocateByParInstituteId($arrAdSrchData);
//echo "<pre>"; print_r($arrAdvData); die;
$arrDistinctYear=$objInsLegalManager->GetDistinctYearFromBilling();
//echo "<pre>"; print_r($arrDistinctYear); die;

switch($action)
{	
	case 'Search':
		//echo "<pre>";print_r($_POST); die;
		$year=$_POST['year'];
		$intAdvocateId=$_POST['intAdvocateId'];
		$CaseNo=$_POST['CaseNo'];
		$status=$_POST['status'];
		$InvoiceNo=$_POST['InvoiceNo'];
		$arrSrchData=array('year'=>$year, 'CaseNo'=>$CaseNo, 'invoiceNo'=>$InvoiceNo, 
		'strCaseStatus'=>$status,'intAdvocateId'=>$intAdvocateId);
		//echo "<pre>"; print_r($arrSrchData); die;
		$arrBillingData=$objInsLegalManager->GetBillingWisePaymentByInsIdYrInvoice($arrSrchData);
		$action='';
	break;
	case "ExportData":
	
		
		$arrSrchJson=json_decode($paramArray['arrSrchJson'],true);
		$arrBillingData=$objInsLegalManager->GetBillingWisePaymentByInsIdYrInvoice($arrSrchJson);
		
		
		$body='';
		$body.='
		<table border="1" cellpadding="2" cellspacing="0">
			<tr>
				<th>#</th>
				<th>Invoice #</th>
				<th>Case #</th>
				<th>Advocate Name / Organization </th>
				<th>Advocate Phone #</th>
				<th>Case By</th>
				<th>Party </th>
				<th>Bill Amt</th>
				<th>Tax Amt</th>
				<th>Total Amt</th>
				<th>Total Paid Amt</th>
				<th>Balance</th>
			</tr>
		';
		if(ApexCount($arrBillingData)>0)
		{
			$i=1;
			foreach($arrBillingData as $arrBillingDataVal)
			{
				$body.='<tr>
					<td>'.$i++.'</td>
				';
				
				$body.='<td>'.$arrBillingDataVal->LEGAL_CASE_INVOICE_NO.'</td>
				<td>'.$arrBillingDataVal->CASE_NO.'</td>
				<td>'.$arrBillingDataVal->ADVOCATE_NAME.'/'.$arrBillingDataVal->ADVOCATE_OFFICE_NAME.'</td>
				<td>'.$arrBillingDataVal->ADVOCATE_OFFICE_PH_NO.'</td>
				<td>'.$arrBillingDataVal->CASE_BY.'</td>
				<td>'.$arrBillingDataVal->PARTY_TYPE.'</td>
				<td>'.$arrBillingDataVal->CASE_BILL_AMT.'</td>
				<td>'.$arrBillingDataVal->CASE_BILL_TAX_AMT.'</td>
				<td>'.$arrBillingDataVal->CASE_BILL_TOTAL_AMT.'</td>';
				
				$arrBillSrchPay=array('intParentInsId'=>$intParentInsId, 'intInstituteSrchId'=>$insId, 
				'intLegalCaseId'=>$arrBillingDataVal->LEGAL_CASE_ID, 'intLegalAdvocateOrgId'=>$arrBillingDataVal->LEGAL_ADVOCATE_ORG_ID,
				'intLegalCaseBillingId'=>$arrBillingDataVal->LEGAL_CASE_BILLING_ID);
				
				$arrBillingPaymentData=$objInsLegalManager->GetPaymentByInsIdYrInvoice($arrBillSrchPay);
				
				$body.='<td>'.$arrBillingPaymentData[0]->CASE_BILL_PAYMENT_TOTAL_AMT.'</td>';
				
				$totalBills=$arrBillingPaymentData[0]->CASE_BILL_PAYMENT_AMT+$arrBillingPaymentData[0]->CASE_BILL_PAYMENT_TAX_AMT ;
				if($totalBills==0)
				{
					$body.='<td>'.$arrBillingDataVal->CASE_BILL_TOTAL_AMT.'</td>';
				}
				else
				{
					$remainingAmts=$totalBills-$arrBillingPaymentData[0]->CASE_BILL_PAYMENT_TOTAL_AMT;
					$body.='<td>'.$remainingAmts.'</td>';
				}
				$body.='</tr>';
			}
		}
		//echo '<pre>'; print_r($arrLegalCaseData);
		$fileName='CaseBillingRecords.xls';
		excelReport($body,$fileName);
		exit();
		//echo '<pre>'; print_r($body); die;
	break;
}	

$arrSrchJson=json_encode($arrSrchData);	
?>
<div class="content-wrapper">
	<section class="content-header" style="padding-top:50px;">
		<?php
		if($msg!="")
		{
			if($msg!='error')
			{
				if($msg=='errorInsUp')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occurred: Cannot update State of the District as Institute is added under the District with old State</strong>.
				</div>
				<?php
				}
				elseif($msg=='errorInsDel')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occurred: Institute is added under the District. Kindly delete all Institutes under the District before deleting the District</strong>.
				</div>
				<?php
				}
				else
				{
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong><?php echo $msg; ?></strong>.
				</div>
				<?php
				}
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
		?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Search</font></h4>
								</div>
								<div class="box-body db-padding-10">
                                    <form action="CaseBillingRecord.php?urlstring=<?php echo EncryptURL("action=Search") ?>" method="post"
									 enctype="multipart/form-data"  id="Search" name="Search">
										<div class="row">
											
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Year</label>
													<select name="year" id="year" class="form-control">
														<option  value="">Select Year</option>
														<?php 
														if(ApexCount($arrDistinctYear)>0)
														{
															foreach($arrDistinctYear as $arrDistinctYearVal)
															{
																?>
																<option value="<?php echo $arrDistinctYearVal->YR;?>" <?php if($_POST['year']==$arrDistinctYearVal->YR)  echo "selected";?> ><?php echo $arrDistinctYearVal->YR;?></option>
																<?php
															}
														}
														 ?>
													</select>	
												</div>
											</div>	
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Advocate</label>
													<select type="text" name="intAdvocateId" id="intAdvocateId" class="form-control">	
														<option value="">Select</option>	
														<?php
														if(ApexCount($arrAdvData)>0)
														{
															foreach($arrAdvData as $adVal)
															{
																?>
																<option value="<?php echo $adVal->LEGAL_ADVOCATE_ID;?>" <?php if($intAdvocateId==$adVal->LEGAL_ADVOCATE_ID){ echo 'selected';}?>><?php echo $adVal->ADVOCATE_NAME;?></option>	
																<?php
															}
														}
														?>
													</select>
												</div>
											</div>	
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">	Case No</label>
													<input type="text" name="CaseNo" id="CaseNo" class="form-control" value="<?php echo $CaseNo;?>" >
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Status</label>
													<select name="status" id="status" class="form-control">
														<option value="">Select</option>
														<option value="Active" <?php if($status=='Active') { echo "selected";}?>>Active</option>
														<option value="In-Active" <?php if($status=='In-Active') { echo "selected";}?>>In-Active</option>
														<option value="Won" <?php if($status=='Won') { echo "selected";}?>>Won</option>
														<option value="Lost" <?php if($status=='Lost') { echo "selected";}?>>Lost</option>
														<option value="On-Hold" <?php if($status=='On-Hold') { echo "selected";}?>>On-Hold</option>
													</select>
												</div>
											</div>	
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Invoice No.</label>
													<input type="text" name="InvoiceNo" id="InvoiceNo" class="form-control" value="<?php echo $InvoiceNo;?>" />
												</div>
											</div>		
											<div class="colo-md-2 col-sm-2">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">&nbsp;</label><br>
                                                    <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i></button>
                                                    
                                                </div>
                                            </div>
										</div>
									</form>
								</div>
							</div>
						</section>
					</aside>
				</div>
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Case Billing Details </font></h4>
								</div>
								<span class="display-heading-right">
                                    <a title="Export" href="CaseBillingRecord.php?urlstring=<?php echo EncryptURL('action=ExportData&arrSrchJson='.$arrSrchJson); ?>"><img src="../../images/excel.png" width="30" height="30" /></a>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
											<tr width="100%" class="table-heading" >
												<th>#</th>
												<th>Invoice #</th>
												<th>Case #</th>
												<th>Advocate Name / Organization </th>
												<th>Advocate Phone #</th>
												<th>Case By</th>
												<th>Party </th>
												<th>Bill Amt</th>
												<th>Tax Amt</th>
												<th>Total Amt</th>
												<th>Total Paid Amt</th>
												<th>Balance</th>
												<th>Payment Status</th>
											</tr>
											<?php
											if(ApexCount($arrBillingData)>0)
											{
												$index=1;
												foreach($arrBillingData as $arrBillingDataVal)
												{
													//echo '<pre>';print_r($arrInstPayBillValues);
													?>
													<tr>
														<td><?php echo $index++; ?></td>
														<td><?php echo $arrBillingDataVal->LEGAL_CASE_INVOICE_NO; ?></td>
														<td><?php echo $arrBillingDataVal->CASE_NO; ?></td>
														<td><?php echo $arrBillingDataVal->ADVOCATE_NAME.'/'.$arrBillingDataVal->ADVOCATE_OFFICE_NAME;?></td>
														<td><?php echo $arrBillingDataVal->ADVOCATE_OFFICE_PH_NO; ?></td>
														<td><?php echo $arrBillingDataVal->CASE_BY; ?></td>
														<td><?php echo $arrBillingDataVal->PARTY_TYPE; ?></td>
														<td><?php echo $arrBillingDataVal->CASE_BILL_AMT; ?></td>
														<td><?php echo $arrBillingDataVal->CASE_BILL_TAX_AMT;?></td>
														<td><?php echo $arrBillingDataVal->CASE_BILL_TOTAL_AMT; ?></td>
														<?php
														$arrBillSrchPay=array('intParentInsId'=>$intParentInsId, 'intInstituteSrchId'=>$insId, 
														'intLegalCaseId'=>$arrBillingDataVal->LEGAL_CASE_ID, 'intLegalAdvocateOrgId'=>$arrBillingDataVal->LEGAL_ADVOCATE_ORG_ID,
														'intLegalCaseBillingId'=>$arrBillingDataVal->LEGAL_CASE_BILLING_ID);
														
														$arrBillingPaymentData=$objInsLegalManager->GetPaymentByInsIdYrInvoice($arrBillSrchPay);
														?>
														<td><?php echo $arrBillingPaymentData[0]->CASE_BILL_PAYMENT_TOTAL_AMT; ?></td>
														<?php  $totalBills=$arrBillingPaymentData[0]->CASE_BILL_PAYMENT_AMT+$arrBillingPaymentData[0]->CASE_BILL_PAYMENT_TAX_AMT ;
														if($totalBills==0)
														{
															?>
															<td ><?php echo $arrBillingDataVal->CASE_BILL_TOTAL_AMT;?></td>
															<?php
														}
														else
														{
															$remainingAmts=$totalBills-$arrBillingPaymentData[0]->CASE_BILL_PAYMENT_TOTAL_AMT;
															?>
															<td ><?php echo $remainingAmts;?></td>
															<?php
														}
														?>
														<td><a href="CaseBillingRecord.php?urlstring=<?php echo EncryptUrl('action=View&intLegalCaseId='.$arrBillingDataVal->LEGAL_CASE_ID.'&intLegalOrgId='.$arrBillingDataVal->LEGAL_ADVOCATE_ORG_ID.'&intLegalBillingId='.$arrBillingDataVal->LEGAL_CASE_BILLING_ID.'&caseNo='.$arrBillingDataVal->CASE_NO.'&invoiceNo='.$arrBillingDataVal->LEGAL_CASE_INVOICE_NO.'&advocateDetails='.$arrBillingDataVal->ADVOCATE_NAME.'/'.$arrBillingDataVal->ADVOCATE_OFFICE_NAME);?>" class="btn1"><i class="fa fa-eye"></i></a></td>
													</tr>
													<?php
												}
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
		if($action=='View')
		{
			//echo "<pre>"; print_r($paramArray); 
			$intLegalCaseId=$paramArray['intLegalCaseId'];
			$intLegalOrgId=$paramArray['intLegalOrgId'];
			$intLegalBillingId=$paramArray['intLegalBillingId'];
			$caseNo=$paramArray['caseNo'];
			$invoiceNo=$paramArray['invoiceNo'];
			$advocateDetails=$paramArray['advocateDetails'];
		
			
			$arrBillSrchPay=array('intLegalCaseId'=>$intLegalCaseId, 'intLegalAdvocateOrgId'=>$intLegalOrgId,
			'intLegalCaseBillingId'=>$intLegalBillingId);
			//echo "<pre>"; print_r($arrBillSrchPay); die;
			$arrBillingPaymentDetails=$objInsLegalManager->GetPaymentByInsIdYrInvoice($arrBillSrchPay);
			//echo "<pre>"; print_r($arrBillingPaymentDetails); die;
			?>
			
			
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Billing Details</font></h4>
								</div>
								<div class="box-body db-padding-10">
									<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
										<tr width="100%" class="table-subHeading" >
											<th>Case No.</th>
											<th>Invoice No.</th>
											<th>Advocate Name / Org </th>
										</tr>
										<tr>
											<td><?php echo $caseNo;?></td>
											<td><?php echo $invoiceNo;?></td>
											<td><?php echo $advocateDetails;?></td>
										</tr>
									</table>
									
										
								</div>
							</div>
						</section>
					</aside>
				</div>
			</div>	
			
		
			
			
			<br>	
			<?php
			if(isset($arrBillingPaymentDetails))
			{
				?>
				<div class="row">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
						  <section class="db-info-title">
								<div style="min-height:80px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Payment Details</font></h4>
									</div>
									<div class="box-body db-padding-10">
									<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
										<tr width="100%" class="table-heading" >
											<th>S.No.</th>
											<th>Payment Date</th>
											<th>Bill Payment Amt</th>
											<th>Tax Amt </th>
											<th>Total Paid Amt</th>
											<th>Balance</th>
											<th>Payment Mode</th>
										</tr>
										<?php
										$index=1;
										if(ApexCount($arrBillingPaymentDetails)>0)
										{
											foreach($arrBillingPaymentDetails as $arrBillingPaymentDetailsVal)
											{
												?>
												<tr>
													<td><?php echo $index++; ?></td>
													<td><?php echo $arrBillingPaymentDetailsVal->CASE_BILL_PAYMENT_DATE; ?></td>
													<td><?php echo $arrBillingPaymentDetailsVal->CASE_BILL_PAYMENT_AMT; ?></td>	
													<td><?php echo $arrBillingPaymentDetailsVal->CASE_BILL_PAYMENT_TAX_AMT; ?></td>
													<td><?php echo $arrBillingPaymentDetailsVal->CASE_BILL_PAYMENT_TOTAL_AMT; ?></td>
													<?php
													$totalBill=$arrBillingPaymentDetailsVal->CASE_BILL_PAYMENT_AMT+$arrBillingPaymentDetailsVal->CASE_BILL_PAYMENT_TAX_AMT ;
													$remainingAmt=$totalBill-$arrBillingPaymentDetailsVal->CASE_BILL_PAYMENT_TOTAL_AMT;
													?>
													<td><?php echo $remainingAmt;?></td>
													<td><?php echo $arrBillingPaymentDetailsVal->CASE_BILL_PAYMENT_MODE; ?></td>
												</tr>
												<?php	
											}
										}
										else
										{
											?>
											<tr>
												<td colspan="7" style="color:#FF0000">No Data Found!.......</td>
											</tr>
											<?php
										}
										?>
									</table>
									</div>
								</div>
							</section>
						</aside>
					</div>
				</div>	
				<?php
			}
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
