<?php
include("db.php");
$latest = $conn->query("SELECT * FROM sensor_data ORDER BY id DESC LIMIT 1")->fetch_assoc();
$data = $conn->query("SELECT * FROM sensor_data ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>IoT Dashboard</title>
    <meta http-equiv="refresh" content="5">
</head>

<body>

<h1>Dashboard</h1>
<table border="2">
<tr>
    <th>ID</th>
    <th>Temperature</th>
    <th>Humidity</th>
    <th>Time</th>
</tr>
<?php while($row = $data->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['temperature']; ?></td>
    <td><?php echo $row['humidity']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>