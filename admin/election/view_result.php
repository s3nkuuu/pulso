<?php
session_start();
// Include the database connection
include_once('../../db.php');

// Check if the user is logged in and has an 'Administrator' role
if (!isset($_SESSION['school_id'])) {
    header("Location: login.php");
    exit();
}
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
$status = isset($_SESSION['status']) ? $_SESSION['status'] : '';
// Get election ID from the query parameter
if (!isset($_GET['election_id'])) {
    header("Location: manage_elections.php");
    exit();
}

$election_id = $_GET['election_id'];

// Fetch election details
$election_query = "SELECT * FROM elections WHERE election_id = :election_id";
$election_stmt = $pdo->prepare($election_query);
$election_stmt->execute(['election_id' => $election_id]);
$election = $election_stmt->fetch();

if (!$election) {
    header("Location: manage_elections.php");
    exit();
}

// Fetch results for this election
// Fetch results for this election
$results_query = "
    SELECT 
        candidates.candidate_id, 
        candidates.first_name, 
        candidates.last_name, 
        candidates.position, 
        candidates.partylist, 
        candidates.profile_picture, -- Added this line to fetch profile picture
        COUNT(votes.vote_id) AS vote_count
    FROM candidates
    LEFT JOIN votes ON candidates.candidate_id = votes.candidate_id
    WHERE candidates.election_id = :election_id
    GROUP BY candidates.candidate_id, candidates.profile_picture -- Added profile_picture to GROUP BY
    ORDER BY vote_count DESC
";
$results_stmt = $pdo->prepare($results_query);
$results_stmt->execute(['election_id' => $election_id]);
$results = $results_stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results | <?php echo htmlspecialchars($election['election_name']); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../admin/admin_css/admin_dashboard.css">
    <link rel="stylesheet" href="../../css/home.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand" href="../admin_dashboard.php">
                    <img src="../../img/logo.png" alt="PLMUN Logo">
                </a>
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link active" href="../manage_students.php">Manage Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../candidates/manage_candidates.php">Manage Candidates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../election/manage_election.php">Manage Elections</a>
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

    <div class="container mt-5">
        <h2>Results for "<?php echo htmlspecialchars($election['election_name']); ?>"</h2>
        <p><strong>Started at:</strong> <?php echo $election['start_date']; ?></p>
        <p><strong>Ended at:</strong> <?php echo $election['end_date']; ?></p>

        <?php if (!empty($results)): ?>
            <table class="table table-striped mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Profile</th>
                        <th>Candidate Name</th>
                        <th>Position</th>
                        <th>Party List</th>
                        <th>Votes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $result): ?>
                        <tr>
                            <td>
                                <?php if (!empty($result['profile_picture'])): ?>
                                    <img src="../../img/candidates/<?php echo htmlspecialchars($result['profile_picture']); ?>"
                                        alt="Profile Picture"
                                        style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <span>No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($result['first_name'] . ' ' . $result['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($result['position']); ?></td>
                            <td><?php echo htmlspecialchars($result['partylist']); ?></td>
                            <td><?php echo $result['vote_count']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning mt-4">
                No votes have been recorded for this election.
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>

</html>