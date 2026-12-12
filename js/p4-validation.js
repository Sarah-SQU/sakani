// This file contains the two JavaScript validation functions required in Part 4.
// The functions check the form values before the browser sends them to PHP.

function validateCheckinForm() {
    var studentName = document.getElementById("name");
    var studentId = document.getElementById("sid");
    var room = document.getElementById("room");
    var checkinDate = document.getElementById("date");
    var arrivalTime = document.getElementById("time");
    var beforeTen = document.getElementsByName("before_ten");
    var namePattern = /^[A-Za-z ]{3,40}$/;
    var idPattern = /^[0-9]{6,10}$/;

    if (studentName.value.search(namePattern) == -1) {
        alert("Enter a name using English letters (at least 3 characters).");
        studentName.focus();
        studentName.select();
        return false;
    }
    if (studentId.value.search(idPattern) == -1) {
        alert("Student ID must contain 6 to 10 digits.");
        studentId.focus();
        studentId.select();
        return false;
    }
    if (room.value == "") {
        alert("Please enter your room number.");
        room.focus();
        return false;
    }
    if (checkinDate.value == "") {
        alert("Please select the check-in date.");
        checkinDate.focus();
        return false;
    }
    if (arrivalTime.value == "") {
        alert("Please select your arrival time.");
        arrivalTime.focus();
        return false;
    }
    var selected = false;
    for (var i = 0; i < beforeTen.length; i++) {
        if (beforeTen[i].checked) selected = true;
    }
    if (!selected) {
        alert("Please select whether you will arrive before 10 PM.");
        beforeTen[0].focus();
        return false;
    }
    return true;
}

function validateRoomChangeForm() {
    var studentName = document.getElementById("rcname");
    var currentRoom = document.getElementById("current-room");
    var requestedRoom = document.getElementById("new-room");
    var reason = document.getElementById("reason");
    var urgent = document.getElementsByName("urgent");
    var namePattern = /^[A-Za-z ]{3,40}$/;
    var roomPattern = /^[0-9]{3,4}$/;

    if (studentName.value.search(namePattern) == -1) {
        alert("Enter your name using English letters.");
        studentName.focus();
        studentName.select();
        return false;
    }
    if (currentRoom.value.search(roomPattern) == -1) {
        alert("Enter a valid current room number (3 or 4 digits).");
        currentRoom.focus();
        currentRoom.select();
        return false;
    }
    if (requestedRoom.selectedIndex < 1) {
        alert("Please choose the requested room.");
        requestedRoom.focus();
        return false;
    }
    if (reason.value.length < 10) {
        alert("Please write at least 10 characters for the reason.");
        reason.focus();
        reason.select();
        return false;
    }
    var selected = false;
    for (var i = 0; i < urgent.length; i++) {
        if (urgent[i].checked) selected = true;
    }
    if (!selected) {
        alert("Please choose Yes or No for the urgent request.");
        urgent[0].focus();
        return false;
    }
    return true;
}

// Validates the Study Room Booking form (the form with the most fields)
function validateStudyBookingForm() {
    var studentName = document.getElementById("booking-name");
    var room = document.getElementById("booking-room");
    var bookingDate = document.getElementById("study-date");
    var startTime = document.getElementById("start-time");
    var duration = document.getElementsByName("study_time");
    var students = document.getElementById("students");
    var namePattern = /^[A-Za-z ]{3,40}$/;
    var studentsPattern = /^[0-9]+$/;

    // Required field + regular expression
    if (studentName.value.search(namePattern) == -1) {
        alert("Enter your name using English letters (3 to 40 characters).");
        studentName.focus();
        studentName.select();
        return false;
    }
    // Required selection
    if (room.selectedIndex < 1) {
        alert("Please choose a study room.");
        room.focus();
        return false;
    }
    // Logical check: the booking date cannot be in the past
    if (bookingDate.value == "") {
        alert("Please select the booking date.");
        bookingDate.focus();
        return false;
    }
    var today = new Date();
    today.setHours(0, 0, 0, 0);
    var chosenDate = new Date(bookingDate.value);
    chosenDate.setHours(0, 0, 0, 0);
    if (chosenDate < today) {
        alert("The booking date cannot be in the past.");
        bookingDate.focus();
        return false;
    }
    // Range check: study rooms are open from 08:00 to 22:00
    if (startTime.value == "" || startTime.value < "08:00" || startTime.value > "22:00") {
        alert("Choose a start time between 08:00 AM and 10:00 PM.");
        startTime.focus();
        return false;
    }
    // Radio button check
    var selected = false;
    for (var i = 0; i < duration.length; i++) {
        if (duration[i].checked) selected = true;
    }
    if (!selected) {
        alert("Please choose the session duration.");
        duration[0].focus();
        return false;
    }
    // Number pattern + range check: 1 to 6 students
    if (students.value.search(studentsPattern) == -1 || students.value < 1 || students.value > 6) {
        alert("Number of students must be a whole number from 1 to 6.");
        students.focus();
        students.select();
        return false;
    }
    return true;
}
