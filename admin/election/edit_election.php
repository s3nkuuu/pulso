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

// Fetch the election details
if (isset($_GET['election_id'])) {
    $election_id = $_GET['election_id'];
    $query = "SELECT * FROM elections WHERE election_id = :election_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['election_id' => $election_id]);
    $election = $stmt->fetch();

    if (!$election) {
        echo "Election not found.";
        exit();
    }
} else {
    header("Location: manage_elections.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $election_name = $_POST['election_name'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = $_POST['status'];

    $update_query = "UPDATE elections 
                     SET election_name = :election_name, 
                         start_date = :start_date, 
                         end_date = :end_date, 
                         status = :status 
                     WHERE election_id = :election_id";
    $update_stmt = $pdo->prepare($update_query);
    $update_stmt->execute([
        'election_name' => $election_name,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'status' => $status,
        'election_id' => $election_id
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
    <title>Edit Election | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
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
                    <form action="../../logout.php" method="POST">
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
        <h2>Edit Election</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="election_name" class="form-label">Election Name</label>
                <input type="text" name="election_name" id="election_name" class="form-control"
                    value="<?php echo htmlspecialchars($election['election_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="datetime-local" name="start_date" id="start_date" class="form-control"
                    value="<?php echo date('Y-m-d\TH:i', strtotime($election['start_date'])); ?>" required>
            </div>
            <div class="mb-3">
                <label for="end_date" class="form-label">End Date</label>
                <input type="datetime-local" name="end_date" id="end_date" class="form-control"
                    value="<?php echo date('Y-m-d\TH:i', strtotime($election['end_date'])); ?>" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="Upcoming" <?php echo $election['status'] === 'Upcoming' ? 'selected' : ''; ?>>Upcoming
                    </option>
                    <option value="Ongoing" <?php echo $election['status'] === 'Ongoing' ? 'selected' : ''; ?>>Ongoing
                    </option>
                    <option value="Completed" <?php echo $election['status'] === 'Completed' ? 'selected' : ''; ?>>
                        Completed</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="manage_election.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>