<?php

$products = [];

if(isset($_POST['btnAdd']))
{
    $product = (object)[
        'id' => $_POST['id'],
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'image' => $_POST['image']
    ];

    array_push($products, $product);
}

?>