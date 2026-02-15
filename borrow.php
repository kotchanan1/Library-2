<?php
include_once "config/db.php";

$sql = "SELECT borrow.borrow_id, borrow.borrow_date, borrow.return_date,
        book.book_name, members.fullname
        FROM borrow
        LEFT JOIN book ON borrow.book_id = book.book_id
        LEFT JOIN members ON borrow.member_id = members.member_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>ข้อมูลการยืม</title>
</head>
<body>

<h2>📖 รายการยืมหนังสือ</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>วันที่ยืม</th>
        <th>วันที่คืน</th>
        <th>หนังสือ</th>
        <th>ผู้ยืม</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['borrow_id']; ?></td>
        <td><?php echo $row['borrow_date']; ?></td>
        <td><?php echo $row['return_date']; ?></td>
        <td><?php echo $row['book_name']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
