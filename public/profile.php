<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['p_id'])) {
  header('Location:index.php');
}
$pid = $_SESSION['p_id'];
$stmt = $admin->ret("SELECT * FROM `public` where `p_id`='$pid'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>GovWEB </title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="Free HTML Templates" name="keywords">
  <meta content="Free HTML Templates" name="description">

  <!-- Favicon -->
  <link href="img/favicon.ico" rel="icon">

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Icon Font Stylesheet -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Libraries Stylesheet -->
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="lib/animate/animate.min.css" rel="stylesheet">

  <!-- Customized Bootstrap Stylesheet -->
  <link href="css/bootstrap.min.css" rel="stylesheet">

  <!-- Template Stylesheet -->
  <link href="css/style.css" rel="stylesheet">
</head>

<body>

  <!-- Spinner Start -->
  <!-- <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner"></div>
  </div> -->
  <!-- Spinner End -->


  <!-- Topbar Start -->

  <!-- Topbar End -->


  <!-- Navbar Start -->
  <div class="container-fluid position-relative p-0">
    <?php include 'includes/header.php'; ?>

    <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
      <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
          <h1 class="display-4 text-white animated zoomIn">Profile </h1>
          <i class="far fa-circle text-white px-1"></i>
          <a href="homepage.php" class="h5 text-white">Home</a>
          <i class="far fa-circle text-white px-1"></i>
          <a href="" class="h5 text-white">Profile</a>
        </div>
      </div>
    </div>
  </div>
  <!-- Navbar End -->


  <!-- Full Screen Search Start -->

  <!-- Full Screen Search End -->


  <!-- About Start -->
  <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
      <div class="row g-5">
        <div class="main-body">
          <div class="row gutters-sm">
            <div class="col-md-4 mb-3">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex flex-column align-items-center text-center">
                    <?php if ($row['p_dp'] == "") { ?>
                      <img src="assets/images/dp.jpg" alt="dp" class="rounded-circle" width="150" height="130">
                    <?php } else { ?>
                      <img src="controller/<?php echo $row['p_dp']; ?>" alt="dp" class="rounded-circle" width="150" height="130">
                    <?php } ?>
                    <div class="mt-3">
                      <h4><strong><?php echo $row['p_name']; ?></strong></h4>
                      <p class="text-primary mb-1">Citizen of India</p>
                      <!-- <p class="text-muted font-size-sm">2022-2023</p> -->
                      <form method="post" action="controller/profile.php" enctype="multipart/form-data">
                        <div class="d-flex">
                          <div class="w-100">
                            <input type="file" style="margin-left: 50px;" class="form-control" id="inputPassword6" name="dp">

                          </div>
                          <div class="w-100">
                            <button name="udp" class="btn btn-primary">Update</button>
                          </div>
                        </div>

                      </form>
                    </div>
                  </div>
                </div>
              </div>
              <!-- <div class="card mt-3">
                <ul class="list-group list-group-flush">
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-globe mr-2 icon-inline">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                      </svg>Website</h6>
                    <span class="text-primary">https://bootdey.com</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-github mr-2 icon-inline">
                        <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                      </svg>Github</h6>
                    <span class="text-primary">bootdey</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter mr-2 icon-inline text-info">
                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                      </svg>Twitter</h6>
                    <span class="text-primary">@bootdey</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-instagram mr-2 icon-inline text-danger">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                      </svg>Instagram</h6>
                    <span class="text-primary">bootdey</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-facebook mr-2 icon-inline text-primary">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                      </svg>Facebook</h6>
                    <span class="text-primary">bootdey</span>
                  </li>
                </ul>
              </div> -->
            </div>
            <div class="col-md-8">
              <div class="card mb-3">
                <div class="card-body">
                  <form method="post" action="controller/profile.php">
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">FULL NAME</h6>
                    </div>
                    <div class="col-sm-9 text-primary">
                      <input name="name" value="<?php echo $row['p_name']; ?>" class="form-control border-0 bg-light px-4" >
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">EMAIL</h6>
                    </div>
                    <div class="col-sm-9 text-primary">
                      <input name="email" value="<?php echo $row['p_email']; ?>" class="form-control border-0 bg-light px-4">
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">ADHAAR NO</h6>
                    </div>
                    <div class="col-sm-9 text-primary">
                      <input name="adhaarno" value="<?php echo $row['p_adhaarno']; ?>" class="form-control border-0 bg-light px-4">
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">MOBILE NO</h6>
                    </div>
                    <div class="col-sm-9 text-primary">
                     <input name="phone" value="<?php echo $row['p_phone']; ?>" class="form-control border-0 bg-light px-4">
                    </div>
                  </div>

                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-0">ADDRESS</h6>
                    </div>
                    <div class="col-sm-9 text-primary">
                     <input name="address" value="<?php echo $row['p_address']; ?>" class="form-control border-0 bg-light px-4 mt-2" placeholder="ENTER UR ADDRESS">
                      <input name="city" value="<?php echo $row['p_city']; ?>" class="form-control border-0 bg-light px-4 mt-2" placeholder="ENTER UR CITY">
                      <input name="state" value="<?php echo $row['p_state']; ?>" class="form-control border-0 bg-light px-4 mt-2" placeholder="ENTER UR STATE">
                      <input name="pincode" value="<?php echo $row['p_pincode']; ?>" class="form-control border-0 bg-light px-4 mt-2" placeholder="ENTER UR PIN-CODE">

                    </div>
                  </div>
                  
                  <div class="row">
                    <div class="col-sm-12">
                      <button class="btn btn-info" type="submit"  name="sub">EDIT</button>
                    </div>
                  </div>
                </div>
              </div>
              </form>

              <div class="card-deck my-4">
                <div class="card col-lg-10 mb-4 shadow">
                  <div class="card-body my-4">
                    <h3 class="h5 mt-4 mb-0">Change Password</h3>
                    <div class="row mb-4">
                      <div class="col-lg-6 mt-3">
                        <form method="post" action="controller/profile.php" >
                          <div class="form-group">
                            <label for="inputPassword4">Old Password</label>
                            <input type="password" class="form-control border-0 bg-light px-4 mt-2" id="inputPassword5" name="op">
                          </div>
                          <div class="form-group">
                            <label for="inputPassword5">New Password</label>
                            <input type="password" class="form-control border-0 bg-light px-4 mt-2" id="inputPassword5" name="np">
                          </div>
                          <div class="form-group">
                            <label for="inputPassword6">Confirm Password</label>
                            <input type="password" class="form-control border-0 bg-light px-4 mt-2" id="inputPassword6" name="cp">
                          </div>
                          <div class="form-group p-2">
                            <input style="float: right;" type="submit" class="btn btn-info" value="Update" name="up">
                          </div>
                        </form>
                      </div>
                      <div class="col-md-6">
                        <p class="mb-2">Password requirements</p>
                        <p class="small text-muted mb-2"> To create a new password, you have to meet all of the following requirements: </p>
                        <ul class="small text-muted pl-4 mb-0">
                          <li> Minimum 8 character </li>
                          <li>At least one special character</li>
                          <li>At least one number</li>
                          <li>Can’t be the same as a previous password </li>
                        </ul>
                      </div>
                    </div>
                  </div> <!-- .card-body -->
                </div> <!-- .card -->
                <!-- .card -->
              </div> <!-- .card-group -->

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
  </div>
  <!-- About End -->


  <!-- Team Start -->

  <!-- Team End -->


  <!-- Vendor Start -->

  <!-- Vendor End -->


  <!-- Footer Start -->
  <div class="container-fluid bg-dark text-light mt-5 wow fadeInUp" data-wow-delay="0.1s">
  <?php include 'includes/footer.php'; ?>
  </div>
  <!-- Footer End -->


  <!-- Back to Top -->
  <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>


  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/waypoints/waypoints.min.js"></script>
  <script src="lib/counterup/counterup.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>

  <!-- Template Javascript -->
  <script src="js/main.js"></script>
</body>

</html>