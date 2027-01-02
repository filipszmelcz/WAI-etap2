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
        $model['thumbnail_path'] = $thumbnail_directory.$filename.'.webp';
        return true;
    }
    imagedestroy($original);
    imagedestroy($thumbnail);
    return false;
}

function save_image_data($model)
{
    $db = get_db();

    $db->images->insertOne([
        'title' => $model['image_title'],
        'author' => $model['image_author'],
        'image' => basename($model['image_path']),
        'thumbnail' => basename($model['thumbnail_path'])
    ]);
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
    if($mime_type == 'image/png'){
        $extension = 'png';
    }else if($mime_type == 'image/jpeg' || $mime_type == 'image/jpg'){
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
        if (create_thumbnail($model, '../web/images_min/', 200, 125) == false) {
            $model['error'] = 'Nie udało się utworzyć miniaturki.';
            return false;
        }
        save_image_data($model);
        return true;
    }
    return false;

}

function get_images($page, $pageSize)
{
    $db = get_db();
    $opts = [
        'skip' => ($page - 1) * $pageSize,
        'limit' => $pageSize
    ];

    return $db->images->find([], $opts)->toArray();
}

function get_images_count()
{
    $db = get_db();
    return $db->images->countDocuments();
}