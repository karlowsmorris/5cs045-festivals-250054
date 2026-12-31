<?php
require __DIR__ . '/connect.php';

$festival_name ="";
$days = "";
$city_id = "";
$array = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){

$festival_name = trim($_POST["festival_name"]);
$days = (int)trim($_POST["days"]);
$city_id = (int)trim($_POST["city_id"]);

$stmt = $pdo->prepare("INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (?,?,?)");
$stmt->execute([$festival_name, $days, $city_id]);

header("Location: index.php");
exit;
}
?>

<form action="" method="POST">

		<label for="">Festival Name:</label>
		<input type="text" name="festival_name">

		<label for="">Number of Days:</label>
		<input type="number" name="days">

		<select name="city_id" id="">
			<option value="1">Kathmandu</option>
			<option value="2">Pokhara</option>
			<option value="3">Chitwan</option>
			<option value="4">Dharan</option>
			<option value="5">Butwal</option>
		</select>

		<button>Submit</button>


	</form>