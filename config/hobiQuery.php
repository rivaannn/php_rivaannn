<?php

// fungsi untuk mendapatkan laporan hobi
function getHobiReport($conn, string $search_term = ''): array
{
  $hasil = [];

  // jika tidak ada filter, ambil semua data
  if ($search_term === '') {
    $sql = "SELECT hobi, COUNT(person_id) AS jumlah_person
                FROM hobi
                GROUP BY hobi
                ORDER BY jumlah_person DESC";

    $res = mysqli_query($conn, $sql);
    if ($res) {
      while ($row = mysqli_fetch_assoc($res)) {
        $hasil[] = $row;
      }
      mysqli_free_result($res);
    }
    return $hasil;
  }

  // jika ada filter pencarian
  $sql = "SELECT hobi, COUNT(person_id) AS jumlah_person
            FROM hobi
            WHERE hobi LIKE ?
            GROUP BY hobi
            ORDER BY jumlah_person DESC";

  // statement untuk mengetahui hasil
  $stmt = mysqli_prepare($conn, $sql);
  if ($stmt === false) {
    return $hasil;
  }

  // eksekusi dengan bind parameter untuk mencegah SQL Injection
  $like = '%' . $search_term . '%';
  mysqli_stmt_bind_param($stmt, 's', $like);
  mysqli_stmt_execute($stmt);

  // ambil hasilnya ketika sudah dieksekusi
  mysqli_stmt_bind_result($stmt, $col_hobi, $col_jumlah);
  while (mysqli_stmt_fetch($stmt)) {
    $hasil[] = [
      'hobi' => $col_hobi,
      'jumlah_person' => $col_jumlah,
    ];
  }

  mysqli_stmt_close($stmt);
  return $hasil;
}
