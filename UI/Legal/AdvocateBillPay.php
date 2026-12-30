<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="description" content="">
    <meta name="author" content="">
	<link rel="icon" href="../../images/favicon.ico">
    <title>View</title>
	<link rel="stylesheet" href="../../assets/vendor_components/bootstrap/dist/css/bootstrap.css">
	<link rel="stylesheet" href="../../assets/vendor_components/bootstrap/dist/css/bootstrap-extend.css">
	<link rel="stylesheet" href="../../css/master_style_blue.css">
	<link rel="stylesheet" href="../../css/skins/_all-skins_blue.css">
	<link rel="stylesheet" href="../../assets/vendor_components/morris.js/morris.css">
    <link href="../../assets/vendor_components/jvectormap/lib2/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
  </head>
<body class="hold-transition skin-blue sidebar-mini">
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

$caseNo=(isset($_GET['caseNo'])) ? $_GET['caseNo'] : $paramArray['caseNo'];
$caseTitle=(isset($_GET['caseTitle'])) ? $_GET['caseTitle'] : $paramArray['caseTitle'];
$strAdvocateName=(isset($_GET['strAdvocateName'])) ? $_GET['strAdvocateName'] : $paramArray['strAdvocateName'];
$strBillStatus=(isset($_GET['strBillStatus'])) ? $_GET['strBillStatus'] : $paramArray['strBillStatus'];
$strAdmissionNo=(isset($_GET['strAdmissionNo'])) ? $_GET['strAdmissionNo'] : $paramArray['strAdmissionNo'];
$billAmt=(isset($_GET['billAmt'])) ? $_GET['billAmt'] : $paramArray['billAmt'];
$billTaxtAmt=(isset($_GET['billTaxtAmt'])) ? $_GET['billTaxtAmt'] : $paramArray['billTaxtAmt'];
$totBillAmt=(isset($_GET['totBillAmt'])) ? $_GET['totBillAmt'] : $paramArray['totBillAmt'];
$intLegalCaseId=(isset($_GET['intLegalCaseId'])) ? $_GET['intLegalCaseId'] : $paramArray['intLegalCaseId'];
$intLegalAdvocateOrgId=(isset($_GET['intLegalAdvocateOrgId'])) ? $_GET['intLegalAdvocateOrgId'] : $paramArray['intLegalAdvocateOrgId'];
$intLegalCaseBillingId=(isset($_GET['intLegalCaseBillingId'])) ? $_GET['intLegalCaseBillingId'] : $paramArray['intLegalCaseBillingId'];


switch($action)
{	
	case 'InsertPayBill':
		//echo '<pre>';print_r($paramArray);
		//echo '<pre>';print_r($_POST);

		$intLegalCaseId=$paramArray['intLegalCaseId'];
		$intLegalAdvocateOrgId=$paramArray['intLegalAdvocateOrgId'];
		$intLegalCaseBillingId=$paramArray['intLegalCaseBillingId'];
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
		$arrInstAdvocatePayBill=array('intLegalCaseId'=>$intLegalCaseId,'intLegaladvocateOrgId'=>$intLegalAdvocateOrgId,'intLegalCaseBillingId'=>$intLegalCaseBillingId,'intCashDate'=>$intCashDate,'intCashAmt'=>$intCashAmt,'intCashTaxAmt'=>$intCashTaxAmt,'intCashTotalAmt'=>$intCashTotalAmt,'strCashBillPaymentMode'=>$strCashBillPaymentMode,'intChequeNo'=>$intChequeNo,'intDDNo'=>$intDDNo,'intBankId'=>$intBankId,'intBankBranchId'=>$intBankBranchId,'bankBranchAccountId'=>$bankBranchAccountId,'TransactionNo'=>$TransactionNo);
		
		//echo '<pre>';print_r($arrInstAdvocatePayBill);die;

		$intRetRemarkId=$objInsLegalManager->InsertPayInstAdvocateFee($arrInstAdvocatePayBill);
		if($intRetRemarkId)
		{
			
			header("location:AdvocateBillPay.php?urlstring=".EncryptURL("msg=Bill Payment has been done successfully".'&caseNo='.$caseNo.'&caseTitle='.$caseTitle.'&strAdvocateName='.$strAdvocateName.'&strBillStatus='.$strBillStatus.'&billAmt='.$billAmt.'&billTaxtAmt='.$billTaxtAmt.'&totBillAmt='.$totBillAmt.'&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&intLegalCaseBillingId='.$intLegalCaseBillingId));
			
			
			
		}
		else
		{
				header("location:AdvocateBillPay.php?urlstring=".EncryptURL("msg=error".'&caseNo='.$caseNo.'&caseTitle='.$caseTitle.'&strAdvocateName='.$strAdvocateName.'&strBillStatus='.$strBillStatus.'&billAmt='.$billAmt.'&billTaxtAmt='.$billTaxtAmt.'&totBillAmt='.$totBillAmt.'&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&intLegalCaseBillingId='.$intLegalCaseBillingId));
		}
	

	break;
}	
?>
<!-- Content Wrapper. Contains page content -->
<section class="content" style="background-color:#f2f2f2"> 
	<?php
	if($msg!="")
	{
		if($msg!='error')
		{
			?>
			<div class="alert alert-success">
				<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
				<strong><?php echo $msg; ?></strong>.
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
	//echo "<pre>"; print_r($_GET); 
	
	
	
	?>

	
	
	<div class="row">
		<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
			<aside class="db-info-block">
			  <section class="db-info-title">
					<div style="min-height:80px;">
						<div class="db-box-title">						
							<h4><font color="#2a2a2a" size="3">Payment Details</font></h4>
						</div>
						<form action="AdvocateBillPay.php?urlstring=<?php echo EncryptURL('action=InsertPayBill&caseNo='.$caseNo.'&caseTitle='.$caseTitle.'&strAdvocateName='.$strAdvocateName.'&strBillStatus='.$strBillStatus.'&billAmt='.$billAmt.'&billTaxtAmt='.$billTaxtAmt.'&totBillAmt='.$totBillAmt.'&intLegalCaseId='.$intLegalCaseId.'&intLegalAdvocateOrgId='.$intLegalAdvocateOrgId.'&intLegalCaseBillingId='.$intLegalCaseBillingId) ?>" method="post" enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
							<div class="box-body"> 
								<div class="row">
									
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<br />
											<label for="Objective">Bill Amount</label><span style="color:#FF0000">*</span>
											<input type="text" name="cashAmt" id="cashAmt"  class="form-control" readonly required value="<?php echo $billAmt;?>" >
										</div>
									</div> 
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<br />
											<label for="Objective">Tax Amount</label><span style="color:#FF0000">*</span>
											<input type="text" name="cashTaxAmt" id="cashTaxAmt" readonly  class="form-control" required value="<?php echo $billTaxtAmt;?>" >
										</div>
									</div> 
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<br />
											<label for="Objective">Cash Date</label><span style="color:#FF0000">*</span>
											<input type="date" name="cashDate" id="cashDate"  class="form-control" required value="<?php echo date('Y-m-d')?>" >
										</div>
									</div> 
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<br />
											<label for="Objective">Total Bill Amt</label><span style="color:#FF0000">*</span>
											<input type="text" name="cashTotalAmt" readonly id="cashTotalAmt"  class="form-control" required value="<?php echo $totBillAmt;?>">
										</div>
									</div> 
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<br />
											<label for="Objective">Payment Mode</label><span style="color:#FF0000">*</span>
											<select name="BillDetails" id="BillDetails" onChange="getFeesById(this.value)" class="form-control" required>
												<option value="">Select Mode</option>
												<option value="Cash">Cash</option>
												<option value="Cheque">Cheque</option>
												<option value="DD">DD</option>
												<option value="Online">Online</option>
											</select>
										</div>
									</div> 
								</div>
								<div id="ShowFeesDetails"></div>
								<div class="row">
									<div class="colo-md-12 col-sm-12">
										<div class="form-group has-feedback" style="text-align:right">
												

												
												<button type="submit" class="btn btn-warning btn-sm" onClick="javascript: var x= confirm('Are you sure you want to Save it?\n Click OK to Continue, Cancel to Stop'); if(x) return submitValidation()">Submit</button>
												
												<button type="reset" class="btn btn-reset btn-xs">Reset</button>
											   
										</div>
									</div>
								</div>
							</div>
							</form>
				</div>
			</section>
			</aside>
		</div>	
	</div>
</section>  


<?php 

//echo '<pre>';print_r($paramArray);
?> 
</script>	
	<script src="../../js/func_ajax.js"></script>
	<script>
		function getFeesById(Fees) 
		{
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
	</script>
	<script src="../../assets/vendor_components/raphael/raphael.min.js"></script>
	<script src="../../assets/vendor_components/morris.js/morris.min.js"></script>

	<!-- ChartJS -->
	<script src="../../assets/vendor_components/chart-js/chart.js"></script>

	<!-- Sparkline -->
	<script src="../../assets/vendor_components/jquery-sparkline/dist/jquery.sparkline.js"></script>

	<!-- Slimscroll -->
	<script src="../../assets/vendor_components/jquery-slimscroll/jquery.slimscroll.js"></script>

	<!-- FastClick -->
	<script src="../../assets/vendor_components/fastclick/lib/fastclick.js"></script>

	<!-- peity -->
	<script src="../../assets/vendor_components/jquery.peity/jquery.peity.js"></script>

    <!-- Vector map JavaScript -->
    <script src="../../assets/vendor_components/jvectormap/lib2/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="../../assets/vendor_components/jvectormap/lib2/jquery-jvectormap-uk-mill-en.js"></script>

	<!-- MinimalPro Admin App -->
	<script src="../../js/template.js"></script>
	<script src="../../js/common.js"></script>
	<!-- MinimalPro Admin dashboard demo (This is only for demo purposes) -->
	<script src="../../js/demo.js"></script>
	<!-- MinimalPro Admin for demo purposes -->
</body>
</html>
