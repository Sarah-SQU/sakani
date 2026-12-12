<?php
include("db_connect.php");
$laundrySchedule = array();
$sqlSchedule = "SELECT * FROM laundry_schedule";
$scheduleResult = mysqli_query($conn, $sqlSchedule);
if ($scheduleResult && mysqli_num_rows($scheduleResult) > 0) {
    while ($scheduleRow = mysqli_fetch_assoc($scheduleResult)) {
        array_push($laundrySchedule, $scheduleRow);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakani - Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="js/forms.js" defer></script>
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
      <h2 class="text-success">Laundry Booking</h2>
      <p>Choose a laundry location and a suitable time slot.</p>
      <h3 class="text-success">Laundry Schedule</h3>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-success">
            <tr>
              <th>Location</th>
              <th>Machine</th>
              <th>Available Time</th>
            </tr>
          </thead>
          <tbody>
          <?php
          foreach ($laundrySchedule as $schedule) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($schedule["building"]) . "</td>";
              echo "<td>" . htmlspecialchars($schedule["machine"]) . "</td>";
              echo "<td>" . htmlspecialchars($schedule["time_slot"]) . "</td>";
              echo "</tr>";
          }
          ?>
          </tbody>
        </table>
      </div>
      <div class="row">
        <div class="col-lg-7">
          <div class="card mt-3">
            <div class="card-body">
              <h3 class="text-success">Reserve a Time</h3>
              <form action="save_laundry.php" method="post" class="needs-validation" novalidate>
                <div class="mb-3">
                  <label class="form-label" for="lname">Student name:</label>
                  <input class="form-control" id="lname" name="student_name" required minlength="3">
                  <div class="invalid-feedback">Enter your name.</div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="building">Choose a building:</label>
                  <select class="form-select" id="building" name="building" required>
                    <option value="">Select building</option>
                    <option>Building 1</option>
                    <option>Building 2</option>
                  </select>
                  <div class="invalid-feedback">Choose a building.</div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="machine">Machine number:</label>
                  <select class="form-select" id="machine" name="machine" required>
                    <option value="">Choose machine</option>
                    <option>Washer 1</option>
                    <option>Washer 2</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="ldate">Date:</label>
                  <input class="form-control" type="date" id="ldate" name="laundry_date" required>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="slot">Time slot:</label>
                  <select class="form-select" id="slot" name="time_slot" required>
                    <option value="">Choose time</option>
                    <option>9:00 AM</option>
                    <option>11:00 AM</option>
                    <option>1:00 PM</option>
                  </select>
                </div>
                <button class="btn btn-success">Request Laundry Slot</button>
                <button type="reset" class="btn btn-outline-secondary">Clear</button>
              </form>
            </div>
          </div>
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

