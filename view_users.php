<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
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

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $del_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $del_stmt->bind_param("i", $id);

    if ($del_stmt->execute()) {
        $message = "Record deleted successfully.";
    } else {
        $message = "Error deleting record.";
    }

    $del_stmt->close();
}

$sql = "SELECT id, matric, name, accessLevel FROM users ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>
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
            width: 80%;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #001f3d;
            color: white;
        }

        button {
            background-color: #001f3d;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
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

        .message {
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<header>
    VIEW USERS
</header>

<div class="container">
    <h2>USER LIST</h2>

    <?php if (isset($message)) { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <table>
        <tr>
            <th>Matric Number</th>
            <th>Name</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php if ($result && $result->num_rows > 0) { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['matric']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['accessLevel']); ?></td>
                    <td>
                        <a href="update_users.php?id=<?php echo $row['id']; ?>">
                            <button type="button">Update</button>
                        </a>
                        <a href="view_users.php?delete=<?php echo $row['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this user?');">
                            <button type="button">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="4">No users found.</td>
            </tr>
        <?php } ?>
    </table>

    <form method="POST" action="view_users.php" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="logout">Logout</button>
    </form>
</div>

<footer class="footer">
    <p>Logged in as: <?php echo htmlspecialchars($_SESSION['matric']); ?></p>
</footer>

</body>
</html>
<?php
$conn->close();
?>
