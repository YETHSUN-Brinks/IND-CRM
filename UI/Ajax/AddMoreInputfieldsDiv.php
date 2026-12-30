<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Includes/ConstantArray.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/MasterManager.php');
$objUserManager = new UserManager();
$objMasterManager= new MasterManager();

//echo "<pre>"; print_r($_GET); die;

if($_GET['row']!='' && $_GET['row']>0)
{
	$row=$_GET['row']+1;
}

?>
<div class="box-body db-padding-5">
	<div class="row">
		<div class="colo-md-4 col-sm-4">
			<div class="form-group has-feedback" >
			<label for="Objective">Contract Type<span style="color:#FF0000">*</span></label>																									
				<select name="strContractType_<?php echo $row?>" id="strContractType_<?php echo $row?>" class="form-control" required>
					<option value="">Select</option>
					<option value="Customer">Customer</option>
					<option value="Vendor">Vendor</option>
				</select>                                               
			</div>
		</div>
		<div class="colo-md-4 col-sm-4">
			<div class="form-group has-feedback" >
				<label for="Objective">Fields Name<span style="color:#FF0000">*</span></label>												
				<input type="text" name="strFieldsName_<?php echo $row;?>" id="strFieldsName_<?php echo $row;?>" class="form-control">					
			</div>
		</div>
		<div class="colo-md-4 col-sm-4">
			<div class="form-group has-feedback" >
				<label for="Objective">Order No.<span style="color:#FF0000">*</span></label>
				<input type="text" name="strOrderNo_<?php echo $row?>" id="strOrderNo_<?php echo $row?>" value="<?php echo $arrDept[0]->NAME; ?>" class="form-control" required/>
			</div>
		</div>
	</div>
</div>
<div id="moreDivId_<?php echo $row; ?>"></div>	