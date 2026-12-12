<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read and clean the form values
    $name = test_input($_POST["student_name"]);
    $building = test_input($_POST["building"]);
    $machine = test_input($_POST["machine"]);
    $date = test_input($_POST["laundry_date"]);
    $slot = test_input($_POST["time_slot"]);

    // Insert the booking into the database
    $sql = "INSERT INTO laundry_bookings (student_name, building, machine, laundry_date, time_slot)
            VALUES ('$name', '$building', '$machine', '$date', '$slot')";
    $result = mysqli_query($conn, $sql);

    // Display the submitted data in a table
    $data = array("Student Name" => $name, "Building" => $building, "Machine" => $machine,
                  "Date" => $date, "Time Slot" => $slot);
    if ($result) {
        showResult("Laundry Booking Saved", "Your laundry booking was saved:", "laundry.php", $data);
    } else {
        showResult("Error", "The laundry booking could not be saved. Please try again.", "laundry.php");
    }
}
mysqli_close($conn);
?>
