<?php
$conn = mysqli_connect("localhost", "root", "", "school_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM students WHERE id = $id";
    mysqli_query($conn, $sql);
}

mysqli_close($conn);
header("Location: index.php");
exit();
?>
