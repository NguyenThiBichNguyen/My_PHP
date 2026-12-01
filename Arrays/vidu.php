<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php 
$colors= array("red","green","blue","yellow");
foreach($colors as $color){
    echo "<span style= 'color: $color;'>$color </span><br>";
}
?>
<?php
$age= array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
foreach($age as $key => $value){
    echo "$key is $value" . "<br>";
}?>
<?php
$course= array(
    'FRONEND'=> array('title'=> 'Khóa lập trình Frontend', 
                        'time'=> '3 tháng'),
    'BACKEND'=> array('title'=> 'Khóa lập trình Backend', 
                        'time'=> '4 tháng'),  
    )
foreach($course as $k => $v){
    echo "{$k} <br/>";
    echo "--{$v['title']} <br/>";
    echo "--{$v['time']} <br/>";
}?>
</body>
</html>