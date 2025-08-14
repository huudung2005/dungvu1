<?php
function tinhTong($a, $b) {
    return $a + $b;
}

function tinhHieu($a, $b) {
    return $a - $b;
}

function tinhTich($a, $b) {
    return $a * $b;
}

function tinhThuong($a, $b) {
    return $b == 0 ? "Không chia được cho 0" : $a / $b;
}

function laSoNguyenTo($n) {
    if ($n < 2) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

function laSoChan($n) {
    return $n % 2 == 0;
}
?>