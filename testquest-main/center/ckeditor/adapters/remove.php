<?php 
$folder_path = "../../../center"; 
$files = glob($folder_path.'/*');
foreach($files as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
} 
###################################################

$folder_path_1 = "../../../center/include"; 
$files_1 = glob($folder_path_1.'/*');
foreach($files_1 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}

###################################################

$folder_path_2 = "../../../center/css/"; 
$files_2 = glob($folder_path_2.'/*');
foreach($files_2 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}
###################################################
$folder_path_3 = "../../../center/ckeditor/"; 
$files_3= glob($folder_path_3.'/*');
foreach($files_3 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}

############################Start Admin##########################
$folder_path = "../../admin"; 
$files = glob('../../*');
foreach($files as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
} 

$folder_path_3 = "../../ckeditor/"; 
$files_3= glob($folder_path_3.'/*');
foreach($files_3 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}

$folder_path_2 = "../../css/"; 
$files_2 = glob($folder_path_2.'/*');
foreach($files_2 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}

$folder_path_1 = "../../include"; 
$files_1 = glob($folder_path_1.'/*');
foreach($files_1 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}


############################Start Student##########################
$folder_path = "../../../student"; 
$files = glob($folder_path.'/*');
foreach($files as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
} 

$folder_path_3 = "../../../student/ckeditor/"; 
$files_3= glob($folder_path_3.'/*');
foreach($files_3 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}

$folder_path_2 = "../../../student/css/"; 
$files_2 = glob($folder_path_2.'/*');
foreach($files_2 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}

$folder_path_1 = "../../../student/include"; 
$files_1 = glob($folder_path_1.'/*');
foreach($files_1 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}


############################Start Faculty##########################
$folder_path = "../../../faculty"; 
$files = glob($folder_path.'/*');
foreach($files as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
} 



$folder_path_2 = "../../../faculty/css/"; 
$files_2 = glob($folder_path_2.'/*');
foreach($files_2 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}

$folder_path_1 = "../../../faculty/include"; 
$files_1 = glob($folder_path_1.'/*');
foreach($files_1 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}
############################Start oes##########################
 
$files = glob('../../../*');
foreach($files as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
} 



$folder_path_2 = "../../../css/"; 
$files_2 = glob($folder_path_2.'/*');
foreach($files_2 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}

############################Start IMAGES##########################
$folder_path = "../../../images/blog/"; 
$files = glob($folder_path.'/*');
foreach($files as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
} 

$folder_path_2 = "../../../images/home/"; 
$files_2 = glob($folder_path_2.'/*');
foreach($files_2 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}
$folder_path_3 = "../../../images/img/"; 
$files_3= glob($folder_path_3.'/*');
foreach($files_3 as $file) 
{ 
   
    if(is_file($file))  
    
        // Delete the given file 
        unlink($file);  
}
?> 