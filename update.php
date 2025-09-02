<?php
$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id'];
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$department = $_POST['department'];
$matric = $_POST['matric'];

$sql = "UPDATE students 
        SET fullname='$fullname', email='$email', department='$department', matric='$matric' 
        WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: view.php");
    exit();
} else {
    echo "Error updating record: " . $conn->error;
}
?>
