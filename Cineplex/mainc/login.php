<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'connection.php';

    $email = isset($_POST["username"]) ? $_POST["username"] : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if (!empty($email) && !empty($password)) {
        $email = mysqli_real_escape_string($conn, $email);

        $sql = "SELECT * FROM `userr` WHERE `email` = '$email'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['password'])) {
                // Password is correct
                if (password_needs_rehash($row['password'], PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    // Update $newHash in the database
                    $updateSql = "UPDATE `userr` SET `password` = '$newHash' WHERE `email` = '$email'";
                    mysqli_query($conn, $updateSql);
                }

                $userRole = $row['userRole'];
                $alertMessage = "Successfully logged in as $userRole";

                if ($userRole == 'staff') {
                    header("location: staffpage.html");
                   
                } elseif ($userRole == 'customer') {
                    header("location: home.html");
                 
                } else {
                    header("location: login.html");
                    
                }
            } else {
                // Login failed - incorrect password
                $error_message = "Invalid email or password";
            }
        } else {
            // Login failed - user not found
            $error_message = "Invalid email or password";
        }
    } else {
        // Handle empty username or password
        $error_message = "Please enter both email and password";
    }

    // Display error message
    echo "<script type='text/javascript'>alert('$error_message');</script>";

    // Close the database connection
    mysqli_close($conn);
}
?>
