<?php
  namespace assignmentUtils;

  function validasiSkor($skor, string &$alasan = '') : bool {
    if (!isset($skor)) {
      $alasan = "Skor belum terdefinisikan";
      return false;
    }
    if (!is_int($skor)) {
      $alasan = "Skor bukan nilai integer";
      return false;
    }
    if ($skor < 0) {
      $alasan = "Skor di bawah 0";
      return false;
    }
    if ($skor > 100) {
      $alasan = "Skor di atas 100";
      return false;
    }
    return true;
  }

  function tentukanGrade(int $skor) : string {
    $alasan = "";
    if (!validasiSkor($skor, $alasan)) {
      return $alasan;
    }
    if ($skor < 60) {
      return 'D';
    } else if ($skor < 70) {
      return 'C';
    } else if ($skor < 85) {
      return 'B';
    } else {
      return 'A';
    }
  }