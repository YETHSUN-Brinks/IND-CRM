<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include ('../Includes/ConstantArray.php');
include ('../Common.php');
require_once ('../../BL/InstituteManager.php');
require_once ('../../BL/InsLegalManager.php');
include ('../Config/inc_path.php');
$objInstituteManager = new InstituteManager();
$objInsLegalManager= new InsLegalManager();

//echo "<pre>"; print_r($_SESSION); die;
$intUserId=$_SESSION['USER_ID'];
$strUserType=$_SESSION['USER_TYPE'];
$strUserName=$_SESSION['USER_NAME'];
$strUserEmailId=$_SESSION['EMAIL'];
$intUserMobileNo=$_SESSION['MOBILE'];
$strUserStatus=$_SESSION['USER_STATUS']; 
$isEmailVarified=$_SESSION['IS_EMAIL_VERIFIED'];  
$strImg=$_SESSION['USER_IMAGE'];
$isAdmin=$_SESSION['IS_ADMIN'];

$arrSecrh=array();
$arrUserData=$objInsLegalManager->GetUsersData($arrSrch);

$i=$_GET['count']+1;
?>
<div class="row">
	<div class="colo-md-4 col-sm-4">
	   <div class="form-group has-feedback" >
			<label for="Objective">Employee</label><span style="color:#FF3300">*</span>
			<div id="fucultyDiv<?php echo $i;?>">
			<select name="intFacultyId<?php echo $i;?>" id="intFacultyId<?php echo $i;?>" class="form-control" required>
				<option value="">Select Employee</option>
						<?php
						foreach($arrUserData as $arrUserVal)
						{
							?>
							<option value="<?php echo $arrUserVal->USER_ID;?>"><?php echo $arrUserVal->USER_NAME;?></option>
							<?php
						}	
						?>
			</select>
			</div>
		</div>
	</div>
</div>	
<div id="addMoreInstituteEmpDiv<?php echo $i;?>"></div>