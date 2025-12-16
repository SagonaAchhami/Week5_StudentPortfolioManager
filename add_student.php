<?php
include 'header.php';
include 'functions.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
try {
$name = formatName($_POST['name']);
$email = $_POST['email'];
$skills = $_POST['skills'];


if (!$name) throw new Exception('Name required!!');
if (!validateEmail($email)) throw new Exception('Email invalid!!');


saveStudent($name, $email, $skills);
echo 'Student saved!';
} catch (Exception $e) {
echo $e->getMessage();
}
}
?>


<form method="post">
	Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>
Skills: <input type="text" name="skills"><br><br>
<button type="submit">Save</button>
</form>


<?php include 'footer.php'; ?>