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

function create_thumbnail(&$model, $thumbnail_directory, $width, $height){
    $imagePath = $model['image_path'];
    $extension = pathinfo($imagePath, PATHINFO_EXTENSION);
    if($extension === 'png'){
        $original = imagecreatefrompng($imagePath);
    }else{
        $original = imagecreatefromjpeg($imagePath);
    }
    if(!$original){
        return false;
    }
    $thumbnail = imagecreatetruecolor(200, 125);
    $filename = pathinfo($imagePath, PATHINFO_FILENAME);
    $original_width = imagesx($original);
    $original_height = imagesy($original);
    imagecopyresampled($thumbnail, $original, 0, 0, 0, 0, $width, $height, $original_width, $original_height );
    if(imagewebp($thumbnail, $thumbnail_directory.$filename.'.webp', -1)){
        imagedestroy($original);
        imagedestroy($thumbnail);
        return $thumbnail_directory.$filename.'.webp';
    }
    imagedestroy($original);
    imagedestroy($thumbnail);
    return false;
}

function save_image(&$model, $directory)
{
    $imageFile = $model['image_file'];
    $size = $imageFile['size'];
    $tmp_path = $imageFile['tmp_name'];
    if ($imageFile['error'] !== UPLOAD_ERR_OK) {
        $model['error'] = 'Wystąpił problem podczas przesyłania pliku.';
        return false;
    }
    $mime = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($mime, $tmp_path);
    finfo_close($mime);
    if($mime_type === 'image/png'){
        $extension = 'png';
    }else if($mime_type === 'image/jpeg'){
        $extension = 'jpg';
    }else if($size > 1048576){
        $model['type_size_error'] = 'Plik jest za duży (max 1 MB) oraz nieprawidłowy typ pliku. Dozwolone formaty: JPG i PNG.';
        return false;
    }else{
       $model['type_error'] = 'Nieprawidłowy typ pliku. Dozwolone formaty: JPG i PNG.';
       return false;    
    } 
    if($size > 1048576){
        $model['size_error'] = 'Plik jest za duży (max 1 MB).';
        return false;
    }
    $path = $directory.bin2hex(random_bytes(16)) . '.' . $extension;

    if(move_uploaded_file($tmp_path, $path)){
        $model['image_path'] = $path;
        create_thumbnail($model, '../web/images_min/', 200, 125);
        return $path;
    }
    return false;

}
