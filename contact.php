<?php
  include_once "header.php";
 
?>
    





<!-- contact form   -->
<section class="contact_us">
  <div class="col1">
    <div class="contact_call">
        <div class="home"><span class="ico"><ion-icon name="location"></ion-icon></span></div>
          <di class="address"><h3>W.D.Amaradewa Auditorium<br>Faculty of    Applied Sciences<br>Wayamba University of Sri Lanka<br> Kuliyaplitiya Premises</h3></di>
    </div>
        <div class="cal">
           <div class="calls"><span class="ico"><ion-icon name="call"></ion-icon></span></div>
           <div class="number"><p>+94372281151</p></div>
        </div>
        <div class="mail">
           <div class="mails"><span class="ico"><ion-icon name="mail"></ion-icon></span></div>
           <divclass="email"></divclass><p><a href="#">diamondsback375@gmail.com</a></p></div>
        </div>
  </div>
  <div class="col2">
    <form action="">
      <input type="text"   placeholder="Enter your name"  required>
      <input type="email"  placeholder="Enter mail address" required>
      <input type="text"   placeholder="Enter your subject" required>
      <textarea rows="8"   placeholder="Message" required></textarea>
      <button  type="submit"  class="btn">Send Message</button>
    </form>

  </div>

  

</section>
<style>
/* contact us */
.contact_us{
    width: 80%;
    margin: auto;
    display: flex;
    flex-direction: row;
    gap: 200px;
}
.contact_cal1{
    flex-basis: 48%;
    margin-bottom: 30px;
    flex-direction:row;
    align-items:center;
    
}
.contact_call{
    flex-direction:row;
    display: flex;
    margin-left: 100px;
    margin-bottom: 40px;
    gap:20px;
}
.cal{
    flex-direction:row;
    display: flex;
    margin-left: 100px;
    margin-bottom: 40px;
    gap:20px;
}
.mail{
    flex-direction:row;
    display: flex;
    margin-left: 100px;
    margin-bottom: 40px;
    gap:20px;
}
.ico{
    color:#233350;
    
}
.col2 input,.col2 textarea{
    width: 200%;
    padding: 15px;
    display: flex;
    flex-direction: column;
    margin-bottom: 17px;
    outline: none;
    border: 1px solid #162038;
}
</style>

