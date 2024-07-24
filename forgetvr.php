<?php 
session_start();
include('./assets/include/config.php');
$msg = '';

if (isset($_POST['submit'])) {
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    
    // Fetch student details including password from database
    $sql = "SELECT * FROM student WHERE student_id = :student_id"; // Assuming 'student_id' is the correct column name
    $query = $dbh->prepare($sql);
    $query->bindParam(':student_id', $_SESSION['student_id'], PDO::PARAM_INT);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        // Verify password match
        if ($password === $cpassword) {
            // Update password in database
            $sql_update = "UPDATE student SET password = :password WHERE student_id = :student_id";
            $chngpwd1 = $dbh->prepare($sql_update);
            $chngpwd1->bindParam(':password', $password, PDO::PARAM_STR);
            $chngpwd1->bindParam(':student_id', $_SESSION['student_id'], PDO::PARAM_INT);
            $chngpwd1->execute();

            // Update password in session (optional)
            // $_SESSION['password'] = $password;

            $msg = "Your Password has been changed successfully.";
        } else {
            $msg = "Password and Confirm Password do not match.";
        }
    } else {
        $msg = "Student record not found."; // Handle case where student record is not found
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Future Study Hub</title>
    <link rel="stylesheet" href="./assets/css/login.css">
</head>

<body>
    <h1>Future Study Hub</h1>
    <div class="main">
        <form action="" method="post">
            <h3>Change Password</h3>
            <?php echo $msg; ?>
            <label for="password">New Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your New Password" autocomplete="off" required>
            
            <label for="cpassword">Confirm Password:</label>
            <input type="password" id="cpassword" name="cpassword" placeholder="Enter your Confirm Password" autocomplete="off" required>
            
            <div class="wrap">
                <button type="submit" name="submit">Submit</button>
            </div>
        </form>
    </div>
</body>

</html>
