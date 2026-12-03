
<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$matric = $_GET['matric'] ?? '';

$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $role, $matric);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating user.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<form method="post">
    Matric:
    <input type="text" value="<?php echo htmlspecialchars($user['matric']); ?>" disabled><br>

    Name:
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>" required><br>

    Access Level:
    <input type="text" name="role"
           value="<?php echo htmlspecialchars($user['role']); ?>" required><br>

    <input type="submit" value="Update">
    <a href="index.php">Cancel</a>
</form>

</body>
</html>
