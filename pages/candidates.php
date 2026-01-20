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
    <title>Candidates | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="candidates.css">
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

    <!-- Header Banner -->
    <div class="header-banner">
        <div class="container">
            <h1>UNIVERSITY STUDENT COUNCIL</h1>
            <p>CANDIDATES</p>
        </div>
    </div>

    <!-- Candidates Section -->
    <section class="partylist-section">
        <div class="container">
            <!-- Partylist Loop -->
            <?php
            $partylists = [
                [
                    'name' => 'TINDIG',
                    'tagline' => '"Sama-sama Tayong Aangat"',
                    'description' => 'ANGAT represents progress through unity and collaboration. We stand for:',
                    'principles' => [
                        'Academic Excellence & Support',
                        'Student Rights & Welfare',
                        'Inclusive Campus Development',
                        'Transparent Governance'
                    ],
                ],
                [
                    'name' => 'SIBOL',
                    'tagline' => '"Magkaisa para sa Pagbabago"',
                    'description' => 'UNITEAM advocates for transformative leadership through:',
                    'principles' => [
                        'Student Empowerment',
                        'Campus Innovation',
                        'Quality Education',
                        'Inclusive Development'
                    ],
                ],
            ];

            foreach ($partylists as $party) {
                ?>
                <div class="partylist-block mb-5">
                    <div class="partylist-header">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div class="party-info">
                                    <h2 class="party-name"><?php echo htmlspecialchars($party['name']); ?> Partylist</h2>
                                    <p class="party-tagline"><?php echo htmlspecialchars($party['tagline']); ?></p>
                                    <div class="party-description">
                                        <p><?php echo htmlspecialchars($party['description']); ?></p>
                                        <ul>
                                            <?php foreach ($party['principles'] as $principle) { ?>
                                                <li><?php echo htmlspecialchars($principle); ?></li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="party-leaders d-flex">
                                    <?php
                                    // Fetch Student Regent and Deputy Student Regent
                                    $sql = "SELECT first_name, last_name, position, college, profile_picture 
                                    FROM candidates 
                                    WHERE partylist = '" . $conn->real_escape_string($party['name']) . "' 
                                    AND position IN ('student regent', 'deputy student regent') 
                                    AND status = 'approved'";
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            ?>
                                            <div class="col-md-3">
                                                <a href="candidate-profile.php?name=<?php echo urlencode($row['first_name'] . ' ' . $row['last_name']); ?>"
                                                    style="text-decoration: none;">
                                                    <div class="candidate-card me-4">
                                                        <div class="candidate-image">
                                                            <img src="../img/candidates/<?php echo htmlspecialchars($row['profile_picture'] ?? 'default.jpg'); ?>"
                                                                alt="Candidate Image" class="img-fluid rounded-circle"
                                                                style="width: 100px; height: 100px; object-fit: cover;">
                                                        </div>
                                                        <div class="candidate-info">
                                                            <div class="candidate-name">
                                                                <?php echo strtoupper(htmlspecialchars($row['last_name'])) . ', ' . htmlspecialchars($row['first_name']); ?>
                                                            </div>
                                                            <div class="candidate-position" style="color: white">
                                                                <?php echo strtoupper(htmlspecialchars($row['position'])); ?>
                                                            </div>
                                                            <div class="candidate-college" style="color: white">
                                                                <?php echo htmlspecialchars($row['college']); ?> DEPARTMENT
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>

                                            <?php
                                        }
                                    } else {
                                        echo '<p>No leaders found.</p>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="partylist-members">
                        <h3 class="members-title">COLLEGE COUNCILOR</h3>
                        <div class="row g-4">
                            <?php
                            // Fetch Representatives
                            $query = "SELECT first_name, last_name, college, profile_picture 
                              FROM candidates 
                              WHERE position = 'councilor' 
                              AND partylist = '" . $conn->real_escape_string($party['name']) . "' 
                              AND status = 'approved'";
                            $result = $conn->query($query);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    ?>
                                    <div class="col-md-3">
                                        <div class="candidate-card">
                                            <a href="candidate-profile.php?name=<?php echo urlencode($row['first_name'] . ' ' . $row['last_name']); ?>"
                                                style="text-decoration: none;">
                                                <div class="candidate-image">
                                                    <img src="../img/candidates/<?php echo htmlspecialchars($row['profile_picture'] ?? 'default.jpg'); ?>"
                                                        alt="Candidate Image" class="img-fluid rounded-circle"
                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                </div>
                                                <div class="candidate-info">
                                                    <div class="candidate-name">
                                                        <?php echo strtoupper(htmlspecialchars($row['last_name'])) . ', ' . htmlspecialchars($row['first_name']); ?>
                                                    </div>
                                                    <div class="candidate-college" style="color: green;">
                                                        <?php echo htmlspecialchars($row['college']) . " Representative"; ?>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo "<p style='color: white;'>No representatives found for " . htmlspecialchars($party['name']) . " partylist.</p>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>