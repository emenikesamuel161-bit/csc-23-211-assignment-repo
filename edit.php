<?php
$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            width: 400px;
            margin: auto;
        }
        h2 { text-align: center; color: #333; }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #007BFF;
            color: #fff;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
        .back-link { text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Student</h2>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

            <input type="text" name="fullname" value="<?php echo $student['fullname']; ?>" required>
            <input type="email" name="email" value="<?php echo $student['email']; ?>" required>
            <input type="text" name="department" value="<?php echo $student['department']; ?>" required>
            <input type="text" name="matric" value="<?php echo $student['matric']; ?>" required>

            <button type="submit">Update</button>
        </form>
        <div class="back-link">
            <a href="view.php">⬅ Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
