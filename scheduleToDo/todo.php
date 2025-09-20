<?php
$file = "dataw/todo.json";
$todo = json_decode(file_get_contents($file), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $new = [
        "tugas" => $_POST['tugas'],
        "deadline" => $_POST['deadline'],
        "status" => "Belum"
    ];
    $todo[] = $new;
    file_put_contents($file, json_encode($todo, JSON_PRETTY_PRINT));
    header("Location: todo.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $todo[$id]['tugas'] = $_POST['tugas'];
    $todo[$id]['deadline'] = $_POST['deadline'];
    $todo[$id]['status'] = $_POST['status'];
    file_put_contents($file, json_encode($todo, JSON_PRETTY_PRINT));
    header("Location: todo.php");
    exit;
}

if (isset($_GET['done'])) {
    $idx = $_GET['done'];
    $todo[$idx]['status'] = "Selesai";
    file_put_contents($file, json_encode($todo, JSON_PRETTY_PRINT));
    header("Location: todo.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    unset($todo[$id]);
    $todo = array_values($todo);
    file_put_contents($file, json_encode($todo, JSON_PRETTY_PRINT));
    header("Location: todo.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>To-do</title>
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
  <h3>Tambah Tugas</h3>
  <form method="POST">
    <input type="hidden" name="add" value="1">
    <input type="text" name="tugas" placeholder="Nama Tugas" required>
    <input type="date" name="deadline" required>
    <button type="submit">Simpan</button>
  </form>

  <h3>To-do</h3>
  <?php foreach ($todo as $i => $td): ?>
    <?php if ($td['status']=="Belum"): ?>
      <div class="box <?= (strtotime($td['deadline']) - time() < 3*24*60*60) ? 'alert' : '' ?>">
        <div id="view-<?= $i ?>">
          <b><?= $td['tugas'] ?></b><br>
          Deadline: <?= $td['deadline'] ?><br>
          Status: <?= $td['status'] ?><br>
          <a class="btn-done" href="?done=<?= $i ?>">Tandai Selesai</a>
          <a class="btn-edit" href="javascript:void(0)" onclick="toggleEdit(<?= $i ?>)">Edit</a>
          <a class="btn-delete" href="javascript:void(0)" onclick="showDeleteModal('todo.php?delete=<?= $i ?>')">Hapus</a>
        </div>

        <form method="POST" id="edit-<?= $i ?>" style="display:none;">
          <input type="hidden" name="edit" value="1">
          <input type="hidden" name="id" value="<?= $i ?>">
          <input type="text" name="tugas" value="<?= $td['tugas'] ?>" required>
          <input type="date" name="deadline" value="<?= $td['deadline'] ?>" required>
          <select name="status">
            <option value="Belum" <?= $td['status']=="Belum"?"selected":"" ?>>Belum</option>
            <option value="Selesai" <?= $td['status']=="Selesai"?"selected":"" ?>>Selesai</option>
          </select>
          <button type="submit">Update</button>
        </form>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>

  <h3>Done</h3>
  <?php foreach ($todo as $i => $td): ?>
    <?php if ($td['status']=="Selesai"): ?>
      <div class="box" style="opacity:0.6;">
        <div id="view-<?= $i ?>">
          <b><?= $td['tugas'] ?></b><br>
          Deadline: <?= $td['deadline'] ?><br>
          Status: <?= $td['status'] ?><br>
          <a class="btn-edit" href="javascript:void(0)" onclick="toggleEdit(<?= $i ?>)">Edit</a>
          <a class="btn-delete" href="javascript:void(0)" onclick="showDeleteModal('todo.php?delete=<?= $i ?>')">Hapus</a>
        </div>

        <form method="POST" id="edit-<?= $i ?>" style="display:none;">
          <input type="hidden" name="edit" value="1">
          <input type="hidden" name="id" value="<?= $i ?>">
          <input type="text" name="tugas" value="<?= $td['tugas'] ?>" required>
          <input type="date" name="deadline" value="<?= $td['deadline'] ?>" required>
          <select name="status">
            <option value="Belum" <?= $td['status']=="Belum"?"selected":"" ?>>Belum</option>
            <option value="Selesai" <?= $td['status']=="Selesai"?"selected":"" ?>>Selesai</option>
          </select>
          <button type="submit">Update</button>
        </form>
      </div>
    <?php endif; ?>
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