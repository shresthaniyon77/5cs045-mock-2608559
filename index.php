<?php

require 'connect.php';

$sql = "SELECT * FROM exam_pet";
$stmt = $pdo->query($sql);

$exam_pet = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Pet Information</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Pet Information</h1>
</tr>
<form action="/action_page.php">
  <label for="fname">Pet Name:</label><br>
  <input type="text" id="fname" name="fname" ><br>
  <label for="lname">Spciese:</label><br>
  <input type="text" id="lname" name="lname"><br><br>
  <label for="pets">Select:</label>

<select name="Pets" id="Spciese">
  <option value="Dog">DOg</option>
  <option value="cat">Cat</option>
  <option value="snake">Snake</option>
  <input type="submit" value="Submit">
</form>

<div class="container">
    <div class="box">Name: iris</div>
    <div class="box">Name:Leo</div>
    <div class="box">Name:Simba</div>
</div>

</body>
</html>

