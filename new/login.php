<?php
    require "dbconnection.php";
    
        $aa=new dbconection;
    
        $aa->dbRead();
        session_start();
    
    if (isset($_POST['btnEditOk'])) {
        $username=$_POST['username'];
        $password=$_POST['password'];
            if ($_POST['username']!='') {
                
                if ($_POST['password']!='') {
                    
                    $sqlSection="select * from student_reg where username='".$username."'";
                    
                    $usernameData=mysqli_query($aa->dbLink, $sqlSection);
    
                    if ($usernameData->num_rows > 0) {
    
                        $sqlSection="select * from student_reg where password='".$password."'";
                        
                      $passwordData=mysqli_query($aa->dbLink, $sqlSection);
                        if ($usernameData->num_rows > 0){
    
                            $sqlSection="select * from student_reg where username='".$username."' and password='".$password."'";
                    
                            $loginData=mysqli_query($aa->dbLink, $sqlSection);
                                        // echo "<pre>";print_r($loginData);exit;
                            if ($loginData->num_rows > 0) {
    
                                
                                        // print_r($loginData);
                                        // die;
                                    while($row = $loginData->fetch_assoc())
                                    {
                                         $id=   isset($row['id'])?$row['id']:'';
                                         $name=     isset($row['name'])?$row['name']:'';
                                         $username=    isset($row['username'])?$row['username']:'';
                                    
                                        $setSession = array(
    
                                        'id' =>$id,
                                        'name' =>$name,
                                        'username' =>$username,
                                        'LoginStatus' =>"true"
    
                                        );
    
                                        $_SESSION['session_data']=$setSession;
                                    }
    
                                 header("Location:profile.php");    
    
    
                            }
                            else{
                                    $_SESSION['error'] = 'Invalid password';
                                    $_SESSION['error_status'] = '0';
                             header("Location:login.php");exit;
    
                            }
    
                            
                        }
                        else {
    
                            $_SESSION['error'] = 'Invalid username id';
                            $_SESSION['error_status'] = '0';

                             header("Location:login.php");
    
                            exit;
    
                        }
                        
                    }
                    else{
    
                        $_SESSION['error'] = 'Invalid username id';
                                    $_SESSION['error_status'] = '0';

                      header("Location:login.php");
    
                            exit;
    
                    }
    
                }else{
                $_SESSION['error'] = 'Please enter password';
                                    $_SESSION['error_status'] = '0';

                header("Location:login.php");exit;
    
                }
            }else
            {
             $_SESSION['error'] = 'Please enter Username and Password';
                                    $_SESSION['error_status'] = '0';

             header("Location:login.php");exit;
            }
    
    }
    
        ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>alpesaeducationservices|Home</title>
        <!-- <link rel="shortcut icon" href="assets/img/favicon.ico" type="image/x-icon"> -->
        <link href="assets/css/font-awesome.css" rel="stylesheet">
        <link href="assets/css/bootstrap.css" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/css/slick.css">
        <link rel="stylesheet" href="assets/css/jquery.fancybox.css" type="text/css" media="screen" />
        <link id="switcher" href="assets/css/theme-color/default-theme.css" rel="stylesheet">
        <link href="assets/css/style.css" rel="stylesheet">
        <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <link href='https://fonts.googleapis.com/css?family=Roboto:400,400italic,300,300italic,500,700' rel='stylesheet' type='text/css'>
    </head>
    <body style="background-color: #dddbdb;">
        <form action="" method="post" enctype="multipart/form-data">
            <a class="scrollToTop" href="#">
            <i class="fa fa-angle-up"></i>     
            </a>
            <header id="mu-header">
                <?php include('header.php') ?>
            </header>
            <style>
                .card_data1 {
                margin: auto;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.25);
                border: 1pz solid black;
                margin-bottom: 50px;
                height: 14cm;
                background-color: white;
                margin-top: 20px;
                }
                @media (max-width: 1600px) {
                .card_data1{
                width: 36%;
                }
                }
                @media (max-width: 900px) {
                .card_data1{
                width: 80%;
                }
                }
                .card_bb{
                width: 80%;
                margin: auto;
                }
                .loginerr{
                text-align: center;
                padding: 10px;
                background-color: #ffa88b;
                border-radius: 5px;
                }

                .toast_success{
                        background-color: #ff9966;
                }

                .toast_error{
                    background-color: red;
                }
            </style>
            <div> &nbsp;</div>
            <!-- <div class="container"> -->
            <div class="card_data1">
                <div class="card_bb">
                    <?php if (isset($_SESSION['error'])!='' && !empty(isset($_SESSION['error']))) {?> 
                    <!-- <div class="loginerr"> <?php echo $_SESSION['error'] ?>  </div> -->
                    <div class="loginerr" style="display: none;" id="toast" role="alert"><?php echo $_SESSION['error'] ?></div>
                    <div> <?php unset($_SESSION['error']) ?>  </div>
                    <?php } ?>
                    <!--    <div class="col-sm-12 col-lg-12 col-md-12"> -->
        <form action="login.php">
        <div class="form-group">
        <h1 style="text-align:center;"><b>SIGN IN </b></h1>
        <!-- <h4 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px; text-align:center">Sign  into your account</h4> -->
        <label for="username">Username:</label>
        <input type="username" class="form-control" id="username" placeholder="Enter username" name="username">
        </div><br>
        <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" class="form-control" id="password" placeholder="Enter password" name="password">
        </div>
        <div style="text-align: center;padding: 6px;">
        <input href="" type="Submit" name="btnEditOk" value="Login" class="btn btn-success btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">
        </div>
        <div style="text-align: center;padding: 15px;">OR</div>
        <p class="mb-5 pb-lg-2" style="color: #393f81;text-align: center;">Don't have an account?</p><br>

        <div style="text-align: center;">
            <a href="student_registration.php" style="color: #ffffff;background-color: #03a9f4;padding: 10px;border-radius: 6px;">Register here</a>
        </div>
        
        </div>
        </form>
        </div>
        </div>
        <!-- </div> -->
        <footer id="mu-footer">
            <?php include('footer.php') ?>
        </footer>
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
<script type="text/javascript">
    var status = <?php echo $_SESSION['error_status']?>;
    if(status == 0){
        $('#toast').slideDown(200);
        setTimeout(
            function(){
                $('#toast').slideUp(200);
            },2000
        );
    }
</script>