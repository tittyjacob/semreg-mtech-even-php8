<?php
	include 'configdb.php';
	$conn = db_connect($dbhost, $dbuser, $dbpass) or die('Error connecting to mysql');
	db_select_db($dbname);
?>