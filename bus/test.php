<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Ticket Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
<style>
  .route-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.route-card:hover {
  transform: scale(1.05); 
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);}

.navbar-nav .nav-link {
  transition: color 0.3s ease;
}

.navbar-nav .nav-link:hover {
  color: #ff6600 !important ;
}

.custom-box {
        border: 0px solid #ffffff; /* Solid white border */
        background-color: rgba(0, 0, 0, 0.5); /* 50% transparent black background */
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        color: white; /* Ensures text remains fully visible */
        margin-top: 10px;
    }

</style>

  
</head>
<body>
<?php
require 'bbdb.php'; // Include your database connection file

// Fetch all routes from the database
$sql = "SELECT DISTINCT from_location, to_location FROM Routes";
$result = $conn->query($sql);

$locations = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $locations[] = $row['from_location'];
        $locations[] = $row['to_location'];
    }
}

// Remove duplicates and sort the locations
$locations = array_unique($locations);
sort($locations);
?>

<nav class="navbar navbar-expand-lg bg-warning shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">BEE BUS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
    <div class="navbar-nav">
        <a class="nav-link active text-light" href="#home">Home</a>
        <a class="nav-link text-light" href="#popular-routes">Popular Routes</a>
        <a class="nav-link text-light" href="#operators">Operators</a>
        <a class="nav-link text-light" href="#contact">Contact Us</a>
        <a class="nav-link text-light" href="search_booking.php">Search Ticket</a>
      </div>
    </div>
  </div>
</nav>

<section class="home" id="home">
  <div class="container-fluid bg-warning">
    <div class="row">
      <!-- Left Content -->
      <div class="col-md-6 mt-5 ps-5">
    <h2>Get Your Ticket & Travel To Where You Want</h2>
    <h4>Book Your Ticket Now!!!</h4>

    <div class="row">
        <div class="col-md-6">
            <div class="custom-box">
                <i class="fas fa-check-circle text-light me-2"></i>
                <span>Get Your Preferred Seat</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="custom-box">
                <i class="fas fa-check-circle text-light me-2"></i>
                <span>24/7 Support</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="custom-box">
                <i class="fas fa-check-circle text-light me-2"></i>
                <span>Quick Service</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="custom-box">
                <i class="fas fa-check-circle text-light me-2"></i>
                <span>Secure Information</span>
            </div>
        </div>
    </div>
</div>


      <!-- Right Form -->
      <div class="col-md-6 mb-5">
        <div class="card mt-5 mx-auto shadow" style="width: 50%;">
          <div class="card-body">
            <form method="POST" action="search.php">
              <!-- From Field -->
              <div class="mb-3">
                
                <select class="form-select" id="from" name="from" required>
                  <option selected disabled>From</option>
                  <?php foreach ($locations as $location): ?>
                                        <option value="<?php echo $location; ?>"><?php echo $location; ?></option>
                                    <?php endforeach; ?>

                  
                </select>
              </div>
              <!-- To Field -->
              <div class="mb-3">
                
                <select class="form-select" id="to" name="to" required>
                  <option selected disabled>To</option>
                  <?php foreach ($locations as $location): ?>
                                        <option value="<?php echo $location; ?>"><?php echo $location;?></option>
                                    <?php endforeach; ?>

                </select>
              </div>
              <!-- Departure Date -->
              <div class="mb-3">
                <input type="date" class="form-control" id="date" name="date" min="<?php echo date('Y-m-d'); ?>" 
                max="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" required>
              </div>
             
                        
              <!-- Search Button -->
              <button type="submit" class="btn btn-warning w-100">Search Now</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>



  <div class="container mt-3 mb-5" id="popular-routes">
    <div class="row mx-5">
      <div class="col-md-4">
      <div class="card shadow" style="width: 18rem;">
      <img src="img/fast.png" class="card-img-top ms-5 mt-2" alt="..." style="width: 59%; height: 170px; object-fit: cover; ">
  <div class="card-body text-center">
    <h5 class="card-title">Save Time</h5>
    <p class="card-text">Fast Booking System so that you don't need to waste your energy anymore.</p>
   
  </div>
</div>
      </div>

      <div class="col-md-4">
      <div class="card shadow" style="width: 18rem;">
      <img src="img/op.png" class="card-img-top ms-5 mt-2" alt="..." style="width: 59%; height: 170px; object-fit: cover; ">
  <div class="card-body text-center">
    <h5 class="card-title">Reliable Operators</h5>
    <p class="card-text">We are connected with reliabe operators that ensures passengers' safety first.</p>
    
  </div>
</div>
      </div>

      <div class="col-md-4">
      <div class="card shadow" style="width: 18rem;">
      <img src="img/cs.png" class="card-img-top ms-5 mt-2" alt="..." style="width: 59%; height:170px; object-fit: cover; ">
  <div class="card-body text-center">
    <h5 class="card-title">High Standard CS</h5>
    <p class="card-text">We are always active for customers who encounters any problem with our website and explain patiently.</p>
   
  </div>
</div>
      </div>
    </div>
  </div>
  </section>

  <!--popular routes -->
<h3  style="text-align:center;">Our Popular Routes</h3>

 <div class="container mt-4">
  <div class="row gx-5">
    <div class="col-md-3">
    <div class="card route-card" style="width: 18rem;">
  <img src="img/1.-Royal-Palace-900x600-mandalay.jpg" class="card-img-top" alt="...">
  <div class="card-body text-center">
    <h5 class="card-title text-center py-2">Yangon-Mandalay</h5>
    <a href="search.php?from=Yangon&to=Mandalay&date=<?php echo date('Y-m-d'); ?>" class="btn btn-warning">Book Now</a>

   
    
  </div>
</div>
    </div>

    <div class="col-md-3">
    <div class="card route-card" style="width: 18rem;">
  <img src="img/mgy.jpg" class="card-img-top" alt="...">
  <div class="card-body text-center">
    <h5 class="card-title text-center py-2">Mandalay-Magway</h5>
    <a href="search.php?from=Mandalay&to=Magway&date=<?php echo date('Y-m-d'); ?>" class="btn btn-warning">Book Now</a>
   
    
  </div>
</div>
    </div>

    <div class="col-md-3">
    <div class="card route-card" style="width: 18rem;">
  <img src="img/ygn1.jpg" class="card-img-top" alt="...">
  <div class="card-body text-center">
    <h5 class="card-title text-center py-2">Magway-Yangon</h5>
    <a href="search.php?from=Magway&to=Yangon&date=<?php echo date('Y-m-d'); ?>" class="btn btn-warning">Book Now</a>
   
    
  </div>
</div>
    </div>

    <div class="col-md-3">
    <div class="card route-card" style="width: 18rem;">
  <img src="img/tg.jpg" class="card-img-top" alt="...">
  <div class="card-body text-center">
    <h5 class="card-title text-center py-2">Yangon-Taunggyi</h5>
    <a href="search.php?from=Yangon&to=Taunggyi&date=<?php echo date('Y-m-d'); ?>" class="btn btn-warning">Book Now</a>
   
    
  </div>
</div>
    </div>
  </div>
 </div>

 <!--Payments-->
<div class="container mt-5 mb-5">
  <h3 style="text-align:center;" >We accept</h3>
 <div class="row mt-3">
 <div class="col-md-12 d-flex justify-content-center">
      <img src="img/kpay.jpg" alt="" width="50px" height="50px" class="mx-4">
      <img src="img/wave.jpg" alt="" width="50px" height="50px" class="mx-4">
      <img src="img/cb.jpg" alt="" width="50px" height="50px" class="mx-4">
      <img src="img/aya.jpg" alt="" width="50px" height="50px" class="mx-4">
    
  </div>
 </div>
</div>
<!--Operators-->
<h3 id="operators"style="text-align:center;" >Our Operators</h3>
<div class="container d-flex justify-content-center mt-2">

  <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel" style="max-width: 500px;">
    <div class="carousel-inner">
    <div class="carousel-item active">
  <img src="img/mandalarmin.png" class="d-block w-100" alt="..." style="height: 300px; object-fit: cover;">
  <div class="carousel-caption d-sm-block" style="background-color: rgba(0, 0, 0, 0.5); padding: 10px; border-radius: 5px;">
    <h5 class="text-white">Mandalar Min</h5>
  </div>
</div>

      <div class="carousel-item">
        <img src="img/khaingmdy.jpg" class="d-block w-100" alt="..." style="height: 300px; object-fit: cover;">
        <div class="carousel-caption d-sm-block" style="background-color: rgba(0, 0, 0, 0.5); padding: 10px; border-radius: 5px;">
    <h5 class="text-white">Khaing Mandalay</h5>
  </div>
      </div>
      <div class="carousel-item">
        <img src="img/elite.jpg" class="d-block w-100" alt="..." style="height: 300px; object-fit: cover;">
        <div class="carousel-caption d-sm-block" style="background-color: rgba(0, 0, 0, 0.5); padding: 10px; border-radius: 5px;">
    <h5 class="text-white">Elite</h5>
  </div>
      </div>
      <div class="carousel-item">
        <img src="img/jj.jpg" class="d-block w-100" alt="..." style="height: 300px; object-fit: cover;">
        <div class="carousel-caption d-sm-block" style="background-color: rgba(0, 0, 0, 0.5); padding: 10px; border-radius: 5px;">
    <h5 class="text-white">JJ Express</h5>
  </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>

<!--Contact us-->
<div class="container mt-5" id="contact">
    <h3 class="text-center">Any Difficulties or Issues?</h3>
    <p class="text-center">
        We are here to solve your difficulties with our website.<br>So contact us from the following options.
    </p>

    <div class="row mt-4 justify-content-center">
        <!-- Call Support Box -->
        <div class="col-md-3 mb-3">
            <div class="card shadow p-4 text-center d-flex flex-column align-items-center h-100">
                <img src="img/website-phone.png" alt="Phone Icon" width="50">
                <p class="mb-1 mt-3"><b>Please call us at</b></p>
                <a href="tel:09752773918" class="text-primary fs-5">09 752773918</a>
            </div>
        </div>

        <!-- Email Box -->
        <div class="col-md-3 mb-3">
            <div class="card shadow p-4 text-center d-flex flex-column align-items-center h-100">
                <img src="img/email.png" alt="Email Icon" width="50">
                <p class="mb-1 mt-3"><b>Email Us</b></p>
                <a href="#" class="btn btn-outline-primary mt-auto">beebus2025@gmail.com</a>
            </div>
        </div>
    </div>
</div>

<!--Footer-->
<footer class="bg-warning text-black py-4">
    <div class="container">
        <div class="row">
            <!-- Logo & Description -->
            <div class="col-md-5">
                <div class="d-flex align-items-start">
                    <img src="img/beelogo.png" alt="Bus Logo" width="80" class="me-2">
                    <h5 class="mt-4">Beebus</h5>
                </div>
                <p class="small">
                    We are connector between bus operators and users.<br>We will improve our website for better experience.
            </div>

           
            

            <!-- Legal Links -->
            <div class="col-md-3">
                <h6 class="fw-bold">Legal</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-black text-decoration-none">Terms & Conditions</a></li>
                    <li><a href="#" class="text-black text-decoration-none">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-md-3">
                <h6 class="fw-bold">Contact</h6>
                <ul class="list-unstyled">
                    <li class="d-flex align-items-center">
                        <img src="img/website-phone.png" alt="Phone" width="18" class="me-2">
                        <a href="tel:09962379221" class="text-black text-decoration-none">09962379221</a>
                    </li>
                    <li class="d-flex align-items-center mt-2">
                        <img src="img/email.png" alt="Ask" width="28" class="me-2">
                        <a href="#" class="text-black text-decoration-none"> beebus2025@gmail.com</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="text-center border-top border-black pt-3 mt-3 small">
            © beebus2025sectionA
        </div>
    </div>
</footer>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
