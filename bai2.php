<?php
// Tạo mảng dữ liệu 100 cuốn sách
$books = [];
for ($i = 1; $i <= 100; $i++) {
    $books[] = [
        'stt' => $i,
        'ten' => "Tensach$i",
        'noidung' => "Noidung$i"
    ];
}

// Số dòng mỗi trang
$rows_per_page = 10;

// Xác định trang hiện tại
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Tính tổng số trang
$total_pages = ceil(count($books) / $rows_per_page);

// Giới hạn trang hiện tại trong khoảng [1, $total_pages]
if ($page > $total_pages) $page = $total_pages;

// Tính chỉ số bắt đầu
$start_index = ($page - 1) * $rows_per_page;
$books_to_display = array_slice($books, $start_index, $rows_per_page);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Danh sách sách</title>
    <style>
    table {
        border-collapse: collapse;
        width: 60%;
        margin: 20px auto;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 8px;
        text-align: center;
    }

    .pagination {
        text-align: center;
        margin-top: 20px;
    }

    .pagination a {
        margin: 0 5px;
        text-decoration: none;
        padding: 5px 10px;
        border: 1px solid #000;
        color: #000;
    }

    .pagination .active {
        background-color: #000;
        color: white;
    }
    </style>
</head>

<body>

    <table>
        <tr>
            <th>STT</th>
            <th>Tên sách</th>
            <th>Nội dung sách</th>
        </tr>
        <?php foreach ($books_to_display as $book): ?>
        <tr>
            <td><?= $book['stt'] ?></td>
            <td><?= $book['ten'] ?></td>
            <td><?= $book['noidung'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">&laquo; Trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
        <a href="?page=<?= $page + 1 ?>">Sau &raquo;</a>
        <?php endif; ?>
    </div>
    <p style="text-align:center; margin-top:30px;">
        <a href="index.html" style="color:#2980b9; text-decoration:none; font-weight:bold;">⬅ Quay về trang chủ</a>
    </p>

</body>

</html>