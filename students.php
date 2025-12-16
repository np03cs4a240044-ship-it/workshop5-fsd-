<?php include 'header.php'; ?>

<section class="students box">
  <h2>Students List</h2>

  <?php
  if (file_exists("students.txt")) {
    $lines = file("students.txt");

    foreach ($lines as $line) {
      list($name, $email, $skills) = explode("|", trim($line));
      $skillsArr = explode(",", $skills);
      ?>

      <div class="student-card">
        <h3><?= $name ?></h3>
        <p><?= $email ?></p>
        <div class="skills">
          <?php foreach ($skillsArr as $s): ?>
            <span><?= $s ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <?php
    }
  }
  ?>
</section>

<?php include 'footer.php'; ?>
