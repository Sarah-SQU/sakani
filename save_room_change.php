<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read and clean the form values
    $name = test_input($_POST["student_name"]);
    $current = test_input($_POST["current_room"]);
    $requested = test_input($_POST["requested_room"]);
    $reason = test_input($_POST["reason"]);
    $urgent = test_input($_POST["urgent"]);

    // Insert the request into the database
    $sql = "INSERT INTO room_change_requests (student_name, current_room, requested_room, reason, urgent)
            VALUES ('$name', '$current', '$requested', '$reason', '$urgent')";
    $result = mysqli_query($conn, $sql);

    // Display the submitted data in a table
    $data = array("Student Name" => $name, "Current Room" => $current,
                  "Requested Room" => $requested, "Reason" => $reason, "Urgent" => $urgent);
    if ($result) {
        showResult("Room Change Request Saved", "Your request was sent to the supervisor:", "room-change.php", $data);
    } else {
        showResult("Error", "The request could not be saved. Please try again.", "room-change.php");
    }
}
mysqli_close($conn);
?>
