<?php
  namespace assignmentUtils;

  function isDataSiswaValid(array $dataSiswa, string &$error = "") : bool {
    return true; // TODO: implement true validation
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
      $sum = array_reduce($arrayNilai, function($carry, $item) {
        $carry += $item;
        return $carry;
      });
      $avg = $sum / count($arrayNilai);
      $siswa['rataRata'] = $avg;
      $status = statusSiswa($avg);
      $siswa['status'] = $status;

      if ($status != "Remedial") {
        array_push($return['lulus']);
      } else {
        array_push($return['gagal']);
      }
    }

    // return
    return $return;
  }