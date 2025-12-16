<?php
function formatName($name) {
  return ucwords(trim($name));
}

function validateEmail($email) {
  return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
  return array_map('trim', explode(',', $string));
}

function saveStudent($name, $email, $skillsArray) {
  $line = $name . "|" . $email . "|" . implode(',', $skillsArray) . PHP_EOL;
  file_put_contents("students.txt", $line, FILE_APPEND);
}

function uploadPortfolioFile($file) {
  $allowed = ['pdf','jpg','png'];
  $maxSize = 2 * 1024 * 1024;

  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  if (!in_array($ext, $allowed)) {
    throw new Exception("Invalid file type");
  }

  if ($file['size'] > $maxSize) {
    throw new Exception("File too large");
  }

  if (!is_dir('uploads')) {
    mkdir('uploads');
  }

  $newName = uniqid() . "." . $ext;
  move_uploaded_file($file['tmp_name'], "uploads/$newName");

  return $newName;
}
