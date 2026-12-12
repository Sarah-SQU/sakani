<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read and clean the form values
    $room = test_input($_POST["room_name"]);
    $capacity = (int)$_POST["capacity"];
    $location = test_input($_POST["location"]);

    // INSERT query: add a new record to the study_rooms table
    $sql = "INSERT INTO study_rooms (room_name, capacity, location) VALUES ('$room', $capacity, '$location')";
    $result = mysqli_query($conn, $sql);

    $data = array("Room" => $room, "Capacity" => $capacity, "Location" => $location);
    if ($result) {
        showResult("Study Room Added", "The new study room was added to the database:", "study-rooms.php", $data);
    } else {
        showResult("Error", "The study room could not be added. Please try again.", "study-rooms.php");
    }
}
mysqli_close($conn);
?>
