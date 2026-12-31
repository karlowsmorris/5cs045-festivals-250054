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



$stmt = $pdo->query("
    SELECT 
       	exam_festival.festival_name
       	exam_festival.days,
       	exam_cities.city_name
    FROM exam_festivals INNER JOIN city_name
    ON exam_festivals.city_id = exam_cities.city_id
");
$array = $stmt->fetchall();

?>





<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<h1>Festivals</h1>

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


<?php foreach ($array as $row): ?>

<div>
	<div>
		<p>Festival Name: <?= htmlspecialchars($row["festival_name"]) ?></p>
		<p>Festival Name: <?= htmlspecialchars($row["festival_name"]) ?></p>
		<p>Festival Name: <?= htmlspecialchars($row["festival_name"]) ?></p>
	</div>
</div>

<?php endforeach;?>


</body>
</html>