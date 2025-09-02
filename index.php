<?php
$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname   = $_POST['fullname'];
    $email      = $_POST['email'];
    $department = $_POST['department'];
    $matric     = $_POST['matric'];

    $sql = "INSERT INTO students (fullname, email, department, matric) 
            VALUES ('$fullname', '$email', '$department', '$matric')";

    if ($conn->query($sql) === TRUE) {
        $message = "Student registered successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { width: 400px; margin: auto; background: #fff; padding: 20px; margin-top: 50px; border: 1px solid #ccc; }
        h2 { text-align: center; }
        input { width: 100%; padding: 8px; margin: 6px 0; border: 1px solid #ccc; }
        button { width: 100%; padding: 10px; background: #007bff; color: #fff; border: none; }
        button:hover { background: #0056b3; }
        .message { text-align: center; color: green; font-weight: bold; }
        .error { color: red; }
        .link { text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Register Student</h2>
    <?php if ($message != ""): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="department" placeholder="Department" required>
        <input type="text" name="matric" placeholder="Matric Number" required>
        <button type="submit">Register</button>
    </form>
    <div class="link">
        <a href="view.php">Go to Dashboard</a>
    </div>
</div>
</body>
</html>
