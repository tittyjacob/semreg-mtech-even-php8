<?php
require_once __DIR__ . '/config.inc.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: getstudent.html');
    exit;
}

$fields = array(
    'name', 'admno', 'rollno', 'branch', 'batch', 'semester', 'category',
    'credit_date', 'credits', 'hostlier', 'hostel_dues', 'scst',
    'present_address', 'present_phone', 'permanent_address', 'parent_phone'
);
$data = array();
foreach ($fields as $field) {
    $data[$field] = isset($_POST[$field]) ? trim((string)$_POST[$field]) : '';
}

$required = array('name', 'admno', 'rollno', 'branch', 'batch', 'semester', 'category', 'hostlier', 'scst', 'present_address', 'present_phone', 'permanent_address', 'parent_phone');
foreach ($required as $field) {
    if ($data[$field] === '') {
        http_response_code(400);
        echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Registration details required</title><body><h1>Some required details are missing</h1><p>Please return to the registration form and complete all required fields.</p><p><a href="getstudent.html">Continue registration</a></p></body></html>';
        exit;
    }
}

$conn = db_connect($db_host, $db_user, $db_pass);
if (!$conn || !db_select_db($db_name, $conn)) {
    http_response_code(500);
    exit('Could not connect to the registration database.');
}

$check = $conn->prepare('SELECT id FROM `' . str_replace('`', '', $db_table) . '` WHERE admno = ? LIMIT 1');
$admission = $data['admno'];
$check->bind_param('s', $admission);
$check->execute();
$exists = $check->get_result()->num_rows > 0;
$check->close();

if ($exists) {
    $sql = 'UPDATE `' . str_replace('`', '', $db_table) . '` SET name=?, rollno=?, branch=?, batch=?, semester=?, category=?, credit_date=?, credits=?, hostlier=?, hostel_dues=?, scst=?, present_address=?, present_phone=?, permanent_address=?, parent_phone=? WHERE admno=?';
    $statement = $conn->prepare($sql);
    $statement->bind_param('ssssssssssssssss', $data['name'], $data['rollno'], $data['branch'], $data['batch'], $data['semester'], $data['category'], $data['credit_date'], $data['credits'], $data['hostlier'], $data['hostel_dues'], $data['scst'], $data['present_address'], $data['present_phone'], $data['permanent_address'], $data['parent_phone'], $data['admno']);
} else {
    $sql = 'INSERT INTO `' . str_replace('`', '', $db_table) . '` (name, admno, rollno, branch, batch, semester, category, credit_date, credits, hostlier, hostel_dues, scst, present_address, present_phone, permanent_address, parent_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $statement = $conn->prepare($sql);
    $statement->bind_param('ssssssssssssssss', $data['name'], $data['admno'], $data['rollno'], $data['branch'], $data['batch'], $data['semester'], $data['category'], $data['credit_date'], $data['credits'], $data['hostlier'], $data['hostel_dues'], $data['scst'], $data['present_address'], $data['present_phone'], $data['permanent_address'], $data['parent_phone']);
}

if (!$statement->execute()) {
    http_response_code(500);
    exit('Could not save the registration. Please contact the college office.');
}
$statement->close();
$conn->close();
include __DIR__ . '/confirm.html';
