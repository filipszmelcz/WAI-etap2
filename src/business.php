<?php


use MongoDB\BSON\ObjectID;


function get_db()
{
    $mongo = new MongoDB\Client(
        "mongodb://localhost:27017/wai",
        [
            'username' => 'wai_web',
            'password' => 'w@i_w3b',
        ]);

    $db = $mongo->wai;

    return $db;
}

function save_image($model, $directory)
{
    $imageFile = $model['image_file'];
    $tmp_path = $imageFile['tmp_name'];
    $mime = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($mime, $tmp_path);
    finfo_close($mime);
    if($mime_type === 'image/png'){
        $extension = 'png';
    }else if($mime_type === 'image/jpeg'){
        $extension = 'jpg';
    }
    $name = $directory.bin2hex(random_bytes(16)) . '.' . $extension;
    

    if (move_uploaded_file($tmp_path, $name)){
        return $name;
    }

}
