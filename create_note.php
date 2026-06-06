<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
include("database.php");

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "" || $content === "") {
        $message = "Please fill in both title and content.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO notes (user_id, title, content, date_created, date_updated) VALUES (?, ?, ?, NOW(), NOW())");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iss", $_SESSION["user_id"], $title, $content);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: dashboard.php");
                exit;
            } else {
                $message = "Unable to save note: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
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
    <title>Create Note</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2>☁ Notes Management System</h2>
            <div class="nav-links">
                <a href="create_note.php">Create Note</a>
                <a href="search.php">Search Notes</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="card">
            <h2>Create Note</h2>
            <?php if ($message !== "") : ?>
                <p><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="post" action="">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" required>

                <label for="content">Content</label>
                <textarea id="content" name="content" rows="8" oninput="countCharacters()" required></textarea>
                <p id="counter">0 characters</p>

                <button type="submit">Save Note</button>
            </form>
            <p><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
