<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $qty = $_POST['quantity'];

    $sql = "INSERT INTO books (title, author, category, quantity) VALUES ('$title', '$author', '$category', '$qty')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // Redirect back to main page
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>