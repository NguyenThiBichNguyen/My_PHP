
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin sản phẩm</title>
</head>
<body>

    <?php

    if (isset($_POST["ok"])) {

        $products = array(
            $_POST["id"] => array(
                'name' => $_POST["name"],
                'image' => $_POST["image"],
                'price' => $_POST["price"]
            )
        );

        echo "<h2>THÔNG TIN SẢN PHẨM</h2>";

        foreach ($products as $id => $value) {

            echo "ID: " . $id . "<br>";
            echo "Name: " . $value['name'] . "<br>";
            echo "Image: " . $value['image'] . "<br>";
            echo "Price: " . $value['price'] . "<br>";

        }

    }

    ?>

    <br>
    <a href="UI.html">Quay lại</a>

</body>
</html>
