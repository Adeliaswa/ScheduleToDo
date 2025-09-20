<?php
$file = "dataw/schedule.json";
$data = json_decode(file_get_contents($file), true);

$id = $_GET['id'];
$item = array_values(array_filter($data, fn($s) => $s['id'] == $id))[0];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($data as &$d) {
        if ($d['id'] == $id) {
            $d['matkul'] = $_POST['matkul'];
            $d['ruang'] = $_POST['ruang'];
            $d['dosen'] = $_POST['dosen'];
            $d['hari'] = $_POST['hari'];
            $d['jam'] = $_POST['jam'];
            $d['sks'] = $_POST['sks'];
        }
    }
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: schedule.php");
    exit;
}
?>

<form method="post">
  <input type="text" name="matkul" value="<?= $item['matkul'] ?>" required>
  <input type="text" name="ruang" value="<?= $item['ruang'] ?>" required>
  <input type="text" name="dosen" value="<?= $item['dosen'] ?>" required>
  <input type="text" name="hari" value="<?= $item['hari'] ?>" required>
  <input type="text" name="jam" value="<?= $item['jam'] ?>" required>
  <input type="number" name="sks" value="<?= $item['sks'] ?>" required>
  <button type="submit">Update</button>
</form>