<?php
$student = json_decode(file_get_contents("dataw/student.json"), true);
$schedule = json_decode(file_get_contents("dataw/schedule.json"), true);
$todo = json_decode(file_get_contents("dataw/todo.json"), true);

function hitungSKS($schedule) {
    $total = 0;
    foreach ($schedule as $s) {
        $total += intval($s['sks']);
    }
    return $total;
}

function hitungMatkul($schedule) {
    return count($schedule);
}

$today = date("l");
$todaySchedule = array_filter($schedule, fn($s) => $s['hari'] == $today);
$pendingTodo = array_filter($todo, fn($t) => $t['status'] == "Belum");


?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agenda Mahasiswa</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Instrument+Serif&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
    <div class="card student">
    <div class="id-card">
        <h3>Student ID Card</h3>
        <p class="univ" id="univ" contenteditable="true"><?= $student['univ'] ?></p>
        <div class="id-content">
        <div class="left">
            <p><strong>Name</strong><br>
            <span id="name" contenteditable="true"><?= $student['name'] ?></span>
            </p>
            <p><strong>Student Number</strong><br>
            <span id="number" contenteditable="true"><?= $student['number'] ?></span>
            </p>
        </div>
        <div class="right">
            <p><strong>Birthday</strong><br>
            <span id="birth" contenteditable="true"><?= $student['birth'] ?></span>
            </p>
            <p><strong>Year</strong><br>
            <span id="year" contenteditable="true"><?= $student['year'] ?></span>
            </p>
        </div>
        </div>
    </div>
    </div>

    <div class="summary">
        <div>Semester: <?= $student['semester'] ?></div>
        <div><?= hitungSKS($schedule) ?> SKS</div>
        <div><?= hitungMatkul($schedule) ?> Matkul</div>
    </div>

    <h4>Class - <?= date("l, F d") ?></h4>
    <?php if (count($todaySchedule) == 0): ?>
        <p>Tidak ada jadwal hari ini.</p>
    <?php else: ?>
        <?php foreach ($todaySchedule as $sc): ?>
            <div class="box schedule-item">
                <div class="left">
                    <b><?= $sc['matkul'] ?> [<?= $sc['ruang'] ?>]</b><br>
                    <?= $sc['dosen'] ?>
                </div>
                <div class="right">
                    <?= $sc['hari'] ?><br>
                    <?= $sc['jam'] ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <h4>To-do</h4>
    <?php if (count($pendingTodo) == 0): ?>
        <p>Tidak ada tugas pending.</p>
    <?php else: ?>
        <?php foreach ($pendingTodo as $td): ?>
            <div class="box <?= (strtotime($td['deadline']) - time() < 3*24*60*60) ? 'alert' : '' ?>">
                <b><?= $td['tugas'] ?></b><br>
                Deadline: <?= $td['deadline'] ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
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

<script>
  document.querySelectorAll('[contenteditable]').forEach(el => {
    el.addEventListener("blur", () => {
      const data = {
        univ: document.getElementById("univ").innerText,
        name: document.getElementById("name").innerText,
        number: document.getElementById("number").innerText,
        birth: document.getElementById("birth").innerText,
        year: document.getElementById("year").innerText,
        semester: "<?= $student['semester'] ?>"
      };

      fetch("save_student.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
      });
    });
  });
</script>
</body>
</html>