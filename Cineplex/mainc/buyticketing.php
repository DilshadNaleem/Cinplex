<?php
include 'connection.php';

$sql = "SELECT title, price FROM movies";
$result = $conn->query($sql);

$movieData = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $movieData[$row['title']] = [
            'price' => $row['price'],
            'availableSeats' => 30,
            'bookedSlots' => []
        ];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Ticket Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, rgb(0, 5, 0), rgb(170, 49, 12));
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            margin-right: 5%;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        #movieFormContainer {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 38px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            align-items: center;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        select,
        input {
            width: calc(100% - 16px);
            padding: 8px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            font-size: 15px;
            background-color: red;
            color: #fff;
            padding: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 8px;
        }

        button:hover {
            background-color: #244e7a;
        }

        .button-group {
            display: flex;
            justify-content: center;
        }
    </style>
</head>

<body>
    <form id="movieForm" action="ticketing.php" method="post">
        <div id="movieFormContainer">
            <h2>Movie Ticket Booking</h2>
            <label for="movie">Select Movie:</label>
            <select id="movie" name="movie" required>
                <option value="" disabled selected>Select a Movie</option>
                <?php foreach ($movieData as $title => $data): ?>
                    <option value="<?php echo $title; ?>"><?php echo $title; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="ticketPrice">Ticket Price:</label>
            <input type="text" id="ticketPrice" name="ticketPrice" readonly>

            <label for="bookingDate">Booking Date:</label>
            <input type="date" id="bookingDate" name="bookingDate" required>

            <label for="bookingTime">Booking Time:</label>
            <select id="bookingTime" name="bookingTime" required>
                <option value="08:00 AM">8:00 AM</option>
                <option value="1:00 PM">1:00 PM</option>
                <option value="04:00 PM">4:00 PM</option>
                <option value="11:00 PM">11:00 PM</option>
            </select>

            <label for="selectedseat">Select the seat number:</label>
            <select id="selectedseat" name="selectedseat" required></select>

            <button type="button" onclick="calculateTicketPrice()">Calculate Ticket Price</button>
            <button type="submit">Book Now</button>
        </div>
    </form>

    <script>
        var moviePrices = <?php echo json_encode($movieData); ?>;
    
        function calculateTicketPrice() {
            var movieSelect = document.getElementById('movie');
            var ticketPriceInput = document.getElementById('ticketPrice');
            var selectedSeatSelect = document.getElementById('selectedseat');
    
            var movie = movieSelect.value;
    
            selectedSeatSelect.innerHTML = "";
    
            if (moviePrices.hasOwnProperty(movie)) {
                ticketPriceInput.value = moviePrices[movie].price;
    
                for (var i = 1; i <= moviePrices[movie].availableSeats; i++) {
                    var option = document.createElement('option');
                    option.value = i;
                    option.text = i;
                    selectedSeatSelect.add(option);
                }
            } else {
                ticketPriceInput.value = '';
            }
        }
    </script>
</body>

</html>
