<?php
include("database.php");

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($username === "" || $email === "" || $password === "") {
        $message = "Please fill in all fields.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $message = "Email is already registered.";
                mysqli_stmt_close($stmt);
            } else {
                mysqli_stmt_close($stmt);
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashedPassword);
                    if (mysqli_stmt_execute($stmt)) {
                        $message = "Registration Successful. You can now <a href=\"login.php\">login</a>.";
                    } else {
                        $message = "Registration failed: " . mysqli_error($conn);
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $message = "Database error: " . mysqli_error($conn);
                }
            }
        } else {
            $message = "Database error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Register</h2>
            <?php if ($message !== "") : ?>
                <p><?php echo $message; ?></p>
            <?php endif; ?>

            <form method="post" action="">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Register</button>
            </form>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
