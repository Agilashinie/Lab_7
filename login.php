<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: view_users.php");
    exit();
}

// Database connection
$servername   = "localhost";
$db_username  = "root";   
$db_password  = "";       
$dbname       = "lab_7";  

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric   = trim($_POST['matric']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, matric, name, accessLevel, password FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        
        if (password_verify($password, $row['password'])) {
            
            $_SESSION['logged_in']   = true;
            $_SESSION['matric']      = $row['matric'];
            $_SESSION['accessLevel'] = $row['accessLevel'];
            $_SESSION['name']        = $row['name'];

            header("Location: view_users.php");
            exit();
        } else {
            $error_message = "Invalid matric number or password.";
        }
    } else {
        $error_message = "User not found.";
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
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

        input[type="text"], input[type="password"] {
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
            transition: background-color 0.3s ease;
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

        .error {
            color: red;
        }
    </style>
</head>
<body>

<header>
    LOGIN
</header>

<div class="container">
    <h2>LOGIN</h2>
    <?php if (isset($error_message)) { ?>
        <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
    <?php } ?>
    <form method="POST" action="login.php">
        <label for="matric" class="form-label">Matric Number:</label>
        <input type="text" id="matric" name="matric" required><br>

        <label for="password" class="form-label">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <button type="submit">Login</button>
    </form>
</div>

<footer class="footer">
    <p>Don't have an account? <a href="register.php" style="color: #fff;">Register here</a></p>
</footer>

</body>
</html>
