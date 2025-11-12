<?php

// variabel untuk kontrol tampilan
$tampilan = 1;
$jumlah_baris = 0;
$jumlah_kolom = 0;
$data_grid = [];

// cek form input yang disubmit
if (isset($_POST['submit_grid'])) {
  $tampilan = 3;
  $jumlah_baris = (int) $_POST['jumlah_baris'];
  $jumlah_kolom = (int) $_POST['jumlah_kolom'];

  // cek dan ambil data grid jika ada
  if (isset($_POST['data']) && is_array($_POST['data'])) {
    $data_grid = $_POST['data'];
  }

  // jika jumlah baris atau kolom kurang dari 1, set ke 1
} elseif (isset($_POST['submit_dims'])) {
  $tampilan = 2;
  $jumlah_baris = (int) $_POST['jumlah_baris'];
  $jumlah_kolom = (int) $_POST['jumlah_kolom'];

  // cek jika validasi kurang dari 1
  if ($jumlah_baris < 1) $jumlah_baris = 1;
  if ($jumlah_kolom < 1) $jumlah_kolom = 1;
} else {
  $tampilan = 1;
}

// fungsi render tampilan 1
function render_tampilan_1(): void
{
?>
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Input Dimensi Grid</h5>
      <form action="soal1.php" method="POST" class="row g-3 align-items-center">
        <div class="col-auto">
          <label class="col-form-label">Jumlah Baris</label>
        </div>
        <div class="col-auto">
          <input type="number" name="jumlah_baris" min="1" value="1" required class="form-control">
        </div>

        <div class="col-auto">
          <label class="col-form-label">Jumlah Kolom</label>
        </div>
        <div class="col-auto">
          <input type="number" name="jumlah_kolom" min="1" value="3" required class="form-control">
        </div>

        <div class="col-12">
          <button type="submit" name="submit_dims" class="btn btn-primary">Submit</button>
          <a href="soal1.php" class="btn btn-secondary ms-2">Reset</a>
        </div>
      </form>
    </div>
  </div>
<?php
}

// fungsi render tampilan 2
function render_tampilan_2(int $jumlah_baris, int $jumlah_kolom): void
{
?>
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Isi Grid (<?php echo $jumlah_baris . ' x ' . $jumlah_kolom; ?>)</h5>
      <form action="soal1.php" method="POST">
        <?php for ($i = 1; $i <= $jumlah_baris; $i++): ?>
          <div class="mb-3 d-flex flex-wrap gap-2">
            <?php for ($j = 1; $j <= $jumlah_kolom; $j++): ?>
              <div class="form-floating" style="width:150px;">
                <input type="text" class="form-control" id="c<?php echo $i . $j; ?>"
                  name="data[<?php echo $i; ?>][<?php echo $j; ?>]">
                <label for="c<?php echo $i . $j; ?>"><?php echo "$i.$j"; ?></label>
              </div>
            <?php endfor; ?>
          </div>
        <?php endfor; ?>

        <input type="hidden" name="jumlah_baris" value="<?php echo $jumlah_baris; ?>">
        <input type="hidden" name="jumlah_kolom" value="<?php echo $jumlah_kolom; ?>">

        <button type="submit" name="submit_grid" class="btn btn-primary">Submit Grid</button>
        <a href="soal1.php" class="btn btn-secondary ms-2">Cancel</a>
      </form>
    </div>
  </div>
<?php
}

// fungsi render tampilan 3
function render_tampilan_3(int $jumlah_baris, int $jumlah_kolom, array $data_grid): void
{
?>
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Hasil Grid</h5>
      <div class="list-group">
        <?php for ($i = 1; $i <= $jumlah_baris; $i++): ?>
          <?php for ($j = 1; $j <= $jumlah_kolom; $j++): ?>
            <?php
            $nilai = '';
            if (isset($data_grid[$i][$j])) {
              $nilai = htmlspecialchars($data_grid[$i][$j], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }
            ?>
            <div class="list-group-item">
              <strong><?php echo "$i.$j:"; ?></strong>
              <span class="ms-2"><?php echo $nilai; ?></span>
            </div>
          <?php endfor; ?>
        <?php endfor; ?>
      </div>
    </div>
  </div>
<?php
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Soal 1 - Form Dinamis</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-4">
    <header class="mb-4">
      <h1 class="h3">Soal 1: Form Dinamis</h1>
      <nav class="mt-2">
        <a href="soal1.php" class="btn btn-sm btn-outline-primary">Soal 1</a>
        <a href="soal2.php" class="btn btn-sm btn-outline-secondary ms-2">Soal 2</a>
      </nav>
    </header>

    <?php
    if ($tampilan == 1) {
      render_tampilan_1();
    } elseif ($tampilan == 2) {
      render_tampilan_2($jumlah_baris, $jumlah_kolom);
    } elseif ($tampilan == 3) {
      render_tampilan_3($jumlah_baris, $jumlah_kolom, $data_grid);
    }
    ?>
  </div>
</body>

</html>