<?php
$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id'];
$conn->query("DELETE FROM students WHERE id=$id");

header("Location: view.php");
exit();
?>
