<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "websec";
$conn = mysqli_connect($host, $user, $pass, $db);
if (isset($_GET['Submit_Comment'])) {
    $comment = $_GET['comment'];
    $sql = 'INSERT INTO comments (comment_text) VALUES (?)';
    $prep = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($prep, "s", $comment);
    mysqli_stmt_execute($prep);
    header("Location: HomePage.php");
}
