
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xét điểm năm học</title>
</head>
<body>

    <h2>QUẢN LÝ ĐIỂM HỌC SINH</h2>

    <form method="post" action="">

        Chọn năm học:
        <select name="namhoc">
            <option value="1">Năm học 1</option>
            <option value="2">Năm học 2</option>
        </select>

        <br><br>

        Điểm học kỳ 1:
        <input type="number" name="hk1" min="0" max="10" step="0.1" required>

        <br><br>

        Điểm học kỳ 2:
        <input type="number" name="hk2" min="0" max="10" step="0.1" required>

        <br><br>

        <button type="submit" name="tinh">Tính kết quả</button>

    </form>

    <?php
        if (isset($_POST["tinh"])) {

            $namhoc = $_POST["namhoc"];
            $hk1 = $_POST["hk1"];
            $hk2 = $_POST["hk2"];

            $dtb = ($hk1 + $hk2) / 2;

            echo "<h3>Kết quả:</h3>";

            echo "Năm học: " . $namhoc . "<br>";
            echo "Điểm học kỳ 1: " . $hk1 . "<br>";
            echo "Điểm học kỳ 2: " . $hk2 . "<br>";
            echo "Điểm trung bình: " . $dtb . "<br>";

        }
    ?>

</body>
</html>
