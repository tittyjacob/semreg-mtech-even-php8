<?php
require_once __DIR__ . '/config.inc.php';
$conn = db_connect($db_host, $db_user, $db_pass);
if (!$conn || !db_select_db($db_name, $conn)) {
    die('Could not connect to the registration database.');
}
