<?php
include("db_connect.php");

// Class representing one study room record.
class StudyRoom {
    private $room;
    private $capacity;
    private $location;

    function __construct($room, $capacity, $location) {
        $this->room = $room;
        $this->capacity = $capacity;
        $this->location = $location;
    }
    // get methods
    function getRoom() { return $this->room; }
    function getCapacity() { return $this->capacity; }
    function getLocation() { return $this->location; }

    // set methods
    function setRoom($room) { $this->room = $room; }
    function setCapacity($capacity) { $this->capacity = $capacity; }
    function setLocation($location) { $this->location = $location; }

    // other method: returns the room size based on its capacity
    function getSize() {
        if ($this->capacity >= 8) {
            return "Large";
        } else {
            return "Small";
        }
    }
}

// Read all study rooms from MySQL and store them as an array of objects.
$studyRooms = array();
$sql = "SELECT * FROM study_rooms";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $oneRoom = new StudyRoom($row["room_name"], $row["capacity"], $row["location"]);
        array_push($studyRooms, $oneRoom);
    }
}

// Function to display the array of StudyRoom objects in an XHTML table.
// It uses iteration (foreach) and selection (if-else).
function displayStudyRooms($list) {
    if (count($list) == 0) {
        echo "<tr><td colspan='4'>No study rooms were found.</td></tr>";
    } else {
        foreach ($list as $item) {
            echo "<tr>";
            echo "<td>" . $item->getRoom() . "</td>";
            echo "<td>" . $item->getCapacity() . "</td>";
            echo "<td>" . $item->getLocation() . "</td>";
            echo "<td>" . $item->getSize() . "</td>";
            echo "</tr>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakani - Study Rooms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="js/forms.js" defer></script>
    <script src="js/p4-validation.js" defer></script>
  </head>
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
      <h2 class="text-success">Study Room Booking</h2>
      <p>Choose a room and time for your study session.</p>
      <h3 class="text-success">Available Study Rooms</h3>
      <div class="table-responsive">
        <table class="table table-bordered table-striped" id="studyTable">
          <thead class="table-success">
            <tr>
              <th>Room</th>
              <th>Capacity</th>
              <th>Location</th>
              <th>Size</th>
            </tr>
          </thead>
          <tbody><?php displayStudyRooms($studyRooms); ?></tbody>
        </table>
      </div>
      <div class="card my-4">
        <div class="card-body">
          <h4 class="text-success">Add a Study Room</h4>
          <form action="add_study_room.php" method="post">
            <div class="row g-3">
              <div class="col-md-4"><label class="form-label" for="newStudyRoom">Room:</label><input class="form-control" id="newStudyRoom" name="room_name" required></div>
              <div class="col-md-4"><label class="form-label" for="newStudyCapacity">Capacity:</label><input class="form-control" id="newStudyCapacity" name="capacity" type="number" min="1" max="20" required></div>
              <div class="col-md-4"><label class="form-label" for="newStudyLocation">Location:</label><input class="form-control" id="newStudyLocation" name="location" required></div>
            </div>
            <button class="btn btn-success mt-3" type="submit">Add Room</button>
          </form>
          <hr>
          <h4 class="text-success">Search Study Rooms</h4>
          <div class="input-group">
            <input class="form-control" id="studySearch" placeholder="Search room or location">
            <button class="btn btn-outline-success" type="button" id="studySearchButton">Search</button>
            <button class="btn btn-outline-secondary" type="button" id="studyShowAll">Show All</button>
          </div>
          <p id="studyMessage" class="mt-2" aria-live="polite"></p>
        </div>
      </div>
      <h3 class="text-success">Booking Form</h3>
      <div class="card">
        <div class="card-body">
          <form id="studyBookingForm" action="save_study_booking.php" method="post" class="needs-validation" novalidate onsubmit="return validateStudyBookingForm()">
            <div class="mb-3">
              <label class="form-label" for="booking-name">Student name:</label>
              <input class="form-control" id="booking-name" name="student_name" required minlength="3">
              <div class="invalid-feedback">Enter your name.</div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="booking-room">Choose a room:</label>
              <select class="form-select" id="booking-room" name="room" required>
                <option value="">Select a room</option>
                <option>Room A</option>
                <option>Room B</option>
              </select>
              <div class="invalid-feedback">Choose a room.</div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="study-date">Booking date:</label>
              <input class="form-control" type="date" id="study-date" name="booking_date" required>
            </div>
            <div class="mb-3">
              <label class="form-label" for="start-time">Start time:</label>
              <input class="form-control" type="time" id="start-time" name="start_time" required>
            </div>
            <p>Session duration:</p>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="study_time" id="one" value="1 hour" required>
              <label class="form-check-label" for="one">1 hour</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="study_time" id="two" value="2 hours">
              <label class="form-check-label" for="two">2 hours</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="study_time" id="three" value="3 hours">
              <label class="form-check-label" for="three">3 hours</label>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="radio" name="study_time" id="four" value="4 hours">
              <label class="form-check-label" for="four">4 hours</label>
            </div>
            <div class="mb-3">
              <label class="form-label" for="students">Number of students:</label>
              <input class="form-control" type="number" id="students" name="number_of_students" min="1" max="6" required>
            </div>
            <p>Equipment needed:</p>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="screen" name="equipment[]" value="screen">
              <label class="form-check-label" for="screen">Screen</label>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="board" name="equipment[]" value="whiteboard">
              <label class="form-check-label" for="board">Whiteboard</label>
            </div>
            <button class="btn btn-success">Request Booking</button>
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