<?php 
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include ('../Includes/ConstantArray.php');
include ('../Common.php');
include ('../Config/inc_path.php');


//echo "<pre>"; print_r($_SESSION); die;
$intParentInsId =  $_SESSION['PARENT_INSTITUTE_ID'];
$intInsId =  $_SESSION['INSTITUTE_ID'];
$intDefaultInsId =  $_SESSION['DEFAULT_INS_ID'];
$strInsName =  $_SESSION['INSTITUTE_NAME'];
$strInsLogoExt =  $_SESSION['INSTITUTE_LOGO'];
$intInsTypeId =  $_SESSION['INSTITUTE_TYPE_ID'];
$strInsTypeName =  $_SESSION['INSTITUTE_TYPE_NAME']; 
$strCourseName =  $_SESSION['INSTITUTE_COURSE_NAME'];
$strBreakupName =  $_SESSION['INSTITUTE_BREAKUP_NAME'];
$strUserTitle =  $_SESSION['INSTITUTE_USER_TITLE'];


$os =  $_SESSION['OS'];
$headingColour=$_SESSION['HEADING_COLOUR'];
$subHeadingColour=$_SESSION['SUB_HEADING_COLOUR'];
$totalColour=$_SESSION['TOTAL_COLOUR'];
$whiteHeadingColour=$_SESSION['WHITE_HEADING_COLOUR'];
$dtInsLicenseExpDate =  $_SESSION['LICENSE_END_DATE'];
$title =  $_SESSION['TITLE'];

$strLoginType =  $_SESSION['LOGIN_TYPE'];
$intUserId =  $_SESSION['ID'];
$userType =  $_SESSION['TYPE'];

$intUserTypeId =  $_SESSION['USER_TYPE_ID'];
$strUserName =  $_SESSION['USER_NAME'];
$strUserLoginEmailId =  $_SESSION['USER_EMAIL_ID'];
$dtUserDOB =  $_SESSION['USER_DOB'];
$strUserMobNo =  $_SESSION['USER_MOBILE_NO'];
$strUserImgExt =  $_SESSION['IMAGE_EXT'];

$status = '';
$billDetails= $_GET['Fees'];
//echo $billDetails;
if($billDetails=="Cash")
{
	?>
	<?php
}
if($billDetails=="Cheque")
{
	?>
	<div class="row">
		<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $headingColour;?>; text-align:center">						
			<h4 class="box-title"><font color="#333">Cheque Details</font></h4>
		</div>
		<div class="colo-md-4 col-sm-4">
		   <div class="form-group has-feedback" >
				<br />
				<label for="Objective">Cheque No</label><span style="color:#FF0000">*</span>
				<input type="text" name="chequeNo" id="chequeNo"  class="form-control" onkeypress="return isNumberKey(event)"required>
			</div>
		</div> 
	</div>	
	<?php
}
elseif($billDetails=="DD")
{
	?>
	<div class="row">
		<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $headingColour;?>; text-align:center">						
			<h4 class="box-title"><font color="#333">DD Details</font></h4>
		</div>
		<div class="colo-md-4 col-sm-4">
		   <div class="form-group has-feedback" >
				<br />
				<label for="Objective">DD No</label><span style="color:#FF0000">*</span>
				<input type="text" name="dDNo" id="dDNo"  class="form-control" onkeypress="return isNumberKey(event)" required>
			</div>
		</div> 
	</div>
	<?php
}
 elseif($billDetails=="Online")
{
	?>
	<div class="row">
		<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $headingColour;?>; text-align:center">						
			<h4 class="box-title"><font color="#333">Online Details</font></h4>
		</div>
		<div class="colo-md-3 col-sm-3">
		   <div class="form-group has-feedback" >
				<br />
				<label for="Objective">Bank Id</label><span style="color:#FF0000">*</span>
				<input type="text" name="bankId" id="bankId"  class="form-control" required>
			</div>
		</div> 
		<div class="colo-md-3 col-sm-3">
		   <div class="form-group has-feedback" >
				<br />
				<label for="Objective">Bank Branch Id</label><span style="color:#FF0000">*</span>
				<input type="text" name="bankId" id="bankId"  class="form-control" required>
			</div>
		</div> 
		<div class="colo-md-3 col-sm-3">
		   <div class="form-group has-feedback" >
				<br />
				<label for="Objective">Bank Branch account Id </label><span style="color:#FF0000">*</span>
				<input type="text" name="bankBranchAccountId" id="bankBranchAccountId"  class="form-control" required>
			</div>
		</div> 
		<div class="colo-md-3 col-sm-3">
		   <div class="form-group has-feedback" >
				<br />
				<label for="Objective">Transaction No</label><span style="color:#FF0000">*</span>
				<input type="text" name="TransactionNo" id="TransactionNo"  class="form-control" onkeypress="return isNumberKey(event)"required>
			</div>
		</div> 
	</div>
	<?php 
}
?>
