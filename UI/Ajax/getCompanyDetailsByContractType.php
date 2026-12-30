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
	$arrCompanyData=$objMasterManager->GetCompanyDetailsBySearch($arrSerch);
}

//echo "<pre>";print_r($arrDivisionData);die;

?>
<select name="intCompanyId" id="intCompanyId" class="form-control custom-search" onChange="CheckAddNewCompany(this.value)" required>
    <option value="">Select</option>
    <option value="AddNew">Add New</option>
    <?php 
    if(ApexCount($arrCompanyData)>0)
    {
        foreach($arrCompanyData as $comp)
        {
        ?>
        <option value="<?php echo $comp->COMPANY_ID; ?>"><?php echo $comp->COMPANY_NAME; ?></option>
        <?php
        }
    }
    ?>
</select>

