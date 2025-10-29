<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Page Title</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: url("a.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
            color: white;
        }

        form {
            font-size:17px;
            width: 40%;
            margin: 70px ;
            margin-left:-18%;
            padding: 20px;
            background: linear-gradient(to right, rgba(128, 0, 0, 0.8), rgba(0, 0, 0, 0.8));
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        form p {
            margin: 10px 0;
        }

        input[type="text"] {
            font-size:15px;
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        th {
          
            color: black;
            font-family: 'Poppins', sans-serif;
            border-radius: 10px;
            padding: 10px;
        }

        
        .btn {
    background-color: rgb(182, 32, 32);
    color: white;
    padding: 15px 30px; /* Increase padding to make the button larger */
    border: none;
    font-size:15px;
    font-weight:bold;
    cursor: pointer;
    transition: background-color 0.3s, color 0.3s;
    margin-left: 6px;
    margin-right: 3px; /* Adjust the margin-right value to decrease the gap */
    border-radius: 25px; /* Increase border-radius for rounded corners */
}

.btn:hover {
    color: white;
    background-color: green;
}
        
    </style>
</head>

<body>

    <?php
    if (isset($_POST['submit'])) {
        include('connection.php');

        $search = $_POST['name'];

        $sql = 'SELECT * FROM userr WHERE email = "' . $search . '"';

        $result = mysqli_query($conn, $sql) or die("Couldn't execute query. " . mysqli_error($conn));

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_array($result);
    ?>
         <form name="updateForm" method="POST" action="update.php">
    <p>User First Name:
        <input type="text" name="firstname" readonly value="<?= $row['firstname'] ?>" />
    </p>
    <p>User Last Name:
        <input type="text" name="lastname" value="<?= $row['lastname'] ?>" />
    </p>
    <p>User Email:
        <input type="text" name="email" value="<?= $row['email'] ?>" />
    </p>
    <p>User Type:
        <input type="text" name="userRole" value="<?= $row['userRole'] ?>" />
    </p>

    <input type="hidden" name="name" value="<?= $search; ?>" />

    <button type="submit" class="btn" name="update">Update</button>



    <?php
        } else {
            echo " No results found ";
        }
    } else {
        header("Location: customerpage.html");
    }
    ?>

</body>

</html>






























   
