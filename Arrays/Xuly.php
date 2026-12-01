
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả học sinh</title>
</head>
<body>

<?php

if (isset($_POST["xem"])) {

    $namhoc = $_POST["namhoc"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $hk1 = $_POST["hk1"] ?? "";
    $hk2 = $_POST["hk2"] ?? "";

    $loi = [];

    // Kiểm tra email
    if ($email == "") {
        $loi[] = "Email không được để trống!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi[] = "Email không đúng định dạng!";
    }

    // Kiểm tra điểm học kỳ 1
    if ($hk1 == "") {
        $loi[] = "Điểm học kỳ 1 không được để trống!";
    }
    elseif (!is_numeric($hk1) || $hk1 < 0 || $hk1 > 10) {
        $loi[] = "Điểm học kỳ 1 phải từ 0 đến 10!";
    }

    // Kiểm tra điểm học kỳ 2
    if ($hk2 == "") {
        $loi[] = "Điểm học kỳ 2 không được để trống!";
    }
    elseif (!is_numeric($hk2) || $hk2 < 0 || $hk2 > 10) {
        $loi[] = "Điểm học kỳ 2 phải từ 0 đến 10!";
    }

    // Hiển thị lỗi
    if (count($loi) > 0) {

        foreach ($loi as $tb) {
            echo $tb . "<br>";
        }

    }
    else {

        // Tính điểm trung bình
        $dtb = ($hk1 + $hk2) / 2;

        // Xếp loại học lực
        if ($dtb > 9) {
            $xeploai = "Xuất sắc";
        }
        elseif ($dtb > 8) {
            $xeploai = "Giỏi";
        }
        elseif ($dtb > 7) {
            $xeploai = "Khá";
        }
        elseif ($dtb > 5) {
            $xeploai = "Trung bình";
        }
        else {
            $xeploai = "Yếu";
        }

        // Xét hạnh kiểm
        if ($dtb >= 8) {
            $hanhkiem = "Tốt";
        }
        elseif ($dtb >= 6.5) {
            $hanhkiem = "Khá";
        }
        elseif ($dtb >= 5) {
            $hanhkiem = "Trung bình";
        }
        else {
            $hanhkiem = "Yếu";
        }

        // Hiển thị kết quả
        echo "<h2>KẾT QUẢ HỌC TẬP</h2>";

        echo "Năm học: " . htmlspecialchars($namhoc) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Điểm học kỳ 1: " . $hk1 . "<br>";
        echo "Điểm học kỳ 2: " . $hk2 . "<br>";
        echo "Điểm trung bình: " . $dtb . "<br>";
        echo "Xếp loại học lực: " . $xeploai . "<br>";
        echo "Hạnh kiểm: " . $hanhkiem;

    }

}

?>

<br><br>
<a href="UI.html">Quay lại</a>

</body>
</html>
