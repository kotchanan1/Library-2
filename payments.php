<?php
include_once "config/db.php";

$sql = "SELECT payment_history.payment_id,
        payment_history.payment_type,
        payment_history.amount,
        payment_history.payment_date,
        payment_history.note,
        m1.fullname AS member_name,
        m2.fullname AS admin_name
        FROM payment_history
        LEFT JOIN members m1 ON payment_history.member_id = m1.member_id
        LEFT JOIN members m2 ON payment_history.admin_id = m2.member_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>ประวัติการชำระเงิน</title>
</head>
<body>

<h2>💰 ประวัติค่าปรับ</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>ประเภท</th>
        <th>จำนวนเงิน</th>
        <th>วันที่ชำระ</th>
        <th>สมาชิก</th>
        <th>บรรณารักษ์</th>
        <th>หมายเหตุ</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['payment_id']; ?></td>
        <td><?php echo $row['payment_type']; ?></td>
        <td><?php echo $row['amount']; ?></td>
        <td><?php echo $row['payment_date']; ?></td>
        <td><?php echo $row['member_name']; ?></td>
        <td><?php echo $row['admin_name']; ?></td>
        <td><?php echo $row['note']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
