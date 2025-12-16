<?php include 'header.php'; ?>


<?php
if (file_exists('students.txt')) {
$lines = file('students.txt');
foreach ($lines as $line) {
list($name, $email, $skills) = explode(',', trim($line));
echo "Name: $name<br>Email: $email<br>Skills: $skills<hr>";
}
} else {
echo 'No students yet';
}
?>


<?php include 'footer.php'; ?>