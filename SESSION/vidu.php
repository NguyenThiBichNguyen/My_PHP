
<?php
session_start();
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            'name' => 'Áo dài',
            'price' => 150000,
        ],
        [
            'name' => 'Quần',
            'price' => 250000,
        ],
        [
            'name' => 'Áo',
            'price' => 200000,
        ]
    ];
}
?>

<?php
if (isset($_SESSION['products'])) {
    foreach ($_SESSION['products'] as $index => $item) {
        echo "Sản phẩm " . ($index + 1) . "<br>";
        echo "Tên: " . $item['name'] . "<br>";
        echo "Giá: " . number_format($item['price']) . " VNĐ<br>";
        echo "<br>";
    }
}
?>

</body>
</html>
