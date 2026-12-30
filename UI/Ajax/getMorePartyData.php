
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
	<div class="colo-md-12 col-sm-12">
	   <div class="form-group has-feedback" >
			<label for="Objective">Parties <?php echo $row; ?><span style="color:#FF0000" id="partyTypeId<?php echo $row;?>">*</span></label>
			<select name="partyType_<?php echo $row; ?>" id="partyType_<?php echo $row; ?>" required  class="form-control">
				<option value="">Select Parties</option>
				<?php
				if(ApexCount($arrPartiesData))
				{
					foreach($arrPartiesData as $partyType=>$pValArray)
					{
						?>
						<optgroup label="<?php echo $partyType;?>" style="font-weight:800">
						<?php
						foreach($pValArray as $pVal)
						{
							if($partyType=='Other Organization')	
								$name=$pVal->ORGANIZATION_NAME;	
							else
								$name=$pVal->INDIVIDUAL_CONTACT_PERSON_NAME;				
							?>
							<option value="<?php echo $pVal->LEGAL_PARTY_ID.'@@'.$name;?>" <?php if($pVal->LEGAL_PARTY_ID==$arrLegalCaseData[0]->LEGAL_PARTY_ID){ echo 'selected';}?>><?php echo $name;?></option>
							<?php
						}
						
						?>
						</optgroup>
						<?php
					}
				} 
				?>
			</select>
		</div>
	</div>
</div>
<div id="MultiParty_<?php echo $row; ?>" class="colo-md-12 col-sm-12">
										
</div>
