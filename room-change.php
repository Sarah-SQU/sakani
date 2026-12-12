<?php
include("db_connect.php");

// Read room availability records from the database.
$availableRooms = array();
$sql = "SELECT * FROM available_rooms";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        array_push($availableRooms, $row);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakani - Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="js/forms.js" defer></script>
  <script src="js/p4-validation.js" defer></script></head>
  <body class="bg-light">
    <div class="container-fluid bg-success-subtle">
      <div class="row align-items-center">
        <div class="col-4 col-sm-3 col-lg-2 py-3">
          <img src="images/sakani_icon.PNG" alt="Sakani logo" class="img-fluid">
        </div>
        <div class="col-8 col-sm-9 col-lg-10 py-3">
          <h1 class="display-5 fw-bold text-success-emphasis mb-0">Sakani</h1>
          <p class="fst-italic mb-0">Your dorm, made simple</p>
        </div>
      </div>
    </div>
    <nav class="navbar navbar-expand-lg bg-success navbar-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.html">Sakani</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav me-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.html">Home</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Services</a>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item" href="checkin.php">Check-in</a>
                </li>
                <li>
                  <a class="dropdown-item" href="study-rooms.php">Study Rooms</a>
                </li>
                <li>
                  <a class="dropdown-item" href="laundry.php">Laundry</a>
                </li>
                <li>
                  <a class="dropdown-item" href="room-change.php">Room Change</a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="calculate.html">Calculator</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="questionnaire.php">Feedback</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="funpage.html">Fun Page</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about.html">About Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contact.php">Contact Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Login</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <main class="container my-4">
        <h2 class="text-success">Room Change Request</h2>
      <p>View available room information and submit a room-change request.</p>
      <h3 class="text-success">Available Rooms</h3>
      <p><a class="btn btn-outline-success btn-sm" href="search.php">Search Rooms</a> <a class="btn btn-outline-danger btn-sm" href="delete_room.php">Delete a Room</a></p>
      <div class="table-responsive">
        <table class="table table-bordered table-striped" id="roomChangeTable">
          <thead class="table-success">
            <tr>
              <th>Building</th>
              <th>Room</th>
              <th>Free Places</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
          <?php
          foreach ($availableRooms as $room) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($room["building"]) . "</td>";
              echo "<td>" . htmlspecialchars($room["room_number"]) . "</td>";
              echo "<td>" . htmlspecialchars($room["free_places"]) . "</td>";
              echo "<td>" . htmlspecialchars($room["status"]) . "</td>";
              echo "</tr>";
          }
          ?>
          </tbody>
        </table>
      </div>
      <div class="card my-4">
        <div class="card-body">
          <h4 class="text-success">Add Available Room</h4>
          <form action="add_available_room.php" method="post">
            <div class="row g-3">
              <div class="col-md-3"><label class="form-label" for="newBuilding">Building:</label><input class="form-control" id="newBuilding" name="building" required></div>
              <div class="col-md-3"><label class="form-label" for="newRoomNumber">Room:</label><input class="form-control" id="newRoomNumber" name="room_number" required></div>
              <div class="col-md-3"><label class="form-label" for="newFreePlaces">Free places:</label><input class="form-control" id="newFreePlaces" name="free_places" type="number" min="0" max="10" required></div>
              <div class="col-md-3"><label class="form-label" for="newRoomStatus">Status:</label><select class="form-select" id="newRoomStatus" name="status" required><option value="">Choose</option><option>Available</option><option>Full</option></select></div>
            </div>
            <button class="btn btn-success mt-3" type="submit">Add Room</button>
          </form>
          <hr>
          <h4 class="text-success">Search Available Rooms</h4>
          <div class="input-group">
            <input class="form-control" id="roomSearch" placeholder="Search building, room or status">
            <button class="btn btn-outline-success" type="button" id="roomSearchButton">Search</button>
            <button class="btn btn-outline-secondary" type="button" id="roomShowAll">Show All</button>
          </div>
          <p id="roomMessage" class="mt-2" aria-live="polite"></p>
        </div>
      </div>
      <h3 class="text-success">Request Form</h3>
      <div class="card">
        <div class="card-body">
          <form id="roomChangeRequestForm" action="save_room_change.php" method="post" class="needs-validation" novalidate onsubmit="return validateRoomChangeForm()">
            <div class="mb-3">
              <label class="form-label" for="rcname">Student name:</label>
              <input class="form-control" id="rcname" name="student_name" required minlength="3">
              <div class="invalid-feedback">Enter your name.</div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="current-room">Current room number:</label>
              <input class="form-control" id="current-room" name="current_room" required>
            </div>
            <div class="mb-3">
              <label class="form-label" for="new-room">Requested room:</label>
              <select class="form-select" id="new-room" name="requested_room" required>
                <option value="">Select a room</option>
                <option value="101">Building 1 - Room 101</option>
                <option value="204">Building 1 - Room 204</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="reason">Reason for changing rooms:</label>
              <textarea class="form-control" id="reason" name="reason" rows="4" minlength="10" required></textarea>
              <div class="invalid-feedback">Write at least 10 characters.</div>
            </div>
            <p>Is this request urgent?</p>
            <div class="form-check">
              <input class="form-check-input" type="radio" id="urgent-yes" name="urgent" value="yes" required>
              <label class="form-check-label" for="urgent-yes">Yes</label>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="radio" id="urgent-no" name="urgent" value="no">
              <label class="form-check-label" for="urgent-no">No</label>
            </div>
            <button class="btn btn-success">Send Request</button>
            <button type="reset" class="btn btn-outline-secondary">Clear</button>
          </form>
        </div>
      </div>
    </main>
    <footer class="container-fluid bg-success-subtle text-success-emphasis text-center mt-5 py-3">
      <p>
        <a class="text-success-emphasis" href="about.html">About Us</a> |
        <a class="text-success-emphasis" href="contact.php">Contact Us</a> |
        <a class="text-success-emphasis" href="mailto:s143646@student.squ.edu.om">s143646@student.squ.edu.om</a>
      </p>
      <p class="mb-0">&copy; 2026 Sakani - Web Craft Team | Sultan Qaboos University</p>
    </footer>
  </body>
</html>