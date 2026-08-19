<?php
include '../config.php';
$admin=new Admin();
if(!isset($_SESSION['a_id'])){
    header('Location:index.php');
}
$aid=$_SESSION['a_id'];
$stmt=$admin->ret("SELECT * FROM `admin` where `a_id`='$aid'");
$row=$stmt->fetch(PDO::FETCH_ASSOC);

$oid=$_GET['o_id'];
$stmt2=$admin->ret("SELECT * FROM `official` where `o_id`='$oid'");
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
    <style >
      .submitbtn{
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
                <div class="col-md-10 mt-4 m-6">
                  <h2 class="h4 mb-1">Register Officials</h2>
                  <p class="mb-3"></p>
                  <!-- <div class="card shadow">
                    <div class="card-body"> -->
                    <div class="col-lg-14">
                  <div class="card shadow mb-4">
                    <div class="card-header">
                      <strong class="card-title">New Registration</strong>
                    </div>

                    <div class="card-body" >
                      <form class="needs-validation" novalidate method="post" action="controller/offreg.php">
                        <div class="form-row">
                          <div class="col-md-6 mb-3">
                            <label for="validationCustom3">First name</label> 
                            <input type="hidden" name="oid" value="<?php echo $row2['o_id']; ?>" >  
                            <input value="<?php echo $row2['o_name']; ?>" type="text" class="form-control" id="validationCustom3" value="" name="name" required>
                            <div class="valid-feedback"> Looks good! </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="exampleInputEmail2">Email address</label>
                            <input value="<?php echo $row2['o_email']; ?> " type="email" class="form-control" id="exampleInputEmail2" aria-describedby="emailHelp1" name="email" required>
                            <div class="invalid-feedback"> Please use a valid email </div>
                           
                          </div>
                          
                        </div> <!-- /.form-row -->
                        <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label for="validationCustom4">Designation</label>
                            <input value="<?php echo $row2['o_design']; ?>" type="text" class="form-control" id="validationCustom333"  name="design"  required>
                            <div class="valid-feedback"> Looks good! </div>
                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="validationCustom4">Department</label>
                            <input value="<?php echo $row2['o_depart']; ?>" type="text" class="form-control" id="validationCustom4" name="depart" required>
                            <div class="valid-feedback"> Great! </div>
                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="custom-phone">Mobile/Telephone No</label>
                            <input value="<?php echo $row2['o_phone']; ?>" class="form-control input-phoneus" id="custom-phone" maxlength="14" name="phone" required>
                            <div class="invalid-feedback"> Please enter a correct phone </div>
                          </div>
                        </div> <!-- /.form-row -->
                        <div class="d-flex">
                        <div class="col-md-6 w-100" style="margin-left:-15px;">
                          <label for="address-wpalaceholder">Address</label>
                          <input value="<?php echo $row2['o_address']; ?>" type="text" id="address-wpalaceholder" class="form-control w-100" placeholder="Enter your address" name="address" >
                        </div>
                        <div class="col-md-5 mb-3 w-100">
                            <label for="password">Password</label>
                            <input value="<?php echo $row2['o_pswd']; ?>" name="pswd" type="password" class="form-control" id="inputPassword" required>
                        </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-4 mb-3">
                            <label for="validationCustom33">City</label>
                            <input value="<?php echo $row2['o_city']; ?>" type="text" class="form-control" id="validationCustom33" name="city" required >
                            <div class="invalid-feedback"> Please provide a valid city. </div>
                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="validationSelect2">State</label>
                            <select name="state" id="state" class="form-control" value="<?php echo $row2['o_state']; ?>">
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
                          <div class="col-md-4 mb-3">
                            <label for="custom-zip">Pin code</label>
                            <input value="<?php echo $row2['o_pincode']; ?>" class="form-control input-zip" id="custom-zip" autocomplete="off" maxlength="9" name="pin" required>
                            <div class="invalid-feedback"> Please provide a valid zip. </div>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-4 mb-3">
                          <label for="validationSelect2">Update status</label>
                            <select name="status" id="status" class="form-control" value="<?php echo $row2['o_state']; ?>">
                                <option value="active">active</option>
                                <option value="inactive">inactive</option>
                            </select>
                          </div>
                        </div>
                        <!-- <div class="form-row mb-3"> -->
                          <!-- <div class="col-md-6 mb-3">
                            <label for="date-input1">Date Picker</label>
                            <div class="input-group">
                              <input type="text" class="form-control drgpicker" id="date-input1" value="04/24/2020" aria-describedby="button-addon2">
                              <div class="input-group-append">
                                <div class="input-group-text" id="button-addon-date"><span class="fe fe-calendar fe-16 mx-2"></span></div>
                              </div>
                            </div>
                          </div> -->
                          <!-- <div class="col-md-4 mb-3">
                            <label for="validationCustom4"></label>
                            <input type="text" class="form-control" id="validationCustom4" value="" required>
                            <div class="valid-feedback"> Looks good! </div>
                          </div> -->
                          <!-- <div class="col-md-3 mb-3">
                            <label for="example-time">Time</label>
                            <input class="form-control" id="example-time" type="time" name="time" required>
                          </div> -->
                          <!-- <div class="col-md-3 mx-auto mb-3">
                            <p class="mb-3">Pick Up</p>
                            <div class="custom-control custom-switch">
                              <input type="checkbox" class="custom-control-input" id="customSwitch1" required>
                              <label class="custom-control-label" for="customSwitch1">Yes</label>
                            </div>
                          </div>
                        </div>
                        <div class="mb-3">
                          <p class="mb-2">Payment</p>
                          <div class="form-row">
                            <div class="col-md-6">
                              <div class="custom-control custom-radio">
                                <input type="radio" class="custom-control-input" id="customControlValidation22" name="radio-stacked" required>
                                <label class="custom-control-label" for="customControlValidation22">Card</label>
                                <p class="text-muted"> Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="custom-control custom-radio mb-3">
                                <input type="radio" class="custom-control-input" id="customControlValidation33" name="radio-stacked" required>
                                <label class="custom-control-label" for="customControlValidation33">Paypal</label>
                                <p class="text-muted"> Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                              </div>
                            </div> -->
                          <!-- </div> -->
                        </div>
                        <!-- <div class="form-group mb-3">
                          <label for="validationTextarea1">Note</label>
                          <textarea class="form-control" id="validationTextarea1" placeholder="Take a note here" required="" rows="3"></textarea>
                          <div class="invalid-feedback"> Please enter a message in the textarea. </div>
                        </div> -->
                        <div></div>
                        <!-- <div class="custom-control custom-checkbox mb-3">
                          <input type="checkbox" class="custom-control-input" id="customControlValidation16" required="">
                          <label class="custom-control-label" for="customControlValidation16"> Agree to terms and conditions</label>
                          <div class="invalid-feedback"> You must agree before submitting. </div>
                        </div> -->
                        
                        <div class="submitbtn">
                        <button name="update" class="btn btn-outline-primary col-md-2 mb-3" type="submit">UPDATE</button>
                        </div>
                        
                      </form>
                        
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