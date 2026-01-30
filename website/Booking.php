<?php 
include "config.php";
session_start();
//نتحقق اذا مر المسخدم بصفحة التسجيل اولا
if(!isset($_SESSION['customer_id'])){
  header("Location:index.php");
  exit();
}
$event_id=$_SESSION['event_id'];
$customer_id=$_SESSION['customer_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Booking</title>

  <!-- Bootstrap CSS (Local) -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>

<body >
  <nav class="navbar navbar-expand-lg   custom-navbar  ">
  <div class="container">
    <a class="navbar-brand" href="index.html">Floria</a>
  </div>
<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
</nav>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow">
        <div class="card-body">

          <h3 class="text-center mb-4" id="book-h3">Book Your Event</h3>

          <form id="reservationForm" method="post" action="book.php"  >

            <!-- Event ID (Hidden) -->
            <input type="hidden" name="event_id" id="event_id_id" value="<?php echo $event_id;?>">
              <!-- Customer ID (Hidden) -->
            <input type="hidden" name="customer_id" id="customer_id" value="<?php echo $customer_id;?>">
             
          
            <!-- Event Date -->
            <div class="mb-3">
              <label class="form-label">Event Date</label>
              <input type="date" class="form-control" name="event_date">
            </div>
            <!--event_time-->
            <div class="mb-3">
              <label class="form-label">Event Time</label>
              <input type="Time" class="form-control" name="event_time" min="07:00" max="23:59">
            </div>

            <!-- Guests -->
            <div class="mb-3">
              <label class="form-label">Number of Guests</label>
              <input type="number" class="form-control" name="guests" placeholder="Number of guests">
            </div>
             
            <!-- Notes -->
            <div class="mb-3">
              <label class="form-label">Notes</label>
              <textarea class="form-control" name="notes" rows="3" placeholder="Additional notes (optional)"></textarea>
            </div>
           
            
            

            <!-- Submit Button -->
            <div class="d-grid">
              <button type="submit" class="btn btn-style" name="confirm">
                Confirm Booking
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- Bootstrap JS (Local) -->
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/book_val.js"></script>

</body>
</html>