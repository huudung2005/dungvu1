<?php require 'functions4.php'; ?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Array Functions - Nhập từ bàn phím</title>
    <link rel="stylesheet" href="style4.css">
</head>

<body>
    <div class="container">
        <h2>Array Functions</h2>
        <form method="post">
            <label>Nhập các số cách nhau bởi dấu phẩy (ví dụ: 5,2,9,1,7,3):</label><br>
            <input type="text" name="mang" required style="width:100%;padding:5px;"><br><br>

            <label>Nhập số cần kiểm tra có trong mảng không:</label><br>
            <input type="number" name="kiemtra" required style="width:100%;padding:5px;"><br><br>

            <input type="submit" value="Xử lý">
        </form>

        <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $chuoiMang = trim($_POST['mang']);
        $phanTuCanKiemTra = (int)$_POST['kiemtra'];

        // Tách chuỗi thành mảng số
        $mang = array_map('intval', explode(',', $chuoiMang));

        // Gọi hàm xử lý
        $max = timMax($mang);
        $min = timMin($mang);
        $tong = tinhTong($mang);
        $kiemtra = kiemTraTonTai($mang, $phanTuCanKiemTra) ? "$phanTuCanKiemTra có trong mảng" : "$phanTuCanKiemTra không có trong mảng";
        $mangSapXep = sapXepTangDan($mang);

        echo "<div class='box'>";
        echo "<p><strong>Mảng ban đầu:</strong> " . implode(', ', $mang) . "</p>";
        echo "<p><strong>Giá trị lớn nhất trong mảng:</strong> $max</p>";
        echo "<p><strong>Giá trị nhỏ nhất trong mảng:</strong> $min</p>";
        echo "<p><strong>Tổng các phần tử trong mảng:</strong> $tong</p>";
        echo "<p><strong>Mảng sau khi sắp xếp:</strong> " . implode(', ', $mangSapXep) . "</p>";
        echo "<p><strong>$kiemtra</strong></p>";
        echo "</div>";
    }
    ?>
    </div>
    <p style="text-align:center; margin-top:30px;">
        <a href="index.html" style="color:#2980b9; text-decoration:none; font-weight:bold;">⬅ Quay về trang chủ</a>
    </p>
</body>

</html>