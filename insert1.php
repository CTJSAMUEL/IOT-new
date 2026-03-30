<?php
include("db.php");
$data = json_decode(file_get_contents("php://input"), true);
if(isset($data['temperature']) && isset($data['humidity'])){
    $temperature = $data['temperature'];
    $humidity = $data['humidity'];
$insert=mysqli_query($conn,"INSERT INTO sensor_data (temperature, humidity) VALUES ($temperature,  $humidity )");
if($insert){
    echo"success";
}else{
    echo"invalid data";
}
}
?>