<?php
include_once "config/db.php";

$sql = "SELECT book.book_id, book.book_name, book.price,
        author.author_name
        FROM book
        LEFT JOIN author ON book.author_id = author.author_id
        ORDER BY book.book_id DESC
        LIMIT 8";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Dashboard</title>
    <style>
        body {
            margin:0;
            font-family: Arial;
            background:#f4f6fb;
            display:flex;
        }

        /* SIDEBAR */
        .sidebar {
            width:220px;
            background:white;
            height:100vh;
            padding:20px;
            box-shadow:2px 0 10px rgba(0,0,0,0.05);
        }

        .sidebar h2 {
            margin-bottom:30px;
        }

        .sidebar a {
            display:block;
            padding:10px 0;
            color:#555;
            text-decoration:none;
        }

        .sidebar a:hover {
            color:#6c63ff;
        }

        /* MAIN */
        .main {
            flex:1;
            padding:30px;
        }

        .banner {
            background:linear-gradient(90deg,#6c63ff,#8e7dff);
            padding:30px;
            border-radius:15px;
            color:white;
            margin-bottom:30px;
        }

        .books {
            display:grid;
            grid-template-columns: repeat(4,1fr);
            gap:20px;
        }

        .card {
            background:white;
            padding:15px;
            border-radius:15px;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
            text-align:center;
        }

        .card img {
            width:100px;
            height:130px;
        }

        .price {
            color:#ff4d6d;
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>📚 Library</h2>
    <a href="#">Home</a>
    <a href="books.php">Books</a>
    <a href="borrow.php">Borrow</a>
    <a href="members.php">Members</a>
    <a href="payments.php">Payments</a>
</div>

<div class="main">

    <div class="banner">
        <h2>Welcome to Library System</h2>
        <p>ระบบจัดการห้องสมุดออนไลน์</p>
    </div>

    <h3>Popular Books</h3>

    <div class="books">
        <?php while($row = $result->fetch_assoc()) { ?>
            <div class="card">
                <img src="https://via.placeholder.com/100x130">
                <h4><?php echo $row['book_name']; ?></h4>
                <p><?php echo $row['author_name']; ?></p>
                <p class="price">฿ <?php echo $row['price']; ?></p>
            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>
