<?php

    if(!isset($_SESSION)) 

     { 

       session_start(); 

     }

    $url = $_SERVER['HTTP_HOST'];

        

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <?php if($url == 'www.rwitc.com'){ ?>

    <base href="https://www.rwitc.com/new/" />

    <base src="https://www.rwitc.com/new/" />

    <?php } else { ?>

    <base href="https://rwitc.com/new/" />

    <base src="https://rwitc.com/new/" />

    <?php } ?>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="assets/img/AES Logo.png" type="image/x-icon">

    <!-- <link href="http://fonts.cdnfonts.com/css/gotham" rel="stylesheet"  type='text/css'> -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--<link rel="stylesheet" href="../chatapp/chat_style.css">-->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />

    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <link href="assets/css/font-awesome.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="assets/css/slick.css">



    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.css" />

    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.css" />



    <link rel="stylesheet" href="assets/css/jquery.fancybox.css" type="text/css" media="screen" />

    <link id="switcher" href="assets/css/theme-color/default-theme.css" rel="stylesheet">

    <link href="assets/css/style.css" rel="stylesheet">

    <link href="assets/css/style.css" rel="stylesheet">

    <link href="assets/css/bootstrap.css" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Google tag (gtag.js) -->

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-ZW07R69EQN"></script>

    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }

    gtag('js', new Date());



    gtag('config', 'G-ZW07R69EQN');
    </script>

    <title>RWITC</title>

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

.navbar{
    background-image: url('https://rwitc.com/images/rwitc_nav_banner_3_2.jpeg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 150px;
    /* width: 90%; */
    /*  
    display: flex;
    align-items: center;
    justify-content: space-between; */
}

.camera_icon {

    display: none;

}



.prwitc {

    margin: 0 0 0px;

    color: white;

    text-align-last: center;

    font-weight: 500;

    /*margin-top: 8%;*/

    font-size: 35px;

}



#lgMenur {

    height: 100%;

    top: 0;

    background-color: #00000099;

    padding-top: 60px;

    width: auto;

    left: -400px;

    box-shadow: 2px 2px 3px #eeeeee4a;

    position: absolute;

    z-index: 11;

    transition: all 0.25s;

    -webkit-transition: all 0.25s;

}



.header-img {

    width: 73%;

}

.img11 {

    width: 7%;

}

.livebtn {

    font-size: 13px;

}



#menur {

    color: green;

    left: 60px;

    top: -20px;

    font-size: 4em;

    font-weight: 800;

    z-index: 111;

    cursor: pointer;

    text-align: center;

    transition: all 0.5s;

    -webkit-transition: all 0.25s;

    position: absolute;

}



#menur:hover {

    transform: rotate(90deg);

    color: #FF9900;

}





#exit {

    position: absolute;

    right: 10px;

    padding: 0px;

    top: 5px;

    font-size: 4em;

    color: white;

    font-weight: 500;

    cursor: pointer;

    transition: all 0.25s;

    -webkit-transition: all 0.25s;

}

#exit:hover {

    color: #FF9900;

}



#lgMenur.enter {

    opacity: 1;

    left: 0px;

}



.galleryimg {

    width: 60%;

    border-radius: 13px;

}



nav ::-webkit-scrollbar {

    background: transparent;

}



nav {

    position: relative;

}



nav ul li a {

    display: block;

    /*background: #ebebeb;*/

    padding: 10px 15px;

    color: #fff;

    text-decoration: none !important;

    -webkit-transition: 0.2s linear;

    -moz-transition: 0.2s linear;

    -ms-transition: 0.2s linear;

    -o-transition: 0.2s linear;

    transition: 0.2s linear;

    font-size: 16px !important;

}



nav ul li a:hover {

    background: #3c763d;

    color: #fff;

}

nav ul li a .fa {

    width: 16px;

    text-align: center;

    margin-right: 5px;

    float: right;

}



nav ul li ul li a {

    background: #3c763d;

    border-left: 4px solid transparent;

    padding: 10px 20px;

    font-size: 16px !important;

    color: white !important;



}

nav ul li ul li a:hover {

    background: #ebebeb;

    border-left: 4px solid #3498db;

}



nav ul li ul li a:active,
a:focus {

    color: #fff !important;

}



.h4 {

    color: #fff !important;

}



section nav a {

    display: block !important;

}

/* Tooltip styling */
    /* .svg-wrapper::after { */
        /* content: "Youtube"; Tooltip text */
        /* position: absolute; */
        /* bottom: 100%; Position above the SVG */
        /* left: 50%;
        transform: translateX(-50%);
        background-color: white;
        color: black;
        padding: 5px;
        border-radius: 3px;
        font-size: 12px;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
        pointer-events: none; */

        /* content: "Youtube";
        padding: 8px;
        
        border-radius: 4px;
        position: absolute;
        color: #000000;
        top: 50%;
        right: -1%;
        letter-spacing: 1.5px;
        left: 50%;
        width: max-content;
        background-color: #fff;
        opacity: 0;
        font-size: 10px;
        visibility: hidden;
        transform: translate(-50%, 18px) scale(0.8);
        transition: visibility, opacity, transform 200ms;
        z-index: 1;
    } */

    /* Show tooltip on hover */
    /* .svg-wrapper:hover::after {
        opacity: 1;
        visibility: visible;
    } */

/*media query of header*/

.nav_banner{
    height: 110px;
    width: 100%;
}

.nav_banner_div{
    height: 110px;
}

@media (min-width : 250px) and (max-width : 320px) {

    .navbar{
        background-image: url('https://rwitc.com/images/rwitc_nav_banner_mob_3_2.jpeg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 150px;
        /* width: 90%; */
        /*  
        display: flex;
        align-items: center;
        justify-content: space-between; */
    }

    #menur {

        position: relative !important;

        bottom: 65px !important;

        left: 10px;

        top: unset;

    }





    .galleryimg {

        display: none;

    }

    .lastend1 {

        height: 0px;

    }

    .font11 {

        font-weight: 500 !important;

        font-size: 24px !important;

        line-height: 34px !important;

    }



    .livebtn {

        font-size: 8px;

    }

    .camera_icon {

        display: block;

        width: 30%;

        border-radius: 13px;

        margin-left: -19%;

    }



    .lastend .img11 {

        position: relative !important;

        left: 20px !important;

    }

}


@media (min-width : 430px) and (max-width : 780px) {
    .navbar{
        background-image: url('https://rwitc.com/images/rwitc_nav_banner_mob_3_2.jpeg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 150px;
        /* width: 90%; */
        /*  
        display: flex;
        align-items: center;
        justify-content: space-between; */
    }
    .galleryimg {
        
        display: none;
        
    }
    
    #menur {
        
        color: green;

        position: relative !important;
        
        bottom: 50px !important;
        
        left: 10px;
        
        top: unset;
        
    }
    


    li a label {

        font-size: 20px;
        
    }
    
    
    
    .camera_icon {
        
        display: block;
        
        width: 20%;
        
        border-radius: 13px;
        
        margin-left: 2%;

        margin-right: 15px;
        
    }

    .nav_banner{
        height: 100px;
        width: 100%;
    }

    .nav_banner_div{
        height: 100px;
    }
    
    
}


@media (min-width : 320px) and (max-width : 375px) {

    .navbar{
        background-image: url('https://rwitc.com/images/rwitc_nav_banner_mob_3_1.jpeg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 150px;
        /* width: 90%; */
        /*  
        display: flex;
        align-items: center;
        justify-content: space-between; */
    }

    .lastend .img11 {

        position: relative !important;

        left: 86px !important;

    }

    #menur {

        position: relative !important;

        bottom: 94px !important;

        left: 8px !important;

        top: unset;

    }

}


@media (min-width : 320px) and (max-width : 430px) {

    .navbar{
        background-image: url('https://rwitc.com/images/rwitc_nav_banner_mob_3_1.jpeg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 150px;
        /* width: 90%; */
        /*  
        display: flex;
        align-items: center;
        justify-content: space-between; */
    }

    #menur {

        color: green;
        
        position: relative !important;

        bottom: 52px !important;

        left: 10px;

        top: unset;

    }



    .img11 {

        width: 12%;

    }

    .galleryimg {

        display: none;

    }



    .lastend1 {

        height: 0px;

    }





    .livebtn {

        font-size: 10px;

    }

    .camera_icon {

        display: block;

        width: 28%;

        border-radius: 13px;

        margin-left: -17%;

    }

    .lastend .show_logo {

        display: none !important;

    }



    .lastend .img11 {

        width: 50px !important;

        position: relative;

        left: 112px;

    }

    .nav_banner{
        height: 80px;
        width: 100%;
    }

    .nav_banner_div{
        height: 80px;
    }




    /* nav {

        padding-top: 12px !important;

        padding-bottom: 12px !important;

    } */
}

@media (max-width : 320px){
    .suggestion{
        display: none !important;
    }
}
</style>

<body>

    <section>

        <nav style="background-color: #ffffff;padding: 0px 0px 0px 0px;margin-bottom: 0px;border-radius: unset !important;"
            class="navbar">

            <div
                style="display: flex;justify-content: flex-end;flex-wrap: wrap;align-items: center;text-align: -webkit-right;">

                
                    <div class="col-sm-1 ">

                        <a data-tooltip-content="Photo Gallery" href="photoGallery.php" class=" with-tooltip">

                            <img class="galleryimg" src="https://rwitc.com/new/img/photogallery1.jpeg">

                        </a>

                    </div>
                <a style="text-decoration: none !important;" href="suggestion_feedback.php"><span
                        data-tooltip-content="Suggestions" class="livebtn with-tooltip suggestion"
                        >Suggestions</span>

                </a>

                <a style="text-decoration: none !important;" href="email_to_chairman.php"><span
                        data-tooltip-content="Contact us" class="livebtn with-tooltip" style="margin: 5px;">Contact
                        us</span>

                </a>

                <a style="text-decoration: none !important;" href="index.php?#top_stories_custome"><span
                        data-tooltip-content="Top Stories" class="livebtn with-tooltip">Top Stories</span>
                        <!-- <a href="https://www.youtube.com/@rwitcltd9390/shorts"><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAMAAADXqc3KAAAAWlBMVEVHcEz/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/AAD/////goL/8PD/VVX/2tr/b2//pqb/w8P/CAj/LS3/DAzQdZ2dAAAAEnRSTlMALbQJZNAh89rAUDzooot6DQzsK0BtAAAAmklEQVQoka2S0Q6DIAxFO7CFAopDxM1t//+bM0YYLjx6ni73hLQJAFyMJKLbzhZkLj0zIuqDLTIP49ZzaIASbKsPwYJvCw99jinVogeRY1yelRBQZsd5Wh5F8ElM0/o+TvpPlDtnMf+mYDV8Xqu9uKz7SvFz2mrIsa5DGMCEJh2MqtWrOwAJ1M6pgnMaBe0vQtaYrmCMpWu/wRcc8xkKZTT+JgAAAABJRU5ErkJggg==" alt="youtube" style="height: 45px;"></a> -->
                        <a href="https://www.youtube.com/@rwitcltd9390/shorts">
                        <!-- License: Logo. Made by HashiCorp: https://github.com/hashicorp/design-system -->
                        <!-- <div class="svg-wrapper"> -->
                        <svg width="55px" height="50px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none" style="margin-right: 10px;margin-top: 3px;"><path fill="red" d="M14.712 4.633a1.754 1.754 0 00-1.234-1.234C12.382 3.11 8 3.11 8 3.11s-4.382 0-5.478.289c-.6.161-1.072.634-1.234 1.234C1 5.728 1 8 1 8s0 2.283.288 3.367c.162.6.635 1.073 1.234 1.234C3.618 12.89 8 12.89 8 12.89s4.382 0 5.478-.289a1.754 1.754 0 001.234-1.234C15 10.272 15 8 15 8s0-2.272-.288-3.367z"/><path fill="#ffffff" d="M6.593 10.11l3.644-2.098-3.644-2.11v4.208z"/></svg>
                        <!-- </div> -->
                        </a>
                        <!-- <div style="width: 25px; height:20px; margin-left:5px; background-color:white;"><a style="text-decoration: none !important;" href="https://www.youtube.com/@rwitcltd9390/shorts"><i  data-tooltip-content="Youtube" style=" font-size: 40px;color: #FF0000;padding: 0px 0px 0px 0px;" class="fa-brands fa-youtube with-tooltip" data-placement="bottom" aria-hidden="true"></i></a></div> -->
                        <a data-tooltip-content="Photo Gallery" href="photoGallery.php" class="camera_icon">
                            
                            <img class="camera_icon with-tooltip" src="https://rwitc.com/new/img/photogallery1.jpeg">
                            
                        </a>
                        

            </div>

        

            <div style=" background-color: transparent;padding: 0px;">

            <div id="lgMenur" style="min-height:650px;overflow: scroll;width:auto;">

                <span id="exit">&times;</span>

                <ul>

                    <li class='sub-menu sub '><a class="h4 "><label style="color:#fff">The Club</label>
                            <div class='fa fa-caret-down right'></div>
                        </a>

                        <ul>

                            <li><a href="about.php">About RWITC</a></li>

                            <li><a href="vision_mission.php">Vision & Mission</a></li>

                            <li class='sub-menu'><a>Organization And Management<div class='fa fa-caret-down right'>
                                    </div></a>

                                <ul>

                                    <li><a href="structure.php" style="margin-left: 15px">Structure</a></li>

                                    <li><a href="managing_committee.php" style="margin-left: 15px">Managing
                                            Committee</a></li>

                                    <li><a href="stewardsOfclub.php" style="margin-left: 15px">Stewards of the Club</a>
                                    </li>

                                    <li><a href="boardofAppeal.php" style="margin-left: 15px">Board of Appeal</a></li>

                                    <li><a href="https://rwitc.com/news/WORKINGGROUPS2023-24.pdf" target="_blank"
                                            style="margin-left: 15px">Working Group</a></li>

                                </ul>

                            </li>

                            <li class='sub-menu'><a>History<div class='fa fa-caret-down right'></div></a>

                                <ul>

                                    <li><a href="timeline.php" style="margin-left: 15px">Timeline / Major Events</a>
                                    </li>

                                    <li><a href="bequathing.php" style="margin-left: 15px">Bequeathing a Colonial
                                            Legacy</a></li>

                                </ul>

                            </li>

                            <li class='sub-menu'><a>Charities<div class='fa fa-caret-down right'></div></a>

                                <ul>

                                    <li><a class="fsize" href="charityracedays.php" style="margin-left: 15px">Charity
                                            Race Days</a></li>

                                </ul>

                            </li>

                            <li><a href="contribute_community.php">Contributing to the Community</a></li>

                            <li><a href="responsible_gambing.php">Responsible gambling</a></li>

                            <li><a href="carrers.php">Careers</a></li>

                            <li><a href="suggestion_feedback.php">Feedback</a></li>

                            <li><a href="email_to_chairman.php">Email to Chairman</a></li>

                            <li><a target="_blank" href="https://rwitc.com/news/MGT7.pdf">MGT - 7</a></li>

                            <li><a target="_blank" href="https://rwitc.com/news/MGT8.pdf">MGT - 8</a></li>
                            <li><a target="_blank" href="https://rwitc.com/news/ROCP1.pdf">Register of Contract - P1</a></li>

                            <li><a target="_blank" href="https://rwitc.com/news/ROCP2.pdf">Register of Contract - P2</a></li>



                        </ul>

                    </li>



                    <li class='sub-menu1 sub '><a class="h4 "><label style="color:#fff">Horse Racing</label>
                            <div class='fa fa-caret-down right'></div>
                        </a>

                        <ul>

                            <li><a href="Medication Rules.pdf">Medication Rules 2022</a></li>

                            <li><a href="beginnersGuide.php">Beginners Guide</a></li>

                            <li><a href="sweepstakes.php">Sweepstake Entries</a></li>

                            <li><a href="rulesOfRacing.pdf">Rules of Racing</a></li>

                            <li><a href="racingCalendar.pdf">Racing Calendar</a></li>

                            <li><a href="jockeyStatistics.php">Jockey's Statistics</a></li>

                            <li><a href="jockey_weights.php">Jockey's Riding Weight</a></li>

                            <li><a href="trainerStatistics.php">Trainer's Statistics</a></li>

                            <li><a href="Memorandum &amp; Articles of Association 2021.pdf">Memorandum &amp; Articles of
                                    Association</a></li>

                            <li><a href="stewardsReport.php">Notice From Stewards</a></li>

                            <li><a href="readyreckoner.php">Ready Reckoner</a></li>



                            <li><a href="body_weight_of_horse.php">Body Weight Of Horses</a></li>

                            <li><a href="record_timings.php">Record Timings</a> </li>

                            <li><a href="standard_timings.pdf">Standard Timings</a> </li>

                            <li><a href="sadlecloth.php">Saddle Cloth Numbers</a> </li>

                        </ul>

                    </li>



                    <li class='sub-menu2 sub '><a class="h4 "><label style="color:#fff">Betting & Entertainment</label>
                            <div class='fa fa-caret-down right'></div>
                        </a>

                        <ul>

                            <li> <a href="betting_overview.php">Overview</a></li>

                            <li> <a href="betting_beginnersGuide.php">Beginners luck in Racing</a></li>

                            <li> <a href="betting_waggeringTerms.php">Wagering Terms</a></li>

                            <li> <a href="betting_bettingPools.php">Betting Pools</a></li>
                            <li> <a href="National_Tote_Pools.php">National Tote Pools</a></li>
                            <li> <a href="betting_bettingChannels.php">Betting Channels</a></li>

                            <li> <a href="betting_deductionNorms.php">Deduction Norms</a></li>

                        </ul>

                    </li>



                    <li class='sub-menu3 sub '><a class="h4 "><label style="color:#fff">Membership</label>
                            <div class='fa fa-caret-down right'></div>
                        </a>

                        <ul>

                            <li><a href="membership_overview.php">Overview</a></li>

                            <li><a href="membership_privileges.php">Club Membership Privileges</a></li>

                            <li><a href="membership_categories.php">Categories</a></li>

                            <li><a href="https://rwitc.com/news/Affiliation.pdf" target="_blank">Affiliated Clubs With
                                    RWITC</a></li>

                            <!-- <li><a href="membership_lawnFacilities.php">Lawn &amp; Facilities Booking Forms</a></li> -->

                        </ul>

                    </li>

                    <li class='sub-menu4 sub '><a class="h4 "><label style="color:#fff">Come Racing</label>
                            <div class='fa fa-caret-down right'></div>
                        </a>

                        <ul>

                            <li><a href="comeracing_overview.php">Overview</a></li>

                            <li><a href="comeracing_mumbai_race_course.php">Mumbai Race Course</a></li>

                            <li><a href="comeracing_pune_race_course.php">Pune Race Course</a></li>

                            <li><a href="comeracing_how_to_get_there.php">How to get there</a></li>

                            <li><a href="comeracing_racecource_services_others.php">Race Course Services & Others</a>
                            </li>

                        </ul>

                    </li>



                    <li class='sub-menu5 sub '><a class="h4 "><label style="color:#fff">Advertising &
                                Sponsorship</label>
                            <div class='fa fa-caret-down right'></div>
                        </a>

                        <ul>

                            <li><a href="advertising_sponsorship_overview.php">Overview</a></li>

                            <li><a href="advertisingSponsorprivileges.php">Sponsor's Privileges</a></li>

                            <li><a href="advertising_sponsorship_opportunities.php">Advertising & Sponsorship
                                    Opportunities</a></li>

                            <li><a href="advertising_contactus.php">Contact Us</a></li>

                        </ul>

                    </li>



                    <li class='sub-menu6 sub '><a class="h4 "><label style="color:#fff">Downloads</label>
                            <div class='fa fa-caret-down right'></div>
                        </a>

                        <ul>

                            <li><a href="forms.php">Forms</a></li>

                            <li><a href="aplication_forms/CHART.pdf" target="blank">Chart</a></li>

                            <li><a href="aplication_forms/PROSPECTUS.pdf" target="blank"> Prospectus</a></li>

                        </ul>

                    </li>



                    <!--  <li class=""><a class="h4" href="about.php">About</a></li>

                        <li class=""><a class="h4" href="#">Services</a></li>

                        <li class="text-uppercase"><a class="h4" href="#">Clients</a></li> -->

                    <li class=""><a class="h4" href="contact_us.php">Contact Us</a></li>

                </ul>

            </div>

            <div id="" class="showon_desktop">

                <div class="row" style="display: flex;align-items: center;flex-wrap: wrap;">

                    <div class="col-sm-1 lastend1">

                        <span style="font-size:30px;" id="menur"><i class="fa fa-bars" aria-hidden="true"></i></span>

                    </div>

                    <div class="col-sm-10 lastend " style="margin-bottom: 0px;">

                        <a href="index.php" style="text-decoration: none !important;">
                            <!-- <p class="prwitc"><img src="https://rwitc.com/new/img/rwitc_logo_white.png" class="img11">
                                <span class="show_logo">Royal Western India Turf Club Ltd.</span></p> -->
                                <!-- <img src="https://rwitc.com/images/rwitc_nav_banner_2.jpeg" alt="nav_ban" style="height:100px;width:100%;"> -->
                                 <!-- <picture>
                                    
                                    <source srcset="https://rwitc.com/images/rwitc_nav_banner_3.jpeg" media="(min-width: 768px)">
                         
                                    <source srcset="https://rwitc.com/images/rwitc_nav_banner_3_mob.jpeg" media="(max-width: 767px)">
                                   
                                    <img
                                        src="https://rwitc.com/images/rwitc_nav_banner_3.jpeg"
                                        alt="nav_ban"
                                        class="nav_banner"
                                    >
                                    </picture> -->

                        </a>

                    </div>




                </div>

            </div>

            </div>
        </nav>
    </section>

    <script type="text/javascript">
    $(document).ready(function() {

        $("#menur").on("click", function() {

            $("#menur").css("opacity", "0");

            $("#lgMenur").addClass("enter");

        });



        $("#exit").on("click", function() {

            $("#lgMenur").removeClass("enter");

            $("#menur").css("opacity", "1");

        });



        $("test1").hide();

    });
    </script>

    <script type="text/javascript">
    // $('.sub-menu ul').hide();

    // $(".sub-menu a").click(function () {

    //     $(this).parent(".sub-menu").children("ul").slideToggle();

    //     // $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");

    // });



    $('.sub ul').hide();

    $(".sub-menu a").click(function() {

        $(".sub-menu1 ul, .sub-menu2 ul,.sub-menu3 ul,.sub-menu4 ul,.sub-menu5 ul,.sub-menu6 ul").hide();

        $(this).parent(".sub-menu").children("ul").slideToggle();

        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");



    });



    $(".sub-menu1 a").click(function() {

        $(".sub-menu ul, .sub-menu2 ul,.sub-menu3 ul,.sub-menu4 ul,.sub-menu5 ul,.sub-menu6 ul").hide();

        $(this).parent(".sub-menu1").children("ul").slideToggle();

        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");

    });



    $(".sub-menu2 a").click(function() {

        $(".sub-menu ul, .sub-menu1 ul,.sub-menu3 ul,.sub-menu4 ul,.sub-menu5 ul,.sub-menu6 ul").hide();

        $(this).parent(".sub-menu2").children("ul").slideToggle();

        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");

    });



    $(".sub-menu3 a").click(function() {

        $(".sub-menu ul, .sub-menu2 ul,.sub-menu1 ul,.sub-menu4 ul,.sub-menu5 ul,.sub-menu6 ul").hide();

        $(this).parent(".sub-menu3").children("ul").slideToggle();

        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");

    });



    $(".sub-menu4 a").click(function() {

        $(".sub-menu ul, .sub-menu2 ul,.sub-menu3 ul,.sub-menu1 ul,.sub-menu5 ul,.sub-menu6 ul").hide();

        $(this).parent(".sub-menu4").children("ul").slideToggle();

        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");

    });



    $(".sub-menu5 a").click(function() {

        $(".sub-menu ul, .sub-menu2 ul,.sub-menu3 ul,.sub-menu4 ul,.sub-menu1 ul,.sub-menu6 ul").hide();

        $(this).parent(".sub-menu5").children("ul").slideToggle();

        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");

    });



    $(".sub-menu6 a").click(function() {

        $(".sub-menu ul, .sub-menu2 ul,.sub-menu3 ul,.sub-menu4 ul,.sub-menu1 ul,.sub-menu1 ul").hide();

        $(this).parent(".sub-menu6").children("ul").slideToggle();

        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");

    });
    </script>