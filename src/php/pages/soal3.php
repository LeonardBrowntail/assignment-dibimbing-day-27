<?php
  require "../utilities.php";
  use function assignmentUtils\hitungTotalBelanja;
  $daftarBelanja = [
    ["nama" => "A", "harga" => 12000.0, "qty" => 1],
    ["nama" => "B", "harga" => 7500.0, "qty" => 2],
    ["nama" => "C", "harga" => 23000.0, "qty" => 1],
  ];
  $daftarBelanja2 = [
    ["nama" => "A", "harga" => 12000.0, "qty" => 2],
    ["nama" => "B", "harga" => 7500.0, "qty" => 4],
    ["nama" => "C", "harga" => 23000.0, "qty" => 3],
    ["nama" => "D", "harga" => 53000.0, "qty" => 1],
  ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignment Day 27 - Soal 3</title>
  <link rel="stylesheet" href="/src/css/soal3.css">
</head>
<body>
  <header>
    <h1>Assignment Day 27 - Soal 3</h1>
  </header>
  <section>
    <h2>
      Data Masukan
    </h2>
    <div>
      <p>Pelanggan pertama:</p>
      <ul>
        <?php
          foreach ($daftarBelanja as $belanjaan) {
            $harga = number_format($belanjaan['harga'], 2, ',', '.');
            echo "<li>";
            echo "Nama: {$belanjaan['nama']}, ";
            echo "Harga: Rp$harga, ";
            echo "Jumlah: {$belanjaan['qty']}";
            echo "</li>";
          }
        ?>
      </ul>
    </div>
    <div>
      <p>Pelanggan Kedua:</p>
      <ul>
        <?php
          foreach ($daftarBelanja2 as $belanjaan) {
            $harga = number_format($belanjaan['harga'], 2, ',', '.');
            echo "<li>";
            echo "Nama: {$belanjaan['nama']}, ";
            echo "Harga: Rp$harga, ";
            echo "Jumlah: {$belanjaan['qty']}";
            echo "</li>";
          }
        ?>
      </ul>
    </div>
  </section>
  <section>
    <h2>
      Data Keluaran
    </h2>
    <div>
      <h3>Pelanggan pertama</h3>
      <p>
        <?php
          $totalBelanja = hitungTotalBelanja($daftarBelanja);
          foreach ($totalBelanja as $key => $val) {
            echo "$key: ";
            if ($key != "totalQty") {
              if ($key == "diskonPersen") {
                $persen = $val * 100;
                echo "$persen%<br>";
                continue;
              } else {
                $harga = number_format($val, 2, ',', '.');
                echo "Rp.$harga<br>";
                continue;
              }
            } else {
              echo "$val<br>";
              continue;
            }
          };
        ?>
      </p>
    </div>
    <div>
      <h3>Pelanggan kedua (Member)</h3>
      <p>
        <?php
          $totalBelanja = hitungTotalBelanja($daftarBelanja2, true);
          foreach ($totalBelanja as $key => $val) {
            echo "$key: ";
            if ($key != "totalQty") {
              if ($key == "diskonPersen") {
                $persen = $val * 100;
                echo "$persen%<br>";
                continue;
              } else {
                $harga = number_format($val, 2, ',', '.');
                echo "Rp.$harga<br>";
                continue;
              }
            } else {
              echo "$val<br>";
              continue;
            }
          };
        ?>
      </p>
    </div>
  </section>
  <div id="return-button">
      <a href="/index.php"><span class="redirect-button">RETURN</span></a>
  </div>
</body>
</html>