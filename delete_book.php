<?php
include 'db.php';
if (isset($_GET['id'])) {
    $book_id = $_GET['id'];
    $sql = "DELETE FROM books WHERE book_id = $book_id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // Redirect back to main page
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No book ID specified.";
}