
<?php
session_start();

if (!isset($_SESSION['list'])) {
    $_SESSION['list'] = [];
}

if (isset($_POST['add'])) {
    $newProduct = [
        'name' => $_POST['name'],
        'price' => $_POST['price']
    ];

    array_push($_SESSION['list'], $newProduct);
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    unset($_SESSION['list'][$id]);
}

header('Location: Baitap.php');
exit;
?>
