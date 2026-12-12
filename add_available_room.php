<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read and clean the form values
    $building = test_input($_POST["building"]);
    $room = test_input($_POST["room_number"]);
    $places = (int)$_POST["free_places"];
    $status = test_input($_POST["status"]);

    // INSERT query: add a new record to the available_rooms table
    $sql = "INSERT INTO available_rooms (building, room_number, free_places, status)
            VALUES ('$building', '$room', $places, '$status')";
    $result = mysqli_query($conn, $sql);

    $data = array("Building" => $building, "Room Number" => $room,
                  "Free Places" => $places, "Status" => $status);
    if ($result) {
        showResult("Room Added", "The new room was added to the database:", "room-change.php", $data);
    } else {
        showResult("Error", "The room could not be added. Please try again.", "room-change.php");
    }
}
mysqli_close($conn);
?>
