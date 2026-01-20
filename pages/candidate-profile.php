<?php
session_start();

// Include the database connection
include_once('../db.php');

// Redirect if no candidate is selected
if (!isset($_GET['name'])) {
    header("Location: candidates.php");
    exit();
}
$first_name = $_SESSION['first_name'] ?? 'Guest';
$last_name = $_SESSION['last_name'] ?? '';
$status = $_SESSION['status'] ?? '';
$profile_picture = $_SESSION['profile_picture'] ?? 'default.jpg';
$school_id = $_SESSION['school_id'];
// Get the candidate name from the query string
$candidate_name = $_GET['name'];

// Fetch candidate details from the database
$stmt = $conn->prepare("SELECT * FROM candidates WHERE CONCAT(first_name, ' ', last_name) = ?");
$stmt->bind_param("s", $candidate_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Redirect if no candidate is found
    header("Location: candidates.php");
    exit();
}

// Fetch candidate data
$candidate = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Details | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="candidate_profile.css">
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
                        <a class="nav-link active" href="../pages/candidates.php">CANDIDATES</a>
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

    <div class="candidate-header">
        <div class="container">
            <div class="candidate-profile">
                <div class="candidate-image">
                    <img src="../img/candidates/<?php echo htmlspecialchars($candidate['profile_picture'] ?? 'default.jpg'); ?>"
                        alt="Candidate Image" class="img-fluid rounded-circle" style="object-fit: cover;">
                </div>
                <div class="candidate-basic-info">
                    <h1><?php echo strtoupper(htmlspecialchars($candidate['last_name'])); ?>,
                        <?php echo htmlspecialchars($candidate['first_name']); ?>
                    </h1>
                    <p class="h4 mb-2"><?php echo strtoupper(htmlspecialchars($candidate['position'])); ?> CANDIDATE</p>
                    <p class="h5 mb-3"><?php echo htmlspecialchars($candidate['partylist']); ?></p>
                    <p class="lead"><?php echo htmlspecialchars($candidate['college']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="row">
            <!-- Platform Section -->
            <div class="col-md-8">
                <div class="info-card">
                    <h2>Platform and Programs</h2>
                    <div class="platform-item">
                        <h3><?php echo htmlspecialchars($candidate['platform_1_title']); ?></h3>
                        <p><?php echo htmlspecialchars($candidate['platform_1_description']); ?></p>
                    </div>
                    <div class="platform-item">
                        <h3><?php echo htmlspecialchars($candidate['platform_2_title']); ?></h3>
                        <p><?php echo htmlspecialchars($candidate['platform_2_description']); ?></p>
                    </div>
                    <div class="platform-item">
                        <h3><?php echo htmlspecialchars($candidate['platform_3_title']); ?></h3>
                        <p><?php echo htmlspecialchars($candidate['platform_3_description']); ?></p>
                    </div>
                    <!-- Repeat for other platforms -->
                </div>
            </div>

            <!-- Background Section -->
            <div class="col-md-4">
                <div class="info-card">
                    <h2>Background</h2>
                    <p><strong>Course:</strong> <?php echo htmlspecialchars($candidate['college']); ?></p>
                    <p><strong>Year Level:</strong> <?php echo htmlspecialchars($candidate['year_level']); ?></p>
                    <p><strong>Academic Standing:</strong>
                        <?php echo htmlspecialchars($candidate['academic_standing']); ?></p>
                </div>

                <div class="info-card">
                    <h2>Achievements</h2>
                    <ul class="achievement-list">
                        <?php
                        $achievements = explode('|', $candidate['achievements']);
                        foreach ($achievements as $achievement) {
                            echo "<li>" . htmlspecialchars($achievement) . "</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>