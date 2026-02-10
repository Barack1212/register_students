<?php

require_once 'db.php';
$message = '';
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
$students = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: white;
            color: white;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #003366;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
            width: 300px;
            margin: 0 auto 20px auto;
        }
        h1 {
            text-align: center;
            color: white;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 5px;
            color: #cccccc;
        }
        input[type="text"],
        input[type="number"],
        input[type="email"] {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            background-color: white;
            color: black;
        }
        input[type="submit"] {
            padding: 10px;
            background-color: #0000cc;
            color: white;
            border: none;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #1d1dec;
        }
        .table {
            background-color: #003366;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            width: 80%;
            margin: 0 auto;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            color: white;
        }
        th {
            background-color: #000080;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Registration</h1>
        <?php if (!empty($message)): ?>
            <div class="message" style="color: <?php echo strpos($message, 'successful') !== false ? 'blue' : 'red'; ?>; margin-bottom: 20px;"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="verify.php" method="post">
            <label for="name">User Name:</label>
            <input type="text" id="name" name="username" required>

            <label for="age">Age:</label>
            <input type="number" id="age" name="age" required>

            <label for="marks">Marks:</label>
            <input type="number" id="marks" name="marks" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <input type="submit" name="submit" value="Register">
        </form>
    </div>

    <div class="table">
        <h2>Registered Students</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Marks</th>
                <th>Email</th>
            </tr>
            <?php
            if (!empty($students)) {
                foreach ($students as $student) {
                    echo "<tr>";
                    echo "<td>" . $student['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($student['username']) . "</td>";
                    echo "<td>" . $student['age'] . "</td>";
                    echo "<td>" . $student['marks'] . "</td>";
                    echo "<td>" . htmlspecialchars($student['email']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No students registered yet.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
