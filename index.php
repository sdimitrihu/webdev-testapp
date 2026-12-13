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
	<h1>Αξιολόγηση καθηγητών - Σελίδα επισκέπτη</h1>
	<?php
	if ($msg != null) {
		if ($msg === 'upvoted') {
			echo '<h2>Η θετική ψήφος έχει καταχωρηθεί</h2>';
		} else if ($msg === 'downvoted') {
			echo '<h2>Η αρνητική ψήφος έχει καταχωρηθεί</h2>';
		}  
	}
	?>
	<table border="1">
		<tr>
			<th>Ονοματεπώνυμο</th>
			<th>Email</th>
			<th>Εργαστήριο</th>
			<th>Ψήφοι</th>
			<th colspan="2">Ψήφος</th>
		</tr>
	<?php
	foreach ($professors as $prof) {
		echo '
		<tr>
			<td>' . $prof['full_name'] . '</td>
			<td>' . $prof['email'] . '</td>
			<td>' . $prof['lab'] . '</td>
			<td>' . $prof['votes'] . '</td>
			<td class="upvote"><a href="upvote.php?id=' . $prof['id'] . '">Θετική</a></td>
			<td class="downvote"><a href="downvote.php?id=' . $prof['id'] . '">Αρνητική</a></td>
		</tr>';
	}
	?>
	</table>
</body>

</html>