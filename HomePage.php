<?php
session_start();
$username = $_SESSION['username'];
$host = "localhost";
$user = "root";
$pass = "";
$db = "websec";
$conn = mysqli_connect($host, $user, $pass, $db);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
</head>

<body>
    <h1>Welcome <?php echo htmlspecialchars($username); ?></h1>
    <form action="Comment_Logic.php" method="get">
        <textarea name="comment" placeholder="Enter your comment"></textarea>
        <br>
        <input type="submit" name='Submit_Comment' value="Submit your comment">
    </form>
    <br>
    <h2>Comments:</h2>
    <?php
    $sql = "SELECT comment_text FROM comments";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<p>" . htmlspecialchars($row['comment_text']) . "</p>";
    }
    ?>
</body>

</html>