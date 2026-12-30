<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/MasterManager.php');
$objUserManager = new UserManager();
$objMasterManager= new MasterManager();

//echo "<pre>"; print_r($_GET); die;

if($_GET['intDeptId']!='' && $_GET['intDeptId']>0)
{
	$arrSerch=array('intDeptId'=>$_GET['intDeptId'],'flag'=>'List');
	$arrMasterData=	$objMasterManager->GetUserDataBySearch($arrSerch);
	$row=$_GET['row'];
}

//echo "<pre>";print_r($arrMasterData);

if(ApexCount($arrMasterData)>0)
{
	foreach($arrMasterData as $user)
	{
	?>
		<input type="checkbox" name="arrUsers_<?php echo $row; ?>[]" id="arrUsers_<?php echo $row; ?>_<?php echo $user->USER_ID; ?>" value="<?php echo $user->USER_ID;?>" >
		<label for="arrUsers_<?php echo $row; ?>_<?php echo $user->USER_ID; ?>"><?php echo $user->USER_NAME.'('.$user->DESIGNATION.')';?>&nbsp;&nbsp;</label>
	<?php
	}
}
else
{
	echo "<font color='#FF0004'>Users Not Found..!! Please Add Users.</font>";
}
?>
