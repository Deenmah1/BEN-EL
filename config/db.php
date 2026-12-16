<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {
	$conn = new MySQLi('localhost', 'root', NULL, 'ben-el');
} catch (mysqli_sql_exception $e) {
	echo "DB Error: <em>{$e->getMessage()}</em> on line <em>{$e->getLine()}</em> in file <em>{$e->getFile()}</em>";
	exit();
}
?>