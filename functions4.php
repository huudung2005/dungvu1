<?php
function timMax($arr) {
    return max($arr);
}

function timMin($arr) {
    return min($arr);
}

function tinhTong($arr) {
    return array_sum($arr);
}

function kiemTraTonTai($arr, $x) {
    return in_array($x, $arr);
}

function sapXepTangDan($arr) {
    sort($arr);
    return $arr;
}
?>