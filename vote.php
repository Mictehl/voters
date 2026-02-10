<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $candidate_id = $_POST['candidate_id'];

    $check = $conn->prepare("SELECT * FROM votes WHERE user_id=?");
    $check->bind_param("i", $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "You have already voted sir!";
    } else {
        $vote = $conn->prepare("INSERT INTO votes (user_id, candidate_id) VALUES (?, ?)");
        $vote->bind_param("ii", $user_id, $candidate_id);

        if ($vote->execute()) {
            echo "Vote cast successfully!";
        } else {
            echo "Error: " . $vote->error;
        }
    }
}
?>