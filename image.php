<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form action="" method="post" enctype="multipart/form-data">

        <input type="file" name="myfile"><br>
        <input type="Submit" values="Upload" name="btnsub">

    </form>
</body>
</html>

<?php

if(isset($_POST['btnsub']))
{

    $filename = $_FILES['myfile']['name'];


    $templocation = $_FILES['myfile']['tmp_name'];

    $targetdir = "upload/";

    $targetpath = $targetdir . $filename;

    if(move_uploaded_file($templocation , $targetpath))
    {

        echo "Successfully Saved";

    }
    else
    {

        echo "Failed";

    }
}
?>