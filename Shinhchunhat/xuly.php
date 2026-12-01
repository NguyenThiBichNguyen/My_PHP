<?php
// if (isset($_POST['tinh'])) {
//     $dai = $_POST['dai'];
//     $rong = $_POST['rong'];
//     $dt = $dai * $rong;
// }

include("Shcn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dai = $_POST['dai'];
    $rong = $_POST['rong'];

    if ($dai > 0 && $rong > 0) {
        $dt = $dai * $rong;

        if ($dt > 90) {
            $xeploai = "Xuất sắc";
        } elseif ($dt > 80) {
            $xeploai = "Giỏi";
        } elseif ($dt > 70) {
            $xeploai = "Khá";
        } elseif ($dt > 60) {
            $xeploai = "Trung bình";
        } else {
            $xeploai = "Yếu";
        }

    } else {
        $dt = "Dữ liệu không hợp lệ";
        $xeploai = "";
    }
}
?>
