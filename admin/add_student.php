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

// Process the form when submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the new student data
    $school_id = $_POST['school_id'];
    $school_email = $_POST['school_email'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $password = $_POST['password'];
    $college = $_POST['college'];
    $status = $_POST['status'];

    // Insert the new student data into the database
    $insert_query = "INSERT INTO students (school_id, school_email, first_name, last_name, password, college, status) 
                     VALUES (:school_id, :school_email, :first_name, :last_name, :password, :college, :status)";
    $insert_stmt = $pdo->prepare($insert_query);
    $insert_stmt->bindParam(':school_id', $school_id);
    $insert_stmt->bindParam(':school_email', $school_email);
    $insert_stmt->bindParam(':first_name', $first_name);
    $insert_stmt->bindParam(':last_name', $last_name);
    $insert_stmt->bindParam(':password', $password);
    $insert_stmt->bindParam(':college', $college);
    $insert_stmt->bindParam(':status', $status);

    if ($insert_stmt->execute()) {
        // Redirect after successful addition
        header("Location: manage_students.php?message=Student added successfully");
        exit();
    } else {
        echo "Error adding student.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student | PULSO</title>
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

    <!-- Add Student Form -->
    <div class="container mt-5">
        <h2>Add New Student</h2>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="school_id" class="form-label">School ID</label>
                <input type="text" class="form-control" id="school_id" name="school_id" required>
            </div>
            <div class="mb-3">
                <label for="school_email" class="form-label">School Email</label>
                <input type="email" class="form-control" id="school_email" name="school_email" required>
            </div>
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="college" class="form-label">College</label>
                <input type="text" class="form-control" id="college" name="college" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <input type="text" class="form-control" id="status" name="status" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Student</button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

</body>

</html>