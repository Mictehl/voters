<?php
include 'db.php';

$sql = "SELECT candidates.name, COUNT(votes.candidate_id) AS total_votes
        FROM candidates
        LEFT JOIN votes ON candidates.id = votes.candidate_id
        GROUP BY candidates.id";
$result = $conn->query($sql);

echo "<h2>Voting Results</h2>";
while ($row = $result->fetch_assoc()) {
    echo $row['name'] . ": " . $row['total_votes'] . " votes<br>";
}
?>