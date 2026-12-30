<?php
include 'pathDao.php';
require_once ("BaseDao.php");
require_once ($path."BL/DynamicTabCommonFuncManager.php");
class UserDao extends BaseDao
{
	private $dbConn;
	private $objDynamicTabCommonFuncManager;

	function __construct()
	{
		$this->objDynamicTabCommonFuncManager = new DynamicTabCommonFuncManager();
	}
	public function UpdateUsersPassword($arrData)
	{
		try		 
		{
			//echo "<pre>";print_r($arrData); die;
			$user_id=$arrData['intUserId'];
			$emailId=$arrData['strEmailId'];
			$newPassword=$arrData['enPassword'];
			$myKey=$arrData['myKey'];
			
			$checkEmailId="UPDATE users SET password='".$newPassword."',password_key='".$myKey."'
			WHERE ad_user_name='".$emailId."' AND user_id='".$user_id."'";
			$this->dbConn = parent::BeginTransaction();
			$intUpdatedId = parent::insert($checkEmailId, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			$intReturnId=$intUpdatedId;
			
			return $intReturnId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function ValidateUserLogin($arrUserData)
	{
		try		
		{
			
			$strQuery="SELECT user_id,user_name,user_type,designation_id,department_id,email,ad_user_name
			mobile,user_image,user_status,is_email_verified,created_on,updated_on,is_admin,
			[zone],[is_mandate_approve_sales]
			FROM users
			WHERE ad_user_name='".$arrUserData['strEmailId']."' AND user_id='".$arrUserData['intUserId']."' AND user_status='Active' ";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			$menuQuery="select  m.module_name
			from menu_user_rel mur
			LEFT JOIN modules m on m.modules_id=mur.modules_id
			where user_id='".$arrData[0]->USER_ID."'
			order by m.priority";
			$this->dbConn = parent::BeginTransaction();
			$arrMenuData = parent::executeQuery($menuQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			//echo '<pre>Aki'; print_r($menuQuery);
			//echo '<pre>Aki'; print_r($arrMenuData);die;
			if(ApexCount($arrData)>0 && ApexCount($arrMenuData)>0)
				$arrData["DEFAULT_DASH"]=$arrMenuData[0]->MODULE_NAME;
			else
				$arrData["DEFAULT_DASH"]="CRM";	
			
			return $arrData;
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	
	public function GetUserKeyD($arrUserData)
	{
		try		
		{
			$strQuery="SELECT user_id,password,password_key
			FROM users
			WHERE ad_user_name='".$arrUserData['strEmailId']."'";
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	
	public function GetUserKeyProject($arrUserData)
	{
		try		
		{
			$strQuery="SELECT project_user_id,user_password_key,user_password 
			FROM tbl_project_user
			WHERE user_email_id='".$arrUserData['strEmailId']."'"; 
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function ValidateUserLoginProject($arrUserData)
	{
		try		
		{
			
			 $strQuery="SELECT u.user_type,u.user_name,u.user_email_id,designation,u.user_mobile_no,u.user_status,u.is_email_verified,u.user_img,u.master_project_id,
			u.project_user_id ,m.project_name,m.project_logo_ext,m.master_state_id
			,project_start_date,project_end_date,number_of_active_inst_allowed,number_of_active_inst_added,
			number_of_active_inst_deleted,number_of_active_hw_allowed,number_of_active_hw_added,number_of_active_hw_deleted,
			is_hw_config_allowed,is_sw_config_allowed,lms_parent_institute_id
			FROM tbl_project_user u
			LEFT JOIN tbl_master_project m on m.master_project_id=u.master_project_id
			WHERE u.user_email_id='".$arrUserData['strEmailId']."' AND u.project_user_id='".$arrUserData['projectUserId']."' AND u.user_status='Active' ";
			//echo '<pre>'; print_r($strQuery); die;
			
			
			
			
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
		
			
			return $arrData;
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	
	
	
	//////////////////////////////////////login school user
	public function LoginInstituteUsers($arrUserData)
	{
		try		
		{
			
			
			$strQuery="SELECT u.project_institute_user_id,u.master_project_id,u.project_institute_id,u.user_type,u.user_name,u.designation
			,u.user_email_id,u.user_mobile_no,u.user_status,u.user_img,u.is_email_verified,i.institute_name,i.master_state_id,i.master_district_id,
			i.lms_institute_id
			FROM tbl_project_institute_user u
			LEFT JOIN tbl_project_institute i on i.project_institute_id=u.project_institute_id
			WHERE u.user_email_id='".$arrUserData['strEmailId']."' 
			AND u.project_institute_user_id='".$arrUserData['project_institute_user_id']."' AND u.user_status='Active' ";
			
			//echo $strQuery; die;
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	
	public function GetUserKeyInstituteD($arrUserData)
	{
		try		
		{
			$strQuery="SELECT project_institute_user_id,user_password_key,user_password 
			FROM tbl_project_institute_user
			WHERE user_email_id='".$arrUserData['strEmailId']."'"; 
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}



	//////////////////////////////////////login Vendor
	public function LoginVendorUsers($arrUserData)
	{
		try		
		{
			
			
			 $strQuery="SELECT service_vendor_id,company_name,address,pin_code,phone_number,email_id,contact_person_name,vendor_status
			FROM tbl_service_vendor
			WHERE email_id='".$arrUserData['strEmailId']."' AND service_vendor_id='".$arrUserData['service_vendor_id']."' AND vendor_status='Active' ";
			
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	
	public function GetUserKeyVendorD($arrUserData)
	{
		try		 
		{
			$strQuery="SELECT service_vendor_id,vendor_password as user_password ,vendor_password_key  as user_password_key
			FROM tbl_service_vendor
			WHERE email_id='".$arrUserData['strEmailId']."'"; 
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}

		
	public function changePassword($arrChangePass)
	{
		try		 
		{
			$current_password=$arrChangePass['current_password'];
			$newPassword=$arrChangePass['newPassword'];
			$confirm_password=$arrChangePass['confirm_password'];
			$user_id=$arrChangePass['user_id'];
			$loginType=$arrChangePass['loginType'];
			$email_id=$arrChangePass['email_id'];
			$enPassword=$arrChangePass['enPassword'];
			$myKey=$arrChangePass['myKey'];
			
			
			$msg='error';
			$arrCheckData=array();
			if($arrChangePass['loginType']=='MASTER')
			{
				$checkOldPassword="SELECT `user_password`,`user_password_key`
				FROM `tbl_master_user` 
				WHERE `user_email_id`='".$email_id."' AND `master_user_id`='".$user_id."'";
				$this->dbConn = parent::BeginTransaction();
				$arrCheckData = parent::executeQuery($checkOldPassword, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if(ApexCount($arrCheckData)>0)
				{
					 $encryptPassOld=$this->objDynamicTabCommonFuncManager->DecryptPassword($arrCheckData[0]->USER_PASSWORD,$arrCheckData[0]->USER_PASSWORD_KEY);	
				
					if($encryptPassOld==$current_password)
					{
						$updatePassword="UPDATE tbl_master_user SET 
						user_password='".$enPassword."', 
						user_password_key='".$myKey."'
						WHERE `user_email_id`='".$email_id."' AND `master_user_id`='".$user_id."'";
						$this->dbConn = parent::BeginTransaction();
						$update = parent::insert($updatePassword, false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
						$msg='Success';
					}
					else
					{
						$msg='OldPassNotMatch';
					}
					
				}
			}
			elseif($arrChangePass['loginType']=='PROJECT')
			{
				$checkOldPassword="SELECT `user_password`,`user_password_key`
				FROM `tbl_project_user` 
				WHERE `user_email_id`='".$email_id."' AND `project_user_id`='".$user_id."'";
				$this->dbConn = parent::BeginTransaction();
				$arrCheckData = parent::executeQuery($checkOldPassword, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if(ApexCount($arrCheckData)>0)
				{
					 $encryptPassOld=$this->objDynamicTabCommonFuncManager->DecryptPassword($arrCheckData[0]->USER_PASSWORD,$arrCheckData[0]->USER_PASSWORD_KEY);	
				
					if($encryptPassOld==$current_password)
					{
						$updatePassword="UPDATE  tbl_project_user SET 
						user_password='".$enPassword."', 
						user_password_key='".$myKey."'
						WHERE `user_email_id`='".$email_id."' AND `project_user_id`='".$user_id."'";
						$this->dbConn = parent::BeginTransaction();
						$update = parent::insert($updatePassword, false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
						$msg='Success';
					}
					else
					{
						$msg='OldPassNotMatch';
					}
					
				}
			}
			elseif($arrChangePass['loginType']=='INSTITUTE')
			{
				$checkOldPassword="SELECT `user_password`,`user_password_key`
				FROM `tbl_project_institute_user` 
				WHERE `user_email_id`='".$email_id."' AND `project_institute_user_id`='".$user_id."'";
				echo '<pre>dsvsddsv'; print_r($checkOldPassword); 
				$this->dbConn = parent::BeginTransaction();
				$arrCheckData = parent::executeQuery($checkOldPassword, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if(ApexCount($arrCheckData)>0)
				{
					 $encryptPassOld=$this->objDynamicTabCommonFuncManager->DecryptPassword($arrCheckData[0]->USER_PASSWORD,$arrCheckData[0]->USER_PASSWORD_KEY);	
				
					if($encryptPassOld==$current_password)
					{
						$updatePassword="UPDATE tbl_project_institute_user SET 
						user_password='".$enPassword."', 
						user_password_key='".$myKey."'
						WHERE `user_email_id`='".$email_id."' AND `project_institute_user_id`='".$user_id."'";
						echo '<pre>dsvsddsv'; print_r($updatePassword); 
						$this->dbConn = parent::BeginTransaction();
						$update = parent::insert($updatePassword, false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
						$msg='Success';
					}
					else
					{
						$msg='OldPassNotMatch';
					}
					
				}
				
				
			}
			elseif($arrChangePass['loginType']=='SERVICE_PROVIDER')
			{
				$checkOldPassword="SELECT vendor_password,vendor_password_key
				FROM tbl_service_vendor
				WHERE email_id='".$email_id."' AND service_vendor_id='".$user_id."' ";
				$this->dbConn = parent::BeginTransaction();
				$arrCheckData = parent::executeQuery($checkOldPassword, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if(ApexCount($arrCheckData)>0)
				{
					 $encryptPassOld=$this->objDynamicTabCommonFuncManager->DecryptPassword($arrCheckData[0]->VENDOR_PASSWORD,$arrCheckData[0]->VENDOR_PASSWORD_KEY);	
					if($encryptPassOld==$current_password)
					{
						$updatePassword="UPDATE  tbl_service_vendor SET 
						vendor_password='".$enPassword."', 
						vendor_password_key='".$myKey."'
						WHERE `email_id`='".$email_id."' AND `service_vendor_id`='".$user_id."'";
						$this->dbConn = parent::BeginTransaction();
						$update = parent::insert($updatePassword, false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
						$msg='Success';
					}
					else
					{
						$msg='OldPassNotMatch';
					}
					
				}
			}	
			
			return $msg;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function changeProfiles($arrChangeProfile)
	{
		try		 
		{
			$user_name=$arrChangeProfile['user_name'];
			$user_mobile=$arrChangeProfile['user_mobile'];
			$company_name=$arrChangeProfile['company_name'];
			$company_address=$arrChangeProfile['company_address'];
			$user_mobile=$arrChangeProfile['user_mobile'];
			$user_id=$arrChangeProfile['user_id'];
			$loginType=$arrChangeProfile['loginType'];
			$user_image_ext=$arrChangeProfile['user_image_ext'];
			$user_image_ext_dir=$arrChangeProfile['user_image_ext_dir'];
			$pin_code=$arrChangeProfile['pin_code'];
			
			
			$msg='error';
			if($arrChangeProfile['loginType']=='MASTER')
			{
		
				$updatePassword="UPDATE tbl_master_user SET 
				user_name='".$user_name."', 
				user_mobile_no='".$user_mobile."',
				user_img='".$user_image_ext."'
				WHERE `master_user_id`='".$user_id."'";
				
				//echo '<pre>'; print_r($updatePassword);die;
				$this->dbConn = parent::BeginTransaction();
				$update = parent::insert($updatePassword, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				$path=USER_MASTER_IMG.$user_id.'.'.$user_image_ext;
				move_uploaded_file($user_image_ext_dir,$path);
				$msg='Success';
					
			}
			elseif($arrChangeProfile['loginType']=='PROJECT')
			{
				$updatePassword="UPDATE tbl_project_user SET 
				user_name='".$user_name."', 
				user_mobile_no='".$user_mobile."',
				user_img='".$user_image_ext."'
				WHERE `project_user_id`='".$user_id."'";
				$this->dbConn = parent::BeginTransaction();
				$update = parent::insert($updatePassword, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				$msg='Success';
				
				
				
				$path=USER_PROJECT_IMG.$user_id.'.'.$user_image_ext;
				move_uploaded_file($user_image_ext_dir,$path);
			}
			elseif($arrChangeProfile['loginType']=='INSTITUTE')
			{
				$updatePassword="UPDATE tbl_project_institute_user SET 
				user_name='".$user_name."', 
				user_mobile_no='".$user_mobile."',
				user_img='".$user_image_ext."'
				WHERE `project_institute_user_id`='".$user_id."'";
				
				$this->dbConn = parent::BeginTransaction();
				$update = parent::insert($updatePassword, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				$path=INS_USER_IMG.$user_id.'.'.$user_image_ext;
				move_uploaded_file($user_image_ext_dir,$path);
				$msg='Success';				
				
			}
			elseif($arrChangeProfile['loginType']=='SERVICE_PROVIDER')
			{
				$updatePassword="UPDATE  tbl_service_vendor SET 
				company_name='".$company_name."', 
				address='".$company_address."',
				pin_code='".$pin_code."', 
				phone_number='".$user_mobile."', 
				contact_person_name='".$user_name."'
				WHERE  `service_vendor_id`='".$user_id."'";
				$this->dbConn = parent::BeginTransaction();
				$update = parent::insert($updatePassword, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				$msg='Success';
				
			}	
			
			return $msg;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}

	public function CheckUserEmailId($arrData)
	{
		try		 
		{
			$emailId=$arrData['emailId'];
			$userType=$arrData['userType'];
			$userId=$arrData['userId'];
			$oldEmailId=$arrData['oldEmailId'];

			$strReturnMsg='YesEmail';
			
			if($userId=='')
			{
				$checkEmailId="SELECT COUNT(user_id) AS TOT FROM users 
				WHERE email='".$emailId."' ";
				$this->dbConn = parent::BeginTransaction();
				$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if($arrCheckEmailData[0]->TOT==0)
				{
					$strReturnMsg='NoEmail';
				}
			}
			else
			{
				if($emailId!=$oldEmailId)
				{
					$checkEmailId="SELECT COUNT(user_id) AS TOT FROM users 
					WHERE email='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
					if($arrCheckEmailData[0]->TOT==0)
					{
						$strReturnMsg='NoEmail';
					}
						
				}
				elseif($emailId==$oldEmailId)
				{
					$strReturnMsg='NoEmail';
				}
				
			}
	
			
			return $strReturnMsg;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function CheckUsersForForgetPassword($arrSearch)
	{
		try		 
		{
			$emailId=$arrSearch['userName'];
			$userType=$arrSearch['flag'];
			$otp=$arrSearch['otp'];

			if($emailId!='')
			{
				if($userType=='Master')
				{
					$checkEmailId="SELECT master_user_id as user_id,user_type,user_name,user_email_id,user_mobile_no,user_status 
					FROM tbl_master_user
					WHERE user_email_id='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
					if(ApexCount($arrCheckEmailData)>0)
					{
						$strUpOTPQuery = "UPDATE tbl_master_user SET password_changed_otp='".$otp."' WHERE master_user_id='".$arrCheckEmailData[0]->USER_ID."'"; 
						$this->dbConn = parent::BeginTransaction();
						$intUserId = parent::insert($strUpOTPQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
					}
					
				}
				if($userType=='ProjectUser')
				{
					$checkEmailId="SELECT project_user_id as user_id,user_type,user_name,user_email_id,user_mobile_no,user_status 
					FROM tbl_project_user
					WHERE user_email_id='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
					if(ApexCount($arrCheckEmailData)>0)
					{
						$strUpOTPQuery = "UPDATE tbl_project_user SET password_changed_otp='".$otp."' WHERE project_user_id='".$arrCheckEmailData[0]->USER_ID."'"; 
						$this->dbConn = parent::BeginTransaction();
						$intUserId = parent::insert($strUpOTPQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
					}
				}
	
				if($userType=='InstituteUser')
				{
					$checkEmailId="SELECT project_institute_user_id as user_id,user_type,user_name,user_email_id,user_mobile_no,user_status 
					FROM tbl_project_institute_user
					WHERE user_email_id='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);

					if(ApexCount($arrCheckEmailData)>0)
					{
						$strUpOTPQuery = "UPDATE tbl_project_institute_user SET password_changed_otp='".$otp."' WHERE project_institute_user_id='".$arrCheckEmailData[0]->USER_ID."'"; 
						$this->dbConn = parent::BeginTransaction();
						$intUserId = parent::insert($strUpOTPQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
					}
				}
				if($userType=='ServiceProvider')
				{
					$checkEmailId="SELECT service_vendor_id as user_id,vendor_type as user_type,email_id as user_email_id,phone_number as user_mobile_no,vendor_status as user_status 
					FROM tbl_service_vendor
					WHERE email_id='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);

					if(ApexCount($arrCheckEmailData)>0)
					{
						$strUpOTPQuery = "UPDATE tbl_service_vendor SET password_changed_otp='".$otp."' WHERE service_vendor_id='".$arrCheckEmailData[0]->USER_ID."'"; 
						$this->dbConn = parent::BeginTransaction();
						$intUserId = parent::insert($strUpOTPQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
					}
				}
			}
				
			return $arrCheckEmailData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function GetUserOTPDataForVerification($arrSearch)
	{
		try		 
		{
			$emailId=$arrSearch['strUserName'];
			$userType=$arrSearch['flag'];

			if($emailId!='')
			{
				if($userType=='Master')
				{
					$checkEmailId="SELECT master_user_id as user_id,user_type,user_name,user_email_id,user_mobile_no,user_status,password_changed_otp
					FROM tbl_master_user
					WHERE user_email_id='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
				}
				if($userType=='ProjectUser')
				{
					$checkEmailId="SELECT project_user_id as user_id,user_type,user_name,user_email_id,user_mobile_no,user_status,password_changed_otp
					FROM tbl_project_user
					WHERE user_email_id='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
				}
	
				if($userType=='InstituteUser')
				{
					$checkEmailId="SELECT project_institute_user_id as user_id,user_type,user_name,user_email_id,user_mobile_no,user_status,
					password_changed_otp
					FROM tbl_project_institute_user
					WHERE user_email_id='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);

				}
				if($userType=='ServiceProvider')
				{
					$checkEmailId="SELECT service_vendor_id as user_id,vendor_type as user_type,email_id as user_email_id,phone_number as user_mobile_no,
					vendor_status as user_status,password_changed_otp
					FROM tbl_service_vendor
					WHERE email_id='".$emailId."' ";
					$this->dbConn = parent::BeginTransaction();
					$arrCheckEmailData = parent::executeQuery($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);

				}
			}
				
			return $arrCheckEmailData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	public function UpdateUsersPasswordFromForgetPassword($arrData)
	{
		try		 
		{
			//echo "<pre>";print_r($arrData); die;
			$user_id=$arrData['intUserId'];
			$userType=$arrData['flag'];
			$emailId=$arrData['strUserName'];
			$newPassword=$arrData['enPassword'];
			$myKey=$arrData['myKey'];
			
			$intReturnId='';
			if($emailId!='' && $newPassword!='' && $user_id>0)
			{
				if($userType=='Master')
				{
					$checkEmailId="UPDATE tbl_master_user SET user_password='".$newPassword."',user_password_key='".$myKey."'
					WHERE user_email_id='".$emailId."' AND master_user_id='".$user_id."'";
					$this->dbConn = parent::BeginTransaction();
					$intUpdatedId = parent::insert($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
					$intReturnId=$intUpdatedId;
					
				}
				if($userType=='ProjectUser')
				{
					$checkEmailId="UPDATE tbl_project_user SET user_password='".$newPassword."',user_password_key='".$myKey."'
					WHERE user_email_id='".$emailId."' AND project_user_id='".$user_id."' ";
					$this->dbConn = parent::BeginTransaction();
					$intUpdatedId = parent::insert($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);

					$intReturnId=$intUpdatedId;
				}
	
				if($userType=='InstituteUser')
				{
					$checkEmailId="UPDATE tbl_project_institute_user SET user_password='".$newPassword."',user_password_key='".$myKey."'
					WHERE user_email_id='".$emailId."' AND project_institute_user_id='".$user_id."' ";
					$this->dbConn = parent::BeginTransaction();
					$intUpdatedId = parent::insert($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);

					$intReturnId=$intUpdatedId;
				}
				if($userType=='ServiceProvider')
				{
					$checkEmailId="UPDATE tbl_service_vendor SET SET vendor_password='".$newPassword."',vendor_password_key='".$myKey."'
					WHERE email_id='".$emailId."' AND service_vendor_id='".$user_id."' ";
					$this->dbConn = parent::BeginTransaction();
					$intUpdatedId = parent::insert($checkEmailId, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);

					$intReturnId=$intUpdatedId;
				}
			}
			
			return $intReturnId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function InsertAccessTrackLogData($insertArray)
	{
		try		 
		{
			//echo "<pre>";print_r($arrData); die;
				if($insertArray['USER_ID']>0 && $insertArray['USER_EMAIL_ID']!='')
				{
					$strQuery="INSERT INTO `tbl_access_track_log` 
					(`login_type`,
					`user_id`,
					`user_email_id`,
					`access_time`,
					`logout_time`,
					`session_id`,
					`is_session_destroy`)
					VALUES(
					'".$insertArray['LOGIN_TYPE']."',
					'".$insertArray['USER_ID']."',
					'".$insertArray['USER_EMAIL_ID']."',
					'".$insertArray['ACCESS_TIME']."',
					'',
					'".$insertArray['SESSION_ID']."',
					'No'
					)";
					//echo "<pre>";print_r($strQuery); 
					$this->dbConn = parent::BeginTransaction();
					$intId = parent::insert($strQuery, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
				}
				return 	true;			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function UpdateAccessTrackLog($intUserId, $strUserEmailId)
	{
		try		
		{	

			 $strQuery="UPDATE tbl_access_track_log SET logout_time= '".date('Y-m-d h:i:s')."' ,is_session_destroy='Yes'
			WHERE user_id = '".$intUserId."' 
			AND  (logout_time ='0000-00-00 00:00:00' OR logout_time IS NULL) AND user_email_id = '".$strUserEmailId."'  ";
			
			$this->dbConn = parent::BeginTransaction();
			$intLoginId = parent::insert($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intLoginId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function GetDuplicateDataByEmailId($arrSrch)
	{
		try		
		{	
		
		

			if($_SESSION['LOGIN_TYPE']=='SERVICE_PROVIDER')
			{
				$strQuery="SELECT `company_name` AS USER_NAME,`phone_number` AS USER_MOBILE_NO
				FROM tbl_service_vendor 
				WHERE service_vendor_id!='".$_SESSION['SERVICE_VENDOR_ID']."' AND email_id='".$arrSrch['user_email_id']."'";
			}
			elseif($_SESSION['LOGIN_TYPE']=='MASTER')
			{
				$strQuery="SELECT `user_name`,`user_mobile_no`
				FROM tbl_master_user 
				WHERE master_user_id!='".$_SESSION['MASTER_USER_ID']."' AND user_email_id='".$arrSrch['user_email_id']."'";
			}
			elseif($_SESSION['LOGIN_TYPE']=='PROJECT')
			{
				$strQuery="SELECT `user_name`,`user_mobile_no`
				FROM tbl_project_user 
				WHERE project_user_id!='".$_SESSION['PROJECT_USER_ID']."' AND user_email_id='".$arrSrch['user_email_id']."'";
			}
			elseif($_SESSION['LOGIN_TYPE']=='INSTITUTE')
			{
				$strQuery="SELECT `user_name`,`user_mobile_no` 
				FROM tbl_project_institute_user
				WHERE project_institute_user_id!='".$_SESSION['PROJECT_INSTITUTE_USER_ID']."' AND user_email_id='".$arrSrch['user_email_id']."'";
			}

			//echo  $strQuery; 
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}

	public function UpdateEmailIdVerification($arrUpdateData)
	{
		try		
		{	

			if($_SESSION['LOGIN_TYPE']=='SERVICE_PROVIDER')
			{
				$strQuery="UPDATE  tbl_service_vendor SET
				email_id='".$arrUpdateData['user_email_id']."',
				is_email_verified='".$arrUpdateData['email_id_verify']."'
				WHERE service_vendor_id='".$_SESSION['SERVICE_VENDOR_ID']."' ";
			}
			elseif($_SESSION['LOGIN_TYPE']=='MASTER')
			{
				$strQuery="UPDATE tbl_master_user SET
				user_email_id='".$arrUpdateData['user_email_id']."',
				is_email_verified='".$arrUpdateData['email_id_verify']."'
				WHERE master_user_id='".$_SESSION['MASTER_USER_ID']."' ";
			}
			elseif($_SESSION['LOGIN_TYPE']=='PROJECT')
			{
				$strQuery="UPDATE tbl_project_user  SET
				user_email_id='".$arrUpdateData['user_email_id']."',
				is_email_verified='".$arrUpdateData['email_id_verify']."'
				WHERE project_user_id='".$_SESSION['PROJECT_USER_ID']."' ";
			}
			elseif($_SESSION['LOGIN_TYPE']=='INSTITUTE')
			{
				$strQuery="UPDATE tbl_project_institute_user SET
				user_email_id='".$arrUpdateData['user_email_id']."',
				is_email_verified='".$arrUpdateData['email_id_verify']."'
				WHERE project_institute_user_id='".$_SESSION['PROJECT_INSTITUTE_USER_ID']."' ";
			}

			//echo  $strQuery; die;
			$this->dbConn = parent::BeginTransaction();
			$intId = parent::execute($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $intId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}

	public function GetInsEmpDataByInsId($arrEmpSrchData)
	{
		try		 
		{	
			
			$strStatus=$arrEmpSrchData['strStatus'];
			
			$strUserStautsWhereClause='';
			if($strStatus!='')
				$strUserStautsWhereClause= " AND user_status='".$strStatus."' ";
		
			$strQuery="SELECT *
			FROM users 
			WHERE user_id>0 ".$strUserStautsWhereClause."
			order By user_name ";
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	public function GetCRMHomeData($arrSrch)
	{
		try		
		{
		
			$this->dbConn = parent::BeginTransaction();
			//echo '<pre>'; print_r($arrSrch); die;
			$intUserId=$arrSrch['intUserId'];
			
			if($intUserId>0)
			{
							
				$strTotalDBQuery="SELECT count(contract_id) as tot_count,status
				FROM contract WHERE contract_id>0
				GROUP BY status";	
				
				$arrTotalDB=parent::executeQuery($strTotalDBQuery, false,$this->dbConn);
				
				$arrDBCount=array();
				foreach($arrTotalDB as $data)
				{
					$arrDBCount[$data->STATUS]=$data->TOT_COUNT;	
				}
				
				if($_SESSION['USER_TYPE']=="Employee")
				{
					$strUserIdWhereClause=" AND responsible_person_ids='".$_SESSION['USER_ID']."' ";
				}
				
				$strLast6MonthQuery = "SELECT distinct a.*,b.name AS division_name,c.name AS nature_of_contract_name,d.company_name 
				FROM contract a 
				LEFT JOIN division b ON a.division=b.division_id 
				LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id 
				LEFT JOIN company d on a.company_id=d.company_id 
				LEFT JOIN contract_matrix e on e.contract_id=a.contract_id 
				WHERE a.contract_id>0 AND a.status='Approved'
				AND (CONVERT(VARCHAR,a.end_date, 23) BETWEEN '".date('Y-m-d')."' AND '".date('Y-m-d',(strtotime ( '+6 month' , strtotime ( date('Y-m-d')) ) ))."')
				".$strUserIdWhereClause;
				
				$arrLast6Month = parent::executeQuery($strLast6MonthQuery,false,$this->dbConn);
				
				$arrLast6MonthData=array();
				if(ApexCount($arrLast6Month)>0)
				{
					foreach($arrLast6Month as $data)
					{
						$arrLast6MonthData[$data->DIVISION."@_@".$data->DIVISION_NAME][$data->CONTRACT_ID]=$data;
					}
				}
				
				$strTodoQuery = "SELECT distinct a.*,b.name AS division_name,c.name AS nature_of_contract_name,d.company_name 
				FROM contract a 
				LEFT JOIN division b ON a.division=b.division_id 
				LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id 
				LEFT JOIN company d on a.company_id=d.company_id 
				LEFT JOIN contract_matrix e on e.contract_id=a.contract_id 
				WHERE a.contract_id>0 AND a.status='Under-Review' AND e.status='0'
				".$strUserIdWhereClause;
				
				$arrTodo= parent::executeQuery($strTodoQuery,false,$this->dbConn);
				
				if(ApexCount($arrTodo)>0)
				{
					$arrContract=array();
					$arrNextStep=array();
					foreach($arrTodo as $data)
					{
						$arrContract[$data->DIVISION."@_@".$data->DIVISION_NAME][$data->CONTRACT_ID]=$data;
						
						$strNextStep="SELECT TOP 1 b.user_id,b.user_name,b.user_type,c.name as dept_name,a.contract_matrix_id
						FROM contract_matrix a
						LEFT JOIN users b ON b.user_id IN(a.responsible_person_ids)
						LEFT JOIN department c ON a.department_id=c.department_id
						WHERE a.status='0' AND a.contract_id='".$data->CONTRACT_ID."'
						ORDER BY a.order_no ASC";
						
						$arrNextData = parent::executeQuery($strNextStep,false,$this->dbConn);
						
						if(ApexCount($arrNextData)>0)
						{
							$arrNextStep[$data->CONTRACT_ID]=$arrNextData[0];
						}
					}
					
					$arrTodoData=array("arrContract"=>$arrContract,"arrNextStep"=>$arrNextStep);
				}
				
				$strDivisionQuery="SELECT division_id,name,nature FROM division";
				
				$arrDivisions= parent::executeQuery($strDivisionQuery,false,$this->dbConn);
				
				$arrOverallWise=array();
				if(ApexCount($arrDivisions)>0)
				{
					$arrDivisionNatureWise=array();
					$arrDivisionStatusWise=array();
					foreach($arrDivisions as $division)
					{
						$strDivisionNatureWise="SELECT COUNT(CASE WHEN a.status='Draft' THEN 1 END) AS tot_draft,
						COUNT(CASE WHEN a.status='Under-Review' THEN 1 END) AS tot_ur,
						COUNT(CASE WHEN a.status='Approved' THEN 1 END) AS tot_approve,
						COUNT(CASE WHEN a.status='Rejected' THEN 1 END) AS tot_reject,
						c.nature_of_contract_id,c.name
						FROM contract a 
						LEFT JOIN division b ON a.division=b.division_id 
						LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id 
						LEFT JOIN company d on a.company_id=d.company_id 
						WHERE a.contract_id>0 AND b.division_id='".$division->DIVISION_ID."'
						GROUP BY c.nature_of_contract_id,c.name";
						
						$arrDivisionNatureWise[$division->DIVISION_ID."@_@".$division->NAME]= parent::executeQuery($strDivisionNatureWise,false,$this->dbConn);
						$strDivisionStatusWise="SELECT sum(a.value_per_anum) as value_per_anum,
						sum(a.total_contract_value) as total_contract_value,c.division_id,c.name
						FROM contract a 
						LEFT JOIN division b ON a.division=b.division_id 
						LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id 
						LEFT JOIN company d on a.company_id=d.company_id 
						WHERE a.contract_id>0 AND a.status='Approved' AND b.division_id='".$division->DIVISION_ID."'
						GROUP BY c.division_id,c.name";
						
						$arrDivisionStatusWise[$division->DIVISION_ID."@_@".$division->NAME]= parent::executeQuery($strDivisionStatusWise,false,$this->dbConn);
					}
				}
				
				$strDivisionNatureWise="SELECT COUNT(CASE WHEN a.status='Draft' THEN 1 END) AS tot_draft,
				COUNT(CASE WHEN a.status='Under-Review' THEN 1 END) AS tot_ur,
				COUNT(CASE WHEN a.status='Approved' THEN 1 END) AS tot_approve,
				COUNT(CASE WHEN a.status='Rejected' THEN 1 END) AS tot_reject,
				b.division_id,b.name
				FROM contract a
				LEFT JOIN division b ON a.division=b.division_id 
				LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id 
				LEFT JOIN company d on a.company_id=d.company_id 
				WHERE a.contract_id>0 
				GROUP BY b.division_id,b.name";
				
				$arrOverallWise['Division']= parent::executeQuery($strDivisionNatureWise,false,$this->dbConn);
				
				$strDivisionAmtWise="SELECT sum(a.value_per_anum) as value_per_anum,
				sum(a.total_contract_value) as total_contract_value,b.division_id,b.name
				FROM contract a 
				LEFT JOIN division b ON a.division=b.division_id 
				LEFT JOIN nature_of_contract c ON a.nature_of_contract=c.nature_of_contract_id 
				LEFT JOIN company d on a.company_id=d.company_id 
				WHERE a.contract_id>0 AND a.status='Approved'
				GROUP BY b.division_id,b.name";
				
				$arrOverallWise['Amt']= parent::executeQuery($strDivisionAmtWise,false,$this->dbConn);
				//echo "<pre>";print_r($arrDivisions); die;
			}
			
			parent::EndTransaction($this->dbConn);
			
			return array($arrDBCount,$arrLast6MonthData,$arrTodoData,$arrDivisions,$arrDivisionNatureWise,$arrDivisionStatusWise,$arrOverallWise);
			
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}
	
	
	public function GetApprovalList($arrSrch)
	{
		try		 
		{	
			
			$arrData=array();
			if($_SESSION['ZONE']!='')
			{
				$strQuery="SELECT u.*,d.name,d.is_mandatory_sales_approve,a.remarks,a.sales_approve_id,a.user_id as approval_person_id,a.approve_status,a.updated_on as status_update_date
				from [users] u
				left join designation d on d.designation_id=u.designation_id
				left join tbl_sales_approve a on a.user_id=u.user_id and a.sales_enquiry_id='".$arrSrch['intEnquirySalesId']."'
				where (d.is_mandatory_sales_approve='Yes' OR (u.is_mandate_approve_sales='Yes' AND [zone]='".$_SESSION['ZONE']."'))";

				//echo "<pre>"; print_r($strQuery);
				$this->dbConn = parent::BeginTransaction();
				$arrData = parent::executeQuery($strQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			return $arrData;

			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae );
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}
	}

}
?>	


