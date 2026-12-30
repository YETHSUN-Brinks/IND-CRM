<?php
include 'pathDao.php';
require_once ("BaseDao.php");
require_once ($path."BL/DynamicTabCommonFuncManager.php");
class MasterDao extends BaseDao
{
	private $dbConn;
	private $objDynamicTabCommonFuncManager;

	function __construct()
	{
		$this->objDynamicTabCommonFuncManager = new DynamicTabCommonFuncManager();
	}
	public function GetDivisionDetailsBySearch($arrSearch)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			
			if($arrSearch['strDivisionName']!='')
			{
				$strDeptNameWhereClause=" AND name LIKE '%".$arrSearch['strDivisionName']."%' ";
			}
			if($arrSearch['intDivisionId']!='')
			{
				$strDeptIdWhereClause=" AND division_id='".$arrSearch['intDivisionId']."' ";
			}
			if($arrSearch['strContractFor']!='')
			{
				$strContractForWhereClause=" AND CONVERT(VARCHAR(MAX), nature)='".$arrSearch['strContractFor']."' ";
			}
			
			$strQuery="SELECT * FROM division
			WHERE division_id>0 ".$strDeptNameWhereClause.$strDeptIdWhereClause.$strContractForWhereClause;
			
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
	public function InsertUpdateDepartments($arrInsertUpdate)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrInsertUpdate); die;
			if($arrInsertUpdate['intDeptId']!='' && $arrInsertUpdate['intDeptId']>0)
			{
				$strQuery="UPDATE department SET
				name='".$arrInsertUpdate['strDeptName']."',
				updated_on='".date('Y-m-d h:i:s')."'
				WHERE department_id='".$arrInsertUpdate['intDeptId']."' ";
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::execute($strQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
			}
			else
			{
				$strQuery="INSERT INTO department(name,created_on,updated_on)VALUES
				('".$arrInsertUpdate['strDeptName']."','".date('Y-m-d h:i:s')."','".date('Y-m-d h:i:s')."')";
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::insert($strQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}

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
	public function GetDepartmentDetailsBySearch($arrSearch)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			
			if($arrSearch['strDeptName']!='')
			{
				$strDeptNameWhereClause=" AND name LIKE '%".$arrSearch['strDeptName']."%' ";
			}
			
			if($arrSearch['intDeptId']!='')
			{
				$strDeptIdWhereClause=" AND department_id='".$arrSearch['intDeptId']."' ";
			}
			elseif($_SESSION['DEPARTMENT_ID']!='' && $_SESSION['USER_TYPE']=="Employee" && $arrSearch['flag']!='All')
			{
				$strDeptIdWhereClause=" AND department_id='".$_SESSION['DEPARTMENT_ID']."' ";
			}
			
			$strQuery="SELECT * FROM department
			WHERE department_id>0 ".$strDeptNameWhereClause.$strDeptIdWhereClause;
			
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
	public function DeleteDepartmentByIds($arrDelete)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			$msg="Error";
			
			$strCheckQuery="SELECT count(department_id) as TOT_COUNT FROM users
			WHERE department_id='".$arrDelete['intDeptId']."' ";
			
			$this->dbConn = parent::BeginTransaction();
			$arrCheckData = parent::executeQuery($strCheckQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			//master_matrix
			if($arrCheckData[0]->TOT_COUNT>0)
			{
				$msg="Used";
				return $msg;
			}
			else
			{
				$strCheckQuery2="SELECT count(department_id) as TOT_COUNT FROM master_matrix
				WHERE department_id='".$arrDelete['intDeptId']."' ";
				
				$this->dbConn = parent::BeginTransaction();
				$arrCheckData2 = parent::executeQuery($strCheckQuery2, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if($arrChecarrCheckData2kData[0]->TOT_COUNT>0)
				{
					$msg="Used";
					return $msg;
				}
				else
				{
					$strDeleteQuery="DELETE FROM department WHERE department_id='".$arrDelete['intDeptId']."'";
					
					$this->dbConn = parent::BeginTransaction();
					$arrDeleteData = parent::checkDelete($strDeleteQuery, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					
					$msg="Success";
					return $msg;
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
	public function InsertUpdateDesignations($arrInsertUpdate)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrInsertUpdate); die;
			if($arrInsertUpdate['intDesignationId']!='' && $arrInsertUpdate['intDesignationId']>0)
			{
				$strQuery="UPDATE designation SET
				name='".$arrInsertUpdate['strDesignationName']."',
				updated_on='".date('Y-m-d h:i:s')."',
				is_mandatory_sales_approve='".$arrInsertUpdate['strSalesApprove']."'
				WHERE designation_id='".$arrInsertUpdate['intDesignationId']."' ";
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::execute($strQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
			}
			else
			{
				$strQuery="INSERT INTO designation(name,created_on,updated_on,is_mandatory_sales_approve)VALUES
				('".$arrInsertUpdate['strDesignationName']."','".date('Y-m-d h:i:s')."','".date('Y-m-d h:i:s')."','".$arrInsertUpdate['strSalesApprove']."')";
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::insert($strQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}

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
	public function GetDesignationDetailsBySearch($arrSearch)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			
			if($arrSearch['strDesignationName']!='')
			{
				$strDeptNameWhereClause=" AND name LIKE '%".$arrSearch['strDesignationName']."%' ";
			}
			if($arrSearch['intDesignationId']!='')
			{
				$strDeptIdWhereClause=" AND designation_id='".$arrSearch['intDesignationId']."' ";
			}
			
			$strQuery="SELECT * FROM designation
			WHERE designation_id>0 ".$strDeptNameWhereClause.$strDeptIdWhereClause;
			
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
	public function DeleteDesignationByIds($arrDelete)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			$msg="Error";
			
			$strCheckQuery="SELECT count(designation_id) as TOT_COUNT FROM users
			WHERE designation_id='".$arrDelete['intDesignationId']."' ";
			
			$this->dbConn = parent::BeginTransaction();
			$arrCheckData = parent::executeQuery($strCheckQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			//master_matrix
			if($arrCheckData[0]->TOT_COUNT>0)
			{
				$msg="Used";
				return $msg;
			}
			else
			{
				$strDeleteQuery="DELETE FROM designation WHERE designation_id='".$arrDelete['intDesignationId']."'";
				
				$this->dbConn = parent::BeginTransaction();
				$arrDeleteData = parent::checkDelete($strDeleteQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				$msg="Success";
				return $msg;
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
	public function GetDivisionData($arrSearch)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			
			$strQuery="SELECT * FROM division
			WHERE division_id>0 ";
			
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
	public function GetMasterMenuModuleBtnData($arrSwHwTrackSrch)
	{
		try
		{
			$strQuery="SELECT mm.modules_id,mm.module_name,menu_name,menu_id 
			FROM modules mm LEFT JOIN menu menu ON menu.module_id=mm.modules_id 
			WHERE mm.modules_id>0 ORDER BY mm.priority, menu.priority";
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			$arrModuleMenuData=array();
			if(ApexCount($arrData)>0)
			{
				foreach($arrData as $val)
				{
					if($val->MENU_ID!=NULL && $val->MENU_ID!='' && $val->MENU_ID>0)
					{
						$arrModuleMenuData[$val->MODULES_ID.'@_@'.$val->MODULE_NAME][]=$val;
					}
				}
			}
			
			$strBtnQuery = "SELECT * FROM master_button WHERE button_id>0";
			$this->dbConn = parent::BeginTransaction();
			$arrBtnData = parent::executeQuery($strBtnQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			
			return array('arrModuleMenuData'=>$arrModuleMenuData,'arrBtnData'=>$arrBtnData);
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function InsertUpdateUserData($arrUserData,$arrModuleMenu)
	{
		try
		{
	
			$intUserId=$arrUserData['intUserId'];
			
			$strUserIdWhereClause='';
			
			if($intUserId>0)
				$strUserIdWhereClause=" AND user_id!='".$intUserId."' ";
			
			$checkEmailIdQuery = "SELECT COUNT(*) AS EMAIL_EXISTS
			FROM users
			WHERE email='".$arrUserData['user_email_id']."' ".$strUserIdWhereClause;
			$this->dbConn = parent::BeginTransaction();
			$arrCheckEmailExitsData = parent::executeQuery($checkEmailIdQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			$msg="error";
			if($arrCheckEmailExitsData[0]->EMAIL_EXISTS>0)
			{
				$msg=" Email ID already exists. Try another Email ID ";
				//return $msg;
			}
			
			if($intUserId>0)
			{
				$strUserQuery = "UPDATE users SET 
				user_name='".$arrUserData['user_name']."',
				ad_user_name='".$arrUserData['ad_user_name']."',
				email='".$arrUserData['user_email_id']."',
				mobile='".$arrUserData['user_mobile']."',
				user_image='".$arrUserData['user_image_ext']."',
				user_status='".$arrUserData['user_status']."',
				is_email_verified='".$arrUserData['is_verified']."',
				designation_id='".$arrUserData['intDesignationId']."',
				department_id='".$arrUserData['intDepartmentId']."',
				[zone]='".$arrUserData['zone']."',
				[is_mandate_approve_sales]='".$arrUserData['strSalesApprove']."'
				WHERE user_id='".$intUserId."'";
				
			
				
				$msg="User updated successfully. ";
				$this->dbConn = parent::BeginTransaction();
				$intUserUpdateId = parent::insert($strUserQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);

			}
			else
			{
				$strUserQuery = "INSERT INTO users (
				user_type,
				user_name,
				email,
				password,
				password_key,
				mobile,
				user_image,
				user_status,
				is_email_verified,
				designation_id,
				department_id,
				ad_user_name,
				[zone],
				[is_mandate_approve_sales]
				)
				VALUES(
				'Employee',
				'".$arrUserData['user_name']."',
				'".$arrUserData['user_email_id']."',
				'".$arrUserData['enPassword']."',
				'".$arrUserData['myKey']."',
				'".$arrUserData['user_mobile']."',
				'".$arrUserData['user_image_ext']."',
				'".$arrUserData['user_status']."',
				'".$arrUserData['is_verified']."',
				'".$arrUserData['intDesignationId']."',
				'".$arrUserData['intDepartmentId']."',
				'".$arrUserData['ad_user_name']."',
				'".$arrUserData['zone']."',
				'".$arrUserData['strSalesApprove']."'
				)";
				$msg="User added successfully. ";
				
				$this->dbConn = parent::BeginTransaction();
				$intUserId = parent::insert($strUserQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}	
			if($intUserId>0)
			{
				$path=USER_MASTER_IMG.$intUserId.'.'.$arrUserData['user_image_ext'];
				move_uploaded_file($arrUserData['user_image_ext_dir'],$path);
			
				$strMasterDelMenuAssignedQuery= "DELETE FROM menu_user_rel WHERE  user_id='".$intUserId."' ";
				$this->dbConn = parent::BeginTransaction();
				$intMenuDelId = parent::execute($strMasterDelMenuAssignedQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);	
				
				if(ApexCount($arrModuleMenu)>0)
				{
					foreach($arrModuleMenu as $val)
					{
						$strMasterMenuQuery = "INSERT INTO menu_user_rel (
						user_id,
						modules_id,
						menu_id,
						button_id)
						VALUES (
						'".$intUserId."',
						'".$val['intModuleId']."',
						'".$val['intMenuId']."',
						'".$val['intButtonId']."'
						)";
						$this->dbConn = parent::BeginTransaction();
						$intMasterMenuId = parent::insert($strMasterMenuQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);	
					}
				}
				
			}
			
			$strModuleMenuQuery="SELECT r.modules_id, mm.module_name, r.menu_id, mmen.menu_name,mmen.menu_kind,menu_link_url,
			module_fa, mm.priority,mmen.priority,mmen.menu_kind
			FROM menu_user_rel r
			LEFT JOIN modules mm ON mm.modules_id=r.modules_id
			LEFT JOIN menu mmen ON mmen.menu_id=r.menu_id
			WHERE r.user_id='".$intUserId."' 
			GROUP BY r.modules_id, mm.module_name, r.menu_id, mmen.menu_name,mmen.menu_kind,menu_link_url,
			module_fa, mm.priority,mmen.priority,mmen.menu_kind
			ORDER BY mm.priority,mmen.priority,mmen.menu_kind";
			//echo '<pre>arrModuleWiseMenu '; print_r($strModuleMenuQuery); 
			$this->dbConn = parent::BeginTransaction();
			$arrModuleMenu = parent::executeQuery($strModuleMenuQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);	
			
			$arrModuleWiseMenu=array();
			
			if(ApexCount($arrModuleMenu)>0)
			{
				foreach($arrModuleMenu as $menuVal)
				{
					$arrModuleWiseMenu[$menuVal->MODULE_NAME.'@_@'.$menuVal->MODULE_FA][]=$menuVal;
				}
			}
			
			//echo '<pre>'; print_r($arrModuleWiseMenu);die; 
			//echo '<pre>'; print_r($arrModuleWiseMenu);die; 

			$dataString='';
			if(ApexCount($arrModuleWiseMenu)>0)
			{
			

				$dataString='
					<ul class="sidebar-menu" data-widget="tree">
						<li>
						  <a href="../Dashboard/UserHome.php">
								<i class="fa fa-solid fa-gauge"></i> <span>Dashboard</span>
						  </a>
						</li>
					';

				foreach($arrModuleWiseMenu as $keyModule=>$arrModMenuLinkUserVal)
				{
					//echo 'Dipya'.$arrModMenuLinkUserVal[0]->MENU_FOR; die;
					list($moduleName,$moduleFa)=explode("@_@",$keyModule);
					
					if(ApexCount($arrModMenuLinkUserVal)>0)
					{
						
							$dataString.="
								<li class='treeview'>
									<a href='#'><i class='".$moduleFa."'></i><span>".$moduleName."</span></a>
									<ul class='treeview-menu' style='display: none;'>
									";
								
								foreach($arrModMenuLinkUserVal as $arrModVal)
								{
									$moduleMenuName = $arrModVal->MENU_NAME;
									if($arrModVal->MENU_KIND=='Manage') 
										$class="text-red";
									if($arrModVal->MENU_KIND=='Feature') 
										$class="text-yellow";
									if($arrModVal->MENU_KIND=='Report') 
										$class="text-aqua";
	
									$dataString.="
									<li><a href='../".$arrModVal->MENU_LINK_URL."'><i class='fa fa-circle-o ".$class."'></i>".$moduleMenuName."</a></li>
									";
								}
							$dataString.="	
									</ul>
								</li>
							";
						
						
					}	
				}
				
				$dataString.="</ul>";
			}

			//echo $dataString; die;
		
		
			if($dataString!='' && $intUserId>0)
			{
				$menuLink = $intUserId.".html";
				//echo $menuLink; die;
				$fileName="../UserMenu/$menuLink";
				$fh = fopen($fileName, "w+");
				fputs($fh, $dataString);
			}
			
			//die;
			return $msg;
		}
		catch(ADODB_Exception $ae)
		{
			//echo "<pre>";print_r($ae);
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			//echo "<pre>";print_r($e);
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetUserDetailsBySearch($arrSerch)
	{
		try
		{
			$user_name=$arrSerch['user_name'];
			$email_id=$arrSerch['email_id'];
			$user_status=$arrSerch['user_status'];
			$master_user_id=$arrSerch['master_user_id'];
			$intDeptId=$arrSerch['intDeptId'];
			$flag=$arrSerch['flag']; //ResetPass
			$userNameWhereClause='';
			$strEmailIdWhereClause='';
			$strStatusWhereClause='';
			$strMasterIdWhereClause='';
				
			if($user_name!='')
				$userNameWhereClause=" AND  user_name LIKE '".$user_name."%'";
			if($email_id!='')
				$strEmailIdWhereClause=" AND  email LIKE '%".$email_id."%'";
			if($user_status!='')
				$strStatusWhereClause=" AND  user_status='".$user_status."' ";
			if($master_user_id>0)
				$strMasterIdWhereClause=" AND  user_id='".$master_user_id."' ";	
				
			if($intDeptId!='')
				$strDeptIdWhereClause=" AND  u.department_id='".$intDeptId."' ";	
				
			$strPasswordFields='';	
			if($flag=='ResetPass')	
				$strPasswordFields=" ,password,password_key ";		
		
		
		
			$strQuery = "SELECT user_type,user_name,ad_user_name,email,mobile,user_id,
			user_image,user_status,is_email_verified,deg.name as designation,dep.name as department,u.department_id,u.designation_id,zone,u.is_mandate_approve_sales ".$strPasswordFields."
			FROM users u
			LEFT JOIN department dep ON dep.department_id=u.department_id
			LEFT JOIN designation deg ON deg.designation_id=u.designation_id
			WHERE user_id>0 AND user_type!='SuperAdmin' 
			".$userNameWhereClause.$strEmailIdWhereClause.$strStatusWhereClause.$strMasterIdWhereClause.$strDeptIdWhereClause."
			ORDER BY user_status ";
			
			//echo '<pre>'; print_r($strQuery); die;
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			$arrAddedModule=array();
			$arrAddedMenu=array();
			$arrAddedbtn=array();
			if($arrSerch['flag']=='Edit')
			{
				$arrReturnData=$arrData;
				
			
				$strUserMenus="SELECT user_id,modules_id,menu_id,button_id
				FROM menu_user_rel
				WHERE user_id='".$master_user_id."' ";
				$this->dbConn = parent::BeginTransaction();
				$arrMenu = parent::executeQuery($strUserMenus,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				
				if(ApexCount($arrMenu)>0)
				{
					foreach($arrMenu as $vale)
					{
						if(!in_array($vale->MODULES_ID,$arrAddedModule))
						{
							$arrAddedModule[]=$vale->MODULES_ID;
						}
						
						$arrAddedMenu[$vale->MODULES_ID][]=$vale->MENU_ID;
						$arrAddedbtn[$vale->MENU_ID][]=$vale->BUTTON_ID;
					}
				}
			}
			
			if($arrSerch['flag']=='List')
			{
				return $arrData;
			}
			else
			{
				return array('arrMasterUserData'=>$arrData,'arrAddedModule'=>$arrAddedModule,'arrAddedMenu'=>$arrAddedMenu,'arrAddedbtn'=>$arrAddedbtn);
			}
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function DeleteUserData($arrDelData)
	{
		try
		{
							
			$intUserId=$arrDelData['intUserId'];
			if($intUserId>0)
			{
				$strQuery = "DELETE FROM users WHERE user_id='".$intUserId."' ";
				$this->dbConn = parent::BeginTransaction();
				$delId = parent::execute($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			return $delId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function InsertUpdateMasterMatrixDetails($arrInsertUpdate)
	{
		try
		{
			foreach($arrInsertUpdate as $data)
			{
				//echo "<pre>";print_r($data); die;
				$intMatrixId=$data['intMatrixId'];
				
				if($intMatrixId!='' && $intMatrixId>0)
				{
					$strQuery = "UPDATE master_matrix SET role='".$data['intRole']."' , department_id='".$data['intDepartmentId']."', 
					responsible_person_ids='".$data['strUsers']."', order_no='".$data['strOrder']."',updated_on='".date('Y-m-d H:i:s')."'
					WHERE master_matrix_id='".$data['intMatrixId']."'";
					$this->dbConn = parent::BeginTransaction();
					$intId = parent::execute($strQuery,false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
				}
				else
				{
					$strQuery = "INSERT INTO master_matrix(order_no,division_id,role,department_id,responsible_person_ids,
					created_by,created_on,updated_on)VALUES
					('".$data['strOrder']."','".$data['intDivisionId']."','".$data['intRole']."','".$data['intDepartmentId']."','".$data['strUsers']."',
					'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."'
					)";
					$this->dbConn = parent::BeginTransaction();
					$intId = parent::insert($strQuery,false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
				}
			}
			return $intId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetMatrixDetailsBySearch($arrSearch)
	{
		try
		{
			if($arrSearch['intDivisionId']!='' && $arrSearch['intDivisionId']>0)
				$strDivisionIdWhereClause=" AND  a.division_id='".$arrSearch['intDivisionId']."' ";	
							
			$strQuery = "SELECT a.division_id,a.name AS division_name,a.nature,b.department_id,b.master_matrix_id,b.order_no,
			b.responsible_person_ids,b.role,c.name AS department_name
			FROM division a
			LEFT JOIN master_matrix b ON a.division_id=b.division_id
			LEFT JOIN department c ON b.department_id=c.department_id
			WHERE a.division_id>0 ".$strDivisionIdWhereClause."
			ORDER BY a.division_id,b.order_no";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			//echo '<pre>'; print_r($arrData); die;
			
			if($arrSearch['flag']=='Multi')
			{
				$arrRetData=array();
				foreach($arrData as $data)
				{
					$arrRetData[$data->NATURE][$data->DIVISION_ID."@_@".$data->DIVISION_NAME][$data->ROLE][]=$data;
				}
				return $arrRetData;
			}
			else
			{
				return $arrData;
			}
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function InsertUpdateNatureOfContracts($arrInsertUpdate)
	{
		try
		{
			// echo "<pre>";print_r($arrInsertUpdate); die;
			$intNatureOfContractId=$arrInsertUpdate['intNatureOfContractId'];
			if($intNatureOfContractId!='' && $intNatureOfContractId>0)
			{
				$strQuery = "UPDATE nature_of_contract SET division_id='".$arrInsertUpdate['intDivisionId']."' , 
				name='".$arrInsertUpdate['strNatureOfContractName']."',updated_on='".date('Y-m-d H:i:s')."'
				WHERE nature_of_contract_id='".$intNatureOfContractId."'";
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::execute($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			else
			{
				$strQuery = "INSERT INTO nature_of_contract(division_id,name,created_by,created_on,updated_on)VALUES
				('".$arrInsertUpdate['intDivisionId']."','".$arrInsertUpdate['strNatureOfContractName']."',
				'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."')";
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::insert($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			return $intId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetNatureOfContractDetailsBySearch($arrSrch)
	{
		try
		{
			if($arrSrch['intNatureOfContractId']!='' && $arrSrch['intNatureOfContractId']>0)
				$strNatureOfContractIdWhereClause=" AND  a.nature_of_contract_id='".$arrSrch['intNatureOfContractId']."' ";	
				
			if($arrSrch['strNatureOfContractName']!='' && $arrSrch['strNatureOfContractName']>0)
				$strNatureOfContractNamedWhereClause=" AND  a.name LIKE '%".$arrSrch['strNatureOfContractName']."%' ";	

			if($arrSrch['intDivisionId']!='' && $arrSrch['intDivisionId']>0)
				$strDivisionIdWhereClause=" AND  a.division_id='".$arrSrch['intDivisionId']."' ";	
							
			$strQuery = "SELECT a.*,b.name AS division_name
			FROM nature_of_contract a
			LEFT JOIN division b ON a.division_id=b.division_id
			WHERE a.nature_of_contract_id>0 ".$strNatureOfContractIdWhereClause.$strNatureOfContractNamedWhereClause.$strDivisionIdWhereClause."
			ORDER BY b.division_id,a.nature_of_contract_id";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
		    //echo '<pre>'; print_r($arrData); die;
			if($arrSrch['flag']=='Multi')
			{
				$arrRetData=array();
				foreach($arrData as $data)
				{
					$arrRetData[$data->DIVISION_ID."@_@".$data->DIVISION_NAME][]=$data;
				}
				return $arrRetData;
			}
			else
			{
				return $arrData;
			}
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function DeleteNatureOfContractByIds($arrDelete)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			$msg="Error";
			
			$strCheckQuery="SELECT count(nature_of_contract) as TOT_COUNT FROM contract
			WHERE nature_of_contract='".$arrDelete['intNatureOfContractId']."' ";
			
			$this->dbConn = parent::BeginTransaction();
			$arrCheckData = parent::executeQuery($strCheckQuery, false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			
			//master_matrix
			if($arrCheckData[0]->TOT_COUNT>0)
			{
				$msg="Used";
				return $msg;
			}
			else
			{
				$strDeleteQuery="DELETE FROM nature_of_contract WHERE nature_of_contract_id='".$arrDelete['intNatureOfContractId']."'";
				
				$this->dbConn = parent::BeginTransaction();
				$arrDeleteData = parent::checkDelete($strDeleteQuery, false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				$msg="Success";
				return $msg;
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
	public function GetCompanyDataBySearch($arrSrch)
	{
		try
		{
			if($arrSrch['strContractFor']!='')
				$strContractForWhereClause=" AND CONVERT(VARCHAR(MAX), a.type)='".$arrSrch['strContractFor']."' ";
			if($arrSrch['intCompanyId']!='')
				$strCompanyIdWhereClause=" AND a.company_id='".$arrSrch['intCompanyId']."' ";
			
			if($arrSrch['flag']=='OtherInfo')
				$strSelectOption=" * ";
			else
				$strSelectOption=" a.* ";
				
			$strQuery = "SELECT ".$strSelectOption." FROM company a
			LEFT JOIN company_location b ON a.company_id=b.company_id
			WHERE a.company_id>0".$strContractForWhereClause.$strCompanyIdWhereClause;
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			//echo '<pre>'; print_r($arrSrch); die;
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
    public function InsertUpdateDocuments($arrInsertUpdate)
	{
		try
		{
			//echo "<pre>";print_r($arrInsertUpdate); 
			$intDocCatId=$arrInsertUpdate['intDocCatId'];
			if($intDocCatId!='' && $intDocCatId>0)
			{
				$strQuery = "UPDATE document_category SET 
				division_id='".$arrInsertUpdate['intDivisionId']."' , 
				nature_of_contract_id='".$arrInsertUpdate['intNatureOfContractId']."',
				document_name='".$arrInsertUpdate['strDocName']."'
				WHERE document_category_id='".$intDocCatId."'";
			    //echo "<pre>";print_r($strQuery); die;
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::execute($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			else
			{
				$strQuery = "INSERT INTO document_category(
				division_id,
				nature_of_contract_id,
				document_name,
				created_by,
				created_on,
				updated_on)
				VALUES
				(
				'".$arrInsertUpdate['intDivisionId']."',
				'".$arrInsertUpdate['intNatureOfContractId']."',
				'".$arrInsertUpdate['strDocName']."',
				'".$_SESSION['USER_ID']."','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."')";
                 //echo "<pre>";print_r($strQuery);			
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::insert($strQuery,false,$this->dbConn);
				//echo "<pre>";print_r($intId);	die;		
				parent::EndTransaction($this->dbConn);
			}
			return $intId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	
	public function GetDocumentCategoryDetailsBySearch($arrSearch)
	{
		try
		{
			//echo "<pre>"; print_r($arrSearch);die;
			
			if($arrSearch['intDocCatId']!='')
			  $strDocumentCategoryIdWhereClause=" AND  a.document_category_id='".$arrSearch['intDocCatId']."'";
			  
			if($arrSearch['intNatureOfContractId']!='' )
				$strNatureOfContractIdWhereClause=" AND  a.nature_of_contract_id='".$arrSearch['intNatureOfContractId']."' ";	
				
			if($arrSearch['strDocName']!='' )
				$strDocumentNameWhereClause=" AND  a.document_name  ='".$arrSearch['strDocName']."' ";	

			if($arrSearch['intDivisionId']!='' )
				$strDivisionIdWhereClause=" AND  a.division_id='".$arrSearch['intDivisionId']."' ";	
							
			$strQuery = "SELECT a.*,b.name AS division_name 
			FROM document_category a
			LEFT JOIN division b ON a.division_id=b.division_id
			WHERE a.document_category_id>0 ".$strDocumentCategoryIdWhereClause.$strNatureOfContractIdWhereClause.$strDocumentNameWhereClause.$strDivisionIdWhereClause."
			ORDER BY b.division_id,a.nature_of_contract_id";
			//echo "<pre>"; print_r($strQuery);die;

			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
		    //echo '<pre>'; print_r($arrData); die;
			if($arrSearch['flag']=='Multi')
			{
				$arrRetData=array();
				foreach($arrData as $data)
				{
					$arrRetData[$data->DIVISION_ID."@_@".$data->DIVISION_NAME][]=$data;
				}
				return $arrRetData;
			}
			elseif($arrSearch['flag']=='EditView')
			{
				$arrRetData=array();
				
				$arrRetData['Category']=$arrData;
				
				$strContractDocQuery = "SELECT * FROM document 
				WHERE contract_id='".$arrSearch['intContractId']."'";
				$this->dbConn = parent::BeginTransaction();
				$arrDocData = parent::executeQuery($strContractDocQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
				
				if(ApexCount($arrDocData)>0)
				{
					foreach($arrDocData as $doc)
					{
						$arrRetData['Document'][$doc->DOCUMENT_CATEGORY_ID]=$doc;
					}
				}
				
				return $arrRetData;
			}
			else
			{
				return $arrData;
			}
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	
	}
	public function DeleteDocumentDetails($arrDelete)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			
			    $intDocCatId=$arrDelete['intDocCatId'];
				if($intDocCatId!='' &&  $intDocCatId>0)
				{
				   $strDeleteQuery="DELETE FROM document_category WHERE document_category_id='".$arrDelete['intDocCatId']."'";
				
					$this->dbConn = parent::BeginTransaction();
					$arrDeleteData = parent::checkDelete($strDeleteQuery, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					return $arrDeleteData;
				}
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
	
    public function GetInputFieldsDetails($arrSearch)
	{
		try
		{
			if($arrSearch['strContractType']!='')
			    $strContractTypeWhereClause=" AND contract_type='".$arrSearch['strContractType']."'";

			if($arrSearch['intInputFieldId']!='')
			    $intInputFieldsIdWhereClause=" AND input_fields_id='".$arrSearch['intInputFieldId']."'";

			$strQuery = "SELECT input_fields_id,contract_type,field_name,order_no 
			FROM input_fields WHERE input_fields_id>0 ".$strContractTypeWhereClause.$intInputFieldsIdWhereClause."
			ORDER BY order_no ASC";
			//echo "<pre>"; print_r($strQuery);

			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
		    //echo '<pre>'; print_r($arrData); die; "FlagGetRow"=>"GetSingleRow"
			
			$arrRetData=array();
			if(ApexCount($arrData)>0)
			{	if($arrSearch['FlagGetRow']=="GetSingleRow")
				{
					return $arrData;
				}
				else
				{
					foreach($arrData as $val)
					{
						$arrRetData[$val->CONTRACT_TYPE][]=$val;
					}
					return $arrRetData;
				}
			}			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	
    public function DeleteInputFieldsInfoById($arrDelete)
	{
		try  
		{
			$strQuery = "DELETE FROM input_fields WHERE input_fields_id='".$arrDelete['intInputField']."'";
			//echo "<pre>"; print_r($strQuery);

			$this->dbConn = parent::BeginTransaction();
			$intRetId = parent::execute($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
		    //echo '<pre>'; print_r($arrData); die;
		 return $intRetId;
			
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	
    public function InsertUpdateInputFieldsInfo($arrInputFieldsData)
	{
		try
		{
			if(ApexCount($arrInputFieldsData)>0)
			{
				//echo "<pre>A";print_r($arrInputFieldsData);
				foreach($arrInputFieldsData as $val)
				{
					//echo "<pre>B";print_r($val);
					$intInputFieldId=$val['intInputFieldId'];
					if($intInputFieldId!='' && $intInputFieldId>0)
					{
						$strQuery = "UPDATE input_fields SET 
						contract_type='".$val['strContractType']."' , 
						field_name='".$val['strFieldsName']."',
						order_no='".$val['strOrderNo']."'
						WHERE input_fields_id='".$intInputFieldId."'";
						//echo "<pre>";print_r($strQuery);
						$this->dbConn = parent::BeginTransaction();
						$intId = parent::execute($strQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
					}
					else
					{
						$strQuery = "INSERT INTO input_fields(
						contract_type,
						field_name,
						order_no)
						VALUES
						(
						'".$val['strContractType']."',
						'".$val['strFieldsName']."',
						'".$val['strOrderNo']."')";
						//echo "<pre>";print_r($strQuery);			
						$this->dbConn = parent::BeginTransaction();
						$intId = parent::insert($strQuery,false,$this->dbConn);
						//echo "<pre>";print_r($intId);	die;		
						parent::EndTransaction($this->dbConn);
					}
				}
				//die;
			}
			return $intId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetModuleDetailByLinks($menuLinkUrl)
	{
		try
		{
		
			$strQuery = "SELECT * FROM menu WHERE menu_link_url='".$menuLinkUrl."' "; 
			$this->dbConn = parent::BeginTransaction();
			$arrModuleData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrModuleData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back".$ae);
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}	

	public function CheckUserModulePermissions($intModMenuId, $masterUserId)
	{
		try
		{
			$strQuery = "SELECT button_name
			FROM menu_user_rel r
			LEFT JOIN master_button mb ON mb.button_id=r.button_id
			WHERE r.menu_id='".$intModMenuId."' AND r.user_id='".$masterUserId."'";
			//echo '<pre>eee='; print_r($strQuery);
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetContractMatrixDetailsBySearch($arrSearch)
	{
		try
		{
			if($arrSearch['intContractId']!='' && $arrSearch['intContractId']>0)
				$strContractIdWhereClause=" AND  b.contract_id='".$arrSearch['intContractId']."' ";	
							
			$strQuery = "SELECT a.division_id,a.name AS division_name,a.nature,b.department_id,b.contract_matrix_id,b.order_no,
			b.responsible_person_ids,b.role,c.name AS department_name,b.status,b.comment
			FROM division a
			LEFT JOIN contract_matrix b ON a.division_id=b.division_id
			LEFT JOIN department c ON b.department_id=c.department_id
			WHERE b.contract_id>0 ".$strContractIdWhereClause."
			ORDER BY a.division_id,b.order_no";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			//echo '<pre>'; print_r($arrData); die;
			
			if($arrSearch['flag']=='Multi')
			{
				$arrRetData=array();
				foreach($arrData as $data)
				{
					$arrRetData[$data->NATURE][$data->DIVISION_ID."@_@".$data->DIVISION_NAME][$data->ROLE][]=$data;
				}
				return $arrRetData;
			}
			else
			{
				return $arrData;
			}
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetMasterSettingBySearch($arrSearch)
	{
		try
		{
			$strQuery = "SELECT * FROM master_setting WHERE master_setting_id>0";
			
			$this->dbConn = parent::BeginTransaction();
			$arrData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			//echo '<pre>'; print_r($arrData); die;
			return $arrData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
			parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
    public function UpdateMasterData($arrData)
	{
		try
		{
			if(ApexCount($arrData)>0)
			{
				//echo "<pre>B";print_r($val);
				$strQuery = "UPDATE master_setting SET 
				host='".$arrData['strHost']."',
				port='".$arrData['strPort']."',
				smtp_secure='".$arrData['strSmtpSecure']."',
				email_from='".$arrData['strEmailFrom']."',
				email_id='".$arrData['strEmailId']."',
				user_name='".$arrData['strEmailUserName']."',
				password='".$arrData['strEmailPassword']."'";
				//echo "<pre>";print_r($strQuery);			
				$this->dbConn = parent::BeginTransaction();
				$intId = parent::insert($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			return "Success";
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
    public function InsertDirectNotification($arrData)
	{
		try
		{
			if(ApexCount($arrData)>0)
			{
				if($arrData[0]['flag']=='Multi')
				{
					foreach($arrData as $vale)
					{
						$strQuery = "INSERT INTO tbl_notification(to_email_id,email_subject,email_message_body,email_message_completed,activity_time)VALUES
						('".$vale['TO_MAIL']."','".$vale['SUBJECT']."','".$vale['MESSAGE']."','1','".date('Y-m-d H:i:s')."')";
						//echo "<pre>";print_r($strQuery);			
						$this->dbConn = parent::BeginTransaction();
						$intId = parent::insert($strQuery,false,$this->dbConn);
						parent::EndTransaction($this->dbConn);
					}
				}
				else
				{
					$strQuery = "INSERT INTO tbl_notification(to_email_id,email_subject,email_message_body,email_message_completed,activity_time)VALUES
					('".$arrData['TO_MAIL']."','".$arrData['SUBJECT']."','".$arrData['MESSAGE']."','1','".date('Y-m-d H:i:s')."')";
					//echo "<pre>";print_r($strQuery);			
					$this->dbConn = parent::BeginTransaction();
					$intId = parent::insert($strQuery,false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
				}
			}
			return "Success";
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function GetNotificationUndeliveredDetails($arrSrch)
	{
		try
		{
			$intReturnData=array();
			$status=$arrSrch['status'];
			$intNotificationId=$arrSrch['intNotificationId'];
			
			$strNotiIdWhereClause="";
			if($intNotificationId!='' && $intNotificationId>0)
			{
				$strNotiIdWhereClause=" AND notification_id='".$intNotificationId."'";
			}
			
			$strStatusWhereClause="";
			if($status!='' && $status!=NULL)
			{
				$strStatusWhereClause=" AND email_message_completed='".$status."'";
			}
			
			$strQuery="SELECT * FROM tbl_notification WHERE notification_id>0 ".$strStatusWhereClause.$strNotiIdWhereClause;
			$this->dbConn = parent::BeginTransaction();
			$intReturnData = parent::executeQuery($strQuery,false,$this->dbConn);
			parent::EndTransaction($this->dbConn);
			
			return $intReturnData;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function UpdateSelectedNotifications($arrData)
	{
		try
		{
			$status=$arrData['status'];
			$strNotiIds=$arrData['strNotiIds'];
			
			if($status!='' && $strNotiIds!='')
			{
				$strQuery="UPDATE tbl_notification SET email_message_completed='".$status."' WHERE notification_id IN (".$strNotiIds.") ";
				$this->dbConn = parent::BeginTransaction();
				$intReturnId = parent::insert($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			
			return $intReturnId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function UpdateNotificationsStatus($arrData)
	{
		try
		{
			$status=$arrData['status'];
			$intNotificationId=$arrData['intNotificationId'];
			
			if($status!='' && $intNotificationId>0)
			{
				$strQuery="UPDATE tbl_notification SET email_message_completed='".$status."' WHERE notification_id IN (".$intNotificationId.") ";
				$this->dbConn = parent::BeginTransaction();
				$intReturnId = parent::insert($strQuery,false,$this->dbConn);
				parent::EndTransaction($this->dbConn);
			}
			
			return $intReturnId;
		}
		catch(ADODB_Exception $ae)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw new Exception("Error in DB- Transaction Rolled Back");
		}
		catch(Exception $e)
		{
		 	parent::RollBackTransaction($this->dbConn);
			throw $e;
		}		
	}
	public function DeleteMatrixByIds($arrDelete)
	{
		try		
		{	
			
			    $intMatrixId=$arrDelete['intMatrixId'];
				if($intMatrixId!='' &&  $intMatrixId>0)
				{
				   $strDeleteQuery="DELETE FROM master_matrix WHERE master_matrix_id='".$arrDelete['intMatrixId']."'";
				
					$this->dbConn = parent::BeginTransaction();
					$arrDeleteData = parent::checkDelete($strDeleteQuery, false,$this->dbConn);
					parent::EndTransaction($this->dbConn);
					return "Success";
				}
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
	public function GetCompanyDetailsFromRowBySearchs($arrSearch)
	{
		try		
		{	
			//echo '<pre>'; print_r($arrSearch);
			
			if($arrSearch['strType']=='Customer')
			{
				$strQuery="SELECT * FROM brinks_customer_dump
				WHERE customer_code!='' ";
			}
			else
			{
				$strQuery="SELECT * FROM brinks_vendor_dump
				WHERE vendor_code!='' ";
			}
			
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
}
?>	


