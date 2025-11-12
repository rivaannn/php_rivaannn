<?php
// nilai awal variabel
$tampilan = 1;
$jumlah_baris = 0;
$jumlah_kolom = 0;
$data_grid = [];

// cek jika form telah disubmit
if (isset($_POST['submit_grid'])) {
  $tampilan = 3;
  $jumlah_baris = (int) $_POST['jumlah_baris'];
  $jumlah_kolom = (int) $_POST['jumlah_kolom'];

  // mengambil data grid dari input
  if (isset($_POST['data']) && is_array($_POST['data'])) {
    $data_grid = $_POST['data'];
  }
} elseif (isset($_POST['submit_dims'])) {
  $tampilan = 2;
  $jumlah_baris = (int) $_POST['jumlah_baris'];
  $jumlah_kolom = (int) $_POST['jumlah_kolom'];

  // validasi sederhana
  if ($jumlah_baris < 1) $jumlah_baris = 1;
  if ($jumlah_kolom < 1) $jumlah_kolom = 1;
} else {
  $tampilan = 1;
}

// fungsi untuk render tampilan 1
function render_tampilan_1(): void
{
?>
  <form action="soal1.php" method="POST">
    <div>
      <label>Inputkan Jumlah Baris:</label>
      <input type="number" name="jumlah_baris" min="1" value="1" required>
      <small>Contoh: 1</small>
    </div>
    <br>
    <div>
      <label>Inputkan Jumlah Kolom:</label>
      <input type="number" name="jumlah_kolom" min="1" value="3" required>
      <small>Contoh: 3</small>
    </div>
    <br>
    <input type="submit" name="submit_dims" value="SUBMIT">
  </form>
<?php
}

// fungsi untuk render tampilan 2
function render_tampilan_2(int $jumlah_baris, int $jumlah_kolom): void
{
?>
  <form action="soal1.php" method="POST">
    <div>
      <div>Maka Tampilan no. 2 adalah sbb:</div>

      <?php for ($i = 1; $i <= $jumlah_baris; $i++): ?>
        <?php for ($j = 1; $j <= $jumlah_kolom; $j++): ?>
          <div class="grid-item">
            <label><?php echo "$i.$j:"; ?></label>
            <input type="text" name="data[<?php echo $i; ?>][<?php echo $j; ?>]">
          </div>
        <?php endfor; ?>
      <?php endfor; ?>

      <br>

      <input type="hidden" name="jumlah_baris" value="<?php echo $jumlah_baris; ?>">
      <input type="hidden" name="jumlah_kolom" value="<?php echo $jumlah_kolom; ?>">

      <input type="submit" name="submit_grid" value="SUBMIT">
    </div>
  </form>
<?php
}

// fungsi untuk render tampilan 3
function render_tampilan_3(int $jumlah_baris, int $jumlah_kolom, array $data_grid): void
{
?>
  <div class="output-box">
    <div>Maka Tampilan no. 3 adalah :</div>

    <?php for ($i = 1; $i <= $jumlah_baris; $i++): ?>
      <?php for ($j = 1; $j <= $jumlah_kolom; $j++): ?>
        <?php
        $nilai = '';
        if (isset($data_grid[$i][$j])) {
          $nilai = htmlspecialchars($data_grid[$i][$j], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        ?>
        <div>
          <strong><?php echo "$i.$j :"; ?></strong> <?php echo $nilai; ?>
        </div>
      <?php endfor; ?>
    <?php endfor; ?>

    <br>
    <strong>dst</strong>
  </div>
<?php
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soal 1 - PHP Rivaannn</title>
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>

  <h1>Soal 1: Form Dinamis</h1>
  <?php
  if ($tampilan == 1) {
    render_tampilan_1();
  } elseif ($tampilan == 2) {
    render_tampilan_2($jumlah_baris, $jumlah_kolom);
  } elseif ($tampilan == 3) {
    render_tampilan_3($jumlah_baris, $jumlah_kolom, $data_grid);
  }
  ?>

</body>

</html>