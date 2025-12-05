<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$servername   = "localhost";
$db_username  = "root"; 
$db_password  = "";     
$dbname       = "lab_7"; 

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    header("Location: view_users.php");
    exit();
}

$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $matric = trim($_POST['matric']);
    $name   = trim($_POST['name']);
    $role   = $_POST['role'];

    $update_stmt = $conn->prepare(
        "UPDATE users SET matric = ?, name = ?, accessLevel = ? WHERE id = ?"
    );
    $update_stmt->bind_param("sssi", $matric, $name, $role, $id);

    if ($update_stmt->execute()) {
        header("Location: view_users.php");
        exit();
    } else {
        $error_message = "Error updating user. Please try again.";
    }

    $update_stmt->close();
}

$user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->bind_param("i", $id);
$user_stmt->execute();
$result = $user_stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();  
} else {
    $user_stmt->close();
    $conn->close();
    header("Location: view_users.php");
    exit();
}

$user_stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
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

        input[type="text"], select {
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
    EDIT
</header>

<div class="container">
    <h2>EDIT USER DETAILS</h2>
    <?php if (isset($error_message)) { ?>
        <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
    <?php } ?>
    <form method="POST" action="update_users.php?id=<?php echo $id; ?>">
        <label for="matric" class="form-label">Matric Number:</label>
        <input type="text" id="matric" name="matric"
               value="<?php echo htmlspecialchars($user['matric']); ?>" required><br>

        <label for="name" class="form-label">Full Name:</label>
        <input type="text" id="name" name="name"
               value="<?php echo htmlspecialchars($user['name']); ?>" required><br>

        <label for="role" class="form-label">Role:</label>
        <select id="role" name="role" required>
            <option value="student" <?php if ($user['accessLevel'] == 'student') echo 'selected'; ?>>Student</option>
            <option value="lecturer" <?php if ($user['accessLevel'] == 'lecturer') echo 'selected'; ?>>Lecturer</option>
        </select><br>

        <button type="submit">Update</button>
    </form>
</div>

<footer class="footer">
    <p>Logged in as: <?php echo htmlspecialchars($_SESSION['matric']); ?></p>
</footer>

</body>
</html>
