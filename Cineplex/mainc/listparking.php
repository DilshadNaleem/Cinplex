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
      border-radius: 120px; /* Border radius of 120px */
      text-align:center;
      
    }
  </style>
</head>

<body>

  <form>
    <table border="0">
      <tr>
        <th>Parking Id</th>
        <th>Date</th>
        <th>Parking Duration</th>
        <th>Parking Slot</th>
        <th>Car No</th>
      </tr>

      <?php
      include 'connection.php';
      $sql = "SELECT * FROM parking_bookings";
      $result = mysqli_query($conn, $sql);

      while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['date'] . "</td>";
        echo "<td>" . $row['duration'] . "</td>";
        echo "<td>" . $row['slot'] . "</td>";
        echo "<td>" . $row['car_no'] . "</td>";
        echo "</tr>";
      }

      echo "</table>";

      mysqli_close($conn);
      ?>
  </form>

</body>

</html>
