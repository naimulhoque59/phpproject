<?php
 //--------------------Upload--------------
 function upload($file,$path="img",$name=""){
    if(!file_exists($path)){
        mkdir($path, 0777, true);
    }	
    // Default extension for when no file (or an invalid upload) is
    // supplied, so $ext is always defined below instead of raising an
    // "undefined variable" warning.
    $ext = "";

    if(is_array($file) && isset($file["name"]) && $file["name"] !== ""){

                $ext=pathinfo($file["name"],PATHINFO_EXTENSION);
                $size=$file["size"]/1024;
                $type=$file["type"];               

                // Only allow PNG/JPEG uploads. (Previously this used
                // strcmp()+|| which is true for almost any $type, so the
                // check never actually rejected anything.)
                if($type=="image/png" || $type=="image/jpeg"){                

                    $name=$name!=""?$name:$file["name"];
                    $name=slugify($name);              

                    if(!move_uploaded_file($file["tmp_name"],"$path/{$name}.{$ext}")){
                        copy($file["tmp_name"],"$path/{$name}.{$ext}");
                    }
                        
                  
                }else{
                    return -1;
                }
       
    }
return "{$name}.{$ext}";

}


?>