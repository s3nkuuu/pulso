<?php
session_start();
include_once('../db.php');

// Check if user is logged in
if (!isset($_SESSION['school_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get logged-in user details
$first_name = $_SESSION['first_name'] ?? 'Guest';
$last_name = $_SESSION['last_name'] ?? '';
$status = $_SESSION['status'] ?? '';
$school_id = $_SESSION['school_id'];

try {
    // Fetch the most recent election the student voted in
    $recent_vote_query = "
    SELECT DISTINCT v.election_id, election_name AS title, e.college, v.vote_date
    FROM votes v
    JOIN elections e ON v.election_id = e.election_id
    WHERE v.school_id = :school_id
    ORDER BY v.vote_date DESC
    LIMIT 1
";
    $recent_vote_stmt = $pdo->prepare($recent_vote_query);
    $recent_vote_stmt->execute(['school_id' => $school_id]);
    $election = $recent_vote_stmt->fetch();

    if ($election) {
        // Fetch all votes for this election
        $votes_query = "
    SELECT v.*, c.first_name, c.last_name, c.partylist
    FROM votes v
    LEFT JOIN candidates c ON v.candidate_id = c.candidate_id
    WHERE v.election_id = :election_id 
    AND v.school_id = :school_id
    ORDER BY 
        CASE 
            WHEN v.position = 'student regent' THEN 1
            WHEN v.position = 'deputy student regent' THEN 2
            WHEN v.position = 'councilor' THEN 3
            WHEN v.position = 'representative' THEN 4
            ELSE 5
        END
";
        $votes_stmt = $pdo->prepare($votes_query);
        $votes_stmt->execute([
            'election_id' => $election['election_id'],
            'school_id' => $school_id
        ]);
        $votes = $votes_stmt->fetchAll();
    }
} catch (Exception $e) {
    error_log("Error fetching voting receipt: " . $e->getMessage());
    echo "<pre>Error: " . $e->getMessage() . "</pre>";  // Display detailed error
    echo "<script>alert('An error occurred while fetching your voting receipt.');</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Receipt | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="candidates.css">
    <style>
        :root {
            --yellow: #FFC107;
            --green: #198754;
            --dirty-white: #F0F0F0;
        }

        body {
            background: var(--dirty-white);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .navbar {
            background-color: var(--green);
            padding: 0.8rem 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .receipt-container {
            max-width: 700px;
            margin: 1rem auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px dashed #ddd;
        }

        .receipt-title {
            color: var(--green);
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .receipt-details {
            color: #666;
            font-size: 0.9rem;
        }

        .vote-item {
            margin-bottom: 1rem;
            padding: 0.8rem;
            background: #f8f9fa;
            border-radius: 8px;
            width: 100%;
            /* Make each item take full width within the container */
            box-sizing: border-box;
        }

        .position-title {
            color: var(--green);
            font-weight: 600;
            margin-bottom: 0.4rem;
            font-size: 0.95rem;
        }

        .candidate-name {
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .partylist {
            color: #666;
            font-style: italic;
            font-size: 0.85rem;
        }

        .abstain-text {
            color: #dc3545;
            font-style: italic;
        }

        .print-button {
            background-color: var(--green);
            color: white;
            border: none;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .print-button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
            }

            .receipt-container {
                box-shadow: none;
                margin: 0;
                padding: 0.8rem;
                font-size: 0.85rem;
            }

            .receipt-title {
                font-size: 1rem;
            }

            .receipt-details {
                font-size: 0.8rem;
            }

            .vote-item {
                padding: 0.6rem;
            }

            .position-title {
                font-size: 0.85rem;
            }

            .candidate-name {
                font-size: 0.95rem;
            }

            .partylist {
                font-size: 0.8rem;
            }

            .print-button {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
        }
    </style>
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

    <div class="container">
        <div class="receipt-container">
            <div class="receipt-header">
                <div class="receipt-title">VOTING RECEIPT</div>
                <?php if (isset($election)): ?>
                    <div class="receipt-details">
                        <p><strong>Election:</strong> <?php echo htmlspecialchars($election['title']); ?></p>
                        <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($election['vote_date'])); ?></p>
                        <p><strong>Voter ID:</strong> <?php echo htmlspecialchars($school_id); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (isset($votes) && count($votes) > 0): ?>
                <?php foreach ($votes as $vote): ?>
                    <div class="vote-item">
                        <div class="position-title"><?php echo strtoupper(htmlspecialchars($vote['position'])); ?></div>
                        <?php if ($vote['candidate_id']): ?>
                            <div class="candidate-name">
                                <?php echo htmlspecialchars($vote['first_name'] . ' ' . $vote['last_name']); ?>
                            </div>
                            <div class="partylist">
                                <?php echo htmlspecialchars($vote['partylist'] ?: 'Independent'); ?>
                            </div>
                        <?php else: ?>
                            <div class="abstain-text">ABSTAINED</div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No voting record found.</p>
            <?php endif; ?>

            <div class="text-center no-print">
                <button onclick="window.print()" class="print-button">
                    <i class="fas fa-print me-2"></i> Print Receipt
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>