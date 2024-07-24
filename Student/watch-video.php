<?php
session_start();
include './includes/config.php';
include("./includes/Header.php");

// Validate the video ID
if (!isset($_GET['video']) || empty($_GET['video'])) {
    header("location:index.php");
    exit;
}

// Assuming video ID is passed through GET parameter (ensure to sanitize and validate this in production)
$videoId = intval($_GET['video']);

// Fetch video details from database based on video ID
$sql_video_details = "SELECT video_title, description, video_path FROM videos WHERE video_id = :video_id";
$query_video_details = $dbh->prepare($sql_video_details);
$query_video_details->bindParam(':video_id', $videoId, PDO::PARAM_INT);
$query_video_details->execute();
$videoDetails = $query_video_details->fetch(PDO::FETCH_ASSOC);

// If no video details found, redirect to index.php
if (!$videoDetails) {
    header("location:index.php");
    exit;
}

$videoTitle = $videoDetails['video_title'];
$videoDescription = $videoDetails['description'];
$videoPath = $videoDetails['video_path']; // Ensure the correct video_path is fetched

// Get student ID from session if available
$studentId = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watch Video - Future Study Hub</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <link rel="stylesheet" href="includes/style.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Plus+Jakarta+Sans:wght@400">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="includes/vl_style.css">
</head>

<body>


    <div class="container video-container">
        <div class="video-wrapper">
            <h2 class="video-title"><?php echo htmlentities($videoTitle); ?></h2>
            <p class="video-description"><?php echo htmlentities($videoDescription); ?></p>
            <div class="video-player">
                <video id="video" controls>
                    <source src="../Teacher/<?php echo htmlentities($videoPath); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
        <a href="video-lectures.php" class="btn-back">Back to Video Lectures</a>
    </div>

    <?php include("includes/Footer.php"); ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('video');
            const videoPlayer = document.querySelector('.video-player');
            const progress = document.querySelector('.progress-fill');
            const loadingIndicator = document.createElement('div'); // Create loading indicator element
            const videoId = <?php echo $videoId; ?>; // Get the video ID from PHP
            const studentId = <?php echo json_encode($studentId); ?>; // Get the student ID from session
            let isPlaying = false;
            let progressInterval = null;
            let lastProgressTime = 0; // Variable to store the last time progress was sent

            // Loading indicator styling (customize as needed)
            loadingIndicator.classList.add('loading-indicator');
            loadingIndicator.innerHTML = '<span></span><span></span><span></span><span></span>';
            videoPlayer.appendChild(loadingIndicator);

            // Show loading indicator while video loads
            video.addEventListener('waiting', () => {
                loadingIndicator.style.display = 'block';
            });

            // Hide loading indicator when video starts playing
            video.addEventListener('playing', () => {
                loadingIndicator.style.display = 'none';
                isPlaying = true;
                startProgressTracking();
            });

            // Pause progress tracking when video is paused
            video.addEventListener('pause', () => {
                isPlaying = false;
                clearInterval(progressInterval);
                sendProgressData(video.currentTime, video.duration, 'pause');
            });

            // Update progress bar as video plays
            video.addEventListener('timeupdate', updateProgress);

            function updateProgress() {
                const currentTime = video.currentTime;
                const duration = video.duration;
                const percentage = (currentTime / duration) * 100;
                progress.style.width = percentage + '%';
            }

            // Start progress tracking
            function startProgressTracking() {
                progressInterval = setInterval(() => {
                    const currentTime = video.currentTime;
                    const duration = video.duration;
                    const percentage = (currentTime / duration) * 100;

                    // Only send progress data if there's a significant change (e.g., every 10 seconds or percentage change)
                    if (currentTime > lastProgressTime + 10 || percentage > lastProgressPercentage + 10) {
                        sendProgressData(currentTime, duration, 'playing');
                        lastProgressTime = currentTime;
                        lastProgressPercentage = percentage;
                    }
                }, 10000); // Adjust interval as needed (e.g., every 10 seconds)
            }

            // Toggle fullscreen mode
            videoPlayer.addEventListener('dblclick', () => {
                if (!document.fullscreenElement) {
                    videoPlayer.requestFullscreen();
                } else {
                    document.exitFullscreen();
                }
            });

            function sendProgressData(currentTime, duration, action) {
                fetch('track_progress.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            student_id: studentId,
                            video_id: videoId,
                            current_time: currentTime,
                            duration: duration,
                            action: action // 'playing' or 'pause'
                        }),
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.error) {
                            console.error('Error:', data.error);
                        } else {
                            console.log('Progress saved successfully');
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                    });
            }
        });
    </script>

</body>

</html>