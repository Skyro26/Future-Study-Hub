<?php
include('./assets/include/db.php');

// Function to clean and validate user input
function clean_input($data)
{
    global $conn; // Access the database connection
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data); // Sanitize input for MySQL
}

// Initialize variables to store user input and error messages
$student_name = $email = $dob = $password = $contact_no = $gender = "";
$teacher_name = $module_id = $course_field = $hire_date = $module_name = "";
$student_nameErr = $emailErr = $dobErr = $passwordErr = $contact_noErr = $genderErr = "";
$teacher_nameErr = $module_idErr = $course_fieldErr = $module_nameErr = "";

$module_names = [];
$sql_module = "SELECT module_name FROM module";
$result_module = $conn->query($sql_module);
if ($result_module->num_rows > 0) {
    while ($row = $result_module->fetch_assoc()) {
        $module_names[] = $row['module_name'];
    }
}

// Fetch course fields from the database
$course_fields = [];
$sql_course = "SELECT sub_name FROM subject";
$result_course = $conn->query($sql_course);
if ($result_course->num_rows > 0) {
    while ($row = $result_course->fetch_assoc()) {
        $course_fields[] = $row['sub_name'];
    }
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['student_submit'])) {
        $student_name = clean_input($_POST["student_name"]);
        $email = clean_input($_POST["email"]);
        $dob = clean_input($_POST["dob"]);
        $password = clean_input($_POST["password"]);
        $contact_no = clean_input($_POST["contact_no"]);
        $gender = clean_input($_POST["gender"]);

        // Validate inputs
        if (empty($student_name)) {
            $student_nameErr = "Student name is required.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
        if (empty($dob)) {
            $dobErr = "Date of birth is required.";
        }
        if (empty($password)) {
            $passwordErr = "Password is required.";
        }
        if (!preg_match("/^[0-9]{10}$/", $contact_no)) {
            $contact_noErr = "Invalid contact number";
        }
        if (empty($gender)) {
            $genderErr = "Gender is required.";
        }

        // If there are no validation errors, insert data into the database
        if (empty($student_nameErr) && empty($emailErr) && empty($dobErr) && empty($passwordErr) && empty($contact_noErr) && empty($genderErr)) {
            $sql = "INSERT INTO student (student_name, email, dob, password, contact_no, gender) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $student_name, $email, $dob, $password, $contact_no, $gender);
            if ($stmt->execute()) {
                echo '<script>alert("Registration successful!");</script>';
                echo '<script>window.location.href="login.php";</script>';
            } else {
                echo '<script>alert("Error: ' . $stmt->error . '");</script>';
            }
        }
    }

    if (isset($_POST['teacher_submit'])) {
        $teacher_name = clean_input($_POST["teacher_name"]);
        $email = clean_input($_POST["email"]);
        $dob = clean_input($_POST["dob"]);
        $contact_no = clean_input($_POST["contact_no"]);
        $gender = clean_input($_POST["gender"]);
        $module_id = clean_input($_POST["module_id"]);
        $module_name = clean_input($_POST["module_name"]);
        $course_field = clean_input($_POST["course_field"]);
        $password = clean_input($_POST["password"]);

        // Validate inputs
        if (empty($teacher_name)) {
            $teacher_nameErr = "Teacher name is required.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
        if (empty($dob)) {
            $dobErr = "Date of birth is required.";
        }
        if (empty($contact_no)) {
            $contact_noErr = "Contact number is required.";
        }
        if (!preg_match("/^[0-9]{10}$/", $contact_no)) {
            $contact_noErr = "Invalid contact number";
        }
        if (empty($gender)) {
            $genderErr = "Gender is required.";
        }
        if (empty($module_id)) {
            $module_idErr = "Module ID is required.";
        }
        if (empty($module_name)) {
            $module_nameErr = "Module name is required.";
        }
        if (empty($course_field)) {
            $course_fieldErr = "Course field is required.";
        }
        if (empty($password)) {
            $passwordErr = "Password is required.";
        }

        // If there are no validation errors, insert data into the database
        if (empty($teacher_nameErr) && empty($emailErr) && empty($dobErr) && empty($contact_noErr) && empty($genderErr) && empty($module_idErr) && empty($module_nameErr) && empty($course_fieldErr) && empty($passwordErr)) {
            $hire_date = date("Y-m-d H:i:s");
            $validation = "pending"; // Default value set to pending
            $sql = "INSERT INTO teacher_requests (teacher_name, email, dob, contact_no, gender, module_id, module_name, course_field, validation, password, hire_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssssss", $teacher_name, $email, $dob, $contact_no, $gender, $module_id, $module_name, $course_field, $validation, $password, $hire_date);
            if ($stmt->execute()) {
                echo '<script>alert("Teacher registration request submitted!");</script>';
                echo '<script>window.location.href="login.php";</script>';
            } else {
                echo '<script>alert("Error: ' . $stmt->error . '");</script>';
            }
        }
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <link rel="stylesheet" href="./assets/css/registration.css">
    <style>
        /* Custom pop-up validation message */
        .custom-validation-message {
            display: none;
            position: absolute;
            background-color: #f44336;
            color: white;
            padding: 10px;
            z-index: 1;
            border-radius: 5px;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
</head>

<body>
    <h1>Future Study Hub</h1>
    <div class="main">
        <div class="tabs">
            <button onclick="openTab('student')">Student Registration</button>
            <button onclick="openTab('teacher')">Teacher Registration</button>
        </div>

        <div id="student" class="tab-content">
            <form method="post" name="student_form" onsubmit="return validateStudentForm()" enctype="multipart/form-data">
                <h3>Student Registration Form</h3>
                <label for="student_name">Student Name :</label>
                <input type="text" id="student_name" name="student_name" placeholder="Enter your full name" autocomplete="off" required>
                <span class="error"><?php echo $student_nameErr; ?></span>

                <label for="email">Email :</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your Email" id="email" required autocomplete="off">
                <span class="error"><?php echo $emailErr; ?></span>

                <label for="dob">Date of Birth :</label>
                <input type="date" id="dob" name="dob" placeholder="Enter your DOB" autocomplete="off" max="<?php echo date('Y-m-d', strtotime('-14 years')); ?>" required>
                <span class="error"><?php echo $dobErr; ?></span>

                <label for="password">Password :</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="off" pattern="^(?=.*\d)(?=.*[a-zA-Z])(?=.*[^a-zA-Z0-9]).{8,}$" title="Password must contain at least one number, one alphabet, one symbol, and be at least 8 characters long" required>
                <span class="error"><?php echo $passwordErr; ?></span>

                <label for="contact_no">Contact :</label>
                <input type="tel" name="contact_no" class="form-control" id="contact_no" placeholder="Enter your contact no" pattern="\d{10}" title="Please enter a 10-digit phone number" required autocomplete="off">
                <span class="error"><?php echo $contact_noErr; ?></span>

                <label for="gender">Gender :</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
                <span class="error"><?php echo $genderErr; ?></span>

                <div class="wrap">
                    <button type="submit" name="student_submit">Submit</button>
                </div>
            </form>
        </div>

        <div id="teacher" class="tab-content" style="display:none;">
            <form method="post" name="teacher_form" onsubmit="return validateTeacherForm()" enctype="multipart/form-data">
                <h3>Teacher Registration Form</h3>
                <label for="teacher_name">Teacher Name :</label>
                <input type="text" id="teacher_name" name="teacher_name" placeholder="Enter your full name" autocomplete="off" required>
                <span class="error"><?php echo $teacher_nameErr; ?></span>

                <label for="email">Email :</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your Email" id="email" required autocomplete="off">
                <span class="error"><?php echo $emailErr; ?></span>

                <label for="dob">Date of Birth :</label>
                <input type="date" id="dob" name="dob" placeholder="Enter your DOB" autocomplete="off" max="<?php echo date('Y-m-d', strtotime('-18 years')); ?>" required>
                <span class="error"><?php echo $dobErr; ?></span>

                <label for="contact_no">Contact :</label>
                <input type="tel" name="contact_no" class="form-control" id="contact_no" placeholder="Enter your contact no" pattern="\d{10}" title="Please enter a 10-digit phone number" required autocomplete="off">
                <span class="error"><?php echo $contact_noErr; ?></span>

                <label for="gender">Gender :</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
                <span class="error"><?php echo $genderErr; ?></span>

                <label for="module_id">Module ID :</label>
                <input type="number" id="module_id" name="module_id" placeholder="Enter Module ID" autocomplete="off" required>
                <span class="error"><?php echo $module_idErr; ?></span>

                <label for="module_name">Module Name :</label>
                <select id="module_name" name="module_name" required>
                    <option value="">Select Module Name</option>
                    <?php foreach ($module_names as $module) { ?>
                        <option value="<?php echo $module; ?>"><?php echo $module; ?></option>
                    <?php } ?>
                </select>
                <span class="error"><?php echo $module_nameErr; ?></span>

                <label for="course_field">Course Field :</label>
                <select id="course_field" name="course_field" required>
                    <option value="">Select Course Field</option>
                    <?php foreach ($course_fields as $course) { ?>
                        <option value="<?php echo $course; ?>"><?php echo $course; ?></option>
                    <?php } ?>
                </select>
                <span class="error"><?php echo $course_fieldErr; ?></span>


                <label for="password">Password :</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="off" pattern="^(?=.*\d)(?=.*[a-zA-Z])(?=.*[^a-zA-Z0-9]).{8,}$" title="Password must contain at least one number, one alphabet, one symbol, and be at least 8 characters long" required>
                <span class="error"><?php echo $passwordErr; ?></span>

                <div class="wrap">
                    <button type="submit" name="teacher_submit">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openTab(tabName) {
            var i;
            var x = document.getElementsByClassName("tab-content");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";
            }
            document.getElementById(tabName).style.display = "block";
        }

        function validateStudentForm() {
            // Basic client-side validation for student form
            var studentName = document.forms["student_form"]["student_name"].value;
            var email = document.forms["student_form"]["email"].value;
            var dob = document.forms["student_form"]["dob"].value;
            var password = document.forms["student_form"]["password"].value;
            var contactNo = document.forms["student_form"]["contact_no"].value;
            var gender = document.forms["student_form"]["gender"].value;

            if (studentName == "") {
                alert("Student name must be filled out");
                return false;
            }

            if (email == "") {
                alert("Email must be filled out");
                return false;
            }

            if (dob == "") {
                alert("Date of birth must be filled out");
                return false;
            }

            if (password == "") {
                alert("Password must be filled out");
                return false;
            }

            if (contactNo == "") {
                alert("Contact number must be filled out");
                return false;
            }

            if (gender == "") {
                alert("Gender must be selected");
                return false;
            }

            return true;
        }

        function validateTeacherForm() {
            // Basic client-side validation for teacher form
            var teacherName = document.forms["teacher_form"]["teacher_name"].value;
            var email = document.forms["teacher_form"]["email"].value;
            var dob = document.forms["teacher_form"]["dob"].value;
            var contactNo = document.forms["teacher_form"]["contact_no"].value;
            var gender = document.forms["teacher_form"]["gender"].value;
            var moduleID = document.forms["teacher_form"]["module_id"].value;
            var moduleName = document.forms["teacher_form"]["module_name"].value;
            var courseField = document.forms["teacher_form"]["course_field"].value;
            var password = document.forms["teacher_form"]["password"].value;

            if (teacherName == "") {
                alert("Teacher name must be filled out");
                return false;
            }

            if (email == "") {
                alert("Email must be filled out");
                return false;
            }

            if (dob == "") {
                alert("Date of birth must be filled out");
                return false;
            }

            if (contactNo == "") {
                alert("Contact number must be filled out");
                return false;
            }

            if (gender == "") {
                alert("Gender must be selected");
                return false;
            }

            if (moduleID == "") {
                alert("Module ID must be filled out");
                return false;
            }

            if (moduleName == "") {
                alert("Module name must be filled out");
                return false;
            }

            if (courseField == "") {
                alert("Course field must be filled out");
                return false;
            }

            if (password == "") {
                alert("Password must be filled out");
                return false;
            }

            return true;
        }
    </script>
</body>

</html>
