<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sakani - Nightly Check-in</title>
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
      <h2 class="text-success">Nightly Check-in</h2>
      <p>Submit your expected arrival details.</p>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <form id="checkinForm" action="save_checkin.php" method="post" class="needs-validation" novalidate onsubmit="return validateCheckinForm()">
                <div class="mb-3">
                  <label class="form-label" for="name">Student name:</label>
                  <input class="form-control" id="name" name="student_name" required minlength="3">
                  <div class="invalid-feedback">Enter your name.</div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="sid">Student ID:</label>
                  <input class="form-control" id="sid" name="id" required pattern="[0-9]{6,10}">
                  <div class="invalid-feedback">Enter 6 to 10 digits.</div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="room">Room number:</label>
                  <input class="form-control" id="room" name="student_room" required>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="date">Date:</label>
                  <input class="form-control" type="date" id="date" name="checkin_date" required>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="time">Expected arrival time:</label>
                  <input class="form-control" type="time" id="time" name="arrival_time" required>
                </div>
                <p class="text-success fw-bold">Will you arrive before 10:00 PM?</p>
                <div class="form-check">
                  <input class="form-check-input" type="radio" id="yes" name="before_ten" value="yes" required>
                  <label class="form-check-label" for="yes">Yes</label>
                </div>
                <div class="form-check mb-3">
                  <input class="form-check-input" type="radio" id="no" name="before_ten" value="no">
                  <label class="form-check-label" for="no">No</label>
                </div>
                <button class="btn btn-success">Submit Check-in</button>
                <button type="reset" class="btn btn-outline-secondary">Clear</button>
              </form>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <h3 class="text-success">Previous Check-ins</h3>
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead class="table-success">
                <tr>
                  <th>Date</th>
                  <th>Arrival Time</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>25 October 2026</td>
                  <td>8:15 PM</td>
                  <td>Recorded</td>
                </tr>
                <tr>
                  <td>24 October 2026</td>
                  <td>9:00 PM</td>
                  <td>Recorded</td>
                </tr>
              </tbody>
            </table>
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