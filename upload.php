<?php
include 'header.php';
include 'functions.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
try {
uploadPortfolioFile($_FILES['file']);
echo 'Upload successful';
} catch (Exception $e) {
echo $e->getMessage();
}
}
?>


<form method="post" enctype="multipart/form-data">
<input type="file" name="file"><br><br>
<button type="submit">Upload</button>
</form>


<?php include 'footer.php'; ?>