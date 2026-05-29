<?php $pagesDir = "./src/php/pages"?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Landing Page</title>
  <link rel="stylesheet" href="./src/css/landing-page.css">
</head>
  <body>
    <header id="header">
      <h1>Assignment Day 27</h1>
      <p>Made by: Aydin Ihsan</p>
    </header>
    <nav id="links">
      <ul>
        <?php
          for ($i = 1; $i <= 4; $i++) {
            echo "<li><a href=\"$pagesDir/soal$i.php\"><span class=\"redirect-button\">SOAL $i</span></a></li>";
          }
        ?>
      </ul>
    </nav>
  </body>
</html>