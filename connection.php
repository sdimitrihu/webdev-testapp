<?php

$dataSourceName = 'mysql:host=localhost;dbname=test;charset=utf8mb4';
$username = 'root';
$password = '';
try {
	$pdo = new PDO($dataSourceName, $username, $password, [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
	]);
} catch (PDOException $ex) {
	die('Αποτυχία σύνδεσης: ' . $ex->getMessage());
}