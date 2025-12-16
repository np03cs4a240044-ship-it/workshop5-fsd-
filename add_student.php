<?php
include 'header.php';
include 'functions.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  try {
    $name = formatName($_POST['name']);
    $email = $_POST['email'];
    $skills = cleanSkills($_POST['skills']);

    if (!validateEmail($email)) {
      throw new Exception("Invalid email address");
    }

    saveStudent($name, $email, $skills);
    $msg = "<div class='success'>Student saved successfully</div>";

  } catch (Exception $e) {
    $msg = "<div class='error'>{$e->getMessage()}</div>";
  }
}
?>

<section class="box">
  <h2>Add Student</h2>
  <?= $msg ?>

  <form method="post" class="form-box">
    <label>Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Skills</label>
    <textarea name="skills" required></textarea>

    <button>Add Student</button>
  </form>
</section>

<?php include 'footer.php'; ?>
