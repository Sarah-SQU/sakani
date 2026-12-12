<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sakani - Feedback Questionnaire</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

  
  <div class="container-fluid bg-success-subtle">
    <div class="row align-items-center">
      <div class="col-4 col-sm-3 col-lg-2 mt-3 mb-3">
        <img src="images/sakani_icon.PNG" alt="Sakani logo" class="img-fluid mx-auto d-block">
      </div>
      <div class="col-8 col-sm-9 col-lg-10 mt-3 mb-3">
        <h1 class="display-5 fw-bold text-success-emphasis mb-0">Sakani</h1>
        <p class="fst-italic text-success-emphasis mb-0">Your dorm, made simple</p>
      </div>
    </div>
  </div>

  
  <nav class="navbar navbar-expand-lg bg-success navbar-dark">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainMenu">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Services</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="checkin.php">Nightly Check-in</a></li>
              <li><a class="dropdown-item" href="study-rooms.php">Study Rooms</a></li>
              <li><a class="dropdown-item" href="laundry.php">Laundry</a></li>
              <li><a class="dropdown-item" href="bus.html">Bus Schedule</a></li>
              <li><a class="dropdown-item" href="room-change.php">Room Change</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="dashboard.html">Supervisor Dashboard</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link active" href="questionnaire.php">Feedback</a></li>
          <li class="nav-item"><a class="nav-link" href="calculate.html">Calculator</a></li>
          <li class="nav-item"><a class="nav-link" href="funpage.html">Fun Page</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ===== Main content ===== -->
  <div class="container mt-3 mb-3">
    <div class="row">
      <div class="col-lg-8 mx-auto">

        <h2 class="text-success">Feedback Questionnaire</h2>
        <p class="fs-5">Help us make Sakani better! Tell us what you think about our housing services.</p>

        
        <div class="card mt-3 mb-3">
          <div class="card-header bg-success text-white fw-bold">Your Feedback</div>
          <div class="card-body">

            
            <form name="feedbackForm" action="save_feedback.php" method="post"
                  onsubmit="return validateForm()" novalidate>

              <!-- 1)Full name -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="fullName" class="form-label">Full Name</label>
                  <input type="text" class="form-control" id="fullName" name="fullName"
                         placeholder="e.g. Sarah AlHinaai">
                  <div class="invalid-feedback">Enter your first and last name, using English letters only.</div>
                </div>

                <!-- 2)Student ID -->
                <div class="col-md-6 mb-3">
                  <label for="studentId" class="form-label">Student ID</label>
                  <input type="text" class="form-control" id="studentId" name="studentId"
                         placeholder="e.g. 143646">
                  <div class="invalid-feedback">Student ID must be exactly 6 digits.</div>
                </div>
              </div>

              <!-- 3)SQU email -->
              <div class="mb-3">
                <label for="email" class="form-label">SQU Student Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       placeholder="e.g. s143646@student.squ.edu.om">
                <div class="invalid-feedback">Use your SQU email: s + 6 digits + @student.squ.edu.om</div>
              </div>

              <!-- 4)Housing complex -->
              <div class="mb-3">
                <label for="complex" class="form-label">Housing Complex</label>
                <select class="form-select" id="complex" name="complex">
                  <option value="">-- Choose your complex --</option>
                  <option value="Housing Complex 1">Housing Complex 1</option>
                  <option value="Housing Complex 2">Housing Complex 2</option>
                  <option value="Housing Complex 3">Housing Complex 3</option>
                  <option value="Housing Complex 4">Housing Complex 4</option>
                  <option value="Housing Complex 5">Housing Complex 5</option>
                </select>
                <div class="invalid-feedback">Please choose your housing complex.</div>
              </div>

              <!-- 5)rating (radio buttons) -->
              <div class="mb-3">
                <p class="form-label mb-1">How do you rate Sakani overall?</p>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="rating" id="r1" value="Excellent">
                  <label class="form-check-label" for="r1">Excellent</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="rating" id="r2" value="Good">
                  <label class="form-check-label" for="r2">Good</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="rating" id="r3" value="Fair">
                  <label class="form-check-label" for="r3">Fair</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="rating" id="r4" value="Poor">
                  <label class="form-check-label" for="r4">Poor</label>
                </div>
              </div>

              <!-- 6)Services used (checkboxes) -->
              <div class="mb-3">
                <p class="form-label mb-1">Which services did you use?</p>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="services[]" id="s1" value="Check-in">
                  <label class="form-check-label" for="s1">Nightly Check-in</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="services[]" id="s2" value="Study Rooms">
                  <label class="form-check-label" for="s2">Study Room Booking</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="services[]" id="s3" value="Laundry">
                  <label class="form-check-label" for="s3">Laundry Booking</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="services[]" id="s4" value="Bus">
                  <label class="form-check-label" for="s4">Bus Schedule</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="services[]" id="s5" value="Room Change">
                  <label class="form-check-label" for="s5">Room Change</label>
                </div>
              </div>

              <!-- 7)Comments -->
              <div class="mb-3">
                <label for="comments" class="form-label">Comments and Suggestions (optional)</label>
                <textarea class="form-control" id="comments" name="comments" rows="4"
                          placeholder="Write your ideas here..."></textarea>
              </div>

              <button type="submit" class="btn btn-success">Send Feedback</button>
              <button type="reset" class="btn btn-outline-secondary">Clear</button>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- ===== Footer ===== -->
  <div class="container-fluid bg-success-subtle text-success-emphasis text-center">
    <div class="row">
      <div class="col mt-3 mb-3">
        <a href="about.html" class="text-success-emphasis">About Us</a> |
        <a href="contact.php" class="text-success-emphasis">Contact Us</a> |
        <a href="mailto:s143646@student.squ.edu.om" class="text-success-emphasis">s143646@student.squ.edu.om</a>
        <p class="mb-0">&copy; 2026 Sakani - Web Craft Team | Sultan Qaboos University</p>
      </div>
    </div>
  </div>

  <script>
    // ================= Questionnaire validation =================

    //colors the field
    function showResult(field, isCorrect) {
      if (isCorrect) {
        field.classList.remove("is-invalid");
        field.classList.add("is-valid");
      } else {
        field.classList.remove("is-valid");
        field.classList.add("is-invalid");
      }
    }

    //runs when the user presses Send
    function validateForm() {
      var allCorrect = true;   // becomes false as soon as one field is wrong

      //1)Full name
      var name = document.getElementById("fullName");
      var namePattern = /^[A-Za-z]+( [A-Za-z]+)+$/;
      if (name.value.trim().search(namePattern) == -1) {   // search() returns -1 when there is no match
        showResult(name, false);
        allCorrect = false;
      } else {
        showResult(name, true);
      }

      // 2)Student ID 
      var id = document.getElementById("studentId");
      var idPattern = /^\d{6}$/;
      if (id.value.search(idPattern) == -1) {
        showResult(id, false);
        allCorrect = false;
      } else {
        showResult(id, true);
      }

      // 3)SQU email
      var email = document.getElementById("email");
      var emailPattern = /^s\d{6}@student\.squ\.edu\.om$/i;
      if (email.value.trim().search(emailPattern) == -1) {
        showResult(email, false);
        allCorrect = false;
      } else {
        showResult(email, true);
      }

      //4) Housing complex
      var complex = document.getElementById("complex");
      if (complex.value == "") {
        showResult(complex, false);
        allCorrect = false;
      } else {
        showResult(complex, true);
      }

      // ---- Final result ----
      if (allCorrect) {
        alert("Thank you for your feedback! It helps us improve Sakani.");
      }
      return allCorrect;  
    }
  </script>

</body>
</html>
