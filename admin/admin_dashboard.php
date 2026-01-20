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

// Fetch students, candidates, and elections data from the database
$students_query = "SELECT * FROM students";
$candidates_query = "SELECT * FROM candidates";
$elections_query = "SELECT * FROM elections";

$students_result = $pdo->query($students_query);
$candidates_result = $pdo->query($candidates_query);
$elections_result = $pdo->query($elections_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../admin/admin_css/admin_dashboard.css">
    <link rel="stylesheet" href="../css/home.css">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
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
                        <a class="nav-link" href="manage_students.php">Manage Students</a>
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
            <a href="">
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

    <div class="main-content">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <a href="../admin/manage_students.php" class="action-card manage_students">
                        <i class="fas fa-vote-yea"></i>
                        <h3>Manage Students</h3>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="../admin/candidates/manage_candidates.php" class="action-card manage_candidates">
                        <i class="fas fa-users"></i>
                        <h3>Manage Candidates</h3>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="../admin/election/manage_election.php" class="action-card manage_election">
                        <i class="fas fa-users"></i>
                        <h3>Manage Election</h3>
                    </a>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>