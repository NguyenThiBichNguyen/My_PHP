
<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

$products = &$_SESSION['products'];

if (isset($_POST['add'])) {
    $product = (object)[
        'id' => $_POST['id'],
        'name' => $_POST['name'],
        'price' => $_POST['price']
    ];

    array_push($products, $product);
    echo "<script>alert('Thêm thành công!');</script>";
}

if (isset($_POST['edit'])) {
    foreach ($products as $product) {
        if ($product->id == $_POST['id']) {
            $product->name = $_POST['name'];
            $product->price = $_POST['price'];
        }
    }

    echo "<script>alert('Sửa thành công!');</script>";
}

if (isset($_GET['delete'])) {
    foreach ($products as $key => $product) {
        if ($product->id == $_GET['delete']) {
            unset($products[$key]);
        }
    }

    echo "<script>alert('Xóa thành công!');</script>";
}

$editProduct = null;

if (isset($_GET['edit'])) {
    foreach ($products as $product) {
        if ($product->id == $_GET['edit']) {
            $editProduct = $product;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quản lý sản phẩm</title>
</head>
<body>

<h2>QUẢN LÝ SẢN PHẨM</h2>

<form method="POST">

    ID:
    <input type="text" name="id"
        value="<?= $editProduct ? $editProduct->id : '' ?>"
        <?= $editProduct ? 'readonly' : '' ?> required>
    <br><br>

    Tên:
    <input type="text" name="name"
        value="<?= $editProduct ? $editProduct->name : '' ?>" required>
    <br><br>

    Giá:
    <input type="number" name="price"
        value="<?= $editProduct ? $editProduct->price : '' ?>" required>
    <br><br>

    <?php if ($editProduct): ?>
        <button type="submit" name="edit">Cập nhật</button>
        <a href="admin.php">Hủy</a>
    <?php else: ?>
        <button type="submit" name="add">Thêm</button>
    <?php endif; ?>

</form>

<h3>Danh sách sản phẩm</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Giá</th>
        <th>Thao tác</th>
    </tr>

    <?php foreach ($products as $product): ?>
    <tr>
        <td><?= $product->id ?></td>
        <td><?= $product->name ?></td>
        <td><?= $product->price ?></td>
        <td>
            <a href="admin.php?edit=<?= $product->id ?>"
               onclick="return confirm('Bạn muốn sửa sản phẩm này?')">
                Sửa
            </a>

            <a href="admin.php?delete=<?= $product->id ?>"
               onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                Xóa
            </a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>

