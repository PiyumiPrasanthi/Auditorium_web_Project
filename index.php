<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css"> 
    <title>Pandith Amaradewa Auditorium</title>
    <?php
    include_once "header.php";  
    ?>
</head>
<body>
<div class="slider">
    <div class="geeks">
    <h1>Pandith W.D.Amaradewa Auditorium<h1></div>
        <div class="images">
            <input type="radio" name="slide" id="img1" checked>
            <input type="radio" name="slide" id="img2">
            <input type="radio" name="slide" id="img3">
            <input type="radio" name="slide" id="img4">

            <img src="images/3.jpeg" class="m1" alt="img1">
            <img src="images/5.jpeg" class="m2" alt="img2">
            <img src="images/7.jpeg" class="m3" alt="img3">
            <img src="images/2.jpg" class="m4" alt="img4">
        </div>
        <div class="dots">
            <label for="img1"></label>
            <label for="img2"></label>
            <label for="img3"></label>
            <label for="img4"></label>
        </div>
    </div>
<div class="we-have">
    <h1>What we have</h1>
    <h2>Seats</h2>
    <p>There are 1000 seats in the auditorium</p>
    <h2>Sound</h2>
    <p>Sound_Good sound controling system</p>
    <h2>AC</h2>
    <p>It is fully air condition</p>
    <h2>Light</h2>
    <p>There is a colourful modern lighting system in the auditorium</p>
</div>
<style>
.we-have{
    color: white;
    margin-top:50px;
    display: flex;
    flex-direction: column;
    text-align: center;
    text-transform: uppercase;
    gap:20px;
}

        .geeks {
            width: 20%;
            top: 40%;
            position: absolute;
            left: 40%;
            border-bottom: 10px solid white;
            overflow: hidden;
            animation: animate 5s linear forwards infinite;
        }
 
        .geeks h1 {
            color: white;
        }
 
        @keyframes animate {
            0% {
                width: 0px;
                height: 0px;
            }
            30% {
                width: 50px;
                height: 0px;
            }
            60% {
                width: 50px;
                height: 80px;
            }
        }
    
</style>

<!--location -->
<div class="location">
     
     <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.007127046488!2d80.01686097418904!3d7.464461711515704!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2d98549279121%3A0x961f42672ca71364!2sPandith%20W.%20D.%20Amaradewa%20Auditorium!5e0!3m2!1sen!2slk!4v1683560420840!5m2!1sen!2slk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  
<?php
    include_once "footer.php";  
?>

    
</body>
</html>