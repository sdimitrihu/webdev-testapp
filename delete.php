<?php

require('connection.php');

if ($_GET != null) {
	$id = $_GET['id'];
	
	$sqlDelete = 'DELETE FROM professors WHERE id = :id;';
	$statement = $pdo->prepare($sqlDelete);
	$statement->execute(['id' => $id]);

	header('Location: admin.php?msg=deleted');
}