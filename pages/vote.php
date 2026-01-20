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

// Fetch the student's college
try {
    $query = "SELECT college FROM students WHERE school_id = :school_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['school_id' => $school_id]);
    $student = $stmt->fetch();

    if ($student) {
        $college = $student['college'] ?? '';
        if (empty($college)) {
            error_log("Student $school_id has no college assigned.");
            throw new Exception("College is missing for this student.");
        }
    } else {
        error_log("No student found with school_id: $school_id");
        throw new Exception("Student not found.");
    }
} catch (Exception $e) {
    error_log("Error fetching college for student $school_id: " . $e->getMessage());
    echo "<script>alert('An error occurred while fetching the election details.'); history.back();</script>";
    exit();
}

// Fetch ongoing elections for the student's college
try {
    $elections_query = "SELECT * FROM elections WHERE college LIKE :college AND status = 'Ongoing' ORDER BY start_date DESC";
    $elections_stmt = $pdo->prepare($elections_query);
    $elections_stmt->execute(['college' => '%' . $college . '%']);
    $elections_result = $elections_stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching elections for college $college: " . $e->getMessage());
    echo "<script>alert('An error occurred while fetching the elections.'); history.back();</script>";
    exit();
}

// Handle form submission to vote
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $votes = $_POST['votes'] ?? [];
        $election_id = $_POST['election_id'] ?? null;
        $student_id = $_SESSION['school_id'];

        // Validate that at least one vote is selected
        if (empty($votes)) {
            echo "<script>alert('Please select at least one option (candidate or abstain).'); history.back();</script>";
            exit();
        }

        // Check if the student has already voted in this election
        $check_vote_query = "SELECT * FROM votes WHERE school_id = :school_id AND election_id = :election_id";
        $check_vote_stmt = $pdo->prepare($check_vote_query);
        $check_vote_stmt->execute(['school_id' => $student_id, 'election_id' => $election_id]);

        if ($check_vote_stmt->rowCount() > 0) {
            echo "<script>alert('You have already voted in this election.'); history.back();</script>";
            exit();
        }

        // Start transaction to ensure atomicity of vote inserts
        $pdo->beginTransaction();

        foreach ($votes as $position_college => $candidate_id) {
            list($position, $college_from_post) = explode('_', $position_college) + [null, null];
            $college_to_insert = $college_from_post ?? $college;

            // Handle abstain votes
            if ($candidate_id === "abstain") {
                $vote_query = "INSERT INTO votes (election_id, school_id, candidate_id, position, college, vote_date, is_valid)
                               VALUES (:election_id, :school_id, NULL, :position, :college, NOW(), 1)";
                $vote_stmt = $pdo->prepare($vote_query);
                $vote_stmt->execute([
                    'election_id' => $election_id,
                    'school_id' => $student_id,
                    'position' => $position,
                    'college' => $college_to_insert
                ]);
            } else {
                // Proceed with the regular vote insertion
                $vote_query = "INSERT INTO votes (election_id, school_id, candidate_id, position, college, vote_date, is_valid)
                               VALUES (:election_id, :school_id, :candidate_id, :position, :college, NOW(), 1)";
                $vote_stmt = $pdo->prepare($vote_query);
                $vote_stmt->execute([
                    'election_id' => $election_id,
                    'school_id' => $student_id,
                    'candidate_id' => $candidate_id,
                    'position' => $position,
                    'college' => $college_to_insert
                ]);
            }
        }

        // Commit the transaction
        $pdo->commit();
        echo "<script>alert('Your vote has been successfully submitted.'); window.location.href='voting_result.php';</script>";
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Error processing votes: " . $e->getMessage());
        echo "<script>alert('An error occurred while submitting your vote. Please try again later.'); history.back();</script>";
        exit();
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Now | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="candidates.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand" href="../pages/home.php">
                    <img src="../img/logo.png" alt="PLMUN Logo">
                </a>
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link active" href="../pages/vote.php">VOTE NOW</a>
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

    <div class="header-banner">
        <div class="container">
            <h1>CANDIDATE VOTING - <?php echo htmlspecialchars($college . ' ELECTION'); ?></h1>
        </div>
    </div>

    <div class="container mt-5">
        <?php if (count($elections_result) > 0): ?>
            <form action="vote.php" method="POST">
                <input type="hidden" name="election_id" value="<?php echo $elections_result[0]['election_id']; ?>">

                <?php foreach ($elections_result as $election): ?>
                    <?php
                    $candidates_query = "
            SELECT * 
            FROM candidates 
            WHERE election_id = :election_id AND status = 'approved'
            ORDER BY FIELD(position, 'Student Regent', 'Deputy Student Regent', 'Councilor', 'Representative'),
                     college, last_name, first_name";
                    $candidates_stmt = $pdo->prepare($candidates_query);
                    $candidates_stmt->execute(['election_id' => $election['election_id']]);
                    $candidates = $candidates_stmt->fetchAll();

                    // Organize candidates by position and college
                    $candidates_by_position = [];
                    foreach ($candidates as $candidate) {
                        $position = $candidate['position'];
                        $college = $candidate['college'];
                        $candidates_by_position[$position][$college][] = $candidate;
                    }

                    // Inside the foreach loop for candidates
                    foreach ($candidates_by_position as $position => $college_data): ?>
                        <div class="position-section my-4">
                            <h3 class="text-center text-secondary"><?php echo strtoupper(htmlspecialchars($position)); ?></h3>

                            <?php
                            // Handle Student Regent and Deputy Student Regent positions (1 vote across all colleges)
                            if ($position == 'student regent' || $position == 'deputy student regent'): ?>
                                <div class="row">
                                    <?php foreach ($college_data as $college => $college_candidates): ?>
                                        <?php foreach ($college_candidates as $candidate): ?>
                                            <div class="col-12 col-md-6 mb-3">
                                                <div class="card candidate" data-position="<?php echo $position; ?>"
                                                    id="card-<?php echo $candidate['candidate_id']; ?>" onclick="selectCard(this)">
                                                    <div class="card-body">
                                                        <div class="d-flex align-items-center">
                                                            <img src="../img/candidates/<?php echo htmlspecialchars($candidate['profile_picture'] ?? 'default.jpg'); ?>"
                                                                alt="Candidate Image" class="img-fluid rounded-circle"
                                                                style="width: 100px; height: 100px; object-fit: cover;">
                                                            <div class="ml-3">
                                                                <h5 class="card-title">
                                                                    <?php echo htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']); ?>
                                                                </h5>
                                                                <p class="card-title"><strong>Partylist:</strong>
                                                                    <?php echo htmlspecialchars($candidate['partylist'] ?: 'Independent'); ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <!-- Radio input for voting (1 vote for all colleges) -->
                                                        <input class="form-check-input" type="radio" name="votes[<?php echo $position; ?>]"
                                                            value="<?php echo $candidate['candidate_id']; ?>"
                                                            id="vote-<?php echo $candidate['candidate_id']; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </div>
                                <!-- Abstain option for Student Regent and Deputy Student Regent -->
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="abstain-<?php echo $position; ?>" class="form-check-label">
                                            <input class="form-check-input" type="radio" name="votes[<?php echo $position; ?>]"
                                                value="abstain" id="abstain-<?php echo $position; ?>"> Abstain
                                        </label>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Inside the foreach loop for candidates -->
                                <?php foreach ($college_data as $college => $college_candidates): ?>
                                    <div class="college-group">
                                        <h4><?php echo htmlspecialchars($college); ?></h4>
                                        <div class="row">
                                            <?php foreach ($college_candidates as $candidate): ?>
                                                <div class="col-12 col-md-6 mb-3">
                                                    <div class="card candidate" data-position="<?php echo $position; ?>"
                                                        id="card-<?php echo $candidate['candidate_id']; ?>" onclick="selectCard(this)">
                                                        <div class="card-body">
                                                            <div class="d-flex align-items-center">
                                                                <img src="../img/candidates/<?php echo htmlspecialchars($candidate['profile_picture'] ?? 'default.jpg'); ?>"
                                                                    alt="Candidate Image" class="img-fluid rounded-circle"
                                                                    style="width: 100px; height: 100px; object-fit: cover;">
                                                                <div class="ml-5">
                                                                    <h5 class="card-title">
                                                                        <?php echo htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']); ?>
                                                                    </h5>
                                                                    <p class="card-title"><strong>Partylist:</strong>
                                                                        <?php echo htmlspecialchars($candidate['partylist'] ?: 'Independent'); ?>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <!-- Ensure only one vote per college for Councilor and Representative -->
                                                            <?php if ($position == 'councilor' || $position == 'representative'): ?>
                                                                <input class="form-check-input" type="radio"
                                                                    name="votes[<?php echo $position . '_' . $college; ?>]"
                                                                    value="<?php echo $candidate['candidate_id']; ?>"
                                                                    id="vote-<?php echo $position . '_' . $college . '-' . $candidate['candidate_id']; ?>">
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <!-- Abstain option for each college -->
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <label for="abstain-<?php echo $position . '_' . $college; ?>" class="form-check-label">
                                                    <input class="form-check-input" type="radio"
                                                        name="votes[<?php echo $position . '_' . $college; ?>]" value="abstain"
                                                        id="abstain-<?php echo $position . '_' . $college; ?>"> Abstain
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>


                    <div id="side-panel" class="side-panel">
                        <h4>Selected Candidates</h4>
                        <div id="candidate-info" class="candidate-info" style="text-align:left">
                            <h5>Student Regent:</h5>
                            <ul id="student-regent-list">
                                <!-- Selected candidates for Student Regent will appear here -->
                            </ul>
                            <ul id="student-regent-abstain">
                                <!-- Abstain for Student Regent will appear here -->
                            </ul>

                            <h5>Deputy Student Regent:</h5>
                            <ul id="deputy-student-regent-list">
                                <!-- Selected candidates for Deputy Student Regent will appear here -->
                            </ul>
                            <ul id="deputy-student-regent-abstain">
                                <!-- Abstain for Deputy Student Regent will appear here -->
                            </ul>

                            <h5>Councilor:</h5>
                            <ul id="councilor-list">
                                <!-- Selected candidates for Councilor will appear here -->
                            </ul>
                            <ul id="councilor-abstain">
                                <!-- Abstain for Councilor will appear here -->
                            </ul>

                            <h5>Representative:</h5>
                            <ul id="representative-list">
                                <!-- Selected candidates for Representative will appear here -->
                            </ul>
                            <ul id="representative-abstain">
                                <!-- Abstain for Representative will appear here -->
                            </ul>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="submit-container">
                        <button type="submit" class="btn-submit">Submit Vote</button>
                    </div>

                <?php endforeach; ?>
            </form>

        <?php else: ?>
            <p>No ongoing elections available.</p>
        <?php endif; ?>
    </div>
    <script src="script.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>