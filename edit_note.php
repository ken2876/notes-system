<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
include("database.php");

$user_id = $_SESSION["user_id"];
$message = "";
$title = "";
$content = "";
$note_id = $_GET["id"] ?? null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $note_id = $_POST["id"] ?? null;
    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($note_id === null || !ctype_digit($note_id)) {
        header("Location: dashboard.php");
        exit;
    }

    if ($title === "" || $content === "") {
        $message = "Please fill in both title and content.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE notes SET title = ?, content = ?, date_updated = NOW() WHERE note_id = ? AND user_id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssii", $title, $content, $note_id, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: dashboard.php");
                exit;
            }
            $message = "Unable to update note: " . mysqli_error($conn);
            mysqli_stmt_close($stmt);
        } else {
            $message = "Database error: " . mysqli_error($conn);
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if ($note_id === null || !ctype_digit($note_id)) {
        header("Location: dashboard.php");
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT title, content FROM notes WHERE note_id = ? AND user_id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $note_id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $title, $content);
        if (!mysqli_stmt_fetch($stmt)) {
            mysqli_stmt_close($stmt);
            die("Access Denied");
        }
        mysqli_stmt_close($stmt);
    } else {
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Note</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body onload="countCharacters()">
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
            <h2>Edit Note</h2>
            <?php if ($message !== "") : ?>
                <p><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="post" action="edit_note.php">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($note_id); ?>">

                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>

                <label for="content">Content</label>
                <textarea id="content" name="content" rows="8" oninput="countCharacters()" required><?php echo htmlspecialchars($content); ?></textarea>
                <p id="counter">0 characters</p>

                <button type="submit">Update Note</button>
            </form>
            <p><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
