<?php
  namespace assignmentUtils;

  function isDaftarBelanjaValid(array $daftarBelanja, string &$alasan) : bool {
    if (!isset($daftarBelanja)) {
      $alasan = "Daftar belanja tidak terdefinisi";
      return false;
    }
    if (!is_array($daftarBelanja)) {
      $alasan = "Daftar belanja bukan array";
      return false;
    }
    $noBelanjaan = 0;
    $keys = ["nama" => "string", "harga" => "double", "qty" => "integer"];
    foreach ($daftarBelanja as $belanjaan) {
      foreach ($keys as $key => $val) {
        if (!key_exists($key, $belanjaan)) {
          $alasan = "Belanjaan [$noBelanjaan] tidak memiliki key '$key'";
          return false;
        }
        $tipeData = gettype($belanjaan[$key]);
        if (!($tipeData == $val)) {
          $alasan = "Key '$key' belanjaan [$noBelanjaan] memiliki nilai invalid -> diminta '$val', diterima '$tipeData'";
          return false;
        }
      }
      $noBelanjaan++;
    }
    return true;
  }

  function hitungTotalBelanja(array $daftarBelanja, bool $isMember = false) {
    // initiate
    $arrayAkhir = [
      "grandTotal" => 0.0,
      "totalQty" => 0,
      "diskonPersen" => 0.0,
      "diskonNominal" => 0.0,
      "totalBayar" => 0.0
    ];

    // validate
    $alasan = "";
    if (!isDaftarBelanjaValid($daftarBelanja, $alasan)) {
      echo "<p>Error validasi daftar belanja: $alasan</p>";
      return $arrayAkhir;
    }

    // process
    foreach ($daftarBelanja as $belanjaan) {
      $subTotal = $belanjaan['harga'] * $belanjaan['qty'];
      $arrayAkhir['totalQty'] += $belanjaan['qty'];
      $arrayAkhir['grandTotal'] += $subTotal; 
    }

    $diskon = 0.0;
    if ($isMember) {
      $arrayAkhir['diskonPersen'] += 0.15;
    }
    if ($arrayAkhir['totalQty'] > 5) {
      $arrayAkhir['diskonPersen'] += 0.05;
    }

    $arrayAkhir['diskonNominal'] = $arrayAkhir['grandTotal'] * $arrayAkhir['diskonPersen']; 

    $arrayAkhir['totalBayar'] = $arrayAkhir['grandTotal'] - $arrayAkhir['diskonNominal'];

    // return
    return $arrayAkhir;
  }