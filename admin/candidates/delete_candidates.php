<?php
session_start();
include_once('../../db.php');

// Check if user is logged in as Administrator
if (!isset($_SESSION['school_id']) || $_SESSION['status'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

// Get candidate ID
if (!isset($_GET['candidate_id'])) {
    header("Location: manage_candidates.php");
    exit();
}

$candidate_id = $_GET['candidate_id'];

// Fetch the candidate's profile picture
$query = "SELECT profile_picture FROM candidates WHERE candidate_id = :candidate_id";
$stmt = $pdo->prepare($query);
$stmt->execute(['candidate_id' => $candidate_id]);
$candidate = $stmt->fetch(PDO::FETCH_ASSOC);

if ($candidate) {
    $profile_picture = $candidate['profile_picture'];

    // Delete the candidate
    $delete_query = "DELETE FROM candidates WHERE candidate_id = :candidate_id";
    $stmt = $pdo->prepare($delete_query);
    $stmt->execute(['candidate_id' => $candidate_id]);

    // Remove profile picture if exists
    if ($profile_picture && file_exists("../img/" . $profile_picture)) {
        unlink("../img/" . $profile_picture);
    }
}

header("Location: manage_candidates.php");
exit();
?>
