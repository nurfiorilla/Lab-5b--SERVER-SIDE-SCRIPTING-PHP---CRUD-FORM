
<?php
session_start();

include 'db.php';

if (isset($_POST['login'])) {

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['matric'] = $user['matric'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php");
            exit();

        } else {

            $error = "Invalid username or password, try login again.";

        }

    } else {

        $error = "Invalid username or password, try login again.";

    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>

<body>

<?php
if (isset($error)) {
    echo $error;
}
?>

<form method="POST" action="">

    <table border="1" cellpadding="5" cellspacing="0">

        <tr>
            <td>

                Matric:
                <input type="text" name="matric" required>
                <br>

                Password:
                <input type="password" name="password" required>
                <br>

                <input type="submit" name="login" value="Login">

                <br>
                <br>
                <br>

                <a href="register.php">Register</a> here if you have not.

            </td>
        </tr>

    </table>

</form>

</body>
</html>
