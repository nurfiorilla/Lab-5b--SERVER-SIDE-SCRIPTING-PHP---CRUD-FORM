
<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $matric, $name, $password, $role);

    if ($stmt->execute()) {
        $message = "Registration successful!";
    } else {
        $message = "Registration failed. Matric number may already exist.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>

    <style>
        .form-box {
            border: 1px solid black;
            width: 300px;
            padding: 5px;
            margin: 5px 10px;
            font-family: "Times New Roman", serif;
            font-size: 17px;
        }

        .matric-input {
            width: 170px;
        }

        .name-input {
            width: 180px;
        }

        .password-input {
            width: 205px;
        }
    </style>
</head>

<body>

<div class="form-box">

    <form method="POST" action="">

        Matric:
        <input type="text" name="matric" class="matric-input" required>
        <br>

        Name:
        <input type="text" name="name" class="name-input" required>
        <br>

        Password:
        <input type="password" name="password" class="password-input" required>
        <br>

        Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">student</option>
            <option value="lecturer">lecturer</option>
        </select>
        <br>

        <input type="submit" name="submit" value="Submit">

    </form>

</div>

<?php
if ($message != "") {
    echo $message;
}
?>

</body>
</html>
