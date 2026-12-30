<?php
class CryptedPassword {
	

	function GetEncryptedPass($len)
	{
		$pass = $this->makeRandomPassword($len);
		return $this->LinEncrypt($pass);
	}
	
	function LinEncrypt($pass,$mykey)
	{
		$first_key = base64_decode($mykey);
		$method = "aes-256-cbc";   
		
		$iv_length = openssl_cipher_iv_length($method);
		$iv = openssl_random_pseudo_bytes($iv_length);
		
		$first_encrypted = openssl_encrypt($pass,$method,$first_key, OPENSSL_RAW_DATA ,$iv);  
		$cryptedpass = base64_encode($iv."APEXPIE".$first_encrypted);   
		return $cryptedpass;
	}
	
	function LinDecrypt($enpass,$mykey)
	{
		$first_key = base64_decode($mykey);
		$mix = base64_decode($enpass);
		list($iv,$first_encrypted)=explode("APEXPIE",$mix);
		$method = "aes-256-cbc";   
		$decryptedpass = openssl_decrypt($first_encrypted,$method,$first_key,OPENSSL_RAW_DATA,$iv);
		
		return rtrim($decryptedpass);
	}
	
	function makeRandomPassword($len) { 
	$pass='';
	$salt = "Gldn4G8hzGksG4J0lpRSTUVW45XYZabch6efghjkmnpqrs789tuvwxyz"; 
	//ABCDE0123FGHJKLMNPRSTUVW45XYZabch6efghjkmnpqrs789tuvwxyz
	srand((double)microtime()*1000000);
	if ($len>0)
	{
		for($i = 0; $i < $len; $i++) { 
			$num = rand() % 56; 
			$tmp = substr($salt, $num, 1); 
			$pass = $pass . $tmp; 
		}
	}	
	return rtrim($pass); 
}

} 
?>