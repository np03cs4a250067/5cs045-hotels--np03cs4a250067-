<?php 
require 'connect.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
	$hotel_name = trim($_POST['hotel_name'] ?? '');
	$price = (int) ($_POST['price'] ?? 0);
	$city_id = (int) ($_POST['city_id'] ?? 0);
	if($city_id === 0){
		$city_id = NULL;
	}

	if($hotel_name !== '' && $price > 0){
		$stmt = $pdo->prepare('INSERT INTO exam_hotels(hotel_name, price, city_id) VALUES (?,?,?)');
		$stmt->execute([$hotel_name,$price,$city_id]);
	}
	header('location: index.php');
}
$rows = $pdo->query('
		SELECT h.hotel_id, h.hotel_name, h.price, c.city_name
		FROM exam_hotels h
		INNER JOIN exam_cities c ON h.city_id = c.city_id')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hotels</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Hotels</h1>
	
	<form method="post">
		<label>Hotel Name: <input type="text" name="hotel_name" required></label>
		<label>Price: <input type="number" name="price" min="0" required></label>
		<label>City ID: <input type="number" name="city_id" min="0" required></label>
		<button type="submit">Add</button>
	</form>

	<br>

	<div class="cards">
		<?php foreach ($rows as $row): ?>
			<div class="card">
				<p>Hotel Name: <?= htmlspecialchars($row['hotel_name'])?></p>
				<p>Price: <?= htmlspecialchars($row['price'])?></p>
				<p>City Name: <?= htmlspecialchars($row['city_name'])?></p>
			</div>
		<?php endforeach; ?>
	</div>

</body>
</html>