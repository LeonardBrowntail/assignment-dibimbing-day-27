<?php
  include "../utilities.php";
  $dataSiswa = [
    [
      "nama" => "Adam", "jurusan" => "Arsitektur", "nilai" => [90, 90, 90]
    ],
    [
      "nama" => "Budi", "jurusan" => "Biologi", "nilai" => [75, 75, 75]
    ],
    [
      "nama" => "Carla", "jurusan" => "Cybersecurity", "nilai" => [65, 65, 65]
    ]
  ];
  use function assignmentUtils\prosesDataSiswa;
  $newDataSiswa = prosesDataSiswa($dataSiswa);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment Day 27 - Soal 4</title>
  <link rel="stylesheet" href="/src/css/soal4.css">
</head>
  <body>
    <header id="header">
      <h1>
        Assignment Day 27 - Soal 4
      </h1>
    </header>
    <section id="input-data">
      <h2>Data masukkan</h2>
      <ul>
        <?php
          for ($id = 0; $id < count($dataSiswa); $id++) {
            echo "<li>";
            echo "Student $id: Nama => " . $dataSiswa[$id]['nama'] . ", Jurusan => " . $dataSiswa[$id]['jurusan'] . ", nilai => ";
            $arrayNilai = $dataSiswa[$id]['nilai'];
            foreach ($arrayNilai as $val) {
              echo "$val,";
            }
            echo "</li>";
          }
        ?>
      </ul>
    </section>
    <section id="result-data">
      <h2>Hasil keluaran</h2>
      <div>
        <p>Lulus:</p>
        <ul>
          <?php
            foreach ($newDataSiswa['lulus'] as $siswa) {
              echo "<li>";
              echo "Nama: {$siswa['nama']}, Jurusan: {$siswa['jurusan']}, Nilai:";
              foreach ($siswa['nilai'] as $nilai) {
                echo "$nilai, ";
              }
              echo "Rata-rata: {$siswa['rataRata']}, Status: {$siswa['status']}";
              echo "</li>"; 
            }
          ?>
        </ul>
      </div>
      <div>
        <p>Tidak lulus:</p>
        <ul>
          <?php
            foreach ($newDataSiswa['gagal'] as $siswa) {
              echo "<li>";
              echo "Nama: {$siswa['nama']}, Jurusan: {$siswa['jurusan']}, Nilai:";
              foreach ($siswa['nilai'] as $nilai) {
                echo "$nilai, ";
              }
              echo "Rata-rata: {$siswa['rataRata']}, Status: {$siswa['status']}";
              echo "</li>"; 
            }
          ?>
        </ul>
      </div>
    </section>
    <div id="return-button">
      <a href="/index.php"><span class="redirect-button">RETURN</span></a>
    </div>
  </body>
</html>