<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/MasterManager.php');

$objUserManager = new UserManager();
$objMasterManager= new MasterManager();

//echo "<pre>"; print_r($_GET);

if($_GET['strContractFor']!='')
{
	$arrSerch=array('strContractFor'=>$_GET['strContractFor']);
	$arrDivisionData=$objMasterManager->GetDivisionDataBySearch($arrSerch);
}

//echo "<pre>";print_r($arrDivisionData);die;

?>
<select name="intDivisionId" id="intDivisionId" onChange="GetNatureOfContractByDivisionId(this.value),GetMasterMatrixByDivisionId(this.value)" class="form-control" required>
    <option value="">Select</option>
    <?php 
    if(ApexCount($arrDivisionData)>0)
    {
        foreach($arrDivisionData as $divi)
        {
        ?>
        <option value="<?php echo $divi->DIVISION_ID; ?>"><?php echo $divi->NAME; ?></option>
        <?php
        }
    }
    ?>
</select>
