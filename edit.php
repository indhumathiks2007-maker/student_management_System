
<?php
include "db.php";

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    die("Student not found");
}

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $dept = $_POST['dept'];
    $email = $_POST['email'];

    $stmt = $conn->prepare(
        "UPDATE students SET name=?, roll_no=?,
        department=?, email=? WHERE id=?"
    );

    $stmt->bind_param("ssssi", $name, $roll, $dept, $email, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Edit Student Details</h1>

<form method="POST">

    <input type="text" name="name"
    value="<?php echo htmlspecialchars($student['name']); ?>" required>

    <input type="text" name="roll"
    value="<?php echo htmlspecialchars($student['roll_no']); ?>" required>

    <input type="text" name="dept"
    value="<?php echo htmlspecialchars($student['department']); ?>" required>

    <input type="email" name="email"
    value="<?php echo htmlspecialchars($student['email']); ?>" required>

    <button type="submit" name="update">Update Student</button>

</form>

<a href="index.php">Back</a>

</div>
</body>
</html>
