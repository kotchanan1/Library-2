<?php
include_once "config/db.php";

$sql = "SELECT book.book_id, book.book_name, book.publish_date, 
        book.book_type, book.price, author.author_name
        FROM book
        LEFT JOIN author ON book.author_id = author.author_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>รายการหนังสือ</title>
</head>
<body>

<h2>📚 รายการหนังสือ</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>ชื่อหนังสือ</th>
        <th>วันที่พิมพ์</th>
        <th>ประเภท</th>
        <th>ราคา</th>
        <th>ผู้แต่ง</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['book_id']; ?></td>
        <td><?php echo $row['book_name']; ?></td>
        <td><?php echo $row['publish_date']; ?></td>
        <td><?php echo $row['book_type']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td><?php echo $row['author_name']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
