<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
require_once ('../../BL/InsLegalManager.php');
$objInsLegalManager=new InsLegalManager();
$arrPartiesData=$objInsLegalManager->GetPartiesData($arrSeach);
$row=$_GET['row']+1;
?>
<div class="row">	
	<div class="colo-md-3 col-sm-3">
	   <div class="form-group has-feedback" >
			<label for="Objective">Reply <?php echo $row; ?><span style="color:#FF0000">*</span></label>
			<input type="text" name="reply_<?php echo $row; ?>" id="reply_<?php echo $row; ?>" class="form-control" >
		</div>
	</div>
	<div class="colo-md-3 col-sm-3">
	   <div class="form-group has-feedback" >
			<label for="Objective">Under which section and act <?php echo $row; ?></label>


			<input type="text" name="under_section_act_<?php echo $row; ?>" id="under_section_act_<?php echo $row; ?>" class="form-control" >
		</div>
	</div>
	<div class="colo-md-3 col-sm-3">
	   <div class="form-group has-feedback" >
			<label for="Objective">Date of reply <?php echo $row; ?></label>
			<input type="date" name="date_of_reply_<?php echo $row; ?>" id="date_of_reply_<?php echo $row; ?>" class="form-control" >
		</div>
	</div>
	
	<div class="colo-md-3 col-sm-3">
	   <div class="form-group has-feedback" >
			<label for="Objective">No of days to be replied <?php echo $row; ?></label> 

			<input type="number" name="period_of_days_replied_<?php echo $row; ?>" id="period_of_days_replied_<?php echo $row; ?>" class="form-control" >
		</div>
	</div>
	
	<div class="colo-md-3 col-sm-3">
	   <div class="form-group has-feedback" >
			<label for="Objective">Amount involved <?php echo $row;?></label> 

			<input type="number" name="amount_involved_<?php echo $row;?>" id="amount_involved_<?php echo $row;?>" class="form-control">
		</div>
	</div>
	
	<div class="colo-md-3 col-sm-3">
	   <div class="form-group has-feedback" >
			<label for="Objective">CaseID / Document Ref No <?php echo $row;?></label> 

			<input type="text" name="case_id_<?php echo $row;?>" id="case_id_<?php echo $row;?>" class="form-control">
		</div>
	</div>
	
	
	<div class="colo-md-3 col-sm-3">
	   <div class="form-group has-feedback" >
			<label for="Objective">Provision Made <?php echo $row;?></label> 

			<input type="text" name="provision_made_<?php echo $row;?>" id="provision_made_<?php echo $row;?>" class="form-control" >
		</div>
	</div>
	
	
	<div class="colo-md-3 col-sm-3">
	   <div class="form-group has-feedback" >
			<label for="Objective">documnet <?php echo $row; ?></label>

			<input type="file" name="doc_ext_<?php echo $row; ?>" id="doc_ext_<?php echo $row; ?>" class="form-control" >
		</div>
	</div>
	
</div>
										
<div id="noticDiv_<?php echo $row; ?>"> 

</div>	
