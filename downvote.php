<?php

require('connection.php');

if ($_GET != null) {
	$id = $_GET['id'];

    $sqlUpdate = 'UPDATE professors SET votes = votes - 1 WHERE id = :id;';
	$statement = $pdo->prepare($sqlUpdate);
	$statement->execute(['id' => $id]);

	header('Location: index.php?msg=downvoted');
}