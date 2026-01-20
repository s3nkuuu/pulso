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

// Fetch elections for dropdown
$elections_query = "SELECT election_id, election_name FROM elections WHERE status = 'Upcoming'";
$elections_stmt = $pdo->prepare($elections_query);
$elections_stmt->execute();
$elections = $elections_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $election_id = $_POST['election_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $position = $_POST['position'];
    $position_type = $_POST['position_type'];
    $college = $_POST['college'];
    $platform = $_POST['candidate_platform'];
    $partylist = $_POST['partylist'];
    $profile_picture = '';
    $status = 'pending';  // Default status

    // Handle profile picture upload
    if (!empty($_FILES['profile_picture']['name'])) {
        $profile_picture = $_FILES['profile_picture']['name'];
        $target_file = "../img/" . basename($profile_picture);

        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
            $profile_picture = basename($profile_picture);
        } else {
            echo "<p>Failed to upload profile picture. Please try again.</p>";
        }
    }

    // Insert candidate into the database
    $insert_query = "INSERT INTO candidates (election_id, first_name, last_name, position, position_type, college, candidate_platform, partylist, profile_picture, status)
                     VALUES (:election_id, :first_name, :last_name, :position, :position_type, :college, :candidate_platform, :partylist, :profile_picture, :status)";

    $stmt = $pdo->prepare($insert_query);
    $stmt->execute([
        'election_id' => $election_id,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'position' => $position,
        'position_type' => $position_type,
        'college' => $college,
        'candidate_platform' => $platform,
        'partylist' => $partylist,
        'profile_picture' => $profile_picture,
        'status' => $status,
    ]);

    header("Location: manage_candidates.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Candidate</title>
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
                        <a class="nav-link" href="manage_candidates.php">Manage Candidates</a>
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
        <h2>Add Candidate</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Election</label>
                <select name="election_id" class="form-control" required>
                    <option value="" selected>Select Election</option>
                    <?php foreach ($elections as $election): ?>
                        <option value="<?php echo $election['election_id']; ?>">
                            <?php echo htmlspecialchars($election['election_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Position</label>
                <select name="position" class="form-control" required>
                    <option value="student regent">Student Regent</option>
                    <option value="deputy student regent">Deputy Student Regent</option>
                    <option value="councilor">Councilor</option>
                    <option value="representative">Representative</option>
                    <option value="president">President</option>
                    <option value="vice president">Vice President</option>
                    <option value="secretary">Secretary</option>
                    <option value="treasurer">Treasurer</option>
                    <option value="auditor">Auditor</option>
                    <option value="public relations officer">Public Relations Officer</option>
                    <option value="business manager">Business Manager</option>
                    <option value="sergeant at arms">Sergeant at Arms</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Position Type</label>
                <select name="position_type" class="form-control" required>
                    <option value="USC">USC</option>
                    <option value="CSC">CSC</option>
                </select>
            </div>
            <div class="mb-3">
                <label>College</label>
                <select name="college" class="form-control" required>
                    <option value="CAS">CAS</option>
                    <option value="CBA">CBA</option>
                    <option value="CCJ">CCJ</option>
                    <option value="CITCS">CITCS</option>
                    <option value="CTE">CTE</option>
                    <option value="IPPG">IPPG</option>
                    <option value="COA">COA</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Platform</label>
                <textarea name="candidate_platform" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label>Partylist</label>
                <input type="text" name="partylist" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Profile Picture</label>
                <input type="file" name="profile_picture" class="form-control">
            </div>
            <button type="submit" class="btn btn-success">Add Candidate</button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>