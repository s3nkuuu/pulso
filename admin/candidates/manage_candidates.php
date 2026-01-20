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

// Fetch candidates from the database
$candidates_query = "SELECT * FROM candidates ORDER BY position ASC";
$candidates_result = $pdo->query($candidates_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Candidates | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../admin/admin_css/admin_dashboard.css">
    <link rel="icon" href="../../img/logo.png" type="image/gif" sizes="16x16">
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
                        <a class="nav-link" href="../manage_students.php">Manage Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="manage_candidates.php">Manage Candidates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../election/manage_election.php">Manage Elections</a>
                    </li>
                </ul>
            </div>
            <div class="pulso-logo">
                <img src="../../img/pulso_logo.png" alt="PULSO Logo">
            </div>
            <a href="#">
                <div class="user-profile">
                    <img src="../../img/default_user.jpg" alt="Profile">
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

    <div class="main-content container">
        <h1 class="my-4">Manage Candidates</h1>
        <div class="text-end mb-4">
            <a href="add_candidates.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Add Candidate
            </a>
        </div>
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Position</th>
                    <th>Position Type</th>
                    <th>College</th>
                    <th>Platform</th>
                    <th>Party</th>
                    <th>Election ID</th>
                    <th>Profile Image</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($candidates_result->rowCount() > 0): ?>
                    <?php foreach ($candidates_result as $candidate): ?>
                        <tr>
                            <td><?php echo $candidate['candidate_id']; ?></td>
                            <td><?php echo htmlspecialchars($candidate['first_name']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['last_name']); ?></td>
                            <td><?php echo $candidate['position']; ?></td>
                            <td><?php echo $candidate['position_type']; ?></td>
                            <td><?php echo $candidate['college']; ?></td>
                            <td><?php echo $candidate['candidate_platform']; ?></td>
                            <td><?php echo $candidate['partylist']; ?></td>
                            <td><?php echo $candidate['election_id']; ?></td>
                            <td>
                                <?php if ($candidate['profile_picture']): ?>
                                    <img src="../../img/<?php echo htmlspecialchars($candidate['profile_picture']); ?>" width="50"
                                        alt="Profile Picture">
                                <?php else: ?>
                                    No Image
                                <?php endif; ?>
                            </td>
                            <td><?php echo $candidate['status']; ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($candidate['created_at'])); ?></td>
                            <td>
                                <a href="edit_candidates.php?candidate_id=<?php echo $candidate['candidate_id']; ?>"
                                    class="btn btn-warning btn-sm w-100 mb-2">Edit</a>
                                <a href="delete_candidates.php?candidate_id=<?php echo $candidate['candidate_id']; ?>"
                                    class="btn btn-danger btn-sm w-100"
                                    onclick="return confirm('Are you sure you want to delete this candidate?');">Delete</a>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center">No candidates found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>