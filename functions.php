<?php


function formatName($name) {
return trim($name);
}


function validateEmail($email) {
return filter_var($email, FILTER_VALIDATE_EMAIL);
}


function cleanSkills($skills) {
return explode(',', $skills);
}


function saveStudent($name, $email, $skills) {
$line = $name . ',' . $email . ',' . $skills . "\n";
file_put_contents('students.txt', $line, FILE_APPEND);
}
function uploadPortfolioFile($file) {
$allowed = ['pdf','jpg','png'];
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);


if (!in_array($ext, $allowed)) {
throw new Exception('Invalid file type');
}


if ($file['size'] > 20000000) {
throw new Exception('File too large');
}
if (! is_dir("uploads")){
	mkdir("uploads");
}


move_uploaded_file($file['tmp_name'], 'uploads/' . $file['name']);
}
?>