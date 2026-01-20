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

// Get candidate ID
if (!isset($_GET['candidate_id'])) {
    header("Location: manage_candidates.php");
    exit();
}
$candidate_id = $_GET['candidate_id'];

// Fetch candidate details
$query = "SELECT * FROM candidates WHERE candidate_id = :candidate_id";
$stmt = $pdo->prepare($query);
$stmt->execute(['candidate_id' => $candidate_id]);
$candidate = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$candidate) {
    echo "Candidate not found!";
    exit();
}

// Fetch elections for the dropdown (if editable)
$elections_query = "SELECT election_id, election_name FROM elections";
$elections_stmt = $pdo->query($elections_query);
$elections = $elections_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $position = $_POST['position'];
    $position_type = $_POST['position_type'];
    $college = $_POST['college'];
    $platform = $_POST['candidate_platform'];
    $partylist = $_POST['partylist'];
    $status = $_POST['status'];
    $election_id = $_POST['election_id'];

    // Handle profile picture update
    if (!empty($_FILES['profile_picture']['name'])) {
        $profile_picture = $_FILES['profile_picture']['name'];
        $target_file = "../img/" . basename($profile_picture);
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file);
    } else {
        $profile_picture = $candidate['profile_picture'];
    }

    // Update candidate in the database
    $update_query = "UPDATE candidates SET 
                        first_name = :first_name,
                        last_name = :last_name,
                        position = :position,
                        position_type = :position_type,
                        college = :college,
                        candidate_platform = :candidate_platform,
                        partylist = :partylist,
                        profile_picture = :profile_picture,
                        status = :status,
                        election_id = :election_id
                    WHERE candidate_id = :candidate_id";

    $stmt = $pdo->prepare($update_query);
    $stmt->execute([
        'first_name' => $first_name,
        'last_name' => $last_name,
        'position' => $position,
        'position_type' => $position_type,
        'college' => $college,
        'candidate_platform' => $platform,
        'partylist' => $partylist,
        'profile_picture' => $profile_picture,
        'status' => $status,
        'election_id' => $election_id,
        'candidate_id' => $candidate_id,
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
    <title>Edit Candidate</title>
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
        <h2>Edit Candidate</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control"
                    value="<?php echo htmlspecialchars($candidate['first_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control"
                    value="<?php echo htmlspecialchars($candidate['last_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Position</label>
                <select name="position" class="form-control" required>
                    <option value="student regent" <?php echo ($candidate['position'] === 'student regent') ? 'selected' : ''; ?>>Student Regent</option>
                    <option value="deputy student regent" <?php echo ($candidate['position'] === 'deputy student regent') ? 'selected' : ''; ?>>Deputy Student Regent</option>
                    <option value="councilor" <?php echo ($candidate['position'] === 'councilor') ? 'selected' : ''; ?>>
                        Councilor</option>
                    <option value="representative" <?php echo ($candidate['position'] === 'representative') ? 'selected' : ''; ?>>Representative</option>
                    <option value="president" <?php echo ($candidate['position'] === 'president') ? 'selected' : ''; ?>>
                        President</option>
                    <option value="vice president" <?php echo ($candidate['position'] === 'vice president') ? 'selected' : ''; ?>>Vice President</option>
                    <option value="secretary" <?php echo ($candidate['position'] === 'secretary') ? 'selected' : ''; ?>>
                        Secretary</option>
                    <option value="treasurer" <?php echo ($candidate['position'] === 'treasurer') ? 'selected' : ''; ?>>
                        Treasurer</option>
                    <option value="auditor" <?php echo ($candidate['position'] === 'auditor') ? 'selected' : ''; ?>>
                        Auditor</option>
                    <option value="public relations officer" <?php echo ($candidate['position'] === 'public relations officer') ? 'selected' : ''; ?>>Public Relations Officer</option>
                    <option value="business manager" <?php echo ($candidate['position'] === 'business manager') ? 'selected' : ''; ?>>Business Manager</option>
                    <option value="sergeant at arms" <?php echo ($candidate['position'] === 'sergeant at arms') ? 'selected' : ''; ?>>Sergeant at Arms</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Position Type</label>
                <select name="position_type" class="form-control" required>
                    <option value="USC" <?php echo ($candidate['position_type'] === 'USC') ? 'selected' : ''; ?>>USC
                    </option>
                    <option value="CSC" <?php echo ($candidate['position_type'] === 'CSC') ? 'selected' : ''; ?>>CSC
                    </option>
                </select>
            </div>
            <div class="mb-3">
                <label>College</label>
                <input type="text" name="college" class="form-control"
                    value="<?php echo htmlspecialchars($candidate['college']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Platform</label>
                <textarea name="candidate_platform" class="form-control"
                    required><?php echo htmlspecialchars($candidate['candidate_platform']); ?></textarea>
            </div>
            <div class="mb-3">
                <label>Partylist</label>
                <input type="text" name="partylist" class="form-control"
                    value="<?php echo htmlspecialchars($candidate['partylist']); ?>" required>
            </div>
            <div class="mb-3">
    <label>Election</label>
    <select name="election_id" class="form-control" required>
        <?php foreach ($elections as $election): ?>
            <option value="<?php echo $election['election_id']; ?>" 
                <?php echo ($candidate['election_id'] == $election['election_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($election['election_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending" <?php echo ($candidate['status'] === 'pending') ? 'selected' : ''; ?>>Pending
                    </option>
                    <option value="approved" <?php echo ($candidate['status'] === 'approved') ? 'selected' : ''; ?>>
                        Approved</option>
                    <option value="rejected" <?php echo ($candidate['status'] === 'rejected') ? 'selected' : ''; ?>>
                        Rejected</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Profile Picture</label>
                <input type="file" name="profile_picture" class="form-control">
                <p>Current: <img src="../img/<?php echo $candidate['profile_picture']; ?>" width="50"></p>
            </div>
            <button type="submit" class="btn btn-primary">Update Candidate</button>
        </form>
    </div>
</body>

</html>