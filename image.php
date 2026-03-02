<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>image</title>
</head>
<body>
    
    <form action="" method="post" enctype="multipart/form-data">

    <input type="file" name="myfile" accept=".pdf , .png "><br><br>
    <input type="submit" value="Upload" name="btnsub">

    </form>
</body>
</html>

<?php

if(isset($_POST['btnsub']))
{
    $filename = $_FILES['myfile']['name'];
    $templocation = $_FILES['myfile']['tmp_name'];
    $targetdir = "uploads/".$filename;

    $fileextention = strtolower(pathinfo($filename , PATHINFO_EXTENSION));
    $allowerd_extension = array("pdf" , "png");

    $filesize = $_FILES['myfile']['size'];
    $maxsize = 2 * 1024 * 1024;


    if($filesize > $maxsize)
    {
        echo "File is Greater Than 2MB";
    }
    elseif(!in_array($fileextention , $allowerd_extension))
    {  
        echo "File Extension Should be .PNG Or .PDF ";
    }

    else
    {
        if(move_uploaded_file($templocation , $targetdir))
        {
            echo "Uploaded";
        }
        else
        {
            echo " Not Uploaded";
        }
    }
}

?>
