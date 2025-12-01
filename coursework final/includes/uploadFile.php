<?php
function uploadFile($inputName = 'image') {
    
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] != 0) {
        return ''; 
    }

    $target_dir = dirname(__DIR__) . '/uploads/';
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $original_name = basename($_FILES[$inputName]["name"]);
    $imageFileType = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    
    $newFileName = uniqid() . '_' . preg_replace("/[^a-zA-Z0-9._-]/", "", $original_name);
    $target_file = $target_dir . $newFileName;
    $uploadOk = 1;

    $check = getimagesize($_FILES[$inputName]["tmp_name"]);
    if($check === false) { $uploadOk = 0; }
    
    if ($_FILES[$inputName]["size"] > 5000000) { $uploadOk = 0; } // 5MB Limit

    $allowed = ['jpg', 'png', 'jpeg', 'gif'];
    if(!in_array($imageFileType, $allowed)) { $uploadOk = 0; }

    if ($uploadOk == 0) {
        return ''; 
    } else {
        if (move_uploaded_file($_FILES[$inputName]["tmp_name"], $target_file)) {
            return $newFileName; 
        } else {
            return ''; 
        }
    }
}
?>