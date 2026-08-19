<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['a_id'])) {
    header('Location:index.php');
}
$aid = $_SESSION['a_id'];
$stmt = $admin->ret("SELECT * FROM `admin` where `a_id`='$aid'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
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
                                <h2 class="h2 mb-1">Manage Applications</h2>
                                <p class="mb-3">Public applied Job applications</p>
                                <div class="card shadow">
                                    <div class="card-body">
                                        <!-- table -->
                                        <div class="container-fluid py-3  wow fadeInUp" data-wow-delay="0.1s">
                                            <div class="container py-3">
                                                <div class="section-title text-center position-relative pb-4 mb-2 mx-auto" style="max-width: 600px;">
                                                    <h5 class="fw-bold text-success-white text-uppercase">My Applications</h5>
                                                    <h1 class="mb-0"></h1>
                                                </div>
                                                <div class="table table-responsive">
                                                    <table class="table table-hover table-bordered">
                                                        <thead class="table-dark " style="pointer-events: none;">
                                                            <tr >
                                                                <th>Sl.no</th>
                                                                <th>Date</th>
                                                                <th>Title</th>
                                                                <th>Applicant</th>
                                                                <th>Location</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $i = 1;

                                                            $stmt2 = $admin->ret("SELECT * FROM `public_applied_jobs` inner join `job` on job.j_id=public_applied_jobs.j_id inner join `public` on public.p_id=public_applied_jobs.p_id");
                                                            while ($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                                                            ?>

                                                                <tr>
                                                                    <td><?php echo $i++; ?></td>
                                                                    <td><?php echo $row2['paj_date']; ?></td>
                                                                    <td><?php echo $row2['j_title']; ?></td>
                                                                    <td scope="col"><?php echo $row2['p_name']; ?></td>
                                                                    <td><?php echo $row2['j_loc']; ?></td>
                                                                    <td><?php echo $row2['paj_status']; ?></td>
                                                                    <td>
                                                                        <div class="d-flex" style="gap: 20px;">
                                                                            <div>
                                                                                <a href="controller/select_application.php?paj_id=<?php echo $row2['paj_id']; ?>">
                                                                                    <span class="fe fe-24 fe-thumbs-up text-primary"></span>
                                                                                </a>
                                                                            </div>
                                                                            <div>
                                                                                <a href="controller/reject_application.php?paj_id=<?php echo $row2['paj_id']; ?>">
                                                                                    <span class="fe fe-24 fe-thumbs-down text-danger"></span>
                                                                                </a>
                                                                            </div>
                                                                        </div>    
                                                                    </td>
                                                                </tr>
                                                        </tbody>
                                                    <?php } ?>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div> <!-- customized table -->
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