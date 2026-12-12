<?php
include("db_connect.php");
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["room_id"])) {
    // DELETE query: remove the selected record from the available_rooms table
    $roomId = (int)$_POST["room_id"];
    $sql = "DELETE FROM available_rooms WHERE room_id = $roomId";
    $result = mysqli_query($conn, $sql);

    $data = array("Deleted Room ID" => $roomId);
    if ($result) {
        showResult("Room Deleted", "The selected room record was deleted from the database:", "room-change.php", $data);
    } else {
        showResult("Error", "The room could not be deleted. Please try again.", "delete_room.php");
    }
} else {
    // Retrieve the rooms from the database to fill the select list
    $sql = "SELECT room_id, building, room_number FROM available_rooms";
    $result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sakani - Delete Room</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5">
<h1 class="text-success">Delete an Available Room</h1>
<p>Select a room record to delete it from the database.</p>
<form method="post" action="delete_room.php" class="card card-body">
<label class="form-label" for="room_id">Room:</label>
<select class="form-select mb-3" id="room_id" name="room_id" required>
<option value="">Choose a room</option>
<?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row["room_id"] . "'>";
            echo $row["building"] . " - Room " . $row["room_number"] . " (ID " . $row["room_id"] . ")";
            echo "</option>";
        }
    }
?>
</select>
<button class="btn btn-danger" type="submit">Delete Room</button>
</form>
<a class="btn btn-outline-success mt-3" href="room-change.php">Back to Room Change</a>
</div></body></html>
<?php
}
mysqli_close($conn);
?>
