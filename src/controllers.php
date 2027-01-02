<?php
require_once 'business.php';
require_once 'controller_utils.php';


function index(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        $model['index'] = 'index';
        return 'index';
    }
}

function gallery(&$model)
{
    if(isset($_GET['page'])){
        $page = $_GET['page'];
    }else{
        $page = 1;
    }
    $pageSize = 8;
    $totalImages = get_images_count();
    $totalPages = ceil($totalImages / $pageSize);
    $model['images'] = get_images($page, $pageSize);
    $model['page'] = $page;
    $model['totalPages'] = $totalPages;
    return 'gallery';
}

function image_form(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        $model['image_form'] = 'image_form';
        return 'image_form';
    }
}

function image_upload(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        try{
            $model['image_file'] = $_FILES['image_input'];
            $model['image_title'] = $_POST['image_title'];
            $model['image_author'] = $_POST['image_author'];
            save_image($model, '../images/');
            if(isset($model['type_error']) || isset($model['size_error']) || isset($model['type_size_error']) || isset($model['error'])){
                return 'image_form';
            }else{
                return 'redirect:result';  
            }
        } catch(Throwable $e){
            $model['error'] = 'Wystąpił błąd';
            return 'image_form';
        }
    }else if($_SERVER['REQUEST_METHOD'] === 'GET'){
        return 'image_form'; 
    }

}
function result(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        return 'redirect:image_form';
    }
}
function ranking(&$model)
{
    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        $model['ranking'] = 'ranking';
        return 'ranking';
    }
}


function cart(&$model)
{
    $model['cart'] = get_cart();
    return 'partial/cart_view';
}

function add_to_cart()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];
        $product = get_product($id);

        $cart = &get_cart();
        $amount = isset($cart[$id]) ? $cart[$id]['amount'] + 1 : 1;

        $cart[$id] = ['name' => $product['name'], 'amount' => $amount];

        return 'redirect:' . $_SERVER['HTTP_REFERER'];
    }
}

function clear_cart()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION['cart'] = [];
        return 'redirect:' . $_SERVER['HTTP_REFERER'];
    }
}
