<?php 

$upload = 'err'; 
if(!empty($_FILES['file'])){ 
     
    // File upload configuration 
    //$targetDir = "convert/pdfs_origem/";
    $targetDir = "files_source/";
    //$allowTypes = array('pdf', 'doc', 'docx', 'jpg', 'png', 'jpeg', 'gif'); 
    // Limit to file contain contract type files extensions
    $allowTypes = array('pdf', 'jpg', 'png', 'jpeg');  
    $fileName = basename($_FILES['file']['name']); 
    $targetFilePath = $targetDir.$fileName; 
     
    // Check whether file type is valid 
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION); 
    if(in_array(strtolower($fileType), $allowTypes)){ 
        // Upload file to the server 
        if(move_uploaded_file($_FILES['file']['tmp_name'], $targetFilePath)){ 
            $upload = 'ok'; 
        } 
    } 
} 
echo $upload; 
?>