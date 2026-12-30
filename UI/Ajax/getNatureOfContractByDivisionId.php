<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/MasterManager.php');
$objUserManager = new UserManager();
$objMasterManager= new MasterManager();

//echo "<pre>"; print_r($_GET);

$flagReq='required';
if($_GET['flagReq']=='No')
$flagReq='';


if($_GET['intDivisionId']!='' && $_GET['intDivisionId']>0)
{
	$arrSerch=array('intDivisionId'=>$_GET['intDivisionId']);
	$arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
}

//echo "<pre>";print_r($arrNatureOfContractData);die;

?>
    <select name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" <?php echo $flagReq;?> onChange="GetDocumentsByDivisionId('<?php echo $_GET['intDivisionId']; ?>',this.value)">
        <option value="">Select</option>
        <?php 
        if(ApexCount($arrNatureOfContractData)>0)
        {
            foreach($arrNatureOfContractData as $nature)
            {
                ?>
                <option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>"><?php echo $nature->NAME; ?></option>
                <?php
            }
        }
        ?>
    </select>
