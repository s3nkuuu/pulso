<?php
session_start();
// Include the database connection
include_once('../db.php');

// Check if the user is logged in and has an 'Administrator' role
if (!isset($_SESSION['school_id'])) {
    header("Location: login.php");
    exit();
}
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
$status = isset($_SESSION['status']) ? $_SESSION['status'] : '';

// Check if school ID is provided
if (isset($_GET['school_id'])) {
    $school_id = $_GET['school_id'];

    // Retrieve student data from the database
    $query = "SELECT * FROM students WHERE school_id = :school_id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':school_id', $school_id);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    // If student does not exist
    if (!$student) {
        echo "Student not found.";
        exit();
    }
} else {
    echo "School ID is missing.";
    exit();
}

// Process the form when submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the updated student data
    $school_email = $_POST['school_email'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $password = $_POST['password'];
    $college = $_POST['college'];
    $status = $_POST['status'];

    // Update the student data in the database
    $update_query = "UPDATE students SET school_email = :school_email, first_name = :first_name, last_name = :last_name, password = :password, college = :college, status = :status WHERE school_id = :school_id";
    $update_stmt = $pdo->prepare($update_query);
    $update_stmt->bindParam(':school_email', $school_email);
    $update_stmt->bindParam(':first_name', $first_name);
    $update_stmt->bindParam(':last_name', $last_name);
    $update_stmt->bindParam(':password', $password);
    $update_stmt->bindParam(':college', $college);
    $update_stmt->bindParam(':status', $status);
    $update_stmt->bindParam(':school_id', $school_id);

    if ($update_stmt->execute()) {
        // Redirect after successful update
        header("Location: manage_students.php?message=Student details updated successfully");
        exit();
    } else {
        echo "Error updating student details.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../admin/admin_css/admin_dashboard.css">
    <link rel="stylesheet" href="../css/home.css">
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand" href="admin_dashboard.php">
                    <img src="../img/logo.png" alt="PLMUN Logo">
                </a>
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link active" href="manage_students.php">Manage Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./candidates/manage_candidates.php">Manage Candidates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./election/manage_election.php">Manage Elections</a>
                    </li>
                </ul>
            </div>
            <div class="pulso-logo">
                <img src="../img/pulso_logo.png" alt="PULSO Logo">
            </div>
            <a href="profile.php">
                <div class="user-profile">
                    <img src="../img/default_user.jpg" alt="Profile">
                    <div class="user-info">
                        <span class="user-name"><?php echo $username; ?></span>
                        <span class="user-role"><?php echo $status; ?></span>
                    </div>
                    <form action="../logout.php" method="POST">
                        <button type="submit" class="logout-button">
                            <i class="fas fa-sign-out-alt"></i>
                            Log Out
                        </button>
                    </form>
                </div>
            </a>
        </div>
    </nav>

    <!-- Edit Student Form -->
    <div class="container mt-5">
        <h2>Edit Student Information</h2>

        <form method="POST" action="">
            <!-- School ID is not editable by the user -->
            <div class="mb-3">
                <label for="school_id" class="form-label">School ID</label>
                <input type="text" class="form-control" id="school_id" name="school_id"
                    value="<?php echo htmlspecialchars($student['school_id']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="school_email" class="form-label">School Email</label>
                <input type="email" class="form-control" id="school_email" name="school_email"
                    value="<?php echo htmlspecialchars($student['school_email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name"
                    value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name"
                    value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                    value="<?php echo htmlspecialchars($student['password']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="college" class="form-label">college</label>
                <input type="text" class="form-control" id="college" name="college"
                    value="<?php echo htmlspecialchars($student['college']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <input type="text" class="form-control" id="status" name="status"
                    value="<?php echo htmlspecialchars($student['status']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Student</button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

</body>

</html>