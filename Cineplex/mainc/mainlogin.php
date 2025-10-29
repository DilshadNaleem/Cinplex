<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'connection.php';

    $email = isset($_POST["username"]) ? $_POST["username"] : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if (!empty($email) && !empty($password)) {
        $email = mysqli_real_escape_string($conn, $email);

        // Use prepared statements to avoid SQL injection
        $stmt = mysqli_prepare($conn, "SELECT * FROM `userr` WHERE `email` = ? AND `password` = ?");
        mysqli_stmt_bind_param($stmt, "ss", $email, $password);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) == 1) {
            // Login successful
            $row = mysqli_fetch_assoc($result);
            $userRole = $row['userRole'];

            // Redirect based on user role
            if ($userRole == 'staff') {
                header("location: customerpage.html");
            } elseif ($userRole == 'customer') {
                header("location: home.html");
            } else {
                // Handle other user roles or redirect to a default page
                header("location: mainlogin.html");
            }

            exit();
        } else {
            // Login failed
            $error_message = "Invalid email or password";
        }
    } else {
        // Handle empty username or password
        $error_message = "Please enter both email and password";
    }

    // Display error message
    echo "<script type='text/javascript'>alert('$error_message');</script>";

    // Close the prepared statement
    mysqli_stmt_close($stmt);
}

// Close the database connection
mysqli_close($conn);
?>
