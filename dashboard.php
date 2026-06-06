<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
include("database.php");

$user_id = $_SESSION["user_id"];
$username = $_SESSION["username"];

$notes = [];
$stmt = mysqli_prepare($conn, "SELECT note_id, title, content, date_created, date_updated FROM notes WHERE user_id = ? ORDER BY date_created DESC");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $note_id, $title, $content, $date_created, $date_updated);
    while (mysqli_stmt_fetch($stmt)) {
        $notes[] = [
            "note_id" => $note_id,
            "title" => $title,
            "content" => $content,
            "date_created" => $date_created,
            "date_updated" => $date_updated,
        ];
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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
            <h3>Welcome <?php echo htmlspecialchars($username); ?></h3>
            <p>Manage your notes securely and easily.</p>
        </div>

        <h3>Your Notes</h3>
        <?php if (count($notes) === 0) : ?>
            <p>No notes yet.</p>
        <?php else : ?>
            <?php foreach ($notes as $note) : ?>
                <div class="note-card">
                    <strong><?php echo htmlspecialchars($note["title"]); ?></strong>
                    <p><?php echo nl2br(htmlspecialchars($note["content"])); ?></p>
                    <p>Created: <?php echo htmlspecialchars(date("Y-m-d H:i", strtotime($note["date_created"]))); ?></p>
                    <p>Updated: <?php echo htmlspecialchars(date("Y-m-d H:i", strtotime($note["date_updated"]))); ?></p>
                    <a class="edit-btn" href="edit_note.php?id=<?php echo urlencode($note["note_id"]); ?>">Edit</a>
                    <a class="delete-btn" href="delete_note.php?id=<?php echo urlencode($note["note_id"]); ?>" onclick="return confirmDelete();">Delete</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
