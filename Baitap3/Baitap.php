
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
</head>
<body>

    <h1>Quản lý sản phẩm</h1>

    <form action="session.php" method="POST">
        <label>Tên sản phẩm:</label>
        <input type="text" name="name" required>
        <br><br>

        <label>Giá sản phẩm:</label>
        <input type="number" name="price" required>
        <br><br>

        <button type="submit" name="add">Thêm sản phẩm</button>
    </form>

    <h2>Danh sách sản phẩm</h2>

    <ul>
        <?php
        session_start();

        if (isset($_SESSION['list'])) {
            foreach ($_SESSION['list'] as $id => $product) {
                echo "<li>";
                echo $product['name'] . " - " . $product['price'] . " VNĐ";

                echo " <form action='session.php' method='POST';'>";
                echo "<input type='hidden' name='id' value='$id'>";
                echo "<button type='submit' name='delete'>Xóa</button>";
                echo "</form>";

                echo "</li><br>";
            }
        } else {
            echo "<li>Chưa có sản phẩm nào.</li>";
        }
        ?>
    </ul>

</body>
</html>
