<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/MasterManager.php');
include ('../Includes/ConstantArray.php');
$objUserManager = new UserManager();
$objMasterManager= new MasterManager();


//echo "<pre>"; print_r($_GET);
?>
<div class="div-table">
    <div class="table-row">
        <div class="table-header">Document</div>
        <div class="table-header">File</div>
    </div>
    <?php
	if($_GET['intDivisionId']!='' && $_GET['intDivisionId']>0 && $_GET['intNatureOfContractId']!='' && $_GET['intNatureOfContractId']>0)
	{
		$arrSrchDoc=array('intDivisionId'=>$_GET['intDivisionId'],'intNatureOfContractId'=>$_GET['intNatureOfContractId']);
		$arrDocCat=$objMasterManager->GetDocumentCategoryDataBySearch($arrSrchDoc);
	}
    //echo "<pre>";print_r($_GET); die;
    if(ApexCount($arrDocCat)>0)
    {
        foreach($arrDocCat as $docCat)
        {
        ?>
            <input type="hidden" name="arrDocCatIds[]" value="<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>">
            <div class="table-row">
                <div class="table-cell"><?php echo $docCat->DOCUMENT_NAME; ?></div>
                <div class="table-cell">
                    <input style="width:250px" type="file" name="strContractFile_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" id="strContractFile_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" class="form-control" />
                </div>
            </div>
        <?php
        }
    }
	else
	{
		echo '<span style="color:#FF0004"><strong>Document Category</strong> is not configured. please configured the <strong>Document Category</strong> for selected division.</span>';
	}
    ?>
</div>