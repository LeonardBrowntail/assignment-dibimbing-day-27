<?php
  namespace assignmentUtils;

  function isDataSiswaValid(array $dataSiswa, string &$error = "") : bool {
    if (!isset($dataSiswa)) {
      $error = "Data siswa belum terdefinisi";
      return false;
    }
    if (!is_array($dataSiswa)) {
      $error = "Data siswa bukan array";
      return false;
    }
    if (count($dataSiswa) == 0) {
      $error = "Data siswa kosong";
      return false;
    }
    $keyTypes = [
      "nama" => "string",
      "jurusan" => "string",
      "nilai" => "array"
    ];
    $idSiswa = 0;
    foreach ($dataSiswa as $siswa) {
      foreach ($keyTypes as $key => $type) {
        if (!key_exists($key, $siswa)) {
          $error = "Data siswa [$idSiswa] tidak memiliki key '$key'";
          return false;
        }
        $keyType = gettype($siswa[$key]);
        if ($keyType != $type) {
          $error = "Key '$key' pada data siswa [$idSiswa] bertipe salah -> diminta '$type', didapat '$keyType'";
          return false;
        }
      }
      $idSiswa++;
    }
    return true;
  }
  
  function statusSiswa(float $avg) : string {
    if ($avg >= 85.0) return "Lulus dengan pujian";
    if ($avg >=70.0) return "Lulus";
    return "Remedial";
  }

  function prosesDataSiswa(array $dataSiswa) : array {
    // initialization
    $return = [
      'lulus' => [],
      'gagal' => []
    ];  
    
    // validation
    $error = "";
    if (!isDataSiswaValid($dataSiswa, $error)) {
      echo "Error pada proses data siswa: $error";
      return [];
    }

    // process
    $idSiswa = 0;
    foreach ($dataSiswa as $siswa) {
      $arrayNilai = $siswa['nilai'];
      if (count($arrayNilai) == 0) {
        $siswa['rataRata'] = 0.0;
        $siswa['status'] = statusSiswa(0.0);
        array_push($return['gagal'], $siswa);
        continue;
      }
      $sum = array_reduce($arrayNilai, function($carry, $item) {
        $carry += $item;
        return $carry;
      });
      $avg = $sum / count($arrayNilai);
      $siswa['rataRata'] = $avg;
      $status = statusSiswa($avg);
      $siswa['status'] = $status;

      if ($status != "Remedial") {
        array_push($return['lulus'], $siswa);
      } else {
        array_push($return['gagal'], $siswa);
      }
    }

    // return
    return $return;
  }