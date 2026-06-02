<?php
require_once '../config/init.php';
require_once '../config/Database.php';

check_login();
check_admin();

if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit();
}

$id = $_GET['id'];
$database = new Database();
$db = $database->getConnection();

$stmt = $db->prepare("DELETE FROM students WHERE id = :id");
$stmt->bindParam(':id', $id);

if ($stmt->execute()) {
    flash_message('success', 'Student deleted successfully.');
} else {
    flash_message('error', 'Failed to delete student.', 'error');
}

header("Location: students.php");
exit();
?>
