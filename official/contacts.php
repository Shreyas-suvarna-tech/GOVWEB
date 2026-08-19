<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['o_id'])) {
  header('Location:index.php');
}
$oid = $_SESSION['o_id'];
$stmt = $admin->ret("SELECT * FROM `official` where `o_id`='$oid'");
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
          <h1 class="display-4 text-white animated zoomIn">Contacts</h1>
          <i class="far fa-circle text-white px-1"></i>
          <a href="homepage.php" class="h5 text-white">Home</a>
          <i class="far fa-circle text-white px-1"></i>
          <a href="" class="h5 text-white">Contacts</a>
        </div>
      </div>
    </div>
  </div>
  <!-- Navbar End -->


  <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">Quick contacts</h5>
                <h1 class="mb-0"></h1>
            </div>
            <div class="row g-5">
                
            <?php
                $stmt2 = $admin->ret("SELECT * FROM `contact`");
                while ($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <div class="col-lg-4">
                    <div class="row g-5">
                    <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ps-4 wow fadeIn" data-wow-delay="0.3s">
                            <!-- <h5 class="mb-2">Call to ask any question</h5> -->
                            <h4 class="text-primary mb-0">+<?php echo $row2['cn_contact']; ?></h4>
                        </div>
                    </div>
                    <div class="wow fadeIn" data-wow-delay="0.8s" style="margin-top: -30px;margin-left: 100px;">
                        <h6><?php echo $row2['cn_title']; ?></h6>
                        <p class="w-75"><?php echo $row2['cn_desc']; ?></p>
                    </div>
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