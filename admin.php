<?php

require('connection.php');

$sqlSelect = 'SELECT * FROM professors ORDER BY id;';
$statement = $pdo->prepare($sqlSelect);
$statement->execute();

$professors = $statement->fetchAll();
	
$msg = $_GET != null ? $_GET['msg'] : null;
?>

<!DOCTYPE html>
<html lang="el">

<head>
	<meta charset="UTF-8">
	<title>Αξιολόγηση καθηγητών</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	<h1>Αξιολόγηση καθηγητών - Σελίδα διαχειριστή</h1>
	<?php
	if ($msg != null) {
		if ($msg === 'deleted') {
			echo '<h2>Ο καθηγητής έχει διαγραφεί</h2>';
		} else if ($msg === 'added') {
			echo '<h2>Ο καθηγητής έχει προστεθεί</h2>';
		}
	}
	?>
	<table border="1">
		<tr>
			<th>Ονοματεπώνυμο</th>
			<th>Email</th>
			<th>Ενέργειες</th>
		</tr>
	<?php
	foreach ($professors as $prof) {
		echo '
		<tr>
			<td>' . $prof['full_name'] . '</td>
			<td>' . $prof['email'] . '</td>
			<td><a href="delete.php?id=' . $prof['id'] . '">Διαγραφή</a></td>
		</tr>';
	}
	?>
	</table>

	<h3>Προσθήκη νέου καθηγητή</h3>
	<form action="add-professor.php" method="post">
		<p>Ονοματεπώνυμο: <input type="text" name="fullname"></p>
		<p>Email: <input type="email" name="emailAddress"></p>
		<p>Εργαστήριο:
			<select name="lab">
				<option value="Πληροφορικής">Πληροφορικής</option>
				<option value="Τηλεπικοινωνιών και Νέων Τεχνολογιών">Τηλεπικοινωνιών και Νέων Τεχνολογιών</option>
				<option value="Ρομποτικής και Ευφυών Συστημάτων">Ρομποτικής και Ευφυών Συστημάτων</option>
				<option value="Ασφάλειας και Τεχνολογίας Δικτύων">Ασφάλειας και Τεχνολογίας Δικτύων</option>
			</select>
		</p>
		<p><input type="submit" id="submitbutton"></p>
	</form>

</body>

</html>