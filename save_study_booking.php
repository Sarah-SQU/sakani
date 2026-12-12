<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read and clean the form values
    $name = test_input($_POST["student_name"]);
    $room = test_input($_POST["room"]);
    $date = test_input($_POST["booking_date"]);
    $time = test_input($_POST["start_time"]);
    $duration = test_input($_POST["study_time"]);
    $students = (int)$_POST["number_of_students"];

    // Checkboxes are sent only when the user selects them
    if (isset($_POST["equipment"])) {
        $equipment = test_input(implode(", ", $_POST["equipment"]));  // array to string
    } else {
        $equipment = "None";
    }

    // Insert the booking into the database
    $sql = "INSERT INTO study_bookings (student_name, room_name, booking_date, start_time, duration, number_of_students, equipment)
            VALUES ('$name', '$room', '$date', '$time', '$duration', $students, '$equipment')";
    $result = mysqli_query($conn, $sql);

    // Display the submitted data in a table
    $data = array("Student Name" => $name, "Room" => $room, "Date" => $date,
                  "Start Time" => $time, "Duration" => $duration,
                  "Number of Students" => $students, "Equipment" => $equipment);
    if ($result) {
        showResult("Study Booking Saved", "Your study room booking was saved:", "study-rooms.php", $data);
    } else {
        showResult("Error", "The study booking could not be saved. Please try again.", "study-rooms.php");
    }
}
mysqli_close($conn);
?>
