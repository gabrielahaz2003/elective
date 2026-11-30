<?php
$conn = mysqli_connect("localhost", "root", "", "school_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Save updated data when form is submitted
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);

    $sql = "UPDATE students SET name='$name', course='$course' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    }
}

// Load current student record into the form
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student</title>
</head>
<body>
    <h2>Update Student</h2>
    <form method="post" action="update.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Student Name:</label><br>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" value="<?php echo $row['course']; ?>" required><br><br>

        <button type="submit" name="update">Save Changes</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>

<?php mysqli_close($conn); ?>
