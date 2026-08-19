<?php
include '../config.php';
$admin=new Admin();
if(!isset($_SESSION['a_id'])){
    header('Location:index.php');
}
$aid=$_SESSION['a_id'];
$stmt=$admin->ret("SELECT * FROM `admin` where `a_id`='$aid'");
$row=$stmt->fetch(PDO::FETCH_ASSOC);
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
  </head>
  <body class="vertical  light  ">
    <div class="wrapper">
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
          <div class="col-12">
              <div class="row">
                <!-- Small table -->
                <div class="col-md-12 my-4">
                  <h2 class="h4 mb-1 fe">Manage Officials</h2>
                  <p class="mb-3">Manage and register officials</p>
                  <div class="card shadow" style="margin-top: 20px;">
                    <div class="card-body">
                      <!-- <div class="toolbar">
                        <form class="form">
                          <div class="form-row">
                            <div class="form-group col-auto mr-auto">
                               <label class="my-1 mr-2 sr-only" for="inlineFormCustomSelectPref1">Show</label>
                              <select class="custom-select mr-sm-2" id="inlineFormCustomSelectPref1">
                                <option value="">...</option>
                                <option value="1">12</option>
                                <option value="2" selected>32</option>
                                <option value="3">64</option>
                                <option value="3">128</option>
                              </select>
                            </div>
                            <div class="form-group col-auto">
                              <label for="search" class="sr-only">Search</label>
                              <input type="text" class="form-control" id="search1" value="" placeholder="Search">
                            </div>
                          </div>
                        </form>
                      </div> -->
                      <!-- table -->
                      <table class="table table-borderless table-hover">
                        <thead>
                          <tr>
                            
                            <th>Sl.no</th>
                            <th>Profile</th>
                            <th>Contact</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i=1;
                          $stmt=$admin->ret("SELECT * FROM `official`");
                          while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
                          ?>
                          <tr>
                            <td><?php echo $i++; ?></td>
                            
                            <td>
                              <div class="d-flex" style="gap:10px">
                              <div class="avatar avatar-md">
                                <?php if($row['o_dp']==""){ ?>
                                <img src="./assets/images/dp.jpg" alt="..." class="avatar-img rounded-circle">
                                <?php } else { ?>
                                  <img src="../official/controller/<?php echo $row['o_dp']; ?>" alt="..." class="avatar-img rounded-circle">
                                  <?php } ?>
                              </div>
                          
                              <div>
                              <p class="mb-0 text-muted mt-2"><?php echo $row['o_name']; ?></p>
                              <!-- <small class="mb-0 text-muted">2474</small> -->
                              </div>
                              </div>
                            </td>
                            <td>
                              <p class="mb-0 text-muted"><?php echo $row['o_phone']; ?></p>
                              <p class="mb-0 text-muted"><?php echo $row['o_email']; ?></p>
                            </td>
                            <td>
                              <p class="mb-0 text-muted"><?php echo $row['o_design']; ?></p>
                            </td>
                            <td><p class="mb-0 text-muted"><?php echo $row['o_depart']; ?></p></td>
                        
                            <td>
                              <p class="mb-0 text-muted"><?php echo $row['o_status']; ?></p></td>
                        
                            <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="text-muted sr-only">Action</span>
                              </button>
                              <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="offupdate.php?o_id=<?php echo $row['o_id']; ?>">Edit</a>
                                <a class="dropdown-item" href="controller/offdelete.php?o_id=<?php echo $row['o_id']; ?>">Remove</a>
                              </div>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                      <!-- <nav aria-label="Table Paging" class="mb-0 text-muted">
                        <ul class="pagination justify-content-center mb-0">
                          <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                          <li class="page-item"><a class="page-link" href="#">1</a></li>
                          <li class="page-item active"><a class="page-link" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                      </nav> -->
                    </div>
                  </div>
                </div> <!-- customized table -->
              </div>
              </div>
                <a href="add_officials.php">
                    <button type="button" class="btn mb-2 btn-outline-secondary">
                        <span class="fe fe-arrow-right fe-16 mr-2"></span>
                        REGISTER
                    </button>
                </a>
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
      $('#dataTable-1').DataTable(
      {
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

      function gtag()
      {
        dataLayer.push(arguments);
      }
      gtag('js', new Date());
      gtag('config', 'UA-56159088-1');
    </script>
  </body>
</html>