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

$arrCustomerData=array();

$intCompanyId=$_GET['CustomerId'];
$strType=$_GET['strType'];


//echo "<pre>"; print_r($_GET); die;

if($intCompanyId!='' && $intCompanyId>0 && $intCompanyId!='AddNew')
{
	$arrSrchCont=array('intCompanyId'=>$intCompanyId,'flag'=>'OtherInfo');
	$arrContData=$objMasterManager->GetCompanyDetailsBySearch($arrSrchCont);
	$arrCustomerData=$arrContData[0];
}
if($intCompanyId!='')
{
?>
	<input type="hidden" name="intCompanyId" value="<?php echo $intCompanyId; ?>"> 
    
    <?php 
	if($intCompanyId!='AddNew')
	{ 
	?>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Account Name<span style="color:#FF0000">*</span></label>
            <input required type="text" <?php if($arrCustomerData->COMPANY_NAME!='') echo "readonly";?> onKeyPress="checkSpecialChar('strCompanyName')" name="strCompanyName" id="strCompanyName" class="form-control" value="<?php echo $arrCustomerData->COMPANY_NAME; ?>"/>
        </div>
    </div>
    <?php
	}
	else
	{
		?>
        <div class="colo-md-3 col-sm-3">
            <div class="form-group has-feedback" >
                <?php
                    $arrSrch=array('strType'=>$strType);
                    $arrCust=$objMasterManager->GetCompanyDetailsFromRowBySearch($arrSrch);
                ?>
                <label for="Objective">Company/<?php echo $strType;?> <span style="color:#FF0000">*</span></label>
                <select name="strCompanyName" id="strCompanyName" class="form-control custom-search" required onChange="GetSunNumber(this.value);">
                    <option value="">Select</option>
					 <option value="Add New">New</option>
					
                    <?php
                    foreach($arrCust as $cust)
                    {
					
						if($strType=='Customer')
						{
                    	?>
                        <option value="<?php echo $cust->CUSTOMER_NAME."@_@".$cust->CUSTOMER_CODE;?>"><?php echo $cust->CUSTOMER_NAME." (".$cust->CUSTOMER_CODE.")"; ?></option>
                    	<?php	
						}
						if($strType=='Vendor')
						{
                    	?>
                        <option value="<?php echo $cust->VENDOR_NAME."@_@".$cust->VENDOR_CODE;?>"><?php echo $cust->VENDOR_NAME." (".$cust->VENDOR_CODE.")"; ?></option>
                    	<?php	
						}
                    }
                    ?>
                </select>
				<input name="strCompanyNameNew" id="strCompanyNameNew" class="form-control custom-search" placeholder="Enter Company Name" required style="display:none"/>
				
            </div>
        </div>
        <?php
	}
	?>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">SUN Number</label>
            <input type="text" <?php if($arrCustomerData->COMPANY_CODE!='') echo "readonly";?> onKeyPress="checkSpecialChar('strCompanyCode')"  name="strCompanyCode" id="strCompanyCode" class="form-control" value="<?php echo $arrCustomerData->COMPANY_CODE; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">GST Number</label>
            <input type="text" onKeyPress="checkSpecialChar('strGSTNumber')"  name="strGSTNumber" id="strGSTNumber" class="form-control" value="<?php echo $arrCustomerData->GST_NO; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">TAN Number</label>
            <input type="text" onKeyPress="checkSpecialChar('strTANNumber')" name="strTANNumber" id="strTANNumber" class="form-control" value="<?php echo $arrCustomerData->TAN_NO; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">CIN Number</label>
            <input type="text" onKeyPress="checkSpecialChar('strCINNumber')" name="strCINNumber" id="strCINNumber" class="form-control" value="<?php echo $arrCustomerData->CIN_NO; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">PAN Number</label>
            <input type="text" onKeyPress="checkSpecialChar('strPanNumber')"  name="strPanNumber" id="strPanNumber" class="form-control" value="<?php echo $arrCustomerData->PAN_NO; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Trade License</label>
            <input type="text" onKeyPress="checkSpecialChar('strTradeLicense')" name="strTradeLicense" id="strTradeLicense" class="form-control" value="<?php echo $arrCustomerData->TRADE_LICENSE; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Website</label>
            <input type="text" onKeyPress="checkSpecialChar('strCompanyWebsite')" name="strCompanyWebsite" id="strCompanyWebsite" class="form-control"  value="<?php echo $arrCustomerData->WEBSITE; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Type</label>
            <input type="text" readonly onKeyPress="checkSpecialChar('strCompanyType')" name="strCompanyType" id="strCompanyType" class="form-control"  value="<?php echo $strType;?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Address</label>
            <input type="text" onKeyPress="checkSpecialChar('strCompanyAddress')" name="strCompanyAddress" id="strCompanyAddress" class="form-control" value="<?php echo $arrCustomerData->ADDRESS; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Email Id<span style="color:#FF0000">*</span></label>
            <input type="email" onKeyPress="checkSpecialChar('strCompanyEmail')" required name="strCompanyEmail" id="strCompanyEmail" class="form-control" value="<?php echo $arrCustomerData->EMAIL; ?>"/>
        </div>
    </div>
	
	
	 <div class="colo-md-1 col-sm-1">
		<div class="form-group has-feedback" >
			<label for="Objective">Code <span style="color:#FF0000">*</span></label>
			<select name="cCode" id="cCode"  class="form-control" require>
			<option value="">Country Code</option>
			<?php
			if(ApexCount($countryArray)>0)
			{
				foreach($countryArray as $name=>$Cvale)
				{
					?>
						<option value="<?php echo $Cvale['code'];  ?>" <?php if($arrCustomerData->COUNTRY_CODE==$Cvale['code']){ echo 'selected';}?>><?php echo $name.'('.$Cvale['code'].')';  ?></option>
						
					<?php 
				}
			}
			?>
		   </select> 
		</div>
	</div>
    <div class="colo-md-2 col-sm-2">
        <div class="form-group has-feedback" >
            <label for="Objective">Contact #<span style="color:#FF0000">*</span></label>
            <input type="text" maxlength="10" onKeyPress="return isNumberKey(event)" name="strCompanyPhone" required id="strCompanyPhone" class="form-control" value="<?php echo $arrCustomerData->CONTACT_NO; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Pincode</label>
            <input maxlength="6" type="text" onKeyPress="return isNumberKey(event)"  onKeyUp="GetDetailsByPincode(this.value)" name="strPincode" id="strPincode" class="form-control" value="<?php echo $arrCustomerData->PIN_CODE; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Country</label>
            <input type="text" readonly onKeyPress="checkSpecialChar('strCountry')" name="strCountry" id="strCountry" class="form-control"  value="<?php echo $arrCustomerData->COUNTRY; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">State</label>
            <input type="text" readonly onKeyPress="checkSpecialChar('strState')" name="strState" id="strState" class="form-control"  value="<?php echo $arrCustomerData->STATE; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">District</label>
            <input type="text" readonly onKeyPress="checkSpecialChar('strDistrict')" name="strDistrict" id="strDistrict" class="form-control"  value="<?php echo $arrCustomerData->DISTRICT; ?>"/>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback" >
            <label for="Objective">Locality</label>
            <input type="text" onKeyPress="checkSpecialChar('strLocality')" name="strLocality" id="strLocality" class="form-control" value="<?php echo $arrCustomerData->LOCALITY; ?>"/>
        </div>
    </div>
<?php
}
?>
