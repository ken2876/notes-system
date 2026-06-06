<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
include("database.php");

if (isset($_GET["id"]) && ctype_digit($_GET["id"])) {
    $note_id = (int) $_GET["id"];
    $user_id = $_SESSION["user_id"];

    $stmt = mysqli_prepare($conn, "DELETE FROM notes WHERE note_id = ? AND user_id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $note_id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header("Location: dashboard.php");
exit;
