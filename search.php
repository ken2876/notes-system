<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
include("database.php");

$search = "";
$results = [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $search = trim($_POST["search"] ?? "");
    if ($search === "") {
        $message = "Please enter a search term.";
    } else {
        $query = "%" . $search . "%";
        $stmt = mysqli_prepare($conn, "SELECT note_id, title, content, date_created, date_updated FROM notes WHERE user_id = ? AND (title LIKE ? OR content LIKE ?) ORDER BY note_id DESC");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iss", $_SESSION["user_id"], $query, $query);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $note_id, $title, $content, $date_created, $date_updated);
            while (mysqli_stmt_fetch($stmt)) {
                $results[] = [
                    "note_id" => $note_id,
                    "title" => $title,
                    "content" => $content,
                    "date_created" => $date_created,
                    "date_updated" => $date_updated,
                ];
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
    <title>Search Notes</title>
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
            <h2>Search Notes</h2>
            <?php if ($message !== "") : ?>
                <p><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="post" action="">
                <label for="search">Search</label>
                <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" required>
                <button type="submit">Search</button>
            </form>
        </div>

        <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $search !== "") : ?>
            <h3>Results for "<?php echo htmlspecialchars($search); ?>"</h3>
            <?php if (count($results) === 0) : ?>
                <p>No notes found.</p>
            <?php else : ?>
                <?php foreach ($results as $row) : ?>
                    <div class="note-card">
                        <strong><?php echo htmlspecialchars($row["title"]); ?></strong>
                        <p><?php echo nl2br(htmlspecialchars($row["content"])); ?></p>
                        <p>Created: <?php echo htmlspecialchars(date("Y-m-d H:i", strtotime($row["date_created"]))); ?></p>
                        <p>Updated: <?php echo htmlspecialchars(date("Y-m-d H:i", strtotime($row["date_updated"]))); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>

        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>
