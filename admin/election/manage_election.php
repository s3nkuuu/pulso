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

// Fetch elections from the database
$elections_query = "SELECT * FROM elections ORDER BY start_date DESC";
$elections_result = $pdo->query($elections_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Elections | PULSO</title>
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
                        <a class="nav-link" href="../candidates/manage_candidates.php">Manage Candidates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="../election/manage_election.php">Manage Elections</a>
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
    <div class="container mt-5">
        <h2>Manage Elections</h2>
        <div class="text-end mb-4">
            <a href="add_election.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Add Election
            </a>
        </div>
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Position Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Countdown</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($elections_result->rowCount() > 0): ?>
                    <?php foreach ($elections_result as $election):
                        $current_time = time(); // Current timestamp
                        $start_time = strtotime($election['start_date']); // Start date timestamp
                        $end_time = strtotime($election['end_date']); // End date timestamp
                        $time_diff = $start_time - $current_time; // Time difference for countdown
                        ?>
                        <tr>
                            <td><?php echo $election['election_id']; ?></td>
                            <td><?php echo htmlspecialchars($election['election_name']); ?></td>
                            <td><?php echo htmlspecialchars($election['college']); ?></td>
                            <td><?php echo $election['start_date']; ?></td>
                            <td><?php echo $election['end_date']; ?></td>
                            <td><?php echo $election['status']; ?></td>
                            <td>
                                <?php if ($election['status'] === 'Upcoming'): ?>
                                    <span id="timer-<?php echo $election['election_id']; ?>"></span>
                                    <script>
                                        (function startTimer() {
                                            const timerElement = document.getElementById('timer-<?php echo $election['election_id']; ?>');
                                            const startTime = <?php echo $start_time * 1000; ?>; // Convert to milliseconds

                                            function updateTimer() {
                                                const now = new Date().getTime();
                                                const timeLeft = startTime - now;

                                                if (timeLeft > 0) {
                                                    const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
                                                    const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                                    const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                                                    const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

                                                    timerElement.innerText = `${days}d ${hours}h ${minutes}m ${seconds}s`;
                                                } else {
                                                    timerElement.innerText = "Started";
                                                    clearInterval(timerInterval);
                                                }
                                            }

                                            const timerInterval = setInterval(updateTimer, 1000);
                                            updateTimer();
                                        })();
                                    </script>
                                <?php else: ?>
                                    <span><?php echo $election['status']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit_election.php?election_id=<?php echo $election['election_id']; ?>"
                                    class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_election.php?election_id=<?php echo $election['election_id']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this election?');">Delete</a>
                                <a href="view_result.php?election_id=<?php echo $election['election_id']; ?>"
                                    class="btn btn-info btn-sm">View Result</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No elections found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>

</html>