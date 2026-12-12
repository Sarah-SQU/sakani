<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read and clean the form values
    $name = test_input($_POST["fullName"]);
    $sid = test_input($_POST["studentId"]);
    $email = test_input($_POST["email"]);
    $complex = test_input($_POST["complex"]);
    $comments = test_input($_POST["comments"]);

    // Radio buttons and checkboxes are sent only when the user selects them
    if (isset($_POST["rating"])) {
        $rating = test_input($_POST["rating"]);
    } else {
        $rating = "";
    }
    if (isset($_POST["services"])) {
        $services = test_input(implode(", ", $_POST["services"]));  // array to string
    } else {
        $services = "";
    }

    // Insert the feedback into the database
    $sql = "INSERT INTO feedback (full_name, student_id, email, housing_complex, rating, services, comments)
            VALUES ('$name', '$sid', '$email', '$complex', '$rating', '$services', '$comments')";
    $result = mysqli_query($conn, $sql);

    // Display the submitted data in a table
    $data = array("Full Name" => $name, "Student ID" => $sid, "Email" => $email,
                  "Housing Complex" => $complex, "Rating" => $rating,
                  "Services Used" => $services, "Comments" => $comments);
    if ($result) {
        showResult("Feedback Saved", "Thank you. Your feedback was saved:", "questionnaire.php", $data);
    } else {
        showResult("Error", "Your feedback could not be saved. Please try again.", "questionnaire.php");
    }
}
mysqli_close($conn);
?>
