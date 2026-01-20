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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $election_name = $_POST['election_name'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = $_POST['status'];
    $college = $_POST['college'];  // New field for position_type

    // Insert election into the database
    $insert_query = "INSERT INTO elections (election_name, start_date, end_date, status, college)
                     VALUES (:election_name, :start_date, :end_date, :status, :college)";

    $stmt = $pdo->prepare($insert_query);
    $stmt->execute([
        'election_name' => $election_name,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'status' => $status,
        'college' => $college,  // Include position_type in the query
    ]);

    header("Location: manage_election.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Election</title>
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
        <h2>Add Election</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Election Name</label>
                <select name="election_name" class="form-control" required>
                    <option value="CAS ELECTION">CAS ELECTION</option>
                    <option value="CBA ELECTION">CBA ELECTION</option>
                    <option value="CCJ ELECTION">CCJ ELECTION</option>
                    <option value="CITCS ELECTION">CITCS ELECTION</option>
                    <option value="COA ELECTION">COA ELECTION</option>
                    <option value="CTE ELECTION">CTE ELECTION</option>
                    <option value="IPPG ELECTION">IPPG ELECTION</option>
                </select>
            </div>
            <div class="mb-3">
                <label>COLLEGE</label>
                <select name="college" class="form-control" required>
                    <option value="CASSC">CASSC</option>
                    <option value="CBASC">CBASC</option>
                    <option value="CCJSC">CCJSC</option>
                    <option value="CITCSC">CITCSC</option>
                    <option value="COASC">COASC</option>
                    <option value="CTESC">CTESC</option>
                    <option value="IPPGSC">IPPGSC</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Start Date</label>
                <input type="datetime-local" name="start_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>End Date</label>
                <input type="datetime-local" name="end_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Upcoming">Upcoming</option>
                    <option value="Ongoing">Ongoing</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Add Election</button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>