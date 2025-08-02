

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
    <form method="post" action="update_seat.php">
        <div class="event-container">
            <label for="event">Event:</label>
            <select id="event" name="event_id">
                <?php
                    // Establish a database connection (replace with your database credentials)
                    $dbHost = "localhost";
                    $dbUser = "root";
                    $dbPassword = "";
                    $dbName = "event_db";
            
                    $conn = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
            
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
            
                    // Fetch events from the database
                    $sql = "SELECT id, event_name FROM events"; // Include event_id in the query
                    $result = $conn->query($sql);
            
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $event_id = $row["id"];
                            $event_name = $row["event_name"];
                            echo "<option value='$event_id'>$event_name</option>"; // Include event_id as a value
                        }
                    } else {
                        echo "<option value=''>No events found</option>";
                    }
            
                    // Close the database connection
                    $conn->close();
                    ?>
                
            </select>
        </div>

        </div>

<ul class="showcase">
    <li>
        <div class="seat"></div>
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
    <script>
        // Define the number of rows and seats per row
        const numRows = 10;
        const seatsPerRow = 25;

        // Get the container element
        const container = document.querySelector('.container');

        // Initialize a variable to store the selected event_id
        let selectedEventId = null;

        // Add an event listener to capture the selected event_id
        const eventSelect = document.getElementById('event');
        eventSelect.addEventListener('change', () => {
            selectedEventId = eventSelect.value;
        });

        // Loop through rows and seats to generate the seat elements
        for (let row = 1; row <= numRows; row++) {
            const seatRow = document.createElement('div');
            seatRow.classList.add('row');

            for (let seatNum = 1; seatNum <= seatsPerRow; seatNum++) {
                const seat = document.createElement('div');
                seat.classList.add('seat');
                seat.setAttribute('data-seat-id', `${(row - 1) * seatsPerRow + seatNum}`);
                seatRow.appendChild(seat);
            }

            container.appendChild(seatRow);
        }
    </script>

        <button type="submit" id="next-button">Next</button>
    </form>

    <!-- Include your JavaScript code to handle seat selection here -->
    <script>
    
   
    const seats = document.querySelectorAll('.seat');

seats.forEach(seat => {
    seat.addEventListener('click', () => {
        if (!seat.classList.contains('sold')) {
            seat.classList.toggle('selected');

            // Get the seat ID from your HTML structure (you may use data attributes)
            const seatId = seat.getAttribute('data-seat-id');

            // Add/remove a hidden input field in the form based on seat selection
            if (seat.classList.contains('selected')) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `selected_seats[]`;
                input.value = seatId;
                document.querySelector('form').appendChild(input);
            } else {
                const inputToRemove = document.querySelector(`input[name="selected_seats[]"][value="${seatId}"]`);
                if (inputToRemove) {
                    inputToRemove.remove();
                }
            }
        }
    });
});

   

   
    
</script>

</body>
</html>


