<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read and clean the form values
    $name = test_input($_POST["student_name"]);
    $sid = test_input($_POST["id"]);
    $room = test_input($_POST["student_room"]);
    $date = test_input($_POST["checkin_date"]);
    $time = test_input($_POST["arrival_time"]);
    $before = test_input($_POST["before_ten"]);

    // Insert the check-in into the database
    $sql = "INSERT INTO checkins (student_name, student_id, room_number, checkin_date, arrival_time, before_ten)
            VALUES ('$name', '$sid', '$room', '$date', '$time', '$before')";
    $result = mysqli_query($conn, $sql);

    // Display the submitted data in a table
    $data = array("Student Name" => $name, "Student ID" => $sid, "Room Number" => $room,
                  "Date" => $date, "Arrival Time" => $time, "Before 10 PM" => $before);
    if ($result) {
        showResult("Check-in Saved", "Your check-in was saved. These are your details:", "checkin.php", $data);
    } else {
        showResult("Error", "The check-in could not be saved. Please try again.", "checkin.php");
    }
}
mysqli_close($conn);
?>
