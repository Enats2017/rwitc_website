 <?php 
            // echo "<pre>";print_r($_POST);exit;
    session_start();
    include "dbconnection.php";
    $aa=new dbconection;
    $aa->dbRead();

        $name = "";
        $email = "";
        $phone = "";


if (isset($_POST['btnEditOk'])) {
// echo "<pre>";print_r($_POST);exit;
        

        if (isset($_POST) && !empty($_POST)){

        // echo "<pre>";print_r($_POST); exit;
                if(isset($_POST['name'])){
                
                $name=($_POST['name']);
                }
                if (isset($_POST['email'])) {
                    
                $email=($_POST['email']);
                }
                if (isset($_POST['phone'])) {
                    
                $phone=($_POST['phone']);
                }
            
            if ($_POST['password'] == $_POST["password1"]) {

                $sqlSection="insert into registration set name = '".$_POST['name']."', phone = '".$_POST['phone']."',email = '".$_POST['email']."',password = '".$_POST['password']."'";
                $sqlSectionResult=mysqli_query($aa->dbLink, $sqlSection);
                // echo "Inserted Sucssesfully";
                header("Location:college.php");
            }else {

                

                 $_SESSION['error'] = 'Error: Password and confirm password does not match ';
                // header("Location:sign.php");

            }
        }
}
// echo "<pre>";print_r($name);exit;

?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>University | Home</title>
        <link rel="shortcut icon" href="assets/img/favicon.ico" type="image/x-icon">
        <link href="assets/css/font-awesome.css" rel="stylesheet">
        <link href="assets/css/bootstrap.css" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/css/slick.css">
        <link rel="stylesheet" href="assets/css/jquery.fancybox.css" type="text/css" media="screen" />
        <link id="switcher" href="assets/css/theme-color/default-theme.css" rel="stylesheet">
        <link href="assets/css/style.css" rel="stylesheet">
        <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>


        <link href='https://fonts.googleapis.com/css?family=Roboto:400,400italic,300,300italic,500,700' rel='stylesheet' type='text/css'>
    </head>
    <body style="background-color: #dddbdb;">
        <form action="sign.php" method="post" enctype="multipart/form-data">
        <a class="scrollToTop" href="#">
        <i class="fa fa-angle-up"></i>      
        </a>
        <header id="mu-header">
            <?php include('header.php') ?>
        </header>
        <style>
            .card_data2 {
              margin: auto;
              padding: 20px;
              border-radius: 10px;
              box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.25);
              border: 1pz solid black;
              margin-bottom: 50px;
              height: 6.5in;
              background-color: white;

              margin-top: 20px;
            }

            @media (max-width: 1600px) {
              .card_data2{
                width: 46%;
              }
            }

            @media (max-width: 900px) {
              .card_data2{
                width: 80%;
              }
            }

            .card_bb{
                width: 80%;
                margin: auto;

            }
        </style>

        <div> &nbsp;</div>
        <!-- <div class="container"> -->
            <div class="card_data2"  style="margin-top:15rem;">
                <div class="card_bb">
                 <!--    <div class="col-sm-12 col-lg-12 col-md-12"> -->
                    <!-- // session_start(); -->
                    <?php
                     if (isset($_SESSION['error']) && ($_SESSION['error'] != '')) { 
                    
                            echo $_SESSION['error'];  
                            unset($_SESSION['error']);      
                        }  
                    ?>

                      <form action="sign.php">
                            <h1 style="text-align:center;"><b>SIGN UP </b></h1>


                            <h4 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px; text-align: center;">Create your student account </h4>
                            <div class="form-group">
                          <label class="form-label" for="form3Example1c"  required>Your Name</label>
                          <input type="text" name="name" value="<?php echo $name ?>" id="form3Example1c" class="form-control" />
                        </div>

                        <div class="form-group">
                          <label class="form-label" for="form3Example3c"  required>Contact Number</label>
                           <input type="number" name="phone" value="<?php echo $phone ?>" id="form3Example3c" class="form-control" />
                        </div>
                        <div class="form-group">
                          <label class="form-label" for="form3Example3c"  required>Your Email</label>
                          <input type="email" name="email" value="<?php echo $email ?>" id="form3Example3c" class="form-control" />
                        </div>
                       
                        <div class="form-group">
                          <label class="form-label" for="form3Example4c"  required>Password</label>
                         <input type="password" name="password" id="form3Example4c" class="form-control" />
                        </div>
                        
                        <div class="form-group">
                          <label class="form-label" for="form3Example4cd"  required>Repeat your password</label>
                          <input type="password" name="password1" id="form3Example4cd" class="form-control" />
                        </div>
                         <a class="small text-muted" href="#!">Forgot password?</a>
                              <p class="mb-5 pb-lg-2" style="color: #393f81; ">Already have an account? <a href="login.php" style="color: #393f81;">Sign in here</a></p>
                        <div style="text-align: center;">
                           <input type="Submit" name="btnEditOk" value="Sign-Up" class="btn btn-success">
                        </div>
                      </form>
                </div>
            </div>
     <!-- </div> -->
       <footer id="mu-footer">
            <?php include('footer.php') ?>
     </footer>
    </form>
  </body>
</html>
        <script src="assets/js/jquery.min.js"></script>  
        <script src="assets/js/bootstrap.js"></script>   
        <script type="text/javascript" src="assets/js/slick.js"></script>
        <script type="text/javascript" src="assets/js/waypoints.js"></script>
        <script type="text/javascript" src="assets/js/jquery.counterup.js"></script>  
        <script type="text/javascript" src="assets/js/jquery.mixitup.js"></script>
        <script type="text/javascript" src="assets/js/jquery.fancybox.pack.js"></script>
        <script src="assets/js/custom.js"></script> 
   