<?php
session_start();

// Assuming you have a database connection in db.php
include_once('../db.php');

if (!isset($_SESSION['school_id'])) {
    header("Location: login.php");
    exit();
}

// Assuming user information is stored in session variables
$first_name = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : 'Guest';
$last_name = isset($_SESSION['last_name']) ? $_SESSION['last_name'] : '';
$status = isset($_SESSION['status']) ? $_SESSION['status'] : '';
$profile_picture = isset($_SESSION['profile_picture']) ? $_SESSION['profile_picture'] : 'default.jpg';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="../css/home.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand" href="home.php">
                    <img src="../img/logo.png" alt="PLMUN Logo">
                </a>
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/vote.php">VOTE NOW</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/candidates.php">CANDIDATES</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/voting_result.php">RESULT</a>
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
                        <span class="user-name"><?php echo htmlspecialchars($first_name . ' ' . $last_name); ?></span>
                        <span class="user-role"><?php echo htmlspecialchars($status); ?></span>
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

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-md-5">
                    <a href="vote.php" class="action-card vote">
                        <i class="fas fa-vote-yea"></i>
                        <h3>VOTE NOW</h3>
                    </a>
                </div>
                <div class="col-md-5">
                    <a href="../pages/candidates.php" class="action-card candidates">
                        <i class="fas fa-users"></i>
                        <h3>VIEW CANDIDATES</h3>
                    </a>
                </div>
            </div>

            <div class="text-center">
                <a href="vote-receipt.php" class="receipt-btn">
                    <i class="fas fa-receipt"></i>
                    MY VOTING RECEIPT
                </a>
            </div>

            <div class="video-section text-center">
                <video controls poster="../img/pulso_logo.png">
                    <source src="../img/tutor.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>