<?php
session_start();
include_once('../../db.php');

// Check if user is logged in as Administrator
if (!isset($_SESSION['school_id']) || $_SESSION['status'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

// Handle deletion
if (isset($_GET['election_id'])) {
    $election_id = $_GET['election_id'];
    $delete_query = "DELETE FROM elections WHERE election_id = :election_id";
    $stmt = $pdo->prepare($delete_query);
    $stmt->execute(['election_id' => $election_id]);

    header("Location: manage_election.php");
    exit();
} else {
    header("Location: manage_election.php");
    exit();
}
