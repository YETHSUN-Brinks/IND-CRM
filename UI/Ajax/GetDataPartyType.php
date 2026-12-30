<?php
//echo "<pre>";print_r($_GET);
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include ('../Common.php');
include ('../Includes/ConstantArray.php');
include ('../Config/inc_path.php');

require_once ('../../BL/InstituteManager.php');
require_once ('../../BL/UserManager.php');
require_once('../../BL/InsLegalManager.php');
$objUserManager = new UserManager();
$objInstituteManager = new InstituteManager();
$objInsLegalManager = new InsLegalManager();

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
//echo "<pre>"; print_r($_SESSION); die;

//echo "<pre>"; print_r($arrAdvOrgGetData); die;
$strPartyType=$_GET['strPartyType'];
$arrSecrh=array();
$arrUserData=$objInsLegalManager->GetUsersData($arrSrch);
//echo "<pre>";print_r($arrUserData);

/*if($strPartyType=='Employee')
{	
	?>
	<div>
		<h5>
			<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $subHeadingColour;?>">						
				<h4 class="box-title"><font color="#333">Choose Employee </font></h4>
			</div>
		</h5>
		<div class="row">
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Employee</label><span style="color:#FF3300">*</span>
					<div id="fucultyDiv1">
					<select required name="intFacultyId1" id="intFacultyId1" class="form-control">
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
			<div class="colo-md-4 col-sm-4">
				<div class="form-group has-feedback">
					<label for="Objective">&nbsp;</label>
					<div>
						<input type="hidden" name="addMore" id="addMore" value="1">
						<a class="btn btn-addmore btn-xs" onclick="AddMoreEmpData()"  title="Add More"><i class="fa fa-plus"></i></a>
						<a class="btn btn-remove btn-xs" onClick="RemoveMoreEmpData()" title="Remove"><i class="fa fa-minus"></i></a>
					</div>	
				</div>
			</div>
		</div>
		<div id="addMoreInstituteEmpDiv1"></div>
	</div>	
	
	<?php
}	
else <?php */
if($strPartyType=='Other Organization')
{
	$arrSrch=array('flag'=>'Party_ORG');
	$arrCountryData=$objInsLegalManager->GetAdvOrgDistinctCountry($arrSrch);
	$arrStateData=$objInsLegalManager->GetAdvOrgDistinctState($arrSrch);
	$arrDistrictData=$objInsLegalManager->GetAdvOrgDistinctDistrict($arrSrch);

	?>	
	    <div>
		<h5>
			<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $subHeadingColour;?>">						
				<h4 class="box-title"><font color="#333">Organization Information</font></h4>
			</div>
		</h5>
		<div class="row">
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Organization Name<span style="color:#FF0000">*</span></label>	
					<input required type="text" name="strOrgName" id="strOrgName" class="form-control" onkeypress="checkVarChar('strOrgName')">
				</div>
			</div>
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Country<span style="color:#FF0000">*</span></label>
					<select required name="strOrgCountryName" id="strOrgCountryName" class="form-control" onChange="showCountryName(this.value)">
						<option value="">Select</option>
						<option value="AddNew">Add New</option>
						<?php
						foreach($arrCountryData as $cVal)
						{
							?>
							<option value="<?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?>" ><?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?></option>
							<?php
						}
						?>
					</select>
					<input name="strNewOrgCountryName" id="strNewOrgCountryName" class="form-control"  style="display:none"> 
				</div>
			</div>
			<div class="colo-md-4 col-sm-4">
				<div class="form-group has-feedback" >
					<label for="Objective">State<span style="color:#FF0000">*</span></label>
					<select required name="strOrgStateName" id="strOrgDistrictName" class="form-control" onChange="showStateName(this.value)">
						<option value="">Select</option>
						<option value="AddNew">Add New</option>
						<?php
						foreach($arrStateData as $sVal)
						{
							?>
							<option value="<?php echo $sVal->ADVOCATE_OFFICE_STATE;?>"><?php echo $sVal->ADVOCATE_OFFICE_STATE;?></option>
							
							<?php
						}
						?>
					</select>
					<input name="strNewOrgStateName" id="strNewOrgStateName" class="form-control" style="display:none">
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
				<div class="form-group has-feedback" >
					<label for="Objective">District<span style="color:#FF0000">*</span></label>
					<select required name="strOrgDistrictName" id="strOrgDistrictName" class="form-control" onChange="showDistrictName(this.value)">
						<option value="">Select</option>
						<option value="AddNew">Add New</option>
						<?php
						foreach($arrDistrictData as $dVal)
						{
							?>
							<option value="<?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?>"><?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?></option>
							<?php
						}
						?>
					</select>
					<input name="strNewOrgDistrictName" id="strNewOrgDistrictName" class="form-control" style="display:none">
				</div>
			</div>
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Organization Address<span style="color:#FF0000">*</span></label>
					<textarea required name="txtOrgAddress" id="txtOrgAddress" class="form-control"></textarea>
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Organization Email<span style="color:#FF0000">*</span></label>
					<input required type="email" name="strOrgEmail" id="strOrgEmail" class="form-control">
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Organization Phone<span style="color:#FF0000">*</span></label>
					<input required type="text" maxlength="10" name="orgPhoneNo" id="orgPhoneNo" class="form-control" onkeypress="return isNumberKey(event)">
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Organization Contact Person Name<span style="color:#FF0000">*</span></label>
					<input required type="text" name="strOrgContactPersonName" id="strOrgContactPersonName" class="form-control" onkeypress="checkVarChar('strOrgContactPersonName')">
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Organization Contact Person Designation<span style="color:#FF0000">*</span></label>
					<input required type="text" name="strOrgContactPersonDesignation" id="strOrgContactPersonDesignation" class="form-control">
				</div>
			</div>
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Organization Contact Person Email<span style="color:#FF0000">*</span></label>
					<input required type="email" name="strOrgContactPersonEmail" id="strOrgContactPersonEmail" class="form-control">
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">	Organization Contact Person Phone<span style="color:#FF0000">*</span></label>
					<input required type="text" maxlength="10" name="strOrgContactPersonPhone" id="strOrgContactPersonPhone" class="form-control" onkeypress="return isNumberKey(event)">
				</div>
			</div>	
		</div>
	</div>
	<?php
}	
else if($strPartyType=='Other Individual' || $strPartyType=='Employee')
{
	$arrSrch=array('flag'=>'Party_IND');
	$row=$_GET['row'];
	$arrCountryData=$objInsLegalManager->GetAdvOrgDistinctCountry($arrSrch);
	$arrStateData=$objInsLegalManager->GetAdvOrgDistinctState($arrSrch);
	$arrDistrictData=$objInsLegalManager->GetAdvOrgDistinctDistrict($arrSrch);

	?>	
	
		<h5>
			<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $subHeadingColour;?>">						
				<h4 class="box-title"><font color="#333"><?php echo $strPartyType; ?> Information <?php echo $row; ?></font></h4>
			</div>
		</h5>
		<div class="row">
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">  Name<span style="color:#FF0000">*</span></label>	
					<input required type="text" name="strIndiviContactPersonName_<?php echo $row; ?>" id="strIndiviContactPersonName_<?php echo $row; ?>" class="form-control" onkeypress="checkVarChar('strIndiviContactPersonName_<?php echo $row; ?>')">
				</div>
			</div>
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Country</label>
					<select  name="strIndiviCountryName_<?php echo $row; ?>" id="strIndiviCountryName_<?php echo $row; ?>" class="form-control" onChange="showCountryNameInd(this.value,<?php echo $row; ?>)">
						<option value="">Select</option>
						<option value="AddNew">Add New</option>
						<?php
						foreach($arrCountryData as $cVal)
						{
							?>
							<option value="<?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?>" ><?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?></option>
							<?php
						}
						?>
					</select>
					<input name="strNewIndiviCountryName_<?php echo $row; ?>" id="strNewIndiviCountryName_<?php echo $row; ?>" class="form-control"  style="display:none"> 
				</div>
			</div>
			<div class="colo-md-4 col-sm-4">
				<div class="form-group has-feedback" >
					<label for="Objective">State</label>
					<select  name="strIndiviStateName_<?php echo $row; ?>" id="strIndiviStateName_<?php echo $row; ?>" class="form-control" onChange="showStateNameInd(this.value,'<?php echo $row; ?>')">
						<option value="">Select</option>
						<option value="AddNew">Add New</option>
						<?php
						foreach($arrStateData as $sVal)
						{
							?>
							<option value="<?php echo $sVal->ADVOCATE_OFFICE_STATE;?>"><?php echo $sVal->ADVOCATE_OFFICE_STATE;?></option>
							
							<?php
						}
						?>
					</select>
					<input name="strNewIndiviStateName_<?php echo $row; ?>" id="strNewIndiviStateName_<?php echo $row; ?>" class="form-control" style="display:none">
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
				<div class="form-group has-feedback" >
					<label for="Objective">District</label>
					<select  name="strIndiviDistrictName_<?php echo $row; ?>" id="strIndiviDistrictName_<?php echo $row; ?>" class="form-control" onChange="showDistrictNameInd(this.value,<?php echo $row; ?>)">
						<option value="">Select</option>
						<option value="AddNew">Add New</option>
						<?php
						foreach($arrDistrictData as $dVal)
						{
							?>
							<option value="<?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?>"><?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?></option>
							<?php
						}
						?>
					</select>
					<input name="strNewIndiviOrgDistrictName_<?php echo $row; ?>" id="strNewIndiviOrgDistrictName_<?php echo $row; ?>" class="form-control" style="display:none">
				</div>
			</div>
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
						<label for="Objective"> Address</label>
					<textarea  name="txtIndiviAddress_<?php echo $row; ?>" id="txtIndiviAddress_<?php echo $row; ?>" class="form-control"></textarea>
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective"> Email</label>
					<input  type="email" name="strIndiviContactPersonEmail_<?php echo $row; ?>" id="strIndiviContactPersonEmail_<?php echo $row; ?>" class="form-control">
				</div>
			</div>	
			<div class="colo-md-4 col-sm-4">
			   <div class="form-group has-feedback" >
					<label for="Objective">Phone #</label>
					<input  type="text" maxlength="10" name="strIndividualPhone_<?php echo $row; ?>" id="strIndividualPhone_<?php echo $row; ?>" class="form-control" onkeypress="return isNumberKey(event)">
				</div>
			</div>	
		</div>
		
		
		<div id="addMoreEmpDiv_<?php echo $row+1; ?>"></div>
		
		<?php
		if($row==1)
		{
		?>
		<div class="row">
			<div class="colo-md-12 col-sm-12">
				<div class="form-group has-feedback">
					<label for="Objective">&nbsp;</label>
					<div>
						<input type="hidden" name="addMore" id="addMore" value="2">
						<a class="btn btn-addmore btn-xs" onclick="AddMoreEmpData('<?php echo $strPartyType;?>')"  title="Add More"><i class="fa fa-plus"></i></a>
						<a class="btn btn-remove btn-xs" onClick="RemoveMoreEmpData('<?php echo $strPartyType;?>')" title="Remove"><i class="fa fa-minus"></i></a>
					</div>	
				</div>
			</div>
		</div>
		<?php
		}
}
?>	

