<?php
include('adodb/adodb.inc.php');
include('adodb/adodb-exceptions.inc.php');
date_default_timezone_set("Asia/Kolkata");

abstract class PersistentManager {

	private function connectDB() {
			$DB = NewADOConnection('mssqlnative');
			$ServerDetails=array('hostname'=>'3.108.21.219','username'=>'brinks',
			'password'=>'brinks','database'=>'crmbrinks');
			
			//$LocalDetails=array('hostname'=>'localhost','username'=>'root','password'=>'','database'=>'mafatlal_master_db');
			$DB->setConnectionParameter('TrustServerCertificate',1);
			$DB->setConnectionParameter('ReturnDatesAsStrings',false);
			$DB->Connect($ServerDetails['hostname'], $ServerDetails['username'], $ServerDetails['password'], $ServerDetails['database']);
			
			
			//echo '<pre>'; print_r($DB); die;
			return $DB;
			
	}
	
	public function RemoveSpecialChar($string) {

			$ServerDetails=array('hostname'=>'mafatlal-maria-db.ceqdj9uq4cfn.ap-south-1.rds.amazonaws.com','username'=>'mafatlal_track_u',
			'password'=>'HGFssdsad$#23g@adwa23','database'=>'mafatlal_hw_track_all_db');
			$con=mysqli_connect($ServerDetails['hostname'], $ServerDetails['username'], $ServerDetails['password'], $ServerDetails['database']);
			//$con=mysqli_connect($details['hostname'],$details['username'],$details['password'],$details['database']);

			// Check connection
			if (mysqli_connect_errno()) {
			  echo "Failed to connect to MySQL: " . mysqli_connect_error();
			}

			// escape variables for security
			$cstring = mysqli_real_escape_string($con, $string);
			//echo $cstring;
			
			mysqli_close($con);
			return $cstring;
	}
	

	private function closeConnection($DB) {
			$DB->Close();
	}

	public function insert($strQuery, $param, $DB ) {
			$prepQuery = $DB->Prepare($strQuery);
			$result = $DB->Execute($prepQuery,$param);
			if (!$result) {
				$this->getErrorMsg($strQuery);
				return 0;
			}
			$intTSID = $DB->Insert_ID();
			if($result)
			{
				//$this->activityLog($strQuery,$param,$DB,$intTSID);
				return $intTSID;
			}
	  }

	  public function executeQuery($strQuery, $param, $DB) {
			$prepQuery = $DB->Prepare($strQuery);
			$result = $DB->Execute($prepQuery,$param);
			if (!$result) {
				$this->getErrorMsg($strQuery);
				return NULL;
			}
			else {
				$arrData = array();
				while ($object1 = $result->FetchNextObject()) {
					array_push($arrData, $object1);
				}
				return $arrData;
			}
	  }

	  public function execute($strQuery, $param, $DB) {
			$prepQuery = $DB->Prepare($strQuery);
			$result = $DB->Execute($prepQuery,$param);

			if (!$result) {
				$this->getErrorMsg($strQuery);
				return NULL;
			}
			else {
				if($DB->Affected_Rows()<=0) {
					return 0;
				}
				else {
					$affectedRows=$DB->Affected_Rows();
					//$this->activityLog($strQuery,$param,$DB,'');
					return $affectedRows;
				}
			}
	  }

	  public function checkDelete($strQuery, $param, $DB)
	  {
			$prepQuery = $DB->Prepare($strQuery);
			$result = $DB->Execute($strQuery,$param);

			if (!$result) {
				if($this->getErrorCode()==1451) { // referencial integrity error code
					return NULL;
				}
				else {
					$this->getErrorMsg($strQuery);
					return 0;
				}
			}
			else {
				if($DB->Affected_Rows()<=0) {
					return 0;
				}
				else {
					$affectedRows=$DB->Affected_Rows();
					//$this->activityLog($strQuery,$param,$DB,'');
					return $affectedRows;
				}
			}
	  }

	  private function getErrorMsg($strQuery) {
			 $message  = 'Query error: ' . mysql_error() . "\n";
			 $message .= 'Whole Query: ' . $strQuery;
			 echo $message;
	  }

	  private function getErrorCode() {
			 return mysql_errno();
	  }

	  public function BeginTransaction($type="default")
	  {
			$DB=$this->connectDB();
			
			$DB->BeginTrans();
			$DB->SetTransactionMode('SERIALIZABLE');

			return $DB;
	  }

	  public function EndTransaction($DBConn)
	  {
			$DBConn->CommitTrans();
			$this->closeConnection($DBConn);
	  }

	  public function RollBackTransaction($DBConn)
	  {
			$DBConn->RollbackTrans();
			$DBConn->SetTransactionMode('');
			$this->closeConnection($DBConn);
	  }
	public function activityLog($strQuery, $param, $DB, $insertedId)
	{
		if(isset($_SESSION) && count($_SESSION) != 0)
		{
			//echo '<pre>';print_r($_SESSION); die;
			
			$linkArray = explode("/",$_SERVER['PHP_SELF']);
			//$menuLink = $linkArray[count($linkArray)-2]."/".$linkArray[count($linkArray)-1];
			
			if($_SESSION["LOGIN_TYPE"]=='MASTER')
			{
				$intUserId=$_SESSION["MASTER_USER_ID"];
			}
			elseif($_SESSION["LOGIN_TYPE"]=='PROJECT')
			{
				
				$intUserId=$_SESSION["PROJECT_USER_ID"];
			}
			elseif($_SESSION["LOGIN_TYPE"]=='INSTITUTE')
			{
				$intUserId=$_SESSION["PROJECT_INSTITUTE_USER_ID"];
			}
			elseif($_SESSION["LOGIN_TYPE"]=='SERVICE_PROVIDER')
			{
				$intUserId=$_SESSION["SERVICE_VENDOR_ID"];
			}
			
			$activity = substr(trim($strQuery),0,6);
			$module = $linkArray[count($linkArray)-2];
			$menuLink = $linkArray[count($linkArray)-1];
			$activityQuery = addslashes($strQuery);
			//$activityParamArray = $paramStr;

			preg_match('/(tbl_[a-z0-9_]+)/', $activityQuery, $matches);
			$tableName = $matches[0];
  
			
			if($intUserId!=NULL && $tableName!='tbl_activity_log' && $tableName!='tbl_access_track_log' && $tableName!='tbl_notification' && $module!='Ajax'  && $module!='UI'  && $module!='Index' && $menuLink!='ListProject.php')
			{
				$strLogQuery = "INSERT INTO tbl_activity_log (
				login_type,
				user_id,
				activity, 
				file_name, 
				module,
				activity_query,
				table_name,
				activity_time) 
				VALUES (
				'".$_SESSION["LOGIN_TYPE"]."',
				'".$intUserId."',
				'".$activity."',
				'".$menuLink."',
				'".$module."',
				'".$activityQuery."',
				'".$tableName."',
				 '".date('Y-m-d h:i:s')."') ";
				$this->insertLog($strLogQuery,false,$DB);
			}
			
			
		}
		return true;  
	}

		
		
	public function insertLog($strQuery, $param, $DB )// for insert
	{
		$prepQuery = $DB->Prepare($strQuery);
		$result = $DB->Execute($prepQuery,$param);
		if (!$result) {
			$this->getErrorMsg($strQuery);
			return 0;
		}
		$intTSID = $DB->Insert_ID();
		if($result)
		{
			return $intTSID;
		}
	}
	
}
?>