<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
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
<div class="row">
    <div class="colo-md-1 col-sm-1">
        <div class="form-group has-feedback">
            <label for="Objective">Order #</label>
            <input type="text" maxlength="2" onKeyPress="return isNumberKey(event)" name="strOrder_<?php echo $row; ?>" id="strOrder_<?php echo $row; ?>" value="<?php echo $row; ?>" class="form-control">
        </div>
    </div>
    <div class="colo-md-2 col-sm-2">
        <div class="form-group has-feedback">
            <label for="Objective">Role</label>
            <select name="intRole_<?php echo $row; ?>" id="intRole_<?php echo $row; ?>" class="form-control" required>
                <option value="">Select</option>
                <?php 
                if(ApexCount($roles)>0)
                {
                    foreach($roles as $intRoleID=>$role)
                    {
                        ?>
                        <option value="<?php echo $intRoleID; ?>" <?php if($intRoleID=='') echo 'selected'; ?>><?php echo $role; ?></option>
                        <?php
                    }
                }
                ?>
            </select>
        </div>
    </div>
    <div class="colo-md-3 col-sm-3">
        <div class="form-group has-feedback">
            <label for="Objective">Department</label>
            <select name="intDepartmentId_<?php echo $row; ?>" id="intDepartmentId_<?php echo $row; ?>" class="form-control" onChange="GetUsersByDepartment(this.value,'usersDiv<?php echo $row;?>','<?php echo $row;?>')" required>
                <option value="">Select</option>
                <?php 
                $arrSearch=array();
                $arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
                
                if(ApexCount($arrDeptData)>0)
                {
                    foreach($arrDeptData as $dept)
                    {
                        ?>
                        <option value="<?php echo $dept->DEPARTMENT_ID; ?>" <?php if($dept->DEPARTMENT_ID==$DEPARTMENT_ID) echo 'selected'; ?>><?php echo $dept->NAME; ?></option>
                        <?php
                    }
                }
                ?>
            </select>
        </div>
    </div>
    <div class="colo-md-6 col-sm-6" id="ShowUserDiv<?php echo $row;?>" style="display:none">
        <div class="form-group has-feedback">
            <label for="Objective">Users<span style="color:#FF0000">*</span></label><br>
            <div id="usersDiv<?php echo $row;?>">
            </div>
        </div>
    </div>
</div>

<div id="moreDivId_<?php echo $row; ?>">
    
</div>	


