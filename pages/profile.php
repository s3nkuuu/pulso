<?php
session_start();
$first_name = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : 'Guest';
$last_name = isset($_SESSION['last_name']) ? $_SESSION['last_name'] : '';
$status = isset($_SESSION['status']) ? $_SESSION['status'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | PULSO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../img/logo.png" type="image/gif" sizes="16x16">
    <style>
        /* Root variables */
        :root {
            --yellow: #FFC107;
            --green: #198754;
            --dirty-white: #F0F0F0;
            --primary: #198754;
            --secondary: #6c757d;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
            --profile-header: #2C3E50;
            /* New darker header color */
        }

        /* Base styles */
        body {
            min-height: 100vh;
            background: var(--dirty-white);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        /* Navbar styles */
        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, #146c43 100%);
            padding: 1rem 0;
            position: relative;
            top: 0;
            z-index: 1000;
        }

        .navbar .container {
            max-width: 1320px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand img {
            height: 70px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        /* Navigation pills */
        .nav-pills .nav-link {
            color: white;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-right: 0.5rem;
        }

        .nav-pills .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .nav-pills .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }

        /* Logo styles */
        .pulso-logo {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pulso-logo img {
            height: 150px;
            width: 180px;
            margin-top: -50px;
            margin-bottom: -50px;
            left: -80px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        /* User profile styles */
        .user-profile {
            display: flex;
            align-items: center;
            color: white;
            gap: 1rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .user-profile:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .user-profile img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.8);
            object-fit: cover;
        }

        .container a {
            text-decoration: none;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .user-name {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .user-role {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Profile section styles */
        .profile-container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--warning) 0%, var(--yellow) 100%);
            color: var(--dark);
            padding: 2rem;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin: -2rem -2rem 2rem -2rem;
        }

        .profile-sections {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .section {
            background: var(--light);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .section h2 {
            color: var(--primary);
            margin-top: 0;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--warning);
        }

        /* Info group styles */
        .info-group {
            margin-bottom: 1rem;
        }

        .info-label {
            font-weight: 600;
            color: var(--primary);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: var(--dark);
        }

        /* Button styles */
        .logout-button {
            background-color: var(--danger);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logout-button:hover {
            background-color: #c82333;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .voting-container {
                grid-template-columns: 1fr;
            }

            .side-panel {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                top: auto;
                height: auto;
                max-height: 50vh;
                border-radius: var(--border-radius) var(--border-radius) 0 0;
                z-index: 999;
            }

            .main-content {
                padding-right: 0;
                margin-bottom: 60vh;
            }
        }

        /* Mobile Responsiveness Enhancements */
        @media (max-width: 768px) {
            .navbar {
                padding: 0.5rem 1rem;
                min-height: auto;
            }

            .navbar .container {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                width: 100%;
            }

            .navbar-brand,
            .pulso-logo {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .navbar-brand img,
            .pulso-logo img {
                height: 70px;
                width: auto;
                max-width: 180px;
                object-fit: contain;
            }

            .pulso-logo {
                margin-left: 1rem;
            }

            .nav-pills {
                margin-top: 0.5rem;
                margin-bottom: 0.5rem;
                display: flex;
                justify-content: center;
                width: 100%;
            }

            .nav-pills .nav-link {
                padding: 0.5rem 1rem;
                margin-right: 0.25rem;
                margin-left: 0.25rem;
                font-size: 0.9rem;
            }

            .container a {
                text-decoration: none;
            }

            .user-profile {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
                padding: 1rem;
                margin-left: 3.5rem;
                width: 100%;
            }

            .user-profile img {
                width: 60px;
                height: 60px;
            }

            .logout-button {
                margin-top: 0.5rem;
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            /* Header Banner */
            .header-banner {
                padding: 1rem 0;
            }

            .header-banner h1 {
                font-size: 1.5rem;
            }

            /* Candidate Cards */
            .candidate.card {
                margin-bottom: 1rem;
            }

            .card-body {
                grid-template-columns: auto 1fr;
                gap: 1rem;
                padding: 1rem;
            }

            .candidate-image {
                width: 80px;
                height: 80px;
            }

            .card-title {
                margin-left: 10px;
            }

            .candidate-name {
                font-size: 1rem;
            }

            .candidate-partylist {
                font-size: 0.8rem;
            }

            .side-panel h4 {
                font-size: 1rem;
                text-align: center;
            }

            .side-panel h5 {
                font-size: 0.9rem;
            }

            /* College Groups */
            .college-group h4 {
                font-size: 1.2rem;
                padding-left: 0.5rem;
            }

            /* Position Sections */
            .position-section {
                padding: 1rem;
            }

            .position-section h3 {
                font-size: 1.5rem;
                text-align: center;
            }

            /* Submit Button */
            .submit-container {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                padding: 0.75rem;
                background: white;
                box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
                z-index: 1001;
            }

            .btn-submit {
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
            }

            /* Adjust voting layout */
            .voting-container {
                grid-template-columns: 1fr;
            }

            .side-panel {
                position: inherit;
                bottom: 0;
                left: 0;
                right: 0;
                top: auto;
                height: auto;
                max-height: 50vh;
                border-radius: var(--border-radius) var(--border-radius) 0 0;
                z-index: 999;
            }

            /* Prevent side panel from pushing content too far down */
            .container {
                margin-left: 0;
                margin-bottom: 150px;
                /* Space for side panel and submit button */
            }
        }

        /* Ultra-small screens additional adjustments */
        @media (max-width: 480px) {

            .navbar {
                height: 370px;
            }

            .nav-pills {
                flex-direction: column;
                align-items: center;
                margin-left: 1rem;
            }

            .header-banner {
                height: 100px;
            }

            .nav-pills .nav-link {
                width: 100%;
                text-align: center;
                margin: 0.25rem 0;
            }

            .side-panel {
                max-height: 40vh;
            }

            .candidate-image {
                width: 70px;
                height: 70px;
            }

            .candidate-name {
                font-size: 0.9rem;
            }

            .card-body {
                gap: 0.5rem;
                padding: 0.75rem;
            }

            .btn-submit {
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand" href="home.php">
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


    <div class="profile-container">
        <div class="profile-header">
            <h1><?php echo $first_name . ' ' . $last_name; ?></h1>
            <div>Status: <?php echo $status; ?></div>
            <br>
            <div><i>Contact the Office of the University Registrar if you need to update your data.</i></div>
        </div>

        <div class="profile-sections">
            <div class="section">
                <h2>Personal Details</h2>
                <div class="info-group">
                    <div class="info-label">First Name</div>
                    <div class="info-value"><?php echo $first_name; ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Middle Name</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Last Name</div>
                    <div class="info-value"><?php echo $last_name; ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Suffix</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Gender</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Birth Date</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Birth Place</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Civil Status</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Citizenship</div>
                    <div class="info-value">***</div>
                </div>
            </div>

            <div class="section">
                <h2>Contact Details</h2>
                <div class="info-group">
                    <div class="info-label">Contact Number</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Email Address</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Recovery Email</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Present Address</div>
                    <div class="info-value">***</div>
                </div>
                <br>
                <div>
                    <h2>STANDING</h2>
                    <div class="info-value">***</div>
                </div>
            </div>

            <div class="section">
                <h2>Program of Study</h2>
                <div class="info-group">
                    <div class="info-label">Program</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Major</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Curriculum</div>
                    <div class="info-value">***</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Student Number</div>
                    <div class="info-value">***</div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>