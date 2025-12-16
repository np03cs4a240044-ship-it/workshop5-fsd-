<?php
include 'header.php';
include 'functions.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  try {
    uploadPortfolioFile($_FILES['file']);
    $msg = "<div class='success'>File uploaded successfully</div>";
  } catch (Exception $e) {
    $msg = "<div class='error'>{$e->getMessage()}</div>";
  }
}
?>

<section class="box">
  <h2>Upload Portfolio</h2>
  <?= $msg ?>

  <form method="post" enctype="multipart/form-data" class="form-box">
    <input type="file" name="file" required>
    <button>Upload</button>
  </form>
</section>

<?php include 'footer.php'; ?>
