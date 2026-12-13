<?php

require('connection.php');

if ($_POST != null) {
	$fullname = $_POST['fullname'];
	$emailAddress = $_POST['emailAddress'];
	$lab = $_POST['lab'];
	
	$statement = $pdo->prepare('INSERT INTO professors (full_name, email, lab) VALUES (:fn, :em, :lab);');
	$statement->execute(['fn' => $fullname, 'em' => $emailAddress, 'lab' => $lab]);
	
	header('Location: admin.php?msg=added');
}