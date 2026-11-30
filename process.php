<?php
$conn = mysqli_connect("localhost", "root", "", "school_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['name']) && isset($_POST['course'])) {
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);

    if ($name == "" || $course == "") {
        die("Error: Please fill in both fields.");
    }

    $sql = "INSERT INTO students (name, course) VALUES ('$name', '$course')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>Success! Student record added.</h3>";
        echo "<a href='form.html'>Go Back</a> | <a href='index.php'>View Records</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
