<?php
$file = "dataw/schedule.json";
$schedule = json_decode(file_get_contents($file), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $new = [
        "matkul" => $_POST['matkul'],
        "hari"   => $_POST['hari'],
        "jam"    => $_POST['jam'],
        "ruang"  => $_POST['ruang'],
        "dosen"  => $_POST['dosen'],
        "sks"    => intval($_POST['sks'])
    ];
    $schedule[] = $new;
    file_put_contents($file, json_encode($schedule, JSON_PRETTY_PRINT));
    header("Location: schedule.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $schedule[$id] = [
        "matkul" => $_POST['matkul'],
        "hari"   => $_POST['hari'],
        "jam"    => $_POST['jam'],
        "ruang"  => $_POST['ruang'],
        "dosen"  => $_POST['dosen'],
        "sks"    => intval($_POST['sks'])
    ];
    file_put_contents($file, json_encode($schedule, JSON_PRETTY_PRINT));
    header("Location: schedule.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    unset($schedule[$id]);
    $schedule = array_values($schedule);
    file_put_contents($file, json_encode($schedule, JSON_PRETTY_PRINT));
    header("Location: schedule.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Schedule</title>
  <link rel="stylesheet" href="style.css">
  <script>
    function toggleEdit(id) {
      document.getElementById("view-"+id).style.display = "none";
      document.getElementById("edit-"+id).style.display = "block";
    }
  </script>
</head>

<body>
<div class="container">
  <h3>Tambah Jadwal</h3>
  <form method="POST">
    <input type="hidden" name="add" value="1">
    <input type="text" name="matkul" placeholder="Mata Kuliah" required>
    <input type="text" name="hari" placeholder="Hari (ex: Monday)" required>
    <input type="text" name="jam" placeholder="Jam (07.00-09.00)" required>
    <input type="text" name="ruang" placeholder="Ruangan" required>
    <input type="text" name="dosen" placeholder="Dosen Pengampu" required>
    <input type="number" name="sks" placeholder="SKS" required>
    <button type="submit">Simpan</button>
  </form>

  <h3>Daftar Jadwal</h3>
    <?php foreach ($schedule as $i => $sc): ?>
        <div class="box">
            <div id="view-<?= $i ?>" class="schedule-item">
                <div class="left">
                <b><?= $sc['matkul'] ?> [<?= $sc['ruang'] ?>]</b><br>
                <?= $sc['dosen'] ?><br>
                SKS: <?= $sc['sks'] ?><br>
                <a class="btn-done" href="javascript:void(0)" onclick="toggleEdit(<?= $i ?>)">Edit</a>
                <a href="javascript:void(0)" 
                    class="btn-delete"
                    onclick="showDeleteModal('schedule.php?delete=<?= $i ?>')">
                    Hapus
                </a>
                </div>
                <div class="right">
                <?= $sc['hari'] ?><br>
                <?= $sc['jam'] ?>
                </div>
            </div>

            <form method="POST" id="edit-<?= $i ?>" style="display:none;">
            <input type="hidden" name="edit" value="1">
            <input type="hidden" name="id" value="<?= $i ?>">
            <input type="text" name="matkul" value="<?= $sc['matkul'] ?>" required>
            <input type="text" name="hari" value="<?= $sc['hari'] ?>" required>
            <input type="text" name="jam" value="<?= $sc['jam'] ?>" required>
            <input type="text" name="ruang" value="<?= $sc['ruang'] ?>" required>
            <input type="text" name="dosen" value="<?= $sc['dosen'] ?>" required>
            <input type="number" name="sks" value="<?= $sc['sks'] ?>" required>
            <button type="submit">Update</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<div class="nav">
  <a href="index.php">
    <img src="assets/home.png" width="25" alt="Home">
    Home <br>
  </a>
  <a href="schedule.php">
    <img src="assets/schedule.png" width="25" alt="Schedule">
    Schedule <br>
  </a>
  <a href="todo.php">
    <img src="assets/todo.png" width="25" alt="To-do">
    To-do <br>
  </a>
</div>

<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h3>Konfirmasi</h3>
    <p>Yakin mau hapus data ini?</p>
    <div class="modal-buttons">
      <button onclick="confirmDelete()">Ya, Hapus</button>
      <button onclick="closeModal()">Batal</button>
    </div>
  </div>
</div>

<script>
  let deleteUrl = "";

  function showDeleteModal(url) {
    deleteUrl = url;
    document.getElementById("deleteModal").style.display = "flex";
  }

  function closeModal() {
    document.getElementById("deleteModal").style.display = "none";
    deleteUrl = "";
  }

  function confirmDelete() {
    if (deleteUrl) {
      window.location.href = deleteUrl;
    }
  }
</script>

</body>
</html>