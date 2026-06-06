<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "notes_management"
);

if(!$conn)
{
    die("Connection Failed");
}

?>