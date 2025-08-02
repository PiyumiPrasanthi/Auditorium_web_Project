<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ticket.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Ticket</title>
    <?php
    include_once "header.php"; // Include your database connection script
    $host = 'localhost';
    $dbname = 'event_db';
    $username = 'root';
    $password = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Fetch all event information from the database
        $stmt = $pdo->prepare("SELECT id,event_name, description, banner,schedule,amount FROM events");
        $stmt->execute();
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch event details
        
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    ?>
</head>
<body>
<div class="desktop">
   <img class="rectangle" src="images/14.jpg" id="1:5"/>
   <p class="tickets" id="1:9">Get Tickets</p>
</div>
<div class="sec1" id="1:2">
    <p class="eventstext">Events</p>
    <div class="line"></div>
    <div class="Carts">
        <?php foreach ($events as $event) { ?>
            <div class="EventCart">
                <div class="Eventphoto">
                    <img class="E1" src="Admin/assets/uploads/<?php echo $event['banner']; ?>"/>
                </div>
                <div class="Eventdes">
                    <div class="Eventdetails">
                        <div class="text">
                            <div class="cardbe">Event Name : <?php echo $event['event_name']; ?></div><br>
                            <div class="cardbe"><i class="fa fa-calendar"></i> : <?php echo $event['schedule']; ?></div>
                            <br>
                            <div class="cardbe">RS. <?php echo $event['amount']; ?></div><br>
                            <p><?php echo $event['description']; ?></p>
                        </div>
                    </div>
                    <div class="Eventbutton">
                        <!-- Add event to the cart automatically -->
                        <a href="seat.php?event_id=<?php echo isset($event['id']) ? $event['id'] : ''; ?>">
                        <button class="btn btn-sm btn-outline-danger delete_event" type="button" data-id="">Buy Ticket</button>
                        </a>

                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<style>
    .text{
        color: black;
        font-weight: 400;
        font-size: 20px;
        text-align: justify;
        margin: 10px;
    }
    .Carts{
        display: flex;
        flex-direction: column;
        width: 100%;
        height: auto;
        gap: 50px;
    }
    .cardbe{
        font-weight: 400; 
        color: white;
    }
</style>
</body>
</html>
