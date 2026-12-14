
<?php
include "db.php";

// Add student
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $dept = $_POST['dept'];
    $email = $_POST['email'];

    $stmt = $conn->prepare(
        "INSERT INTO students (name, roll_no, department, email)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $name, $roll, $dept, $email);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

// Search students
$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$stmt = $conn->prepare(
    "SELECT * FROM students
     WHERE name LIKE ? OR roll_no LIKE ?"
);

$searchValue = "%" . $search . "%";

$stmt->bind_param("ss", $searchValue, $searchValue);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Student Management System</h1>

    <!-- Add Student -->
    <h2>Add Student</h2>

    <form method="POST" onsubmit="return validateForm()">

        <input type="text" name="name" id="name"
               placeholder="Student Name" required>

        <input type="text" name="roll" id="roll"
               placeholder="Register Number" required>

        <input type="text" name="dept" id="dept"
               placeholder="Department" required>

        <input type="email" name="email" id="email"
               placeholder="Email Address" required>

        <button type="submit" name="add">Add Student</button>

    </form>

    <!-- Student Records -->
    <h2>Student Records</h2>

    <!-- Search Student -->
    <form method="GET">

        <input type="text" name="search"
               placeholder="Search by name or register number"
               value="<?php echo htmlspecialchars($search); ?>">

        <button type="submit">Search</button>

        <a href="index.php">Clear</a>

    </form>

    <!-- Display Students -->
    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Register No</th>
            <th>Department</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>

        <?php if ($result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['roll_no']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['department']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['email']); ?>
                    </td>

                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>">
                            Edit
                        </a>

                        |

                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                           onclick="return confirm('Delete this student?')">
                            Delete
                        </a>
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="6">No students found.</td>
            </tr>

        <?php } ?>

    </table>

</div>

<script src="script.js"></script>

</body>
</html>
