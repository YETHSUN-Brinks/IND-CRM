<?php
ob_start();
ini_set('display_errors',0);
include_once('../Common.php');
include ('../Includes/Functions.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/MasterManager.php');
include ('../Includes/ConstantArray.php');
$objUserManager = new UserManager();
$objMasterManager= new MasterManager();

$intUserId=$_SESSION['USER_ID'];
$strUserType=$_SESSION['USER_TYPE'];
$strUserName=$_SESSION['USER_NAME'];
$strUserEmailId=$_SESSION['EMAIL'];
$intUserMobileNo=$_SESSION['MOBILE'];
$strUserStatus=$_SESSION['USER_STATUS']; 
$isEmailVarified=$_SESSION['IS_EMAIL_VERIFIED'];  
$strImg=$_SESSION['USER_IMAGE'];
$isAdmin=$_SESSION['IS_ADMIN'];

if($_GET['intDivisionId']!='' && $_GET['intDivisionId']>0)
{
	$arrSearch=array('intDivisionId'=>$_GET['intDivisionId']);
	$arrDivision=$objMasterManager->GetMatrixDataBySearch($arrSearch);
}
//echo "<pre>"; print_r($_GET);
//echo "<pre>"; print_r($arrDivision);
if(ApexCount($arrDivision)>0)
{
	$indexCount=0;
	foreach($arrDivision as $divi)
	{
		if($divi->MASTER_MATRIX_ID=='' || $divi->MASTER_MATRIX_ID==NULL)
		continue;
		
		$indexCount++;
		?>
        <input type="hidden" name="matrixCount" value="<?php echo $indexCount;?>">
		<input type="hidden" value="<?php echo $divi->MASTER_MATRIX_ID; ?>" name="intMatrixId_<?php echo $indexCount;?>">
		<div class="row">
			<div class="colo-md-1 col-sm-1">
				<div class="form-group has-feedback">
					<label for="Objective">Order #</label>
					<input type="text" maxlength="2" readonly onKeyPress="return isNumberKey(event)" name="strOrder_<?php echo $indexCount;?>" id="strOrder_<?php echo $indexCount;?>" value="<?php echo $divi->ORDER_NO; ?>" class="form-control">
				</div>

			</div>
			<div class="colo-md-2 col-sm-2">
				<div class="form-group has-feedback">
					<label for="Objective">Role</label>
					<select name="intRoles_<?php echo $indexCount;?>" disabled id="intRoles_<?php echo $indexCount;?>" class="form-control" required>
						<option value="">Select</option>
						<?php 
						if(ApexCount($roles)>0)
						{
							foreach($roles as $intRoleID=>$role)
							{
								?>
								<option value="<?php echo $intRoleID; ?>" <?php if($intRoleID==$divi->ROLE) echo 'selected'; ?>><?php echo $role; ?></option>
								<?php
							}
						}
						?>
					</select>
                    <input type="hidden" name="intRole_<?php echo $indexCount;?>" value="<?php echo $divi->ROLE; ?>">
				</div>
			</div>
			<div class="colo-md-3 col-sm-3">
				<div class="form-group has-feedback">
					<label for="Objective">Department</label>
					<select name="intDepartmentIds_<?php echo $indexCount;?>" disabled id="intDepartmentIds_<?php echo $indexCount;?>" class="form-control" onChange="GetUsersByDepartment(this.value,'usersDiv<?php echo $indexCount;?>','<?php echo $indexCount;?>')" required>
						<option value="">Select</option>
						<?php 
						$arrSearch=array();
						$arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
						
						if(ApexCount($arrDeptData)>0)
						{
							foreach($arrDeptData as $dept)
							{
								?>
								<option value="<?php echo $dept->DEPARTMENT_ID; ?>" <?php if($dept->DEPARTMENT_ID==$divi->DEPARTMENT_ID) echo 'selected'; ?>><?php echo $dept->NAME; ?></option>
								<?php
							}
						}
						?>
					</select>
                    <input type="hidden" name="intDepartmentId_<?php echo $indexCount;?>" value="<?php echo $divi->DEPARTMENT_ID; ?>">
				</div>
			</div>
			<div class="colo-md-6 col-sm-6" id="ShowUserDiv<?php echo $indexCount;?>" style="display:block">
				<div class="form-group has-feedback">
					<label for="Objective">Users<span style="color:#FF0000">*</span></label><br>
					<div id="usersDiv<?php echo $indexCount;?>">
						<?php
						$arrSerch=array('intDeptId'=>$divi->DEPARTMENT_ID,'flag'=>'List');
						$arrUsersData=	$objMasterManager->GetUserDataBySearch($arrSerch);
						if(ApexCount($arrUsersData)>0)
						{
							foreach($arrUsersData as $user)
							{
								$arrUsersList=explode(',',$divi->RESPONSIBLE_PERSON_IDS);
							?>
								<input type="checkbox" name="arrUsers_<?php echo $indexCount; ?>[]" id="arrUsers_<?php echo $indexCount; ?>_<?php echo $user->USER_ID; ?>" <?php if(in_array($user->USER_ID,$arrUsersList)) echo "checked";elseif($user->USER_ID==$intUserId) echo 'checked'; ?> value="<?php echo $user->USER_ID;?>" >
								<label for="arrUsers_<?php echo $indexCount; ?>_<?php echo $user->USER_ID; ?>"><?php echo $user->USER_NAME.'('.$user->DESIGNATION.')';?>&nbsp;&nbsp;</label>
							<?php
							}
						}
						else
						{
							echo "<font color='#FF0004'>Users Not Found..!! Please Add Users.</font>";
						}
						?>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
	if($indexCount==0)
	{
		?>
        <span style="color:#FF0004">Matrix is not configured. please configured the matrix for selected division.</span>
        <?php
	}
}
else
{
?>
    <span style="color:#FF0004">Matrix is not configured. please configured the matrix for selected division.</span>
<?php
}