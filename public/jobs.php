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
  <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner"></div>
  </div>
  <!-- Spinner End -->


  <!-- Topbar Start -->

  <!-- Topbar End -->


  <!-- Navbar Start -->
  <div class="container-fluid position-relative p-0">
    <?php include 'includes/header.php'; ?>

    <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
      <div class="row py-5">
        <div class="col-12 pt-lg-5 mt-lg-5 text-center">
          <h1 class="display-4 text-white animated zoomIn">Jobs </h1>
          <i class="far fa-circle text-white px-1"></i>
          <a href="homepage.php" class="h5 text-white">Home</a>
          <i class="far fa-circle text-white px-1"></i>
          <a href="" class="h5 text-white">Jobs</a>
        </div>
      </div>
    </div>
  </div>
  <!-- Navbar End -->


  <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">Jobs</h5>
                <h1 class="mb-0">Latest Government Jobs</h1>
            </div>
            
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.6s">
            <?php
                $stmt2 = $admin->ret("SELECT * FROM `job` group by `j_id`");
                while($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)){
                    ?>   
            <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="../admin/controller/<?php echo $row2['j_image']; ?>" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1"><?php echo $row2['j_title']; ?></h4>
                            <small class="text-uppercase">Last date:<?php echo $row2['j_expdate']; ?></small>
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                    <!-- <?php echo $row2['j_desc']; ?> -->
                    <a class="text-uppercase" href="view_jobs.php?j_id=<?php echo $row2['j_id']; ?>">Read More <i class="bi bi-arrow-right"></i></a>

                    </div>

                </div>
                <?php } ?>
            </div>
            
        </div>
    </div>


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