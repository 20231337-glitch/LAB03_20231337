<?php
require_once "functions.php";

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
function fmt($x) {
    if (!is_numeric($x)) return (string)$x;
    $x = (float)$x;
    if (floor($x) == $x) return (string)(int)$x;
    $s = rtrim(rtrim(number_format($x, 10, ".", ""), "0"), ".");
    return $s === "" ? "0" : $s;
}

$action = $_GET["action"] ?? "home";

$a = $_GET["a"] ?? "";
$b = $_GET["b"] ?? "";
$n = $_GET["n"] ?? "";

echo "<h2>LAB03 - Mini Utility</h2>";
echo "<p>
<a href='?action=max&a=10&b=22'>Max</a> |
<a href='?action=min&a=10&b=22'>Min</a> |
<a href='?action=prime&n=17'>Prime</a> |
<a href='?action=fact&n=6'>Factorial</a> |
<a href='?action=gcd&a=12&b=18'>GCD</a>
</p>";

echo "<p>
<a href='bai1_grade.php'>Bài 1 (Grade)</a> |
<a href='bai2_calc.php'>Bài 2 (Calc)</a> |
<a href='bai3_loops.php?n=25'>Bài 3 (Loops)</a>
</p>";

echo "<hr>";

echo "<h3>Form test nhanh (bonus)</h3>";
echo "<form method='get'>
  <label>Action: </label>
  <select name='action'>
    <option value='max' ".($action==='max'?'selected':'').">max</option>
    <option value='min' ".($action==='min'?'selected':'').">min</option>
    <option value='prime' ".($action==='prime'?'selected':'').">prime</option>
    <option value='fact' ".($action==='fact'?'selected':'').">fact</option>
    <option value='gcd' ".($action==='gcd'?'selected':'').">gcd</option>
  </select>
  <label>a:</label><input name='a' value='".h($a)."'>
  <label>b:</label><input name='b' value='".h($b)."'>
  <label>n:</label><input name='n' value='".h($n)."'>
  <button type='submit'>Run</button>
</form>";

echo "<hr>";

$err = null;
$out = "";

switch ($action) {
    case "home":
        $out = "Chọn action ở menu hoặc form để test.";
        break;

    case "max":
        if ($a === "" || $b === "") $err = "Thiếu tham số a hoặc b.";
        elseif (!is_numeric($a) || !is_numeric($b)) $err = "a và b phải là số.";
        else $out = "max(" . fmt($a) . ", " . fmt($b) . ") = <b>" . fmt(max2((float)$a, (float)$b)) . "</b>";
        break;

    case "min":
        if ($a === "" || $b === "") $err = "Thiếu tham số a hoặc b.";
        elseif (!is_numeric($a) || !is_numeric($b)) $err = "a và b phải là số.";
        else $out = "min(" . fmt($a) . ", " . fmt($b) . ") = <b>" . fmt(min2((float)$a, (float)$b)) . "</b>";
        break;

    case "prime":
        if ($n === "") $err = "Thiếu tham số n.";
        elseif (!is_numeric($n)) $err = "n phải là số nguyên.";
        else {
            $nInt = (int)$n;
            $out = "n = <b>" . h($nInt) . "</b> → " . (isPrime($nInt) ? "<b>Prime (nguyên tố)</b>" : "<b>Not prime</b>");
        }
        break;

    case "fact":
        if ($n === "") $err = "Thiếu tham số n.";
        elseif (!is_numeric($n)) $err = "n phải là số nguyên.";
        else {
            $nInt = (int)$n;
            $res = factorial($nInt);
            if ($res === null) $err = "n < 0 nên không tính được giai thừa.";
            else $out = $nInt . "! = <b>" . h($res) . "</b>";
        }
        break;

    case "gcd":
        if ($a === "" || $b === "") $err = "Thiếu tham số a hoặc b.";
        elseif (!is_numeric($a) || !is_numeric($b)) $err = "a và b phải là số nguyên.";
        else {
            $aInt = (int)$a;
            $bInt = (int)$b;
            $out = "gcd(" . h($aInt) . ", " . h($bInt) . ") = <b>" . h(gcd($aInt, $bInt)) . "</b>";
        }
        break;

    default:
        $err = "Action không hợp lệ.";
        break;
}

if ($err !== null) {
    echo "<p style='color:red'><b>Lỗi:</b> " . h($err) . "</p>";
} else {
    echo "<p>$out</p>";
}

echo "<hr>";
echo "<p><b>Link test mẫu:</b></p>";
echo "<ul>
<li><a href='?action=max&a=10&b=22'>?action=max&a=10&b=22</a></li>
<li><a href='?action=min&a=10&b=22'>?action=min&a=10&b=22</a></li>
<li><a href='?action=prime&n=17'>?action=prime&n=17</a></li>
<li><a href='?action=fact&n=6'>?action=fact&n=6</a></li>
<li><a href='?action=gcd&a=12&b=18'>?action=gcd&a=12&b=18</a></li>
</ul>";
?>
