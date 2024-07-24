<?php
session_start();
include('../assets/include/db.php');
include('../assets/include/config.php');
 include("./includes/Header.php");  // Adjust path as per your file structure

// Check if the user is logged in as a student
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("location:../login.php");
    exit;
}

// Fetch unique topics with topic number, topic name, module name, and subject name from the database
$sql_topics = "SELECT DISTINCT v.topic_number, t.topic_name, m.module_name, s.sub_name 
            FROM videos v 
            LEFT JOIN topics t ON v.topic_number = t.topic_number
            LEFT JOIN module m ON v.module = m.module_id
            LEFT JOIN subject s ON v.subject = s.sub_id
            ORDER BY v.topic_number ASC";
$query_topics = $dbh->prepare($sql_topics);
$query_topics->execute();
$topics = $query_topics->fetchAll(PDO::FETCH_OBJ);

// Fetch all videos
$sql_videos = "SELECT video_id, video_title, description, topic_number, video_path, created_at 
            FROM videos ORDER BY topic_number ASC";
$query_videos = $dbh->prepare($sql_videos);
$query_videos->execute();
$videos = $query_videos->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Video Lectures - Future Study Hub</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Plus+Jakarta+Sans:wght@400">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="includes/vl_style.css">
</head>

<body>
    
    <div class="container">
        <h1>Video Lectures</h1>

        <table class="video-table">
            <thead>
                <tr>
                    <th>Topic Number</th>
                    <th>Topic Name</th>
                    <th>Module Name</th>
                    <th>Subject Name</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $prevTopicNumber = null;
                foreach ($topics as $topic) {
                    if ($prevTopicNumber !== $topic->topic_number) {
                        $prevTopicNumber = $topic->topic_number;
                ?>
                        <tr class="video-item" data-topic-number="<?php echo htmlentities($topic->topic_number); ?>">
                            <td><?php echo htmlentities($topic->topic_number); ?></td>
                            <td><?php echo htmlentities($topic->topic_name); ?></td>
                            <td><?php echo htmlentities($topic->module_name); ?></td>
                            <td><?php echo htmlentities($topic->sub_name); ?></td>
                        </tr>
                        <tr class="video-details" id="details-<?php echo htmlentities($topic->topic_number); ?>">
                            <td colspan="4">
                                <table class="video-list-table">
                                    <thead>
                                        <tr>
                                            <th>Video Number</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Suggestions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($videos as $video) {
                                            if ($video->topic_number == $topic->topic_number) { ?>
                                                <tr class="video-list-item" data-video-id="<?php echo htmlentities($video->video_id); ?>">
                                                    <td><?php echo htmlentities($video->video_id); ?></td>
                                                    <td><?php echo htmlentities($video->video_title); ?></td>
                                                    <td><?php echo htmlentities($video->description); ?></td>
                                                    <td>
                                                        <button type="button" class="btn btn-link suggestion-btn" data-toggle="modal" data-target="#suggestionModal" data-video-id="<?php echo htmlentities($video->video_id); ?>">
                                                            <i class="fas fa-comment"></i>
                                                            <span class="badge badge-pill badge-primary suggestion-count">0</span>
                                                        </button>
                                                    </td>
                                                </tr>
                                        <?php }
                                        } ?>
                                    </tbody>

                                </table>
                            </td>
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table>
    </div>

    <!-- Modal for Suggestions -->
    <div id="suggestionModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Teacher Suggestions</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                </div>
                <div class="modal-body">
                    <ul class="list-group suggestion-list">
                        <!-- Suggestions will be populated dynamically -->
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="suggestionModalCloseBtn" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            const suggestionBtns = document.querySelectorAll('.suggestion-btn');
            const suggestionList = document.querySelector('.suggestion-list');

            // Event listener for clicking on suggestions icon
            suggestionBtns.forEach(btn => {
                btn.addEventListener('click', function(event) {
                    event.stopPropagation(); // Prevent propagation to parent elements

                    const videoId = this.getAttribute('data-video-id');

                    // Fetch suggestions via AJAX
                    fetchSuggestions(videoId);
                });
            });

            // Function to fetch suggestions via AJAX
            function fetchSuggestions(videoId) {
                $.ajax({
                    type: 'GET',
                    url: 'fetch_suggestions.php',
                    data: {
                        video_id: videoId
                    },
                    dataType: 'json',
                    success: function(response) {
                        suggestionList.innerHTML = ''; // Clear previous suggestions
                        if (response.length > 0) {
                            response.forEach(suggestion => {
                                const listItem = document.createElement('li');
                                listItem.classList.add('list-group-item');
                                listItem.textContent = suggestion.suggestion;
                                suggestionList.appendChild(listItem);
                            });
                        } else {
                            const listItem = document.createElement('li');
                            listItem.classList.add('list-group-item');
                            listItem.textContent = 'No suggestions found.';
                            suggestionList.appendChild(listItem);
                        }

                        // Show the suggestion modal
                        $('#suggestionModal').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching suggestions:', error);
                    }
                });
            }

            // Event listener to handle closing the modal and redirecting to video
            $('#suggestionModal').on('hidden.bs.modal', function(e) {
                // Redirect to watch video if it was opened
                const modalOpened = $(this).data('video-opened');
                if (modalOpened) {
                    const videoId = $(this).data('video-id');
                    window.location.href = 'watch-video.php?video=' + videoId;
                }
            });

            // Event listener for video list items (to redirect to watch-video.php)
            $('.video-list-item').on('click', function() {
                const videoId = $(this).data('video-id');
                $('#suggestionModal').data('video-opened', true); // Mark that modal was opened due to video click
                $('#suggestionModal').data('video-id', videoId); // Store video ID for redirect
            });

            // Event listener for suggestion modal close button
            $('#suggestionModalCloseBtn').on('click', function() {
                $('#suggestionModal').modal('hide');
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const videoItems = document.querySelectorAll('.video-item');
            const videoDetailsRows = document.querySelectorAll('.video-details');
            const videoListItems = document.querySelectorAll('.video-list-item');

            // Function to close all open video details except the current one
            function closeOtherDetails(currentTopicNumber) {
                videoDetailsRows.forEach(details => {
                    const topicNumber = details.getAttribute('id').replace('details-', '');
                    if (topicNumber !== currentTopicNumber) {
                        details.style.display = 'none';
                    }
                });
            }

            // Event listener for clicking on video table rows to show video lists
            videoItems.forEach(item => {
                item.addEventListener('click', function() {
                    const topicNumber = this.getAttribute('data-topic-number');
                    const detailsRow = document.getElementById('details-' + topicNumber);

                    // Close other open video details
                    closeOtherDetails(topicNumber);

                                        // Toggle the display of the video details row
                                        detailsRow.style.display = detailsRow.style.display === 'table-row' ? 'none' : 'table-row';
                });
            });

            // Event listener for video list items (to redirect to watch-video.php)
            videoListItems.forEach(item => {
                item.addEventListener('click', function() {
                    const videoId = this.getAttribute('data-video-id');
                    window.location.href = 'watch-video.php?video=' + videoId;
                });
            });
        });
    </script>

    <?php include("includes/Footer.php"); ?>
</body>
</html>
