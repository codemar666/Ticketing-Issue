<?php
if(isset($_POST['upload'])){
    $fileName = $_ATTACHMENT ['MyFile']['name'];
    $tmpName = $_ATTACHMENT['MyFile']['tmp_name'];
    $FolderDirection = "uploads/" . $fileName;

    if(move_uploaded_file($tmpName, $FolderDirection)){
        echo "Attachment completed, success/<br>";
        echo "File Name: " . $fileName;
    } else{
        echo "Attachment Failed to upload";
    }
}
?>