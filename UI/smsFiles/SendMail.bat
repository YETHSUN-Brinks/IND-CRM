@ECHO OFF
 
wget64.exe "http://localhost/UI/smsFiles/SendScheduleEmails.php"

PING localhost

DEL EGDataPuller.php.1
END