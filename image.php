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

    $filesize = $_FILES['myfile']['size'];

    $maxsize = 2 * 1024 * 1024;

    if($filesize > $maxsize)
    {

        echo "File is Greater Than 2MB";

    }
    $filename = $_FILES['myfile']['name'];

    $templocation = $_FILES['myfile']['tmp_name'];

 echo $fileextention = strtolower(pathinfo($filename , PATHINFO_EXTENSION));

    $allowerd_extension = array("pdf" , "png");

    if(in_array($fileextention , $allowerd_extension))
{
    
    $targetdir = "uploads/";

    $targetpath = $targetdir . $filename;

    if(move_uploaded_file($templocation , $targetpath))
    {
        echo "Successfully Saved";

    }else
    {
        echo "failed";
    }


}




}

?>
