<?php
include("php/result_page.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Read the values sent from calculate.html
    $price = doubleval($_POST["service"]);
    $loads = intval($_POST["loads"]);

    // Selection: find the service name from its price
    if ($price == 0.5) {
        $service = "Washing";
    } elseif ($price == 0.3) {
        $service = "Drying";
    } elseif ($price == 0.7) {
        $service = "Washing and drying";
    } else {
        $service = "";
    }

    // Check the input: a service must be chosen and loads must be from 1 to 20
    if ($service == "" || $loads < 1 || $loads > 20) {
        showResult("Error", "Choose a service and enter a whole number from 1 to 20.", "calculate.html");
    } else {
        $total = $price * $loads;
        $discount = 0;
        // 10% discount for 5 loads or more
        if ($loads >= 5) {
            $discount = $total * 0.10;
        }
        $finalCost = $total - $discount;

        // Display the result in a table (round keeps 3 decimals)
        $data = array("Service" => $service,
                      "Price per Load" => round($price, 3) . " OMR",
                      "Number of Loads" => $loads,
                      "Cost Before Discount" => round($total, 3) . " OMR",
                      "Discount" => round($discount, 3) . " OMR",
                      "Final Cost" => round($finalCost, 3) . " OMR");
        showResult("Laundry Cost", "This is the estimated cost of your laundry:", "calculate.html", $data);
    }
}
?>
