<?php
// Include database connection
include_once('../db.php');

// Start session
session_start();

// Check if the user is logged in as an admin
if (!isset($_SESSION['school_id'])) {
    header("Location: login.php");
    exit();
}

// Check if school ID is provided
if (isset($_GET['school_id'])) {
    $school_id = $_GET['school_id'];

    // Prepare and execute the delete query
    $delete_query = "DELETE FROM students WHERE school_id = :school_id";
    $delete_stmt = $pdo->prepare($delete_query);
    $delete_stmt->bindParam(':school_id', $school_id);

    if ($delete_stmt->execute()) {
        // Redirect after successful deletion
        header("Location: manage_students.php?message=Student deleted successfully");
        exit();
    } else {
        echo "Error deleting student.";
    }
} else {
    echo "School ID is missing.";
    exit();
}
?>
