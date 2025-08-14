<?php
require 'functions3.php';

$so1 = (int)$_POST['so1'];
$so2 = isset($_POST['so2']) ? (int)$_POST['so2'] : 0;
$pheptinh = $_POST['pheptinh'];

$tenPhepTinh = [
    'cong' => 'Cộng (+)',
    'tru' => 'Trừ (-)',
    'nhan' => 'Nhân (×)',
    'chia' => 'Chia (÷)',
    'nguyento' => 'Kiểm tra nguyên tố',
    'chanle' => 'Kiểm tra chẵn/lẻ'
];

switch ($pheptinh) {
    case 'cong':
        $ketqua = "$so1 + $so2 = " . tinhTong($so1, $so2);
        break;
    case 'tru':
        $ketqua = "$so1 - $so2 = " . tinhHieu($so1, $so2);
        break;
    case 'nhan':
        $ketqua = "$so1 × $so2 = " . tinhTich($so1, $so2);
        break;
    case 'chia':
        $thuong = tinhThuong($so1, $so2);
        $ketqua = is_numeric($thuong) ? "$so1 ÷ $so2 = $thuong" : $thuong;
        break;
    case 'nguyento':
        $ketqua = laSoNguyenTo($so1) ? "$so1 là số nguyên tố" : "$so1 không phải là số nguyên tố";
        break;
    case 'chanle':
        $ketqua = laSoChan($so1) ? "$so1 là số chẵn" : "$so1 là số lẻ";
        break;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Kết quả phép tính</title>
    <link rel="stylesheet" href="style3.css">
</head>

<body>
    <div class="container">
        <h2>PHÉP TÍNH TRÊN HAI SỐ</h2>
        <table>
            <tr>
                <td>Chọn phép tính:</td>
                <td><?php echo $tenPhepTinh[$pheptinh]; ?></td>
            </tr>
            <tr>
                <td>Số 1:</td>
                <td><?php echo $so1; ?></td>
            </tr>
            <?php if (in_array($pheptinh, ['cong', 'tru', 'nhan', 'chia'])): ?>
            <tr>
                <td>Số 2:</td>
                <td><?php echo $so2; ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <td>Kết quả:</td>
                <td><?php echo $ketqua; ?></td>
            </tr>
        </table>
        <a href="index3.php">Quay lại trang trước</a>
    </div>
</body>

</html>