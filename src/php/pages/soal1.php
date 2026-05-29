<?php
  include '../utilities.php';
  $nama = "Ahmad Surya";
  $usia = 34;
  $saldo = 15000000;
  $statusAktif = "aktif";
  $listHobi = ["Makan", "Tidur", "Bermain"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment Day 27 - Soal 1</title>
  <link rel="stylesheet" href="/src/css/soal1.css">
</head>
<body>
  <header>
    <h1>Assignment Day 27 - Soal 1</h1>
  </header>
  <section id="user-profile">
    <h2>Profil Pengguna</h2>
    <?php
      use function assignmentUtils\tampilkanProfil;
      tampilkanProfil($nama, $usia, $saldo, $statusAktif, $listHobi);
    ?>
  </section>
  <section id="data-dump">
    <p>Data Dump:</p>
    <code>
      <?php
        var_dump($nama);
        echo "<br>";
        var_dump($usia);
        echo "<br>";
        var_dump($saldo);
        echo "<br>";
        var_dump($statusAktif);
        echo "<br>";
        var_dump($listHobi);
      ?>
    </code>
  </section>
  <footer id="footer">
    <a href="/index.php"><span class="redirect-button">RETURN</span></a>
  </footer>
</body>
</html>