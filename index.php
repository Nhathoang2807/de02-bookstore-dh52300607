<?php
$books = [
    ["id" => 1, "title" => "Lập trình Mã nguồn mở", "price" => "120.000đ"],
    ["id" => 2, "title" => "Thực hành Docker & CI/CD", "price" => "150.000đ"]
];
echo "<h1>Bookstore PHP - MSSV: DH52300607</h1><ul>";
foreach ($books as $b) {
    echo "<li>{$b['title']} - {$b['price']}</li>";
}
echo "</ul>";
?>