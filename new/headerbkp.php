<?php
    if(!isset($_SESSION)) 
     { 
    	 session_start(); 
     } 
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title></title>
        <link rel="shortcut icon" href="assets/img/AES Logo.png" type="image/x-icon">
        <!-- <link href="http://fonts.cdnfonts.com/css/gotham" rel="stylesheet"  type='text/css'> -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <!--<link rel="stylesheet" href="../chatapp/chat_style.css">-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
        <link href="assets/css/font-awesome.css" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/css/slick.css">
        <link rel="stylesheet" href="assets/css/jquery.fancybox.css" type="text/css" media="screen" />
        <link id="switcher" href="assets/css/theme-color/default-theme.css" rel="stylesheet">
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/css/bootstrap.css" rel="stylesheet">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <!-- <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'> -->
        <!-- <link href='https://fonts.googleapis.com/css?family=Roboto:400,400italic,300,300italic,500,700' rel='stylesheet' type='text/css'> -->
    </head>
    <style type="text/css">
        @font-face {
        font-family: 'Gotham';
        font-style: normal;
        font-weight: 400;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamBook.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: italic;
        font-weight: 400;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamBookItalic.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: normal;
        font-weight: 300;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamLight.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: italic;
        font-weight: 300;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamLightItalic.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: normal;
        font-weight: 500;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamMedium.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: normal;
        font-weight: 500;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamMedium_1.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: italic;
        font-weight: 500;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamMediumItalic.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: normal;
        font-weight: 700;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamBold.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: normal;
        font-weight: 700;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/Gotham-Bold.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham';
        font-style: italic;
        font-weight: 700;
        src: local('Gotham'), url('https://fonts.cdnfonts.com/s/14898/GothamBoldItalic.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham Black';
        font-style: normal;
        font-weight: 500;
        src: local('Gotham Black'), url('https://fonts.cdnfonts.com/s/14898/Gotham-Black.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham Light';
        font-style: normal;
        font-weight: 500;
        src: local('Gotham Light'), url('https://fonts.cdnfonts.com/s/14898/Gotham-Light.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham Thin';
        font-style: normal;
        font-weight: 500;
        src: local('Gotham Thin'), url('https://fonts.cdnfonts.com/s/14898/Gotham-Thin.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham XLight';
        font-style: normal;
        font-weight: 500;
        src: local('Gotham XLight'), url('https://fonts.cdnfonts.com/s/14898/Gotham-XLight.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham Book';
        font-style: italic;
        font-weight: 500;
        src: local('Gotham Book'), url('https://fonts.cdnfonts.com/s/14898/Gotham-BookItalic.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham Thin';
        font-style: italic;
        font-weight: 500;
        src: local('Gotham Thin'), url('https://fonts.cdnfonts.com/s/14898/Gotham-ThinItalic.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham Ultra';
        font-style: italic;
        font-weight: 500;
        src: local('Gotham Ultra'), url('https://fonts.cdnfonts.com/s/14898/Gotham-UltraItalic.woff') format('woff');
        }
        @font-face {
        font-family: 'Gotham XLight';
        font-style: italic;
        font-weight: 500;
        src: local('Gotham XLight'), url('https://fonts.cdnfonts.com/s/14898/Gotham-XLightItalic.woff') format('woff');
        }
        @media (max-width: 320px) {
        .prwitc {
        color: white;
        text-align: center;
        font-weight: 500;
        font-size: 10px !important;
        }
        }
        .prwitc{
        color: white;
        text-align: center;
        font-weight: 500;
        /*margin-top: 8%;*/
        font-size: 143%;
        }  
        .sidenav {
        height: 100%;
        width: 0;
        position: fixed;
        z-index: 1;
        top: 0;
        left: 0;
        background-color: #00000099;
        overflow-x: hidden;
        transition: 0.5s;
        padding-top: 60px;
        }
        .sidenav a {
        padding: 8px 8px 8px 32px;
        text-decoration: none;
        font-size: 25px;
        color: #ffffff;
        display: block;
        transition: 0.3s;
        }
        .sidenav a:hover {
        color: #f1f1f1;
        }
        .sidenav .closebtn {
        position: absolute;
        top: 0;
        right: 25px;
        font-size: 36px;
        margin-left: 50px;
        }
        .dropdown-container {
        display: none;
        background-color: #262626;
        padding-left: 8px;
        }
        @media screen and (max-height: 450px) {
        .sidenav {padding-top: 15px;}
        .sidenav a {font-size: 18px;}
        }
        #hover11 a:hover{
        background: white !important;
        width: 100%;
        }
        .header-img{
        width: 43%;
        }
    </style>
    <body>
        <!-- <a class="scrollToTop" href="#"> -->
       <!--  <i class="fa fa-angle-up"></i>      
        </a> -->
        <section class="row" style="">
            <nav style=" background-color: #00000075;padding: 20px;" class=" navbar-fixed-top">
                <div id="mySidenav" class="sidenav">
                    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()" >&times;</a>
                    <div id="hover11">
                        <a class="dropdown-btn">The Club <i class="fa fa-caret-down"></i></a>
                        <div class="dropdown-container">
                            <a href="about.php">About RWITC</a>
                            <a href="vision_mission.php">Vision-Mission</a>
                            <a class="dropdown-btn" >Organization And Management <i class="fa fa-caret-down"></i></a>
                            <div class="dropdown-container">
                                <a href="structure.php" style="margin-left: 15px">Structure</a>
                                <a href="managing_Committee.php" style="margin-left: 15px">Managing Committee</a>
                                <a href="stewardsOfclub.php" style="margin-left: 15px">Stewards of the Club</a>
                                <a href="boardofAppeal.php" style="margin-left: 15px">Board of Appeal</a>
                                <a href="working_group.php" style="margin-left: 15px">Working Group</a>
                            </div>
                            <a class="dropdown-btn">History<i class="fa fa-caret-down" style="margin-left:10px"></i></a>
                            <div class="dropdown-container">
                                <a href="timeline.php" style="margin-left: 15px">Timeline / Major Events</a>
                                <a href="bequathing.php" style="margin-left: 15px">Bequeathing a Colonial Legacy</a>
                            </div>
                            <a class="dropdown-btn">Charities<i class="fa fa-caret-down" style="margin-left:10px"></i></a>
                            <div class="dropdown-container">
                                <a href="charityracedays.php" style="margin-left: 15px">Charity Race Days</a>
                            </div>
                            <a href="contribute_community.php">Contributing to the Community</a>
                            <a href="responsible_gambing.php">Responsible gambling</a>  
                            <a href="carrers.php">Careers</a>  
                            <a href="contact_us.php">Contact Us</a>  
                            <!-- <a class="dropdown-btn">Organization And Management <i class="fa fa-caret-right"></i></a> -->
                        </div>
                        <a class="dropdown-btn">Horse Racing<i class="fa fa-caret-down"></i></a>
                        <div class="dropdown-container">
                            <a href="Medication Rules.pdf">Medication Rules 2022</a>
                            <!-- <a href="sweepstakes.php">Sweepstake Entries</a> -->
                            <a href="beginnersGuide.php">Beginners Guide</a>
                            <a href="rulesOfRacing.pdf">Rules of Racing</a>
                            <a href="racingCalendar.pdf">Racing Calendar</a>  
                            <a href="Memorandum &amp; Articles of Association 2021.pdf">Memorandum &amp; Articles of Association</a>
                            <!-- <a href="stewardsReport.php">Notice From Stewards</a>   -->
                            <!-- <a href="horseracing/readyreckoner.php">Ready Reckoner</a>   -->
                            <!-- <a href="trainerStatistics.php">Trainer's Statistics</a>   -->
                            <!-- <a href="jockeyStatistics.php">Jockey's Statistics</a>   -->
                            <!-- <a href="jockey_weights.php">Jockey's Riding Weight</a>   -->
                            <!-- <a href="horsebodyWeight.php">Body Weight of Horses</a>   -->
                            <!-- <a href="record_timings.php">Record Timings</a>   -->
                            <a href="standard_timings.pdf">Standard Timings</a>  
                            <!-- <a href="saddleCloth.php">Saddle Cloth Numbers</a>   -->
                        </div>
                        <a class="dropdown-btn">Betting & Entertainment<i class="fa fa-caret-down"></i></a>
                        <div class="dropdown-container">
                            <a href="betting_overview.php">Overview</a>
                            <a href="betting_beginnersGuide.php">Beginners Guide</a>
                            <a href="betting_waggeringTerms.php">Wagering Terms</a>
                            <a href="betting_bettingPools.php">Betting Pools</a>
                            <a href="betting_bettingChannels.php">Betting Channels</a>
                            <a href="betting_deductionNorms.php">Deduction Norms</a>
                        </div>
                        <a class="dropdown-btn">Membership<i class="fa fa-caret-down"></i></a>
                        <div class="dropdown-container">
                            <a href="membership_overview.php">Overview</a>
                            <a href="membership_privileges.php">Membership Privileges</a>
                            <a href="membership_categories.php">Categories</a>
                            <a href="membership_rulesAndRegulations.php">Rules &amp; Regulations</a>
                            <a href="membership_lawnFacilities.php">Lawn &amp; Facilities Booking Forms</a>
                        </div>
                        <a class="dropdown-btn">Come Racing<i class="fa fa-caret-down"></i></a>
                        <div class="dropdown-container">
                            <a href="comeracing_overview.php">Overview</a>
                            <a href="comeracing_mumbai_race_course.php">Mumbai Race Course</a>
                            <a href="comeracing_pune_race_course.php">Pune Race Course</a>
                            <a href="comeracing_how_to_get_there.php">How to get there</a>
                            <a href="comeracing_racecource_services_others.php">Race Course Services & Others</a>
                        </div>
                        <a class="dropdown-btn">Avertising & Sponsorship<i class="fa fa-caret-down"></i></a>
                        <div class="dropdown-container">
                            <a href="advertising_sponsorship_overview.php">Overview</a>
                            <a href="advertisingSponsorprivileges.php">Sponsor's Privileges</a>
                            <a href="advertising_sponsorship_opportunities.php">Avertising & Sponsorship Opportunities</a>
                            <a href="advertising_contactus.php">Contact Us</a>
                        </div>
                        <a class="dropdown-btn">Downloads <i class="fa fa-caret-down"></i></a>
                        <div class="dropdown-container">
                            <a href="forms.php">Forms</a>
                            <a href="aplication_forms/CHART.pdf" target="blank">Chart</a>
                            <a href="aplication_forms/PROSPECTUS.pdf" target="blank"> Prospectus</a>
                        </div>
                        <a href="#">About</a>
                        <a href="#">Services</a>
                        <a href="#">Clients</a>
                        <a href="#">Contact</a>
                    </div>
                </div>
                <div id="" class="">
                    <div class="row" style="display: flex;align-items: center;">
                        <div class="col-sm-4" style="text-align-last: center;">
                            <a class="" href="index.php">
                            <img src="img/rwitc_logo_white.png" class="header-img" ></a>
                        </div>
                        <div class="col-sm-4">
                            <p class="prwitc">Royal Western India Turf Club Ltd.</p>
                        </div>
                        <div class="col-sm-4" style="text-align-last: center;">
                            <span style="font-size:30px;cursor:pointer;color: white;" onclick="openNav()">&#9776;</span>
                        </div>
                    </div>
                </div>
                <!-- </div> -->
            </nav>
        </section>
        <script>
            function openNav() {
              document.getElementById("mySidenav").style.width = "auto";
            }
            
            function closeNav() {
              document.getElementById("mySidenav").style.width = "0";
            }
        </script>
        <script>
            window.onscroll = function() {myFunction()};
            
            var navbar = document.getElementById("nav");
            var sticky = navbar.offsetTop;
            
            function myFunction() {
            	navbar.classList.add("sticky")
            
            }
        </script>
        <script>
            /* Loop through all dropdown buttons to toggle between hiding and showing its dropdown content - This allows the user to have multiple dropdowns without any conflict */
            var dropdown = document.getElementsByClassName("dropdown-btn");
            var i;
            
            for (i = 0; i < dropdown.length; i++) {
              dropdown[i].addEventListener("click", function() {
            	this.classList.toggle("active");
            	var dropdownContent = this.nextElementSibling;
            	if (dropdownContent.style.display === "block") {
            	  dropdownContent.style.display = "none";
            	} else {
            	  dropdownContent.style.display = "block";
            	}
              });
            }
        </script>