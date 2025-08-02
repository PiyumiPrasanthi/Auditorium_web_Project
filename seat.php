<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="seat.css">
    <title>Online Seat Booking</title>
</head>
<body>
<?php
    include "db_connection.php";

    // Get the event ID from the URL parameter
    $event_id = isset($_GET['event_id']) ? $_GET['event_id'] : null;

    // Fetch seat data based on the event ID from your database
    $seatData = array(); // Initialize an empty array

    if (!empty($event_id)) {
        // Replace this with your database query to fetch seat data
        $sql = "SELECT seat_number, is_available FROM seats WHERE event_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $event_id);

        if ($stmt->execute()) {
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                $seatData[] = $row;
            }
        }
    }
?>

<div class="event-container">
    <label>Event:</label>
    <div class="event-container">
        <?php
        if (!empty($event_id) && !empty($seatData)) {
            // Get the event name based on event_id
            $sql = "SELECT event_name FROM events WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $event_id);

            if ($stmt->execute()) {
                $stmt->bind_result($event_name);
                $stmt->fetch();
                echo "<p>Event: $event_name</p>";
            }
        }
        ?>
    </div>
</div>

<ul class="showcase">
    <li>
        <div class="seat available"></div>
        <small>Available</small>
    </li>
    <li>
        <div class="seat selected"></div>
        <small>Selected</small>
    </li>
    <li>
        <div class="seat sold"></div>
        <small>Sold</small>
    </li>
</ul>

<div class="container">
    <div class="screen"></div>
    <form id="booking-form" action="payment_processing.php" method="post">
        <!-- Hidden input fields to store selected seats and event ID -->
        <input type="hidden" name="selected_seats" id="selected-seats" value="">
        <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
        <div class="row">
            <?php
            $rowCount = 0;
            foreach ($seatData as $seat) {
                $seatNumber = $seat['seat_number'];
                $isAvailable = $seat['is_available'];
                $seatClass = $isAvailable ? 'seat available' : 'seat sold';
                echo '<div class="' . $seatClass . '" data-seat-id="' . $seatNumber . '"></div>';
                $rowCount++;
                if ($rowCount % 10 == 0) {
                    // Start a new row after every 10 seats
                    echo '</div><div class="row">';
                }
            }
            ?>
        </div>
        <!-- Add a button to submit the form -->
        <button type="submit" id="next-button">Next</button>
    </form>
</div>

<script>
    const seats = document.querySelectorAll('.seat');
    const selectedSeats = [];

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            if (!seat.classList.contains('sold')) {
                seat.classList.toggle('selected');

                // Get the seat ID from your HTML structure (you may use data attributes)
                const seatId = seat.getAttribute('data-seat-id');

                if (seat.classList.contains('selected')) {
                    // Add the selected seat to the array
                    selectedSeats.push(seatId);
                } else {
                    // Remove the unselected seat from the array
                    const index = selectedSeats.indexOf(seatId);
                    if (index !== -1) {
                        selectedSeats.splice(index, 1);
                    }
                }

                // Update the hidden input field with selected seat IDs
                document.getElementById('selected-seats').value = selectedSeats.join(',');
            }
        });
    });
</script>
</body>
</html>
