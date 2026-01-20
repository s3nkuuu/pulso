<?php
session_start();

// Database connection details
$host = 'localhost';
$dbname = 'pulso';
$username = 'root';
$password = '';

// Create a connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Variable to store login error message
$login_error = '';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_id = $_POST['school_id'] ?? ''; // Default to empty string if not set
    $password = $_POST['password'] ?? '';   // Default to empty string if not set

    // Validate input
    if (empty($school_id) || empty($password)) {
        $login_error = 'All fields are required.';
    } else {
        // Query to check the user credentials in students table
        $stmt = $conn->prepare('SELECT password, school_id, first_name, last_name, status, college FROM students WHERE school_id = ?');
        $stmt->bind_param('s', $school_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            // It's a student
            $row = $result->fetch_assoc();

            // Verify password 
            if ($password === $row['password']) {
                // Set session variables for student
                $_SESSION['school_id'] = $row['school_id'];
                $_SESSION['first_name'] = $row['first_name'];
                $_SESSION['last_name'] = $row['last_name'];
                $_SESSION['status'] = $row['status'];
                $_SESSION['college'] = $row['college'];

                // Redirect to student dashboard
                header('Location: ./pages/home.php');
                exit;
            } else {
                $login_error = 'Invalid school ID or password.';
            }
        } else {
            // User not found in students table, now check admins table
            $stmt = $conn->prepare('SELECT password, school_id, username, status FROM admins WHERE school_id = ?');
            $stmt->bind_param('s', $school_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                // It's an admin
                $row = $result->fetch_assoc();

                // Verify password
                if ($password === $row['password']) {
                    // Set session variables for admin
                    $_SESSION['school_id'] = $row['school_id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['status'] = $row['status'];
                    // Redirect to admin dashboard
                    header('Location: ./admin/admin_dashboard.php');
                    exit;
                } else {
                    $login_error = 'Invalid school ID or password.';
                }
            } else {
                // User not found in either students or admins
                $login_error = 'Invalid school ID or password.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="./img/logo.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="css/login.css">
    <style>
        .error-message {
            color: red;
            font-size: 0.875rem;
            margin-top: 5px;
            text-align: left;
            padding-left: 20px;
        }
    </style>
</head>

<body>
    <div class="page-container">
        <div class="logos-container">
            <img src="./img/logo.png" alt="PLMUN Logo" class="logo">
            <img src="./img/pulso_logo.png" alt="PULSO Logo" class="pulso-logo">
        </div>

        <div class="login-container text-center">
            <h1 class="form-title">LOG IN</h1>
            <div class="brand-strip"></div>

            <form id="loginForm" method="POST" action="login.php">
                <div class="form-floating">
                    <i class="fas fa-id-card input-icon"></i>
                    <input type="text" class="form-control" name="school_id" id="school_id" placeholder="Student Number"
                        required pattern="[0-9]+" title="Please enter a valid student number"
                        value="<?php echo htmlspecialchars($school_id ?? ''); ?>">
                    <label for="school_id">School ID</label>
                </div>
                <div class="form-floating position-relative">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password"
                        required>
                    <label for="password">Password</label>
                    <?php if (!empty($login_error)): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php echo htmlspecialchars($login_error); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="login-btn" id="loginButton">
                    LOG IN
                    <div class="spinner"></div>
                </button>
            </form>

        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>