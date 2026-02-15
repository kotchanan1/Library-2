<?php
include_once "config/db.php";

$sql = "SELECT * FROM members";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>สมาชิก</title>
</head>
<body>

<h2>👤 รายชื่อสมาชิก</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>ชื่อ</th>
        <th>วันเกิด</th>
        <th>เบอร์</th>
        <th>Email</th>
        <th>Role</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['member_id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['birth_date']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['role']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
