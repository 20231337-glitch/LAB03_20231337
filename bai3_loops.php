<?php
// bai3_loops.php
// Bài 3 – Vòng lặp: làm đủ 3 mục (A, B, C) để chắc điểm

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

$nRaw = $_GET["n"] ?? 25;
$n = (is_numeric($nRaw)) ? (int)$nRaw : 25;
if ($n < 0) $n = 0;

// B) Tổng chữ số của n (while)
$tmp = abs($n);
$sumDigits = 0;
if ($tmp === 0) {
    $sumDigits = 0;
} else {
    while ($tmp > 0) {
        $sumDigits += ($tmp % 10);
        $tmp = (int)($tmp / 10);
    }
}

// C) In số lẻ 1..N (continue bỏ chẵn; break dừng sớm khi vượt 15)
$odds = [];
for ($i = 1; $i <= $n; $i++) {
    if ($i % 2 === 0) continue;    // bỏ chẵn
    if ($i > 15) break;            // dừng sớm khi vượt 15
    $odds[] = $i;
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>LAB03 - Bài 3 - Vòng lặp</title>
  <style>
    table { border-collapse: collapse; }
    td, th { border:1px solid #999; padding:6px 10px; text-align:center; }
  </style>
</head>
<body>
  <h2>LAB03 - Bài 3: Vòng lặp</h2>

  <p>Test nhanh: <a href="bai3_loops.php?n=25">?n=25</a></p>

  <form method="get" style="margin-top:10px;">
    <label>n: </label>
    <input name="n" value="<?php echo h($nRaw); ?>">
    <button type="submit">Chạy</button>
  </form>

  <hr>

  <h3>A) Bảng cửu chương 1..9 (for lồng nhau)</h3>
  <table>
    <tr>
      <th>x</th>
      <?php for ($c = 1; $c <= 9; $c++): ?>
        <th><?php echo $c; ?></th>
      <?php endfor; ?>
    </tr>
    <?php for ($r = 1; $r <= 9; $r++): ?>
      <tr>
        <th><?php echo $r; ?></th>
        <?php for ($c = 1; $c <= 9; $c++): ?>
          <td><?php echo ($r * $c); ?></td>
        <?php endfor; ?>
      </tr>
    <?php endfor; ?>
  </table>

  <h3>B) Tổng chữ số của n (while)</h3>
  <p>n = <b><?php echo h($n); ?></b> → tổng chữ số = <b><?php echo h($sumDigits); ?></b></p>

  <h3>C) Số lẻ từ 1..N (continue bỏ chẵn, break khi vượt 15)</h3>
  <p>N = <b><?php echo h($n); ?></b></p>
  <p>Kết quả: <b><?php echo h(implode(", ", $odds)); ?></b></p>
  <p style="font-size: 13px; color:#444;">
    Ghi chú: vòng lặp sẽ dừng khi số lẻ vượt 15 (theo yêu cầu break).
  </p>

  <p><a href="index.php">← Về index</a></p>
</body>
</html>
