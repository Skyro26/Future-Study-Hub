<?php
session_start();
error_reporting(0);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("location:../login.php");
    exit;
}

include('includes/config.php');


// Function to sanitize input data
function clean_input($data)
{
    global $dbh; // Access the PDO connection
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $dbh->quote($data); // Sanitize input for SQL (quote)
}

// Function to send email using PHPMailer
function sendEmail($email, $subject, $message)
{
    require '../vendor/autoload.php'; // Include PHPMailer autoload file

    $mail = new PHPMailer(true); // Create a new PHPMailer instance
    $mail->isSMTP(); // Set mailer to use SMTP
    $mail->Host       = 'smtp.gmail.com'; // SMTP server
    $mail->SMTPAuth   = true; // Enable SMTP authentication
    $mail->Username   = 'leadergoal12@gmail.com'; // SMTP username
    $mail->Password   = 'tppz xjsk ixzj sdzp'; // SMTP password
    $mail->Port       = 465; // TCP port to connect to (465 for SSL)
    $mail->SMTPSecure = 'ssl'; // Enable SSL encryption
    $mail->CharSet    = 'utf-8'; // Set email character set

    $mail->setFrom('leadergoal12@gmail.com', 'Future Study hub'); // Set from address and name
    $mail->addAddress($email); // Add recipient email address

    $mail->Subject = $subject; // Set email subject
    $mail->Body    = $message; // Set email body

    // Attempt to send the email
    if (!$mail->send()) {
        throw new Exception('Mailer Error: ' . $mail->ErrorInfo);
    } else {
        return true; // Email sent successfully
    }
}

// Initialize variables for messages
$approval_message = $error_message = "";

// Handle teacher approval or rejection
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['approve'])) {
        $teacher_id = clean_input($_POST['teacher_id']);
        $teacher_name = clean_input($_POST['teacher_name']);
        $email = clean_input($_POST['email']);
        $dob = clean_input($_POST['dob']);
        $contact_no = clean_input($_POST['contact_no']);
        $gender = clean_input($_POST['gender']);
        $module_id = clean_input($_POST['module_id']);
        $module_name = clean_input($_POST['module_name']);
        $course_field = clean_input($_POST['course_field']);
        $password = clean_input($_POST['password']);
        $hire_date = clean_input($_POST['hire_date']);

        try {
            // Begin a transaction
            $dbh->beginTransaction();

            // Insert approved teacher into 'teacher' table
            $insert_sql = "INSERT INTO teacher (teacher_name, email, dob, contact_no, gender, module_id, module_name, course_field, validation, password, hire_date)
                          VALUES ($teacher_name, $email, $dob, $contact_no, $gender, $module_id, $module_name, $course_field, 'approved', $password, $hire_date)";
            $stmt = $dbh->prepare($insert_sql);
            $stmt->execute();

            // Delete from 'teacher_requests' table
            $delete_sql = "DELETE FROM teacher_requests WHERE id=?";
            $delete_stmt = $dbh->prepare($delete_sql);
            $delete_stmt->execute([$teacher_id]);

            // Commit the transaction
            $dbh->commit();

            // Send approval email to the teacher
            $subject = "Teacher Request Approved";
            $message = "Dear $teacher_name,\n\n";
            $message .= "Your request to become a teacher at Future Study Hub has been approved.\n\n";
            $message .= "You can now login using the following credentials:\n";
            $message .= "Email: $email\n";
            $message .= "Password: $password\n\n";
            $message .= "Thank you,\n";
            $message .= "Future Study Hub Team";

            sendEmail($email, $subject, $message);

            $approval_message = "Teacher approved successfully!";
        } catch (PDOException $e) {
            // Rollback the transaction on error
            $dbh->rollback();
            $error_message = "Error approving teacher: " . $e->getMessage();
        } catch (Exception $e) {
            $error_message = "Error sending approval email: " . $e->getMessage();
        }
    }

    if (isset($_POST['reject'])) {
        $teacher_id = clean_input($_POST['teacher_id']);
        try {
            // Delete from 'teacher_requests' table
            $delete_sql = "DELETE FROM teacher_requests WHERE id=?";
            $delete_stmt = $dbh->prepare($delete_sql);
            $delete_stmt->execute([$teacher_id]);

            $approval_message = "Teacher request rejected successfully!";
        } catch (PDOException $e) {
            $error_message = "Error rejecting request: " . $e->getMessage();
        }
    }
}

// Fetch pending teacher requests
$select_sql = "SELECT * FROM teacher_requests";
$result = $dbh->query($select_sql);

// Close the database connection
$dbh = null;
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Teacher Approvals</title>
    <link rel="stylesheet" href="css/bootstrap.css" media="screen">
    <link rel="stylesheet" href="css/font-awesome.min.css" media="screen">
    <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen">
    <link rel="stylesheet" href="css/lobipanel/lobipanel.min.css" media="screen">
    <link rel="stylesheet" href="css/prism/prism.css" media="screen">
    <link rel="stylesheet" href="css/main.css" media="screen">
    <script src="js/modernizr/modernizr.min.js"></script>
    <style>
        .errorWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
            box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
        }

        .succWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
            box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
        }

        /* Basic styling for messages */
        .approval-message {
            color: green;
        }

        .error-message {
            color: red;
        }

        /* Basic table styling */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
        }

        table tr:hover {
            background-color: #f5f5f5;
        }

        table td form {
            display: inline;
        }
    </style>
</head>

<body class="top-navbar-fixed">
    <div class="main-wrapper">
        <?php include('includes/topbar.php'); ?>
        <div class="content-wrapper">
            <div class="content-container">
                <?php include('includes/leftbar.php'); ?>
                <div class="main-page">
                    <div class="container-fluid">
                        <div class="row page-title-div">
                            <div class="col-md-6">
                                <h2 class="title">Teacher Approvals</h2>
                            </div>
                        </div>
                        <div class="row breadcrumb-div">
                            <div class="col-md-6">
                                <ul class="breadcrumb">
                                    <li><a href="dashboard.php"><i class="fa fa-home"></i> Home</a></li>
                                    <li> Teachers</li>
                                    <li class="active">Add Teachers</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel">
                                    <div class="panel-heading">
                                        <div class="panel-title">
                                            <h5>Teacher Requests</h5>
                                        </div>
                                    </div>
                                    <div class="panel-body">
                                        <?php
                                        if (!empty($approval_message)) {
                                            echo '<div class="approval-message">' . $approval_message . '</div>';
                                        }
                                        if (!empty($error_message)) {
                                            echo '<div class="error-message">' . $error_message . '</div>';
                                        }
                                        ?>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Date of Birth</th>
                                                    <th>Contact No.</th>
                                                    <th>Gender</th>
                                                    <th>Module Name</th>
                                                    <th>Course Field</th>
                                                    <th>Hire Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                foreach ($result as $row) {
                                                    echo "<tr>";
                                                    echo "<td>" . $row['teacher_name'] . "</td>";
                                                    echo "<td>" . $row['email'] . "</td>";
                                                    echo "<td>" . $row['dob'] . "</td>";
                                                    echo "<td>" . $row['contact_no'] . "</td>";
                                                    echo "<td>" . $row['gender'] . "</td>";
                                                    echo "<td>" . $row['module_name'] . "</td>";
                                                    echo "<td>" . $row['course_field'] . "</td>";
                                                    echo "<td>" . $row['hire_date'] . "</td>";
                                                    echo "<td>";
                                                    echo '<form method="post" action="">';
                                                    echo '<input type="hidden" name="teacher_id" value="' . $row['id'] . '">';
                                                    echo '<input type="hidden" name="teacher_name" value="' . $row['teacher_name'] . '">';
                                                    echo '<input type="hidden" name="email" value="' . $row['email'] . '">';
                                                    echo '<input type="hidden" name="dob" value="' . $row['dob'] . '">';
                                                    echo '<input type="hidden" name="contact_no" value="' . $row['contact_no'] . '">';
                                                    echo '<input type="hidden" name="gender" value="' . $row['gender'] . '">';
                                                    echo '<input type="hidden" name="module_id" value="' . $row['module_id'] . '">';
                                                    echo '<input type="hidden" name="module_name" value="' . $row['module_name'] . '">';
                                                    echo '<input type="hidden" name="course_field" value="' . $row['course_field'] . '">';
                                                    echo '<input type="hidden" name="password" value="' . password_hash($row['email'], PASSWORD_DEFAULT) . '">';
                                                    echo '<input type="hidden" name="hire_date" value="' . date('Y-m-d H:i:s') . '">';
                                                    echo '<button type="submit" class="btn btn-success btn-sm" name="approve">Approve</button>';
                                                    echo '&nbsp;';
                                                    echo '<button type="submit" class="btn btn-danger btn-sm" name="reject">Reject</button>';
                                                    echo '</form>';
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/lobipanel/lobipanel.min.js"></script>
    <script src="js/prism/prism.js"></script>
    <script src="js/main.js"></script>
</body>

</html>