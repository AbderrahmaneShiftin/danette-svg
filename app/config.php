<?php
// DB credentials.
define('DB_HOST', getenv("DB_HOST"));
define('DB_USER', getenv("DB_USER"));
define('DB_PASS', getenv("DB_PASSWORD"));
define('DB_NAME', getenv("DB_NAME"));

// Establish database connection.
try {
	$dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
	$dbh->exec('set names utf8 COLLATE utf8_general_ci');
	$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	$error = ("Error: " . $e->getMessage());
	echo $error;
}
?>
