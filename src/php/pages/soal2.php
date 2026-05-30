<?php 
  include "../utilities.php";
  $scoreCount = $_POST['scoreCount'] ?? 0;
  $scoreArray = [];
  if ($scoreCount > 0) {
    for ($i = 1; $i <= $scoreCount; $i++) {
      $score = $_POST["score$i"] ?? 0;
      array_push($scoreArray, $score ?? 0);
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment Day 27 - Soal 2</title>
  <link rel="stylesheet" href="/src/css/soal2.css">
</head>
  <body>
    <header id="header">
      <h1>
        Assignment Day 27 - Soal 2
      </h1>
    </header>
    <section id="content">
      <form action="soal2.php" method="post" id="main-form">
        <div>
          <label for="scoreCount">Score count:&nbsp;</label>
          <input type="number" name="scoreCount" id="scoreCount" class="input-field" value="<?php echo $scoreCount ?>">
          <input type="submit" class="input-field" value="Set Count">
        </div>
        <p>Score input</p>
        <div id="input-fields">
          <?php
            if (!isset($scoreCount)) {
              echo "<p>No data is provided</p>";
            } else {
              if ($scoreCount == 0) {
                echo "<p>-</p>";
              } else {
                for ($i = 1; $i <= $scoreCount; $i++) {
                  echo "<div>";
                  echo "<label for=\"score$i\">Score $i:&nbsp;</label>";
                  echo "<input type=\"number\" name=\"score$i\" id=\"score$i\" class=\"input-field\" value=\"" . $scoreArray[$i-1] . "\">";
                  echo "</div>";
                }
                echo "<input type=\"submit\" class=\"input-field\" id=\"grade-score-button\" value=\"Grade scores\">";
              }
            }
          ?>
        </div>
      </form>
    </section>
    <section>
      <p>Resulting grade(s):</p>
      <?php
        use function assignmentUtils\tentukanGrade;
        foreach ($scoreArray as $score) {
          $grade = tentukanGrade($score);
          echo "<p>Skor: $score, Grade: $grade";
        }
      ?>
    </section>
    <div id="return-button">
      <a href="/index.php"><span class="redirect-button">RETURN</span></a>
    </div>
  </body>
</html>