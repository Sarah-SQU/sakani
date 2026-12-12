<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read and clean the form values
    $name = test_input($_POST["name"]);
    $email = test_input($_POST["email"]);
    $type = test_input($_POST["user_type"]);
    $topic = test_input($_POST["topic"]);
    $message = test_input($_POST["message"]);

    // Insert the message into the database
    $sql = "INSERT INTO contact_messages (name, email, user_type, topic, message)
            VALUES ('$name', '$email', '$type', '$topic', '$message')";
    $result = mysqli_query($conn, $sql);

    // Display the submitted data in a table
    $data = array("Name" => $name, "Email" => $email, "User Type" => $type,
                  "Topic" => $topic, "Message" => $message);
    if ($result) {
        showResult("Message Saved", "Your message was saved. These are the details you sent:", "contact.php", $data);
    } else {
        showResult("Error", "Your message could not be saved. Please try again.", "contact.php");
    }
}
mysqli_close($conn);
?>
