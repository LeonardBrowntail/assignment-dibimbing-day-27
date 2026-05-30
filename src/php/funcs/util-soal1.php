<?php
  namespace assignmentUtils;

  function tampilkanProfil(string $nama, int $usia, int $saldo, string $status, array $hobi) : void {
    // show all normal entries
    echo "<ul>";
    echo "<li>Nama: $nama</li>";
    echo "<li>Usia: $usia</li>";
    $strSaldo = number_format($saldo, 2, ',', '.');
    echo "<li>Saldo: Rp.$strSaldo</li>";
    echo "<li>Status: $status</li>";
    echo "</ul>";

    // iterate through hobbies
    echo "<p>Hobi:";
    if (count($hobi) == 0) {
      echo " Pengguna tidak memiliki hobi</p>";
      return;
    };
    echo "</p>";
    echo "<ul>";
    for ($i = 0; $i < count($hobi); $i++) {
      echo "<li>". $i+1 . ". $hobi[$i]</li>";
    }
    echo "</ul>";
    return;
  }