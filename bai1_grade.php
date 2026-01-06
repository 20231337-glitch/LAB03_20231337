<?php
// bai1_grade.php
// Bài 1 – Phân loại điểm (if/elseif/else)

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

$score = null;

// Nhận GET hoặc POST đều được
if (isset($_GET["score"])) $score = (float)$_GET["score"];
if (isset($_POST["score"])) $score = (float)$_POST["score"];

?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>LAB03 - Bài 1 - Phân loại điểm</title>
</head>
<body>
  <h2>LAB03 - Bài 1: Phân loại điểm</h2>

  <p>Test nhanh (GET):</p>
  <ul>
    <li><a href="bai1_grade.php?score=8.2">?score=8.2</a></li>
    <li><a href="bai1_grade.php?score=12">?score=12</a></li>
  </ul>

  <form method="post" style="margin-top:10px;">
    <label>Nhập điểm (0..10): </label>
    <input type="text" name="score" value="<?php echo isset($_POST["score"]) ? h($_POST["score"]) : ""; ?>">
    <button type="submit">Xếp loại</button>
  </form>

  <hr>

  <?php
  if ($score === null && !isset($_POST["score"])) {
      echo "<p><b>Hãy truyền</b> ?score=... hoặc nhập vào form bên trên.</p>";
  } else {
      // Validate
      if (!is_numeric($score) || $score < 0 || $score > 10) {
          echo "<p style='color:red'><b>Điểm không hợp lệ.</b> Vui lòng nhập trong khoảng 0..10.</p>";
      } else {
          // Phân loại
          if ($score >= 8.5) $rank = "Giỏi";
          elseif ($score >= 7.0) $rank = "Khá";
          elseif ($score >= 5.0) $rank = "Trung bình";
          else $rank = "Yếu";

          echo "<p>Điểm: <b>" . h($score) . "</b> – Xếp loại: <b>" . h($rank) . "</b></p>";
      }
  }
  ?>

  <p><a href="index.php">← Về index</a></p>
</body>
</html>
