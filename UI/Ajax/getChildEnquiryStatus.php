<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/SalesManager.php');
$objSalesManager= new SalesManager();
$parentEnqStatusId=$_GET['parentEnqStatusId'];
$strType=$_GET['strType'];
//echo "<pre>"; print_r($_GET);die;
$arrSearch=array('strType'=>$strType);
$arrEnquiryData=$objSalesManager->GetEnquiryStatsData($arrSearch);
$flagReq='required';
if($_GET['flagReq']=='No')
$flagReq='';


?>
    <select name="subEnquiryId" id="subEnquiryId" class="form-control" <?php echo $flagReq;?> >
        <option value="">Select</option>
        <?php 
        if(ApexCount($arrEnquiryData[$parentEnqStatusId])>0)
        {
            foreach($arrEnquiryData[$parentEnqStatusId] as $subEnquiry)
            {
                ?>
                <option value="<?php echo $subEnquiry->SALES_ENQUIRY_STATUS_ID; ?>"><?php echo $subEnquiry->ENQUIRY_STATUS_NAME; ?></option>
                <?php
            }
        }
        ?>
    </select>
