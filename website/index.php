 
<?php include "config.php";?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Flroia Events</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <nav class="navbar navbar-expand-lg   fixed-top custom-navbar"  >
    <div class="container">
      <a class="navbar-brand " href="#" >Floria </a>

      <!-- Button for mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" >
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Links -->
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#events">Our Events</a></li>
          <li class="nav-item"><a class="nav-link" href="#reviews">Reviews</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
        
    </div>
  </nav>
  <section id="home-head" class="hero-section d-flex align-items-center text-center">
    <div class="container">
      <h1>Start to CELEBRATE</h1>
      <br>
      <h1 class="fw-bold">IT’S TIME TO CELEBRATE!</h1>
      <p class="lead">The Best Event Organizers</p>
      <a href="#contact" class="btn btn-primary mt-3">Contact Us</a>
    </div>
  </section>
  <!-- ========================================= -->
  <!-- HERO SECTION (Bootstrap Carousel)         -->
  <!-- هذا القسم هو أول شي يظهر في الصفحة       -->
  <!-- يحتوي على عدة صور تتغير تلقائياً         -->
  <!-- ========================================= -->

  <section id="home">

    <!-- Bootstrap Carousel -->
    <!-- data-bs-ride="carousel" يخلي الصور تتحرك تلقائي -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

      <!-- Indicators (النقاط اللي تحت الصور) -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
      </div>

      <!-- الصور -->
      <div class="carousel-inner">

        <!-- الصورة الأولى -->
        <div class="carousel-item active">
          <!-- غيري مسار الصورة من هنا -->
          <img src="img/haed5.jpeg" class="d-block   hero-img" alt="Event 1" class="img-hero" >

          <!-- النص اللي فوق الصورة -->
          <div class="carousel-caption d-flex flex-column justify-content-center">
            <h1 class="fw-bold">IT’S TIME TO CELEBRATE!</h1>
            <p>The Best Event Organizers</p>
           
          </div>
        </div>

        <!-- الصورة الثانية -->
        <div class="carousel-item">
          <img src="img/haed1.jpeg" class="d-block  hero-img" alt="Event 2" class="img-hero" >
          <div class="carousel-caption d-flex flex-column justify-content-center">
            <h1 class="fw-bold">Make Your Event Special</h1>
            <p>We Plan. You Enjoy.</p>
          </div>
        </div>

        <!-- الصورة الثالثة -->
        <div class="carousel-item">
          <img src="img/haed2.jpeg" class="d-block  hero-img" alt="Event 3" class="img-hero" >
          <div class="carousel-caption d-flex flex-column justify-content-center">
            <h1 class="fw-bold">Professional Event Planning</h1>
            <p>From Start To Finish</p>
          </div>
        </div>

      </div>

      <!-- أزرار التنقل يمين ويسار -->
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>

      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>

    </div>
  </section>
  <section id="about" class="py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <img src="img/about.jpeg" class="img-fluid rounded" alt="">
        </div>
        <div class="col-md-6" id="about">
          <h2 id="h2-about">About Us</h2>
          <p id="p-about">
            We provide professional event planning services for all occasions.
            Lorem ipsum dolor sit amet consectetur, adipisicing elit. 
            Earum modi fugit sed accusantium quod, alias voluptatibus similique,
             saepe vel molestias voluptatum labore debitis veritatis ut voluptate, reiciendis
              molestiae! At, velit.
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur, distinctio 
              unde reprehenderit saepe, totam doloribus iure aspernatur ad voluptates quibusdam 
              numquam porro, at maiores dicta fugit. Quis quidem maxime temporibus.
              Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sed ipsam ab, consequuntur eum error 
              tempora nobis hic praesentium explicabo reiciendis officiis pariatur vel dolore, numquam magni 
              
          </p>
         
        </div>
      </div>
    </div>
  </section>
  <section id="services" class="py-5 " class="service">
    <div class="container">
      <h2 class="text-center mb-4" id="services-h2">Our Services</h2>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card bg-card text-title-color h-100">
            <div class="card-body text-center">
              <h5 class="card-title">Food & Drinks</h5>
              <p class="card-text">High quality catering services.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-card text-title-color h-100">
            <div class="card-body text-center">
              <h5 class="card-title">Music</h5>
              <p class="card-text">Professional DJs and sound systems.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-card text-title-color h-100">
            <div class="card-body text-center">
              <h5 class="card-title">Invitation Cards</h5>
              <p class="card-text">Custom designed invitations.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card bg-card text-title-color h-100">
            <div class="card-body text-center">
              <h5 class="card-title">Venue Selection</h5>
              <p class="card-text">Custom designed invitations.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card bg-card text-title-color h-100">
            <div class="card-body text-center">
              <h5 class="card-title">Photo and videos</h5>
              <p class="card-text">Custom designed invitations.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card bg-card text-title-color h-100">
            <div class="card-body text-center">
              <h5 class="card-title">Custom Food</h5>
              <p class="card-text">Custom designed invitations.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section id="gallery" class="py-5">
    <div class="container">
      <h2 class="text-center mb-4" id="gallery-h2">Our Gallery</h2>

      <div class="row g-3">
        <div class="col-md-4">
          <img src="img/Birthday/birthday6.jpeg" class="img-fluid gallery-img" data-bs-toggle="modal"
            data-bs-target="#galleryModal">
        </div>
        <div class="col-md-4">
          <img src="img/Graduation/Graduation2.jpeg" class="img-fluid gallery-img">
        </div>
        <div class="col-md-4">
          <img src="img/Wedding/wedding3.jpeg" class="img-fluid gallery-img">
        </div>
        
      </div>
    </div>
  </section>
  <section id="events" class="py-5">
    <div class="container">
      <h2 class="text-center mb-4" id="events-h2">Our Events</h2>

      <div class="row g-4">
        
        <?php 
$sql = "SELECT * FROM events";
$stmt = $conn->prepare($sql);
$stmt->execute();

while($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
    
    // 1. تحديد الصفحة الهدف بناءً على الاسم المخزن في قاعدة البيانات
    $target_page = "Booking.php"; // صفحة افتراضية في حال لم يتحقق أي شرط
    
    // تأكدي أن الأسماء (Birthday, Wedding...) هي نفس اللي يضيفها الآدمن
    if($row['ename'] == "birthday") {
        $target_page = "Birthday.php";
    } elseif($row['ename'] == "graduation") {
        $target_page = "Graduating.php";
    } elseif($row['ename'] == "wedding") {
        $target_page = "Wedding.php";
    } elseif($row['ename'] == "pre-wedding") {
        $target_page = "Pre-wedding.php";
    }
?>

<div class="col-lg-3 col-6">
  <div class="card bg-card h-100">
    <img src="../admin/images/<?php echo $row['event_image']; ?>" class="card-img-top event-img">
    
    <div class="card-body text-center text-title-color">
      <h5><?php echo $row['ename']; ?></h5>
      <p>Price: <?php echo $row['price']; ?> $</p>
      
      <a href="<?php echo $target_page; ?>?id=<?php echo $row['event_id']; ?>" class="btn btn-style w-100">View</a>
    </div>
  </div>
</div>

<?php endwhile; ?>
        </div>
      </div>
    </div>
</section>
  <section id="reviews" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4" id="reviews-h2">Clients Reviews</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card bg-card text-title-color">
                    <div class="card-body">
                        <p>Amazing service!
                          
                        </p>
                        <small>- John</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-card text-title-color">
                    <div class="card-body">
                        <p>Excellent work and fast delivery.</p>
                        <small>- Sarah</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-card text-title-color">
                    <div class="card-body">
                        <p>Highly recommend this service!</p>
                        <small>- Mike</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-card text-title-color">
                    <div class="card-body">
                        <p>Professional and very helpful.</p>
                        <small>- Emily</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-card text-title-color">
                    <div class="card-body">
                        <p>Very satisfied with the results.</p>
                        <small>- David</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-card text-title-color">
                    <div class="card-body">
                        <p>The best experience I've had so far.</p>
                        <small>- Anna</small>
                    </div>
                </div>
            </div>
          </div> 
      </div> 
      </section>
      <section id="contact" class="py-5 ">
  <div class="container">
    <h2 class="text-center mb-4" id="contact-h2">Contact Us</h2>

    <form>
      <input type="text" class="form-control mb-3" placeholder="Your Name">
      <input type="email" class="form-control mb-3" placeholder="Email">
      <textarea class="form-control mb-3" placeholder="Message"></textarea>
      <button class="btn btn-style w-100">Send Message</button>
    </form>
  </div>
</section>
<footer class=" text-center py-3">
  <p class="mb-0">© 2025 Event Organizer</p>
</footer>




 <script src="js/bootstrap.min.js"></script>
</body>

</html>