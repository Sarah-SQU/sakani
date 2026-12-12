<?php
include("db_connect.php");
include("php/result_page.php");

// This is a demonstration login form. The password is not saved in the database.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sid = test_input($_POST["student_id"]);
    $role = test_input($_POST["role"]);

    // Save the login record in the database
    $sql = "INSERT INTO login_records (student_id, role) VALUES ('$sid', '$role')";
    $result = mysqli_query($conn, $sql);

    // Display the submitted data in a table (without the password)
    $data = array("Student ID" => $sid, "Role" => $role);
    if ($result) {
        showResult("Login Received", "Welcome to Sakani. Your login was recorded:", "index.html", $data);
    } else {
        showResult("Error", "The login could not be processed. Please try again.", "login.php");
    }
}
mysqli_close($conn);
?>
