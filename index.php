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
    exam_festivals.festival_name,
    exam_festivals.days,
    exam_cities.city_id
    FROM exam_festivals 
    INNER JOIN exam_cities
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
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Festivals</h1>
<a href="add.php">Add a Festival</a>
<div class="container">
<?php foreach ($array as $row): ?>

	<div class="card">
		<p>Festival Name: <?= htmlspecialchars($row["festival_name"]) ?></p>
		<p>Number Of Days: <?= htmlspecialchars($row["days"]) ?></p>
		<p>City: <?= htmlspecialchars($row["city_id"]) ?></p>
	</div>
<?php endforeach;?>
</div>

</body>
</html>