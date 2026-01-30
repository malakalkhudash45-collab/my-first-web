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

          <h3 class="text-center mb-4" id="book-h3">Sign in</h3>

          <form id="customerForm" method="POST" action="save_customer.php"  >

            <!-- Event ID (Hidden) -->
            <input type="hidden" name="event_id" id="event_id" value="<?php echo $_GET['event_id'];?>">
             

            <!-- Full Name -->
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" name="cname" placeholder="Enter your name">
            </div>

            <!-- Phone -->
            <div class="mb-3">
              <label class="form-label">Phone Number</label>
              <input type="tel" class="form-control" name="phone" placeholder="Enter phone number">
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" class="form-control" name="email" placeholder="Enter email">
            </div>
            <!-- submit -->

                <div class="text-center mt-4">
        <button type="submit" name="signin" class="btn btn-style btn-lg px-5">Book now</button>
              </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/customer_val.js"></script>

</body>