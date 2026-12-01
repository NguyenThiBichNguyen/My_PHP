<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- <?php
// if (isset($_POST['tinh'])) {
//     $dai = $_POST['dai'];
//     $rong = $_POST['rong'];
//     $dt = $dai * $rong;
// }
?> -->

<form method="POST">
    <h2>DIỆN TÍCH HÌNH CHỮ NHẬT</h2>

    Chiều dài:
    <input type="number" name="dai" value="<?php echo $_POST['dai'] ?? ''; ?>">
    <br><br>

    Chiều rộng:
    <input type="number" name="rong" value="<?php echo $_POST['rong'] ?? ''; ?>">
    <br><br>

    Diện tích:
    <input type="text" value="<?php echo $dt ?? ''; ?>" readonly>
    <br><br>

    <input type="submit" name="tinh" value="Tính">
</form>

</body>
</html>