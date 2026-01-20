<?php
session_start();

// Assuming you have a database connection in db.php
include_once('../db.php');

if (!isset($_SESSION['school_id'])) {
    header("Location: login.php");
    exit();
}

// Assuming user information is stored in session variables
$first_name = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : 'Guest';
$last_name = isset($_SESSION['last_name']) ? $_SESSION['last_name'] : '';
$status = isset($_SESSION['status']) ? $_SESSION['status'] : '';
$profile_picture = isset($_SESSION['profile_picture']) ? $_SESSION['profile_picture'] : 'default.jpg';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Now | College Councilors</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="../css/voting.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand" href="#">
                    <img src="../img/logo.png" alt="PLMUN Logo">
                </a>
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/student-regent.php">VOTE NOW</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/candidates.php">CANDIDATES</a>
                    </li>
                </ul>
            </div>
            <div class="pulso-logo">
                <img src="../img/pulso_logo.png" alt="PULSO Logo">
            </div>
            <div class="user-profile">
                <!-- If a user profile image exists, use it, otherwise use a default image -->
                <img src="../img/<?php echo htmlspecialchars($profile_picture); ?>" alt="Profile">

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
        </div>
    </nav>

    <!-- Header Banner -->
    <div class="header-banner">
        <div class="container">
            <h1>CANDIDATE VOTING - UNIVERSITY STUDENT COUNCIL</h1>
            <p>COLLEGE COUNCILORS</p>
        </div>
    </div>

    <!-- Candidates Section -->
    <section class="candidate-section">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Partylist 1 -->
                <div class="col-md-5">
                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/leni.png" alt="Robredo, Leni">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">ROBREDO, Leni</div>
                            <div class="candidate-party">ANGAT Partylist - CAS</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/leni.png" alt="Robredo, Leni">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">ROBREDO, Leni</div>
                            <div class="candidate-party">ANGAT Partylist - CBA</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/leni.png" alt="Robredo, Leni">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">ROBREDO, Leni</div>
                            <div class="candidate-party">ANGAT Partylist - CCJ</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/leni.png" alt="Robredo, Leni">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">ROBREDO, Leni</div>
                            <div class="candidate-party">ANGAT Partylist - CITCS</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/leni.png" alt="Robredo, Leni">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">ROBREDO, Leni</div>
                            <div class="candidate-party">ANGAT Partylist - CTE</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/leni.png" alt="Robredo, Leni">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">ROBREDO, Leni</div>
                            <div class="candidate-party">ANGAT Partylist - IPPG</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>
                </div>

                <!-- Partylist 2 -->
                <div class="col-md-5">
                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/marcos.jpg" alt="Marcos, Bong">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">MARCOS, Bong</div>
                            <div class="candidate-party">UNITEAM Partylist - CAS</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/marcos.jpg" alt="Marcos, Bong">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">MARCOS, Bong</div>
                            <div class="candidate-party">UNITEAM Partylist - CBA</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/marcos.jpg" alt="Marcos, Bong">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">MARCOS, Bong</div>
                            <div class="candidate-party">UNITEAM Partylist - CCJ</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/marcos.jpg" alt="Marcos, Bong">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">MARCOS, Bong</div>
                            <div class="candidate-party">UNITEAM Partylist - CITCS</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/marcos.jpg" alt="Marcos, Bong">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">MARCOS, Bong</div>
                            <div class="candidate-party">UNITEAM Partylist - CTE</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>

                    <div class="candidate-card">
                        <div class="candidate-image">
                            <img src="../img/candidates/president/marcos.jpg" alt="Marcos, Bong">
                        </div>
                        <div class="candidate-info">
                            <div class="candidate-name">MARCOS, Bong</div>
                            <div class="candidate-party">UNITEAM Partylist - IPPG</div>
                            <button class="vote-btn">VOTE</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Abstain Button -->
            <div class="text-center">
                <button class="abstain-btn" onclick="handleVote('abstain')">ABSTAIN</button>
            </div>

            <div class="page-transition">
                <div class="transition-overlay"></div>
                <div class="loader-container">
                    <div class="loader-icon">
                        <img src="../img/usc.jpg" alt="PLMUN Logo">
                    </div>
                    <span class="loader"></span>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // logout 
        const userProfile = document.querySelector('.logout-button');
        if (userProfile) {
            userProfile.style.cursor = 'pointer';
            userProfile.addEventListener('click', function () {
                if (confirm('Are you sure you want to logout?')) {
                    sessionStorage.removeItem('currentUser');
                    window.location.href = '../login.html';
                }
            });
        }

        // Update the transition handling
        function showPageTransition() {
            return new Promise((resolve) => {
                const pageTransition = document.querySelector('.page-transition');
                pageTransition.classList.add('active');

                // Wait for transition to complete
                setTimeout(resolve, 800);
            });
        }

        // Function to handle voting
        function handleVote(action) {
            showPageTransition().then(() => {
                if (action === 'abstain') {
                    alert('You have abstained from voting.');
                } else {
                    alert('You have successfully voted!');
                }
                window.location.href = '../pages/home.php';
            });
        }

        // Update click handlers for vote buttons
        document.querySelectorAll('.vote-btn').forEach((btn) => {
            btn.addEventListener('click', () => handleVote('vote'));
        });
    </script>
</body>

</html>