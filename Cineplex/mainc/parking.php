<?php

include 'connection.php';

// Function to sanitize input data
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $date = sanitizeInput($_POST["date"]);
    $duration = sanitizeInput($_POST["duration"]);
    $selectedSlot = sanitizeInput($_POST["slot"]);
    $carNo = sanitizeInput($_POST["carNo"]);

    // Check if any required field is empty
    if (empty($date) || empty($duration) || empty($selectedSlot) || empty($carNo)) {
        echo "<script>alert('Error: Please fill in all the required fields.');</script>";
    } else {
        // Check the availability of the selected slot (you may need to adjust this part)
        $query = "SELECT * FROM parking_bookings WHERE slot = $selectedSlot AND date = '$date'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 0) {
            // Slot is available, insert into the database
            $sql = "INSERT INTO parking_bookings (date, duration, slot, car_no) VALUES ('$date', $duration, $selectedSlot, '$carNo')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Booking successful! Parking booked for $duration hours on $date.');</script>";
                header("location: successful.html");
            } else {
                echo "<script>alert('Error: " . $sql . "\\n" . mysqli_error($conn) . "');</script>";
               
            }
        } else {
            // Slot is not available
            echo "<script>alert('Error: Slot $selectedSlot is  already booked for $duration hours on $date. try another slot');</script>";
            
        }
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    echo "Form not submitted.";
}
?>
