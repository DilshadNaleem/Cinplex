<?php
// Include the database connection file
include 'connection.php';

// Function to sanitize input data
function sanitizeInput($data) {
    if ($data !== null) {
        return htmlspecialchars(strip_tags(trim($data)));
    } else {
        return "";
    }
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $movie = sanitizeInput($_POST["movie"]);
    $ticketPrice = sanitizeInput($_POST["ticketPrice"]);
    $bookingDate = sanitizeInput($_POST["bookingDate"]);
    $bookingTime = sanitizeInput($_POST["bookingTime"]);

    // Check if "selectedseat" is set in $_POST
    if (isset($_POST["selectedseat"])) {
        $selectedseat = sanitizeInput($_POST["selectedseat"]);

        // Check if any required field is empty
        if (empty($movie) || empty($ticketPrice) || empty($bookingDate) || empty($bookingTime) || empty($selectedseat)) {
            echo "<script>alert('Error: Please fill in all the required fields.');</script>";
        } else {
            // Check if the selected seat is not already booked for the given date and time
            $checkQuery = "SELECT * FROM buyticket WHERE movie='$movie' AND bookingDate='$bookingDate' AND bookingTime='$bookingTime' AND selectedseat='$selectedseat'";
            $result = mysqli_query($conn, $checkQuery);

            if (mysqli_num_rows($result) > 0) {
                echo "<script>alert('Error: Seat $selectedseat is already booked for $movie on $bookingDate at $bookingTime.');</script>";
            } else {
                // Perform database insertion (adjust the query based on your database structure)
                $query = "INSERT INTO buyticket (movie, ticketPrice, bookingDate, bookingTime, selectedseat) VALUES ('$movie', '$ticketPrice', '$bookingDate', '$bookingTime', '$selectedseat')";

                // Execute the query (replace $conn with your database connection variable)
                if (mysqli_query($conn, $query)) {
                    echo "<script>alert('Booking successful! Ticket booked for $movie on $bookingDate at $bookingTime. Seat: $selectedseat');</script>";
                } else {
                    echo "<script>alert('Error: " . $query . "\\n" . mysqli_error($conn) . "');</script>";
                }
            }
        }
    } else {
        // Handle the case when "selectedseat" is not set
        echo "<script>alert('Error: Selected seat not provided.');</script>";
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
