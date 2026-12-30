<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
require_once ('../../BL/SalesManager.php');
$countryName=$_GET['countryName'];
$objSalesManager = new SalesManager();

$arrSrch=array('flag'=>"STATE",'country'=>$countryName);

$arrDistinctState=array();
if($countryName!='')
$arrDistinctState = $objSalesManager->GetDistinctCountryStateData($arrSrch);

?>
<select  name="strstateName" id="strstateName"  class="form-control">
	<option value="">Select State</option>
	
	<?php
	if(ApexCount($arrDistinctState)>0)
	{
		foreach($arrDistinctState as $state)
		{
			?>
			<option value="<?php echo $state->STATE; ?>" ><?php echo $state->STATE; ?></option>
			<?php
		}
	}	
	?>
</select>

