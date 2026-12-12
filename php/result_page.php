<?php
// Cleans a value that comes from a form (test_input from the Week 9 slides)
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Shows a result page. The submitted data is displayed in an XHTML table.
// $data is an associative array: field name => value
function showResult($title, $message, $link, $data = array()) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Sakani - $title</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head><body class='bg-light'><div class='container py-5'>";
    echo "<div class='card shadow-sm'><div class='card-body'>";
    echo "<h2 class='text-success'>$title</h2>";
    echo "<p>$message</p>";
    if (count($data) > 0) {
        echo "<table class='table table-bordered table-striped'>";
        echo "<tr class='table-success'><th>Field</th><th>Value</th></tr>";
        foreach ($data as $field => $value) {
            echo "<tr><td>$field</td><td>$value</td></tr>";
        }
        echo "</table>";
    }
    echo "<a class='btn btn-success' href='$link'>Back to Sakani</a>";
    echo "</div></div></div></body></html>";
}
?>
