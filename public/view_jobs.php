<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['p_id'])) {
  header('Location:index.php');
}
$pid = $_SESSION['p_id'];
$stmt = $admin->ret("SELECT * FROM `public` where `p_id`='$pid'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$jid = $_GET['j_id'];
$stmt2 = $admin->ret("SELECT * FROM `job` where `j_id`='$jid'");
$row2 = $stmt2->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>IndiGO </title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="Free HTML Templates" name="keywords">
  <meta content="Free HTML Templates" name="description">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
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
          <a href="jobs.php" class="h5 text-white">Jobs</a>
        </div>
      </div>
    </div>
  </div>
  <!-- Navbar End -->


  <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
      <div class="row g-5">
        <div class="col-lg-8">
          <!-- Blog Detail Start -->
          <div class="mb-5">
            <img class="img-fluid w-100 rounded mb-5" src="../admin/controller/<?php echo $row2['j_image']; ?>" alt="">
            <h1 class="mb-4"><?php echo $row2['j_title']; ?></h1>
            <p><?php echo $row2['j_desc']; ?></p>
          </div>
          <form method="post" action="controller/job.php">
            <input type="hidden" value="<?php echo $row2['j_id']; ?>" name="jid">
            <button class="btn btn-primary w-25 py-3 text-light fw-bolder" name="apply" type="submit">Apply Now</button>
          </form>

          <!-- Blog Detail End -->


        </div>

        <!-- Sidebar Start -->
        <div class="col-lg-4">


          <!-- Category Start -->
          <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
            <div class="section-title section-title-sm position-relative pb-3 mb-4">
              <h3 class="mb-0">Specifications</h3>
            </div>
            <div class="link-animated d-flex flex-column justify-content-start">
              <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" style="pointer-events: none;"><i class="bi bi-arrow-right me-2"></i>Salary : <?php echo $row2['j_salary']; ?> <?php echo $row2['j_unit']; ?></a>
              <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" style="pointer-events: none;"><i class="bi bi-arrow-right me-2"></i>State : <?php echo $row2['j_loc']; ?> </a>

            </div>
          </div>
          <!-- Category End -->

          <!-- Recent Post Start -->
          <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
            <div class="section-title section-title-sm position-relative pb-3 mb-4">
              <h3 class="mb-0">Recent Post</h3>
            </div>
            <?php
            $stmt2 = $admin->ret("SELECT * FROM `job`");
            while ($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) {
            ?>
              <div class="d-flex rounded overflow-hidden mb-3">
                <img class="img-fluid" src="../admin/controller/<?php echo $row2['j_image']; ?>" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                <a href="view_jobs.php?j_id=<?php echo $row2['j_id']; ?>" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0 w-100"><?php echo $row2['j_title']; ?>
                </a>
              </div>
            <?php } ?>
          </div>
          <!-- Recent Post End -->
        </div>
        <!-- Sidebar End -->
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