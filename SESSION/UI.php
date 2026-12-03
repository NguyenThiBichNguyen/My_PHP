<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm SP mới</h1>
    <form action="add_product.php" method="post">
        <label for="name">Tên sản phẩm:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="price">Giá sản phẩm:</label>
        <input type="number" name="price" id="price" required><br><br>

        <input type="submit" value="Thêm sản phẩm">
    </form>
</body>
</html>