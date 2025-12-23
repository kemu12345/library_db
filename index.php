<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        h2, h3 { margin-bottom: 10px; }
        form { margin-bottom: 15px; }
        input, button { padding: 6px; margin: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        a { color: red; text-decoration: none; }
    </style>
</head>
<body>

<h2>Library Management System</h2>

<h3>Add New Book</h3>
<form action="add_book.php" method="POST">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit" name="submit">Add Book</button>
</form>

<hr>

<h3>Search by Category</h3>
<form method="GET">
    <input type="text" name="search" placeholder="Enter category...">
    <button type="submit">Search</button>
    <a href="index.php">Clear</a>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Qty</th>
        <th>Action</th>
    </tr>
    <?php
    $search = $_GET['search'] ?? '';
    $query = "SELECT * FROM books WHERE category LIKE '%$search%'";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['book_id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['author']}</td>
            <td>{$row['category']}</td>
            <td>{$row['quantity']}</td>
            <td><a href='delete_book.php?id={$row['book_id']}'>Delete</a></td>
        </tr>";
    }
    ?>
</table>

</body>
</html>