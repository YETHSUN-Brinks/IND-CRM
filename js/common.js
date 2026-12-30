///client side function ,means javascript function.
function fileValidation(ctrlId, inputFileSize) 
{

	if(inputFileSize==undefined || inputFileSize=='')
	{
		inputFileSize=2;
	}	

	var fileInput = document.getElementById(ctrlId);
	  
	var filePath = fileInput.value;
	var allowedExt = fileInput.getAttribute('accept');
	//alert(allowedExt);
	const allowedExtensions = allowedExt.split(",").map(function(item) {
					  return item.trim();
					});
	
	// Allowing file type
	if(allowedExtensions == '')
	 allowedExtensions = /(\.jpg)$/i;
	
	const { name:fileName, size:fileSize} = fileInput.files[0];
	
	console.log(fileSize);
	
	var numb = fileSize/1024/1024;
	numb = numb.toFixed(2);
	console.log(numb);
	
	if (numb > inputFileSize) 
	{
		alert('to big, maximum is ' + inputFileSize + ' MiB. You file size is: ' + numb + ' MiB');
		fileInput.value = '';
		return false;
	} 
	
	const fileExtension =fileName.split(".").pop(); 
	//alert(('.'+fileExtension));
	if (!allowedExtensions.includes('.'+fileExtension)) 
	{
		alert('Invalid file format.\r\nPlease select '+allowedExt+ ' file only.');
		fileInput.value = '';
		return false;
	} 
}
