<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = isset($_POST['firstname']) ? mysqli_real_escape_string($conn, $_POST['firstname']) : '';
    $lastname = isset($_POST['lastname']) ? mysqli_real_escape_string($conn, $_POST['lastname']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $password = isset($_POST['register-password']) ? mysqli_real_escape_string($conn, $_POST['register-password']) : '';
    $userRole = isset($_POST['userRole']) ? mysqli_real_escape_string($conn, $_POST['userRole']) : NULL;

    // Check for empty fields
    if (empty($firstname) || empty($lastname) || empty($email) || empty($password) || is_null($userRole)) {
        echo "<script>alert('Please fill all the blanks!');</script>";
    } else {
        // Use password_hash() to hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Proceed with registration if all fields are filled
        $query = "INSERT INTO userr (firstname, lastname, email, password, userRole) VALUES ('$firstname', '$lastname', '$email', '$hashedPassword', '$userRole')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Registration successful
            echo "Registration successful!";
            echo "<script>alert('Registration successful!');</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    mysqli_close($conn);
} else {
    exit();
}
?>
