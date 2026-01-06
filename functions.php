<?php
// functions.php
// LAB03 - IT3220
// Mô tả: Thư viện hàm dùng lại: max/min, isPrime, factorial, gcd (Euclid).

/**
 * Trả về số lớn hơn trong 2 số.
 */
function max2($a, $b) {
    return ($a > $b) ? $a : $b;
}

/**
 * Trả về số nhỏ hơn trong 2 số.
 */
function min2($a, $b) {
    return ($a < $b) ? $a : $b;
}

/**
 * Kiểm tra số nguyên tố.
 * @param int $n
 * @return bool true nếu n là số nguyên tố, ngược lại false
 */
function isPrime(int $n): bool {
    if ($n < 2) return false;
    if ($n === 2) return true;
    if ($n % 2 === 0) return false;
    for ($i = 3; $i * $i <= $n; $i += 2) {
        if ($n % $i === 0) return false;
    }
    return true;
}

/**
 * Tính giai thừa n! (n >= 0). Nếu n < 0 trả về null.
 * @param int $n
 * @return int|float|null
 */
function factorial(int $n) {
    if ($n < 0) return null;
    $res = 1;
    for ($i = 2; $i <= $n; $i++) $res *= $i;
    return $res;
}

/**
 * Tính ƯCLN (GCD) theo thuật toán Euclid.
 * @param int $a
 * @param int $b
 * @return int
 */
function gcd(int $a, int $b): int {
    $a = abs($a);
    $b = abs($b);
    if ($a === 0) return $b;
    if ($b === 0) return $a;

    while ($b !== 0) {
        $r = $a % $b;
        $a = $b;
        $b = $r;
    }
    return $a;
}
?>
