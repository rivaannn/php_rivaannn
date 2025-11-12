<?php

// ambil path file konfigurasi dan query
$koneksiPath = __DIR__ . '/../config/koneksi.php';
$queryPath   = __DIR__ . '/../config/hobiQuery.php';

// cek keberadaan file
if (!file_exists($koneksiPath) || !file_exists($queryPath)) {
  echo 'File konfigurasi tidak ditemukan. Periksa struktur folder.';
  exit;
}

// include file konfigurasi dan query
require_once $koneksiPath;
require_once $queryPath;

// proses untuk ambil input pencarian
$raw_search = filter_input(INPUT_GET, 'search_hobi', FILTER_UNSAFE_RAW);
$search_term = is_string($raw_search) ? trim($raw_search) : '';
if (strlen($search_term) > 100) {
  $search_term = substr($search_term, 0, 100);
}

// ambil data laporan hobi
$hasil_laporan = getHobiReport($conn, $search_term);
?>


<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Soal 2 - Laporan Hobi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-4">
    <!-- header  -->
    <header class="mb-4">
      <h1 class="h3">Soal 2: Laporan Hobi</h1>
      <nav class="mt-2">
        <a href="soal1.php" class="btn btn-sm btn-outline-secondary">Soal 1</a>
        <a href="soal2.php" class="btn btn-sm btn-outline-primary ms-2">Soal 2</a>
      </nav>
    </header>
    <!-- end header -->

    <!-- card pencarian  -->
    <div class="card mb-4">
      <div class="card-body">
        <form action="soal2.php" method="get" class="row g-2 align-items-center">
          <div class="col-md-10 col-sm-14">
            <input type="text" name="search_hobi" class="form-control" placeholder="Ketik hobi..." value="<?php echo htmlspecialchars($search_term, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
          </div>
          <div class="col-auto">
            <button type="submit" class="btn btn-primary">Search</button>
          </div>
          <div class="col-auto">
            <a href="soal2.php" class="btn btn-outline-secondary">Clear</a>
          </div>
        </form>
      </div>
    </div>
    <!-- end card pencarian -->

    <!-- card tabel laporan -->
    <div class="card">
      <div class="card-body">
        <?php if (!empty($hasil_laporan)): ?>
          <div class="table-responsive">
            <table class="table table-striped table-bordered mb-0">
              <thead class="table-dark">
                <tr>
                  <th>Hobi</th>
                  <th class="text-end">Jumlah Person</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($hasil_laporan as $row): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row['hobi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                    <td class="text-end"><?php echo (int)$row['jumlah_person']; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="alert alert-info mb-0">Tidak ada data ditemukan.</div>
        <?php endif; ?>
      </div>
    </div>
    <!-- end card tabel laporan -->
  </div>
</body>

</html>