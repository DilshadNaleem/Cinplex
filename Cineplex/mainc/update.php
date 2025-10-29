<?php
if(isset($_POST['update'])){ 
    include('connection.php');
    
    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $email     = $_POST['email'];
    $userRole  = $_POST['userRole']; 

    $sql = "UPDATE userr SET firstname='$firstname', lastname='$lastname', email='$email', userRole='$userRole'
            WHERE firstname ='$firstname'"; // Assuming fname is the column to match for updating

    $result = mysqli_query($conn, $sql);

    // If successfully updated.
    if($result){     
        echo "<script>alert('Hello ".$firstname." your details are successfully updated');</script>";
       
        echo "<BR>";
    }
} else {
    echo "ERROR";
}
?>
