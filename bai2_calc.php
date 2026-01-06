<?php
// bai2_calc.php
// Bài 2 – Máy tính mini (switch–case)

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
function fmt($x) {
    if (!is_numeric($x)) return (string)$x;
    $x = (float)$x;
    if (floor($x) == $x) return (string)(int)$x;
    $s = rtrim(rtrim(number_format($x, 10, ".", ""), "0"), ".");
    return $s === "" ? "0" : $s;
}

$a  = $_GET["a"] ?? null;
$b  = $_GET["b"] ?? null;
$op = $_GET["op"] ?? null; // add|sub|mul|div

?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>LAB03 - Bài 2 - Máy tính switch</title>
</head>
<body>
  <h2>LAB03 - Bài 2: Máy tính mini (switch-case)</h2>

  <p>Test nhanh:</p>
  <ul>
    <li><a href="bai2_calc.php?a=10&b=3&op=mul">a=10&b=3&op=mul</a></li>
    <li><a href="bai2_calc.php?a=10&b=0&op=div">a=10&b=0&op=div</a></li>
  </ul>

  <form method="get" style="margin-top:10px;">
    <label>a: </label><input name="a" value="<?php echo h($a ?? ""); ?>">
    <label>b: </label><input name="b" value="<?php echo h($b ?? ""); ?>">
    <label>op: </label>
    <select name="op">
      <option value="add" <?php echo ($op==="add")?"selected":""; ?>>add (+)</option>
      <option value="sub" <?php echo ($op==="sub")?"selected":""; ?>>sub (-)</option>
      <option value="mul" <?php echo ($op==="mul")?"selected":""; ?>>mul (*)</option>
      <option value="div" <?php echo ($op==="div")?"selected":""; ?>>div (/)</option>
    </select>
    <button type="submit">Tính</button>
  </form>

  <hr>

  <?php
  if ($a === null || $b === null || $op === null) {
      echo "<p><b>Hãy truyền</b> a, b, op qua URL hoặc nhập form.</p>";
      echo "<p>Ví dụ: <code>?a=10&b=3&op=mul</code></p>";
  } elseif (!is_numeric($a) || !is_numeric($b)) {
      echo "<p style='color:red'><b>Lỗi:</b> a và b phải là số.</p>";
  } else {
      $aVal = (float)$a;
      $bVal = (float)$b;

      $symbol = "?";
      $result = null;
      $error = null;

      switch ($op) {
          case "add":
              $symbol = "+";
              $result = $aVal + $bVal;
              break;
          case "sub":
              $symbol = "-";
              $result = $aVal - $bVal;
              break;
          case "mul":
              $symbol = "*";
              $result = $aVal * $bVal;
              break;
          case "div":
              $symbol = "/";
              if ($bVal == 0.0) $error = "Không chia được cho 0";
              else $result = $aVal / $bVal;
              break;
          default:
              $error = "op không hợp lệ (chỉ add|sub|mul|div)";
              break;
      }

      if ($error !== null) {
          echo "<p style='color:red'><b>Lỗi:</b> " . h($error) . "</p>";
      } else {
          echo "<p><b>" . h(fmt($aVal)) . " $symbol " . h(fmt($bVal)) . " = " . h(fmt($result)) . "</b></p>";
      }
  }
  ?>

  <p><a href="index.php">← Về index</a></p>
</body>
</html>
