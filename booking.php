<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auditorium Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body>
<?php
  include_once "header.php";
  include "db_connection.php";

  $query = "SELECT schedule FROM events";
  $result = mysqli_query($conn, $query);
  
  $specialDates = [];
  
  if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          $specialDates[] = $row['schedule'];
      }
  }
  
  // Encode the special dates array to JSON format
  $specialDatesStr = json_encode($specialDates);
  

?>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .image-column {
        flex: 1;
        padding: 20px;
    }

    .image-column img {
        max-width: 100%;
        height: auto;
    }

    .form-column {
        flex: 1;
        padding: 20px;
    }

    .banner h1 {
        color: #333;
        font-size: 24px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }

    .form-group textarea {
        resize: vertical;
    }

    .btn-block {
        text-align: center;
    }

    button {
        padding: 12px 20px;
        background: #0087cc;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
    }

    button:hover {
        background: #6eb8dd;
    }
    .special-date {
  background-color: yellow; /* Change the background color to your desired color */
  color: black; /* Change the text color */
}

</style>

<div class="container">
    <div class="image-column">
        <img src="images/13.jpg" alt="Auditorium Image">
    </div>
    <div class="form-column">
        <form action="process_form.php" method="post">
            <div class="banner">
                <h1>Auditorium Booking Request</h1>
            </div>
            <div class="form-group">
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="Firstname" placeholder="First" required  autocomplete="off">
            </div>
            <div class="form-group">
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="Lastname" placeholder="Last" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="Email" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" placeholder="### ### ####" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="eventdate">Event Date</label>
                <input type="text" id="eventdate" name="Edate" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="starttime">Start Time</label>
                <input type="time" id="starttime" name="Stime" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="endtime">End Time</label>
                <input type="time" id="endtime" name="Etime" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="notes">Additional Notes</label>
                <textarea id="notes" rows="3" name="discrip" required autocomplete="off"></textarea>
            </div>
            <div class="btn-block">
                <button type="submit" name="send">Submit</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    const specialDates = JSON.parse('<?php echo $specialDatesStr; ?>').map(dateString => new Date(dateString));

    flatpickr("#eventdate", {
        enableTime: false,
        dateFormat: "Y-m-d",
        minDate: "today",
        disable: specialDates,
        onDayCreate: function (dObj, dStr, fp, dayElem) {
            
            dayElem.classList.add("special-date");
        
    }
    });
</script>


</script>

</body>
</html>
