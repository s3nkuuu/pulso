<?php
session_start();
include_once('../db.php');

// Log file for debugging
ini_set('log_errors', 1);
ini_set('error_log', 'errors.log');

// Check if user is logged in as Student
if (!isset($_SESSION['school_id'])) {
    error_log("User not logged in, redirecting to login.");
    header("Location: ../login.php");
    exit();
}

// Get logged-in user details
$first_name = $_SESSION['first_name'] ?? 'Guest';
$last_name = $_SESSION['last_name'] ?? '';
$status = $_SESSION['status'] ?? '';
$profile_picture = $_SESSION['profile_picture'] ?? 'default.jpg';
$school_id = $_SESSION['school_id'];

// Query to get the student's college
$query_student_college = "
    SELECT college
    FROM students
    WHERE school_id = ?
";

// Prepare and execute the query to get the student's college
$stmt_student_college = $pdo->prepare($query_student_college);
$stmt_student_college->execute([$school_id]);

// Fetch the student's college
$student_college = $stmt_student_college->fetchColumn();

// Query to get the ongoing election for the student's college
$query_election = "
    SELECT election_id
    FROM elections
    WHERE status = 'Ongoing'
    AND college = ?
    LIMIT 1
";

// Prepare and execute the query to get the ongoing election
$stmt_election = $pdo->prepare($query_election);
$stmt_election->execute([$student_college]);

// Fetch the election_id for the ongoing election
$election_id = $stmt_election->fetchColumn();

if ($election_id === false) {
    echo "<p>No ongoing election found for your college.</p>";
    exit();
}

// Query to get the election name for the election_id
$query_election_name = "
    SELECT election_name
    FROM elections
    WHERE election_id = ?
    LIMIT 1
";

// Prepare and execute the query to get the election name
$stmt_election_name = $pdo->prepare($query_election_name);
$stmt_election_name->execute([$election_id]);

// Fetch the election name
$election_name = $stmt_election_name->fetchColumn();

// Query to get all candidates for the election position
$query_all_candidates = "
    SELECT
        c.candidate_id,
        c.first_name,
        c.last_name,
        c.position,
        c.college,
        c.partylist,
        COUNT(v.vote_id) AS total_votes,
        CASE 
            WHEN c.candidate_id IS NULL THEN 'Abstain'
            ELSE CONCAT(c.first_name, ' ', c.last_name)
        END AS display_name
    FROM
        candidates c
    LEFT JOIN
        votes v ON v.candidate_id = c.candidate_id AND v.election_id = c.election_id AND v.is_valid = 1
    WHERE
        c.election_id = ?
    GROUP BY
        c.position, c.college, c.first_name, c.last_name, c.partylist, c.candidate_id
    ORDER BY
        c.position, c.college, total_votes DESC
";

// Prepare and execute the query to get all candidates in the ongoing election
$stmt_all_candidates = $pdo->prepare($query_all_candidates);
$stmt_all_candidates->execute([$election_id]);

// Get the total votes for the election
$total_votes_query = "
    SELECT COUNT(*) AS total_votes
    FROM votes
    WHERE election_id = ? AND is_valid = 1
";
$stmt_total_votes = $pdo->prepare($total_votes_query);
$stmt_total_votes->execute([$election_id]);
$total_votes = $stmt_total_votes->fetchColumn();

// Group the results by position and college
$results = [];
while ($row = $stmt_all_candidates->fetch(PDO::FETCH_ASSOC)) {
    $position = $row['position'];
    $college = $row['college'];

    // Ensure the array for the position and college is initialized
    if (!isset($results[$position])) {
        $results[$position] = [];
    }
    if (!isset($results[$position][$college])) {
        $results[$position][$college] = [];
    }

    // Add candidate
    $candidate = [
        'first_name' => $row['first_name'],
        'last_name' => $row['last_name'],
        'partylist' => $row['partylist'] ?: 'N/A',
        'total_votes' => $row['total_votes'],
        'is_abstain' => ($row['first_name'] === null && $row['last_name'] === null), // Mark abstain votes
    ];

    // If abstain, add 1 to the vote count
    if ($candidate['is_abstain']) {
        $candidate['total_votes'] += 1; // Increment abstain vote count by 1
    }

    // Now append the candidate to the array
    $results[$position][$college][] = $candidate;
}

// Add abstain manually if missing
foreach ($results as $position => &$colleges) {
    foreach ($colleges as $college => &$candidates) {
        // Check if the abstain candidate already exists for the college
        $abstain_exists = array_filter($candidates, fn($candidate) => $candidate['is_abstain']);

        // If abstain does not exist, add it
        if (!$abstain_exists) {
            $candidates[] = [
                'first_name' => 'abstain',
                'last_name' => '',
                'partylist' => '',
                'total_votes' => 1, // Set initial abstain vote count to 1
                'is_abstain' => true, // Mark as abstain
            ];
        }
    }
}
unset($colleges); // Break reference

// Query to get the student's votes
$query_student_votes = "
    SELECT
    c.candidate_id,
    c.first_name,
    c.last_name,
    c.position,
    c.college,
    c.partylist
FROM
    votes v
JOIN
    candidates c ON v.candidate_id = c.candidate_id
WHERE
    v.election_id = ?
    AND v.school_id = ?
    AND v.is_valid = 1
";

$stmt_student_votes = $pdo->prepare($query_student_votes);
$stmt_student_votes->execute([$election_id, $school_id]);

// Get the student's votes
$student_votes = [];
while ($row = $stmt_student_votes->fetch(PDO::FETCH_ASSOC)) {
    $student_votes[$row['position']] = $row; // Store student's selected candidates by position
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results | PULSO</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
    <style>
        .candidate-card {
            margin-bottom: 20px;
            height: 180px;
        }

        .selected-candidate {
            background-color: #198754;
            color: #fff;
            padding: 10px;
            border-radius: 5px;
        }

        .enemy-candidate {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
    <link rel="stylesheet" href="../css/home.css">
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
                        <a class="nav-link" href="../pages/candidates.php">CANDIDATES</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="../pages/voting_result.php">RESULT</a>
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

    <div class="header-banner">
        <div class="container">
            <h2 class="text-center mb-4">Election Results for <?= htmlspecialchars($election_name) ?></h2>
        </div>
    </div>
    <div class="container my-5">
        <?php
        // Loop through the positions (e.g., Student Regent, Councilor, etc.)
        foreach ($results as $position => $colleges):
            ?>
            <div class="mb-5">
                <h3><?= strtoupper(htmlspecialchars($position)) ?>

                    <?php
                    // Check if the position is either Student Regent or Deputy Student Regent (in lowercase)
                    if (in_array(strtolower($position), ['student regent', 'deputy student regent'])):
                        // For Student Regent and Deputy Student Regent, display candidates directly under the position without the college heading
                        ?>
                        <div class="row">
                            <?php foreach ($colleges as $college => $candidates):
                                foreach ($candidates as $candidate):
                                    $is_selected = isset($student_votes[$position]) && $student_votes[$position]['first_name'] == $candidate['first_name'] && $student_votes[$position]['last_name'] == $candidate['last_name'];
                                    ?>
                                    <div class="col-md-4">
                                        <div class="card candidate-card <?= $is_selected ? 'selected-candidate' : 'enemy-candidate' ?>">
                                            <div class="card-body">
                                                <h5 class="card-title">
                                                    <?php if ($candidate['is_abstain']): ?>
                                                        Abstain
                                                    <?php else: ?>
                                                        <?= htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']) ?>
                                                    <?php endif; ?>
                                                </h5>
                                                <p class="card-text">Partylist:
                                                    <?= htmlspecialchars($candidate['partylist']) ?: 'N/A' ?>
                                                </p>
                                                <p class="card-text">Votes: <?= $candidate['total_votes'] ?>
                                                    (<?= round(($candidate['total_votes'] / $total_votes) * 100, 2) ?>%)</p>
                                                <?php if ($candidate['is_abstain']): ?>
                                                    <p class="card-text text-muted"></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </div>

                    <?php else: ?>
                        <!-- If it's not a Regent/Deputy Regent position, show colleges and candidates -->
                        <?php foreach ($colleges as $college => $candidates): ?>
                            <h4 class="mt-3"><?= htmlspecialchars($college) ?></h4>

                            <div class="row">
                                <?php foreach ($candidates as $candidate):
                                    $is_selected = isset($student_votes[$position]) && $student_votes[$position]['first_name'] == $candidate['first_name'] && $student_votes[$position]['last_name'] == $candidate['last_name'];
                                    ?>
                                    <div class="col-md-4">
                                        <div class="card candidate-card <?= $is_selected ? 'selected-candidate' : 'enemy-candidate' ?>">
                                            <div class="card-body">
                                                <h5 class="card-title">
                                                    <?php if ($candidate['is_abstain']): ?>
                                                        Abstain
                                                    <?php else: ?>
                                                        <?= htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']) ?>
                                                    <?php endif; ?>
                                                </h5>
                                                <p class="card-text">Partylist:
                                                    <?= htmlspecialchars($candidate['partylist']) ?: 'N/A' ?>
                                                </p>
                                                <p class="card-text">Votes: <?= $candidate['total_votes'] ?>
                                                    (<?= round(($candidate['total_votes'] / $total_votes) * 100, 2) ?>%)</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        <?php endforeach; ?>
                    <?php endif; ?>

            </div>
        <?php endforeach; ?>

    </div>
</body>

</html>