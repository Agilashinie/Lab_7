<?php

$servername   = "localhost";
$db_username  = "root";
$db_password  = "";
$dbname       = "lab_7";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST['matric']);
    $name   = trim($_POST['name']);
    $role   = $_POST['role'];
    $pass   = $_POST['password'];

    if ($matric === "" || $name === "" || $pass === "") {
        $error_message = "Please fill in all fields.";
    } else {
        
        $check = $conn->prepare("SELECT id FROM users WHERE matric = ?");
        $check->bind_param("s", $matric);
        $check->execute();
        $check_result = $check->get_result();

        if ($check_result->num_rows > 0) {
            $error_message = "Matric number already registered.";
        } else {
            
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (matric, name, accessLevel, password) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssss", $matric, $name, $role, $hashed_password);

            if ($stmt->execute()) {

                header("Location: login.php");
                exit();
            } else {
                $error_message = "Error inserting data. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            color: #333;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #001f3d;
            color: #fff;
            padding: 20px;
            text-align: center;
            font-size: 2em;
        }

        .container {
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            font-size: 1.1em;
            margin-bottom: 10px;
            display: block;
        }

        input[type="text"], input[type="password"], select {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 1em;
        }

        button {
            background-color: #001f3d;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            cursor: pointer;
            display: block;
            margin: 20px auto;
        }

        button:hover {
            background-color: #005f99;
        }

        .footer {
            text-align: center;
            padding: 10px;
            background-color: #001f3d;
            color: #fff;
        }

        .centered-text {
            text-align: center;
            margin-top: 20px;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<header>
    REGISTER
</header>

<div class="container">
    <h2>Create an Account</h2>
    <?php if (isset($error_message)) { ?>
        <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
    <?php } ?>
    <form method="POST" action="register.php">
        <label for="matric" class="form-label">Matric Number:</label>
        <input type="text" id="matric" name="matric" required><br>

        <label for="name" class="form-label">Full Name:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="role" class="form-label">Role:</label>
        <select id="role" name="role" required>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select><br>

        <label for="password" class="form-label">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <button type="submit">Register</button>
    </form>
</div>

<div class="centered-text">
    <p>Already have an account? <a href="login.php" style="color: #001f3d;">Login here</a></p>
</div>

<footer class="footer">
    <p>&copy; 2025 Web Development. All Rights Reserved.</p>
</footer>

</body>
</html>
