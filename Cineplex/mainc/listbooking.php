<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Retrieve data from database</title>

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
    }

    form {
      width: 60%;
      margin: 50px auto;
      padding: 20px;
      background: linear-gradient(to right, rgb(0, 5, 0), rgb(170, 49, 12));
      border-radius: 65px; /* Border radius of 120px */
  
    }

    table {
      border-collapse: collapse;
      
      width: 100%;
      color: white;
      background: linear-gradient(to right, rgb(0, 5, 0), rgb(170, 49, 12)); /* Set the table background to transparent */
      font-family: 'Poppins', sans-serif;
    }

    th,
    td {
      padding: 5px;
      text-align: left;
      border-bottom: 1px solid #ddd;
      text-align:center;
    }

    th {
      background: red;
      color: black;
      font-family: 'Poppins', sans-serif;
      border-radius: 120px; 
      text-align:center;
      
    }
  </style>
</head>

<body>

  <form>
    <table border="0">
      <tr>
        <th>Movie name</th>
        <th>Ticket Price (LKR)</th>
        <th>Booking Date</th>
        <th>Booking Time</th>
        <th>Selected Seat</th>
      </tr>

      <?php
      include 'connection.php';
      $sql = "SELECT * FROM buyticket";
      $result = mysqli_query($conn, $sql);

      while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . $row['movie'] . "</td>";
        echo "<td>" . $row['ticketPrice'] . "</td>";
        echo "<td>" . $row['bookingDate'] . "</td>";
        echo "<td>" . $row['bookingTime'] . "</td>";
        echo "<td>" . $row['selectedseat'] . "</td>";
        echo "</tr>";
      }

      echo "</table>";

      mysqli_close($conn);
      ?>
  </form>

</body>

</html>
