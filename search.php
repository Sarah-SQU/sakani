<?php
include("db_connect.php");
include("php/result_page.php");
$searchWord = "";
$results = false;
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["keyword"])) {
    $searchWord = test_input($_GET["keyword"]);
    // SELECT query with LIKE to find matching rooms
    $sql = "SELECT * FROM available_rooms WHERE building LIKE '%$searchWord%'
            OR room_number LIKE '%$searchWord%' OR status LIKE '%$searchWord%'";
    $results = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sakani - Search Rooms</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5">
<h1 class="text-success">Search Available Rooms</h1>
<p>Search by building, room number, or room status.</p>
<form method="get" action="search.php" class="card card-body mb-4">
<label class="form-label" for="keyword">Search word:</label>
<input class="form-control mb-3" id="keyword" name="keyword" value="<?php echo $searchWord; ?>" required>
<button class="btn btn-success" type="submit">Search</button>
</form>
<?php
if ($results !== false) {
    echo "<h2 class='h4'>Search Results</h2>";
    if (mysqli_num_rows($results) > 0) {
        echo "<div class='table-responsive'><table class='table table-bordered table-striped'>";
        echo "<tr><th>Building</th><th>Room</th><th>Free Places</th><th>Status</th></tr>";
        while ($row = mysqli_fetch_assoc($results)) {
            echo "<tr><td>" . htmlspecialchars($row["building"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["room_number"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["free_places"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["status"]) . "</td></tr>";
        }
        echo "</table></div>";
    } else {
        echo "<p class='alert alert-warning'>No matching rooms were found.</p>";
    }
}
mysqli_close($conn);
?>
<a class="btn btn-outline-success" href="room-change.php">Back to Room Change</a>
</div></body></html>
