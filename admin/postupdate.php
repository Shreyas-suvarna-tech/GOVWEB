<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['a_id'])) {
  header('Location:index.php');
}
$aid = $_SESSION['a_id'];
$stmt = $admin->ret("SELECT * FROM `admin` where `a_id`='$aid'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$prid=$_GET['pr_id'];
$stmt2=$admin->ret("SELECT * FROM `project` where `pr_id`='$prid'");
$row2=$stmt2 ->fetch(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" href="favicon.ico">
  <title>GovWEB - Official website </title>
  <!-- Simple bar CSS -->
  <link rel="stylesheet" href="css/simplebar.css">
  <!-- Fonts CSS -->
  <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <!-- Icons CSS -->
  <link rel="stylesheet" href="css/feather.css">
  <link rel="stylesheet" href="css/select2.css">
  <link rel="stylesheet" href="css/dropzone.css">
  <link rel="stylesheet" href="css/uppy.min.css">
  <link rel="stylesheet" href="css/jquery.steps.css">
  <link rel="stylesheet" href="css/jquery.timepicker.css">
  <link rel="stylesheet" href="css/quill.snow.css">
  <!-- Date Range Picker CSS -->
  <link rel="stylesheet" href="css/daterangepicker.css">
  <!-- App CSS -->
  <link rel="stylesheet" href="css/app-light.css" id="lightTheme">
  <link rel="stylesheet" href="css/app-dark.css" id="darkTheme" disabled>
  <style>
    .submitbtn {
      text-align: center;
    }
  </style>
</head>

<body class="vertical  light  ">
  <div class="wrapper">
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>
    <main role="main" class="main-content">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-12">
            <div class="row justify-content-center">
              <!-- Small table -->
              <div class="col-md-10 mt-6 mb-4 ">
                <h2 class="h4 mb-1">Update Project</h2>
                <p class="mb-3"></p>
                <!-- <div class="card shadow">
                    <div class="card-body"> -->
                <div class="col-lg-14">
                  <div class="card shadow mb-4">
                    <!-- <div class="card-header">
                      <strong class="card-title">Government undertaken project</strong>
                    </div> -->

                    <div class="card-body" style="margin-top:20px">
                      <form class="needs-validation" method="post" action="../controller/add_project.php" enctype="multipart/form-data">
                        <div class="form-row">
                          <div class="col-md-5 mb-3">
                            <label for="validationCustom1">title</label>
                            <input type="text" class="form-control" value="<?php echo $row2['pr_title']; ?>" name="title" required>

                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="validationCustom2">Contractor</label>
                            <input type="text" class="form-control" name="cntrct" value="<?php echo $row2['pr_cntrct']; ?>" required>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-3 mb-3">
                            <label for="validationCustom3">Estimated Completion Date</label>
                            <input type="month" class="form-control" name="ecdate" value="<?php echo $row2['pr_ecdate']; ?>" required>
                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="validationCustom333">Sanctioned Amount</label>
                            <input type="text" class="form-control" name="amount" value="<?php echo $row2['pr_amount']; ?>" required>
                          </div>
                          <div class="col-3">
                            <label for="validationCustom4">Unit</label>
                            <select class="form-control" name="unit" required>
                              <option value="<?php echo $row2['pr_unit']; ?>" hidden><?php echo $row2['pr_unit']; ?></option>
                              <option value="lakhs">Lakhs</option>
                              <option value="Crores">Crores</option>
                              <option value="Million">Million</option>
                              <option value="trillion">Trillion</option>
                              <option value="dollars">Dollars</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-3 mb-3">
                            <label for="validationCustom5">Image</label>
                            <input type="file" class="form-control" name="img"  required>
                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="validationSelect6">State</label>
                            <select name="state" id="state" class="form-control">
                              <option value="<?php echo $row2['pr_state']; ?>" hidden><?php echo $row2['pr_state']; ?></option>
                              <option value="All India / Inter-state">All India / Inter-state</option>
                              <option value="Andhra Pradesh">Andhra Pradesh</option>
                              <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                              <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                              <option value="Assam">Assam</option>
                              <option value="Bihar">Bihar</option>
                              <option value="Chandigarh">Chandigarh</option>
                              <option value="Chhattisgarh">Chhattisgarh</option>
                              <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
                              <option value="Daman and Diu">Daman and Diu</option>
                              <option value="Delhi">Delhi</option>
                              <option value="Lakshadweep">Lakshadweep</option>
                              <option value="Puducherry">Puducherry</option>
                              <option value="Goa">Goa</option>
                              <option value="Gujarat">Gujarat</option>
                              <option value="Haryana">Haryana</option>
                              <option value="Himachal Pradesh">Himachal Pradesh</option>
                              <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                              <option value="Jharkhand">Jharkhand</option>
                              <option value="Karnataka">Karnataka</option>
                              <option value="Kerala">Kerala</option>
                              <option value="Madhya Pradesh">Madhya Pradesh</option>
                              <option value="Maharashtra">Maharashtra</option>
                              <option value="Manipur">Manipur</option>
                              <option value="Meghalaya">Meghalaya</option>
                              <option value="Mizoram">Mizoram</option>
                              <option value="Nagaland">Nagaland</option>
                              <option value="Odisha">Odisha</option>
                              <option value="Punjab">Punjab</option>
                              <option value="Rajasthan">Rajasthan</option>
                              <option value="Sikkim">Sikkim</option>
                              <option value="Tamil Nadu">Tamil Nadu</option>
                              <option value="Telangana">Telangana</option>
                              <option value="Tripura">Tripura</option>
                              <option value="Uttar Pradesh">Uttar Pradesh</option>
                              <option value="Uttarakhand">Uttarakhand</option>
                              <option value="West Bengal">West Bengal</option>
                            </select>
                            <div class="invalid-feedback"> Please select a valid state. </div>
                          </div>
                        </div>
                        <div class="col-12">
                          <label for="validationCustom7">Description</label>
                          <textarea class="form-control mb-3" rows="5" placeholder="Description" name="desc"><?php echo $row2['pr_desc']; ?></textarea>
                        </div> 
                        <div class="submitbtn">
                          <button name="update" class="btn btn-outline-dark col-md-2 mb-3" type="submit">UPDATE PROJECT</button>
                        </div>
                      </form>
                    </div>
                  </div>         
                </div> <!-- /.card-body -->
              </div> <!-- /.card -->
            </div>


            <!-- </div>
                  </div> -->
          </div>
        </div>
      </div>

  </div>
  </div>
  </main> <!-- main -->
  </div> <!-- .wrapper -->
  <script src="js/jquery.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/moment.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/simplebar.min.js"></script>
  <script src='js/daterangepicker.js'></script>
  <script src='js/jquery.stickOnScroll.js'></script>
  <script src="js/tinycolor-min.js"></script>
  <script src="js/config.js"></script>
  <script src='js/jquery.dataTables.min.js'></script>
  <script src='js/dataTables.bootstrap4.min.js'></script>
  <script>
    $('#dataTable-1').DataTable({
      autoWidth: true,
      "lengthMenu": [
        [16, 32, 64, -1],
        [16, 32, 64, "All"]
      ]
    });
  </script>
  <script src="js/apps.js"></script>
  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-56159088-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'UA-56159088-1');
  </script>
</body>

</html>