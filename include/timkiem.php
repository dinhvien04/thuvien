<?php
// Nhận từ khóa tìm kiếm từ form
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';

// Truy vấn cơ sở dữ liệu
$sql = "SELECT * FROM books WHERE title LIKE ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%".$searchTerm."%"; // Thêm ký tự wildcard
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

// Hiển thị kết quả
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<div class='book'>";
        echo "<h3>".$row['title']."</h3>";
        echo "<p>Giá: ".$row['price']." VNĐ</p>";
        echo "<button>Thêm vào giỏ</button>";
        echo "</div>";
    }
} else {
    echo "Không tìm thấy sách.";
}

$stmt->close();
$conn->close();
?>
