<?php
require __DIR__ . '/connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $bus_name = trim($_POST["bus_name"] ?? '');
  $seats = trim($_POST["seats"] ?? '');
  $city_id = trim($_POST["city_id"] ?? '');

  try{
  	$sql='INSERT INTO exam_buses(bus_name,seats,city_id) VALUES ( ?, ?, ?)';
  	$stmt = $pdo->prepare($sql);
  	$stmt->execute([$bus_name,$seats,$city_id]);
  }catch(PDOException $e){
  	exit('cannot add the data');
  }
  header('location: index.php');
  exit();
}
try{
	$sql=('SELECT exam_buses.bus_name,exam_buses.seats,exam_cities.city_name
		FROM exam_buses
		JOIN exam_cities ON exam_buses.city_id = exam_cities.city_id');
	$stmt = $pdo->query($sql);
	$citywithbus = $stmt->fetchAll();
}catch(PDOException $e){
	exit('cannot fetch the data of bus and city');
}

try{
	$sql = ('SELECT city_id, city_name FROM exam_cities');
	$stmt = $pdo->query($sql);
	$cities = $stmt->fetchAll();
}catch(PDOException $e){
	exit('cannot fetch the names of city');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Index</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
	<h1>Buses</h1>
	<form action="" method="post">
		<label for="bus_name">Bus Name: </label>
		<input type="text" id="bus_name" name="bus_name" placeholder="Enter a bus name">
		<label for="seats">Seats: </label>
		<input type="number" min="0" step="1" id="seats" name="seats" placeholder="no. of seats">
		<label for="city_id">city: </label>
		<select name="city_id" id="city_id">
			<option value="">---city----</option>
			<?php foreach ($cities as $key): ?>
				<option value="<?=htmlspecialchars($key['city_id'])?>"><?=htmlspecialchars($key['city_name'])?></option>
			<?php endforeach ?>
		</select>
		<button type="submit">Add</button>

		<table border="2px">
			<tr>
				<th>bus_name</th>
				<th>seats</th>
				<th>city_name</th>
			</tr>
			<?php foreach ($citywithbus as $value): ?>
			<tr>
				<td><?=htmlspecialchars($value['bus_name'])?></td>
				<td><?=htmlspecialchars($value['seats'])?></td>
				<td><?=htmlspecialchars($value['city_name'])?></td>
			</tr>
		<?php endforeach; ?>
		</table>
	</form>
</body>
</html>