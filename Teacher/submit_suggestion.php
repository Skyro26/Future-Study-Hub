<?php
session_start();
include('includes/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentId = $_POST['studentId'];
    $teacherId = $_SESSION['teacher_id'];
    $suggestion = $_POST['suggestion'];
    $videoId = $_POST['videoId'];

    // Insert suggestion into database
    $sql = "INSERT INTO teacher_suggestions (student_id, teacher_id, suggestion, video_id) 
            VALUES (:studentId, :teacherId, :suggestion, :videoId)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':studentId', $studentId, PDO::PARAM_INT);
    $query->bindParam(':teacherId', $teacherId, PDO::PARAM_INT);
    $query->bindParam(':suggestion', $suggestion, PDO::PARAM_STR);
    $query->bindParam(':videoId', $videoId, PDO::PARAM_INT);

    if ($query->execute()) {
        echo "Suggestion submitted successfully.";
    } else {
        echo "Error submitting suggestion.";
    }
} else {
    echo "Invalid request.";
}
?>
