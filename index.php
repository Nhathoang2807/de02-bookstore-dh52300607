<?php
$conn = @mysqli_connect("127.0.0.1", "root", "", "bookstore");
if ($conn) {
    mysqli_set_charset($conn, "utf8");
    $res = mysqli_query($conn, "SELECT book_id, book_name, price FROM book LIMIT 10");
    echo "<h1>Bookstore PHP - MSSV: DH52300607</h1><ul>";
    while ($row = mysqli_fetch_assoc($res)) {
        echo "<li>[{$row['book_id']}] {$row['book_name']} - " . number_format($row['price']) . "đ</li>";
    }
    echo "</ul>";
} else {
    echo "<h1>Bookstore PHP Project - MSSV: DH52300607</h1>";
    echo "<p>Database: bookstore.sql (book, category, publisher, users, order, order_detail)</p>";
}
?>