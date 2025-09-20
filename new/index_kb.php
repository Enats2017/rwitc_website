<?php







    include"config.php";



    include"header.php";



    $erp_pre_race_data = mysqli_query($conn,"SELECT racedate FROM `erp_pre_race` GROUP BY racedate  ORDER BY racedate DESC LIMIT 4");



    $erp_pre_race = array();



    while ($prevalue = mysqli_fetch_assoc($erp_pre_race_data)){



        $erp_pre_race[] = $prevalue;



    }



    $erp_post_race_data = mysqli_query($conn,"SELECT racedate FROM erp_post_race GROUP BY racedate  ORDER BY racedate DESC LIMIT 4");



    $erp_post_race = array();



    while ($postvalue = mysqli_fetch_assoc($erp_post_race_data)){



        $erp_post_race[] = $postvalue;



    }



    $tricker_datass = mysqli_query($conn,"SELECT * FROM tickers WHERE `published` = 'Y' ORDER BY `sort_order` ");



    $tricker_data = array();



    while($trickvalue = mysqli_fetch_assoc($tricker_datass)){



        $tricker_data[] = $trickvalue;



    }



    $articles_datass = mysqli_query($conn,"SELECT id,title,UNIX_TIMESTAMP(created) as created,body,published,new  FROM articles WHERE published='Y' ORDER BY created DESC LIMIT 5");



    $articles_data = array();



    while($articlesvalue = mysqli_fetch_assoc($articles_datass)){



        $articles_data[] = $articlesvalue;



    }



    $trackworkList = mysqli_query($conn,"SELECT id,trackwork_date,trackwork,published FROM trackwork WHERE published='Y' ORDER BY trackwork_date DESC"); 



    $trackdata = array();



    while ($trackvalue = mysqli_fetch_assoc($trackworkList)){



        $trackdata[] = $trackvalue;



    }



    $linkbox1 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `value` FROM `config` WHERE `id` = '2' "));







    $sponserList = mysqli_query($conn,"SELECT * FROM sponsoroftheday WHERE 1=1 ORDER BY `sort_order`"); 



    $sponser = array();



    while ($sponservalue = mysqli_fetch_assoc($sponserList)){



        $sponser[] = $sponservalue;



    }







    $myDate = date("Y-m-d");







    $bannerList = mysqli_query($conn,"SELECT * FROM banner WHERE 1=1 ORDER BY `sort_order`"); 



    $banner = array();



    foreach ($bannerList as $key => $value) {



        if ($key == 0) {



            $active = 'active';



        } else {



            $active = '';



        }







        $banner[] = array(



            'id' => $value['id'],



            'banner_id' => $value['banner_id'],



            'active' => $active,



            'title' => $value['title'],



            'source' => $value['source'],



        );



    }



      



    $sponsorList = mysqli_query($conn,"SELECT * FROM sponsor ORDER BY `sort_order` ASC"); 



    $sponsor = array();



    if ($sponsorList->num_rows > 0) {



      // output data of each row



      while($row = $sponsorList->fetch_assoc()) {



        $sponsor[] = array(



            'id' => $row['id'],



            'link' => $row['link'],



            'title' => $row['title'],



            'source' => $row['source'],



        );



      }



    }



    // echo"<pre>";print_r($sponsor);exit();







    $sql = "SELECT `value` from `config` where `id` = '2' ";



    $res = mysqli_query($conn,$sql);



    $data = mysqli_fetch_assoc($res);







?>



<meta charset="utf-8">



  <meta name="viewport" content="width=device-width, initial-scale=1">



  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />


  



<style type="text/css">



    



            span, a, a:hover {



            text-decoration: none;



            color: inherit;



            }



           



            .other_carousel .item {



                text-align: center;



                padding: 22px 61px;



                -webkit-box-shadow: 0 0px 25px rgb(0 0 0 / 7%);



                box-shadow: 0 0px 25px rgb(0 0 0 / 7%);



                border-radius: 20px;



                border: 0px solid rgba(0, 0, 0, 0.07);



                margin-bottom: 31px;



                -webkit-transition: all .5s ease 0;



                transition: all .5s ease 0;



                transition: all 0.5s ease 0s;



                width: 100%;



                height: auto;



            }



           



            /*=================================RWITC RESPONSIVE===================================*/



            @media (min-width: 320px) and (max-width: 778px){



                .jack_img {



                    cursor: pointer;



                    width: 100% !important;



                    border-radius: 30px;



                    height: 350px;



                }



           



            



                .racecard-body {



                color: #fff;



                position: absolute;



                bottom: -43px;



                padding: 13px;



                }   



                .racecard {



                font-weight: bolder;



                font-size: 18px;



                color: white;



                }



                .racecard1 {



                font-size: 11px;



                }



                .racecard2 {



                display: flex;



                flex-direction: column-reverse;



                align-items: center;



                }



                



                .circleimg {



                margin-bottom: 30px;



                margin-top: 7%;



                width: 76%;



                height: 231px !important;



                border-radius: 50%;



                box-shadow: 8px 2px #003003;



                }



                .p1 {



                line-height: 30px;



                font-size: 20px !important;



                font-weight: bold;



                margin-top: 11px;



                }



                .p2 {



                line-height: 30px;



                font-size: 14px !important;



                color: #8a8a8a;



                }



                .sm6{



                text-align: center;



                }



            



            







            }



            label{



            font-size: 18px;



            color: #555;



            }



            .btn{



            width: 100%;



            background-color: #0075ff;



            margin-top: 13px;;



            height: 45px;



            border-radius: 6px;



            font-size: 25px;



            border: none;



            text-transform: uppercase;



            cursor: pointer;



            color: #fff;



            }



            .close{



            position: absolute;



            right: 6px;



            top: 0;



            font-size: 30px;



            cursor: pointer;



            }



            .loginerr {



            text-align: center;



            margin-top: 17px;



            padding: 9px;



            color: coral;



            padding: 17px;



            }



            .logot{



            display: none;



            }



            .prace{



            font-size: 18px;



            font-weight: 700;



            color: #ffffff;



            text-align: center;



            background-color: #11a14e;



            padding: 12px;



            border-radius: 36px;



            width: 100%;



            }



            body {



            font-family: Arial;



            margin: 0;



            }



            * {



            box-sizing: border-box;



            }



            img {



            vertical-align: middle;



            }



            .containerx {



            position: relative;



            padding: 1px;



            }



            



            .holder::-webkit-scrollbar {



            display: none;



            }



            /* Hide the images by default */



            .slides {



            display: none;



            }



            .slides img {



            width: 100%;



            }



            /* Hide the images by default */



            .slidesflex {



            display: none;



            



            }



            .slidesflex img {



            width: 100%;



            }



            /* Smartphones (portrait and landscape) ----------- */



            @media only screen and (max-width: 600px) {



            .prevContainer,



            .nextContainer {



            display: none;



            visibility: hidden;



            }



            }



            .prevContainer,



            .nextContainer {



            background-color: rgba(0, 0, 0, 0.3);



            position: absolute;



            top: 50%;



            transform: translate(0, calc(-50% - 54px));



            height: 54px;



            width: 54px;



            cursor: pointer;



            }



            .prevContainer {



            margin-left: 26px;



            left: 0;



            border-radius: 30px 0 0 30px;



            }



            .prev {



            position: relative;



            top: 50%;



            transform: translate(0, -50%);



            height: 34px;



            width: 32px;



            float: left;



            margin-left: 12px



            }



            .prev svg,



            .next svg {



            fill: white;



            }



            .nextContainer {



            margin-right: 26px;



            right: 0;



            border-radius: 0 30px 30px 0;



            }



            .next {



            position: relative;



            top: 50%;



            transform: translate(0, -50%);



            height: 34px;



            width: 32px;



            float: right;



            margin-right: 12px;



            }



            .next {



            position: relative;



            top: 50%;



            transform: translate(0, -50%);



            height: 34px;



            width: 32px;



            float: right;



            margin-right: 12px;



            }



            /* Container for image text */



            .caption-container {



            text-align: left;



            background-color: #222;



            padding: 2px 16px;



            color: white;



            }



            .row:after {



            content: "";



            display: table;



            clear: both;



            }



            /* Six columns side by side */



            .column {



            float: left;



            width: 16.66%;



            }











            .unset {



                text-align: unset !important;



                padding: unset !important;



                box-shadow: unset !important;



            }



            /* Add a transparency effect for thumbnail images */



            .slide-thumbnail {



            width: 100%;



            opacity: 0.6;



            cursor: pointer;



            }



            .active,



            .slide-thumbnail:hover {



            opacity: 1;



            }



            /*////////////////////////*/



            /* Font */



            .main{



            max-width: 1200px;



            margin: 0 auto;



            }



            h1 {



            font-size: 24px;



            font-weight: 400;



            text-align: center;



            }



            .img1 {



            border-radius: 36px;



            padding: 14px;



            height: 300px;



            width: 100%;



            vertical-align: middle;



            }



            .btn {



            color: #ffffff;



            padding: 0.8rem;



            font-size: 14px;



            text-transform: uppercase;



            border-radius: 4px;



            font-weight: 400;



            display: block;



            width: 100%;



            cursor: pointer;



            border: 1px solid rgba(255, 255, 255, 0.2);



            background: transparent;



            }



            .btn:hover {



            background-color: rgba(255, 255, 255, 0.12);



            }



           



            /*////////////////////css by ashik////////////////////////*/



            a {



            text-decoration: none;



            }



            .previousa {



            background-color: #04AA6D;



            color: white;



            margin-top: 13px;



            margin-bottom: 13px;



            }



            .nexta {



            background-color: #04AA6D;



            color: white;



            margin-top: 13px;



            margin-bottom: 13px;



            }



            .round {



            border-radius: 50%;



            }



            .circleimg{ 



            width: 63%;



            height: 353px;



            border-radius: 50%; 



            box-shadow: 12px 2px #003003; 



            }



            .p2{



            line-height: 30px;



            font-size: 16px;



            color: #8a8a8a;



            }



            .p1{



            margin-top: 10px;



            line-height: 30px;



            font-size: 25px;



            font-weight: bold;



            }







            .p99{



            line-height: 19px;



            font-size: 25px;



            font-weight: 500;



            padding: 7px;



            }



            .rows {



            



            margin-bottom: 40px; 



            margin-top: 40px; 



            }



            .wrappera {



            text-align: center;



            background-color: #008A4F;



            margin-bottom: 30px; 



            border-radius: 25px;



            



            }



            table{



            border-collapse: separate;



            border-spacing: 0;



            margin-top: 30px;



            width: 100%;



            /background-color: #008A44;/



            }



            th, td {



            text-align: left;



            color: #ffffff;



            border: 1px solid;



            text-align: center;



            }



            tr:first-child td:first-child{



            border-top-left-radius: 20px;



            }



            tr:last-child td:first-child{



            border-bottom-left-radius: 20px;



            }



            tr:first-child td:last-child{



            border-top-right-radius: 20px;



            }



            tr:last-child td:last-child{



            border-bottom-right-radius: 20px;



            }



          



            .col-sm-6,.col-sm-10,.col-sm-9,{



            margin-bottom: 30px



            }



            



           



           



            .img3{



            width: 60px;



            margin-right: 14px;



            margin-right: 14px;



            }



           



            .asktd {



            padding: 6px;



            }



            



            /*///////////////////////////*/



            /*media query*/



            @media only screen and (max-width: 425px){



            .play {



            padding: 8px;



            font-size: 10px;



            }



            



            }



            @media only screen and (min-width: 760px) and (max-width:768px ){



            .mar{



            width: 190px;



            }



            }



            @media only screen and (max-width: 320px){



            



            .heit {



            height: 439px;



            }



            .asktd {



            padding: 10px;



            }



            .circleimg{



            margin-bottom: 30px;



            width: 76%;



            height: 229px;



            border-radius: 50%;



            box-shadow: 8px 2px #003003;



            }



            .headpkg {



            margin-left: 10px;



            font-size: 20px;



            }



            .imgbanner {



            bottom: 357px;



            left: 234px;



            width: 37px;



            }



            .card-body p{



            padding-right: 10px;



            padding-left: 10px;



            }



            .imgpkj {



            width: 13%;



            }



           



            .img3 {



            width: 38px;



            margin-bottom: 10px;



            margin-right: 14px;



            margin-right: 14px;



            }



           



            }



            @media only screen and (min-width: 340px) and (max-width: 375px){



            



           



            .circleimg{



            margin-bottom: 30px;



            }  



            .headpkg {



            margin-left: 10px;



            font-size: 20px;



            } 



            .imgbanner {



            bottom: 171px;



            left: 279px;



            width: 37px;



            }



            .card-body p{



            padding-right: 10px;



            padding-left: 10px;



            }



            .imgpkj {



            width: 13%;



            }



            



            .img3 {



            width: 38px;



            margin-bottom: 10px;



            margin-right: 14px;



            margin-right: 14px;



            }



            



            .font11 {



            font-weight: 500 !important;



            font-size: 19px !important;



            line-height: 31px !important;



            }



            .fon {



            text-align: center !important;



            font-size: 13px !important;



            }



            



            }



            @media only screen and (min-width: 390px) and (max-width: 425px){



            



            



            .circleimg{



            margin-bottom: 30px;



            width: 76%;



            height: 231px;



            border-radius: 50%;



            box-shadow: 8px 2px #003003;



            } 



            .headpkg {



            margin-left: 10px;



            font-size: 20px;



            } 



            .imgbanner {



            bottom: 204px;



            left: 320px;



            width: 37px;



            }



            .card-body p{



            padding-right: 10px;



            padding-left: 10px;



            }



            .imgpkj {



            width: 13%;



            }



            



            .img3 {



            width: 46px;



            margin-bottom: 10px;



            margin-right: 14px;



            margin-right: 14px;



            }



           



            }



            @media only screen and (min-width: 440px) and (max-width: 768px){



            .aside3 {



            box-shadow: rgb(0 0 0 / 40%) 0px 2px 4px, rgb(0 0 0 / 30%) 0px 7px 13px -3px, rgb(0 0 0 / 20%) 0px -3px 0px inset;



            color: #ffffff;



            font-weight: 400;



            font-size: 23px;



            background-color: #3c763d;



            padding: 18px;



            width: auto;



            border-radius: 26px;



            text-align: center;



            }



            .aside2 {



            text-align: center;



            color: #3c763d;



            font-weight: bold;



            font-size: 35px;



            }



            .aside1 {



            text-align: center;



            color: #3c763d;



            font-weight: 500;



            font-size: 25px;



            }



           



            .heit {



            height: auto;



            }



            .asktd{



            padding: 10px;



            }



            .wrappera {



            margin: auto;



            }



            .circleimg {



            margin-bottom: 50px;



            margin-top: 25px;



            }



            .headpkg {



            margin-left: 10px;



            font-size: 20px;



            } 



            .imgbanner {



            bottom: 177px;



            left: 287px;



            width: 37px;



            }



            .card-body p{



            padding-right: 10px;



            padding-left: 10px;



            }



            .imgpkj {



            width: 13%;



            }



            .wrap{



            float: left; 



            width:100%;



            }



            .wrap {



            white-space:normal !important;



            }



            .img3 {



            width: 82px;



            margin-bottom: 10px;



            margin-right: 14px;



            margin-right: 14px;



            }



           



            }



            @media only screen and (min-width: 790px) and (max-width: 1024px){



            .racecard {



            font-weight: bolder;



            font-size: 13px;



            color: white;



            }



           



            .headpkg {



            margin-left: 10px;



            font-size: 30px;



            } 



           



            .imgbanner {



            bottom: 238px;



            left: 373px;



            width: 43px;



            }



            .card-body p{



            padding-right: 10px;



            padding-left: 10px;



            }



            .imgpkj {



            width: 13%;



            }



            .wrap{



            float: left; 



            width:100%;



            }



            .wrap {



            white-space:normal !important;



            }



            .img3 {



            width: 100px;



            margin-bottom: 10px;



            margin-right: 14px;



            margin-right: 14px;



            }



            



            }



            



            @media only screen and (min-width: 779px) and (max-width: 1024px){



            



            .racecard2 {



            display: none;



            flex-direction: column-reverse;



            align-items: flex-end;



            }



            }







            .rel{



                position: absolute ;



                bottom: 25%;



                color:white;



            }



            .font11{



                font-weight: 500;



                font-size: 38px;



                line-height: 49px;



            }



            







            .fon{



                text-align: center; 



                font-size: 32px;



            }



            



            .img_icon{



                width: 60px;



            }



           



            







            .spimg {



                width: auto !important;



                height: unset !important;



                margin-left:unset !important;



                margin-bottom: -6%;



                border-radius: 10px;



            }







          







            .marquee {



              position: relative;



              width: 100vw;



              max-width: 100%;



              height: 200px;



              overflow-x: hidden;



              padding: 30px



            }



            .marquee img{



                height: 110px;



                width: 130px;



            }



            .track {



              position: absolute;



              white-space: nowrap;



              will-change: transform;



              animation: marquee 15s linear infinite;



            }







            @keyframes marquee {



              from { transform: translateX(0); }



              to { transform: translateX(-100%); }



            }







            @media (min-width: 320px) and (max-width: 480px) {



                @keyframes marquee {



                    from { transform: translateX(0); }



                    to { transform: translateX(-100%); }



                }



            }







            @media (min-width: 481px) and (max-width: 2560px) {



                @keyframes marquee {



                    from { transform: translateX(0); }



                    to { transform: translateX(-52%); }



                }



            }







            @media (min-width: 768px) and (max-width: 1024px) {



                .tb_w{



                    width: 50%;



                }







                .tb_w2{



                    width: 100%;



                }



            }







               



            .jack_img {



                cursor: pointer;



                width: 100%;



                border-radius: 30px;



                height: 400px !important;



            }

            

  

             @media (min-width: 200px) and (max-width: 1078px) {

                #container123{

                    display: none;

                }

            } 



             @media (min-width: 1078px) and (max-width: 2600px) {

                #container55{

                    display: none;

                }

            } 

                

            .imagecard{

                height: 350px!important;

            }





    </style>



    <div id="myCarousel" class="carousel slide" data-ride="carousel">



        <div class="carousel-inner">



            <?php foreach ($banner as $key => $bvalue) { ?>



                <div class="item <?php echo $bvalue['active'] ?>" style="filter: brightness(90%);">



                    <img src="https://rwitc.com/images/<?php echo $bvalue['source'] ?>" style="width:100%;">



                </div>



            <?php } ?>



        </div>



        <a class="left carousel-control" href="#myCarousel" data-slide="prev">



            <span class="glyphicon glyphicon-chevron-left"></span>



            <span class="sr-only">Previous</span>



        </a>



        <a class="right carousel-control" href="#myCarousel" data-slide="next">



            <span class="glyphicon glyphicon-chevron-right"></span>



            <span class="sr-only">Next</span>



        </a>



    </div>



    <!-- </section> -->



    <div class="container-fluid">



        <div class="row" style="position: relative;top: 20px;">



            <?php if(isset($data['value']) && $data['value'] == 'Y'){ ?>



                <div class="col-sm-2" style="display:none"></div>



            <?php }else{?>



                <div class="col-sm-2">&nbsp;</div>



            <?php }?>







            <div class="col-sm-4">



                <a href="https://rwitc.com/news.php">



                    <img class="pimg" src="img/107th.png">



                </a>



            </div>



            <div class="col-sm-4">



                <a href="https://play.rwitc.com/">



                    <img class="pimg" src="img/playrwitc4.png">



                </a>



            </div>







            <?php if(isset($data['value']) && $data['value'] == 'Y'){ ?>



             <div class="col-sm-4">



                <a href="erp_raceresult.php?date=<?php echo date('Y-m-d', strtotime($myDate)); ?>">



                    <img class="pimg" src="/new/img/2banner.jpeg">



                </a>



            </div>



            <?php }else{?>



               <div class="col-sm-4" style="display:none">



                     <a href="erp_raceresult.php?date=<?php echo date('Y-m-d', strtotime($myDate)); ?>">



                        <img class="pimg" src="/new/img/2banner.jpeg">



                    </a>



                </div>



            <?php }?>







            <?php if(isset($data['value']) && $data['value'] == 'Y'){ ?>



                <div class="col-sm-2" style="display:none"></div>



            <?php }else{?>



                <div class="col-sm-2">&nbsp;</div>



            <?php }?>



        </div>



    </div>







    <div  style="background-color: #217A47; margin-bottom: 30px;margin-top: 40px;">



        <div class="container">



            <div class="row">



                <div class="col-sm-4 tb_w">



                        <table class="table">



                            <tr>



                                <td class="asktd" colspan="5" style="font-weight: bold;font-size: 17px;">Pre-Race</td>



                            </tr>



                            <tr>



                                <th class="" ></th>



                                <?php foreach ($erp_pre_race as $evalue){ ?>



                                    <th class="asktd" ><?php echo date("d/m",strtotime($evalue['racedate'])); ?></th>



                                <?php } ?>



                            </tr>



                            <tr>



                                <td class="asktd" >Handicaps</td>



                                <?php 



                                    foreach ($erp_pre_race as $evalue)   {



                                      $racedate_pass = $evalue['racedate'];



                                       if(strtotime($evalue['racedate']) <= 1664064000){



                                             echo "<td class='asktd'><a href='erp_handcaps.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } else if(file_exists("../run_races/Handicaps_".$evalue['racedate'].".html")) {



                                            echo "<td class='asktd'><a href='erp_handcaps.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } else {



                                            echo "<td class='asktd'>&nbsp;</td>";



                                        } 



                                    } 



                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" >Acceptances</td>



                                <?php



                                    foreach($erp_pre_race as $evalue) {



                                      $racedate_pass = $evalue['racedate'];



                                        if(strtotime($evalue['racedate']) <= 1664064000){



                                             echo "<td class='asktd'><a  href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } elseif(file_exists("../run_races/Acceptance_".$evalue['racedate'].".html")) {



                                                echo "<td class='asktd'><a  href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } else {



                                            echo "<td class='asktd'>&nbsp;</td>";



                                        }



                                    }



                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" >Declarations</td>



                                <?php



                                    foreach($erp_pre_race as $evalue) {



                                        if(strtotime($evalue['racedate']) <= 1664064000){



                                              echo "<td class='asktd'><a  href='erp_declarations.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } elseif(file_exists("../run_races/Declarations_".$evalue['racedate'].".html")) {



                                            echo "<td class='asktd'><a  href='erp_declarations.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } else {



                                            echo "<td class='asktd'>&nbsp;</td>";



                                        }



                                    }



                                ?>



                            </tr>



                            <tr id="top_stories_custome">



                                <td class="asktd" >Race Card</td>



                                <?php



                                    foreach($erp_pre_race as $evalue) {



                                        if(strtotime($evalue['racedate']) <= 1664064000){



                                              echo "<td class='asktd'><a  href='erp_racecard.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } elseif(file_exists("../run_races/Race_Card_".$evalue['racedate'].".html")) {



                                            echo "<td class='asktd'><a  href='erp_racecard.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } else {



                                            echo "<td class='asktd'>&nbsp;</td>";



                                        }



                                    }



                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" colspan="5" style="">&nbsp;</td>



                            </tr>



                            <tr>



                                <td class="asktd" colspan="5" style="text-align: right;font-style: italic;"><a style='display: inline-block;text-decoration: underline;' href="archives.php">View Archives</a></td>



                            </tr>



                        </table>



                </div>



                <div class="col-sm-4 tb_w" >



                        <table class="table">



                            <tr>



                                <td class="asktd" colspan="5" style="font-weight: bold;font-size: 17px;">Post-Race</td>



                            </tr>



                            <tr>



                                <th></th>



                                <?php foreach ($erp_post_race as $ekey => $evalue) { ?>



                                    <th class="asktd" ><?php echo date("d/m",strtotime($evalue['racedate'])); ?></th>



                                <?php } ?>



                            </tr>



                            <tr>



                                <td class="asktd" >Race Results</td>



                                <?php 



                                    foreach ($erp_post_race as $evalue)   {



                                        if (strtotime($evalue['racedate']) >= 1411344000) {



                                            //if(date('Y-m-d') == $evalue['racedate'] && $linkbox1['value'] == 'Y'){



                                                //echo "<td class='asktd'><a href='liveresults.php'><i class='fas fa-circle'></i></a></td>";







                                            //} else {



                                               if(file_exists("../run_races/Race_results_".$evalue['racedate'].".html")) {



                                                    echo "<td class='asktd'><a href='erp_raceresult.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                                } else {



                                                    echo "<td class='asktd'>&nbsp;</td>";



                                                }







                                            //}



                                        }



                                    } 



                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" >Rating Change</td>



                                <?php 



                                    foreach ($erp_post_race as $evalue)   {



                                        if(file_exists("../run_races/Rating_change_".$evalue['racedate'].".html")) {



                                            echo "<td class='asktd'><a  href='erp_ratingchange.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } else {



                                            echo "<td class='asktd'>&nbsp;</td>";



                                        }



                                    } 



                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" >Raceday Report</td>



                                <?php 



                                    foreach ($erp_post_race as $evalue)   {



                                        $race_day_report = mysqli_fetch_assoc(mysqli_query($conn,"SELECT DISTINCT racedate FROM raceday_report WHERE racedate='".$evalue['racedate']."' "));



                                       //if(file_exists("run_races/raceDayReport_".$evalue['racedate'].".html")) {



                                        if (strtotime($evalue['racedate']) >= 1411344000) {



                                            if(empty($race_day_report)){



                                               echo "<td class='asktd'>&nbsp;</td>";



                                            }elseif ($evalue['racedate'] == $race_day_report['racedate']) {



                                                echo "<td class='asktd'><a  href='raceDayReport.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                            } else {



                                                echo "<td class='asktd'>&nbsp;</td>";



                                            }



                                        }



                                    } 



                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" >Photos</td>



                                <?php 



                                    foreach ($erp_post_race as $evalue)   {



                                        $image = mysqli_fetch_assoc(mysqli_query($conn,"SELECT DISTINCT d.RACEDATE FROM gallery d WHERE d.RACEDATE='".$evalue['racedate']."' AND sponsor_id='1'"));



                                        if(empty($image)){



                                            $image['RACEDATE'] = '';



                                        }



                                        if ($evalue['racedate'] == $image['RACEDATE']) {



                                            echo "<td class='asktd'><a  href='photoGallery.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";



                                        } else {



                                            echo "<td class='asktd'>&nbsp;</td>";



                                        }



                                    }



                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" >Videos</td>



                                <?php 



                                    foreach ($erp_post_race as $evalue)   {



                                        $video = mysqli_fetch_assoc(mysqli_query($conn,"SELECT chan,cat FROM videos WHERE racedate='".$evalue['racedate']."'"));



                                        if (strtotime($evalue['racedate']) < strtotime('2015-07-23')) {



                                            echo "<td class='asktd'><a href='http://mumbairaces.com/index.php?chan=".$video['chan']."&cat=".$video['cat']."'><i class='fas fa-circle'></i></a></td>";



                                        } else {



                                            echo "<td><a href=\"http://rwitcraces.com/RaceArchives.aspx?d=".date("dmY",strtotime($evalue['racedate']))."\"><i class='fas fa-circle'></i></a></td>";



                                        }



                                    }



                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" colspan="5" style="text-align: right;font-style: italic;"><a style='display: inline-block;text-decoration: underline;' href="archives.php">View Archives</a></td>



                            </tr>



                        </table>



                </div>



                <div class="col-sm-4 tb_w2">



                        <table class="table">



                            <tr>



                                <td class="asktd" colspan="3" style="font-weight: bold;font-size: 17px;">Track Work</td>



                            </tr>



                            <tr>



                                <?php



                                    for ($i=0;$i<18;$i+=3) {







                                        echo "<tr>";







                                        if ($trackdata[$i]['id']) {







                                            echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i]['id']}'>".date("d M",strtotime($trackdata[$i]['trackwork_date']))."</a></td>";







                                        } else {







                                            echo "<td class='asktd'>&nbsp;</td>";







                                        }if ($trackdata[$i+1]['id']) {







                                            echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i+1]['id']}'>".date("d M",strtotime($trackdata[$i+1]['trackwork_date']))."</a></td>";







                                        } else {







                                            echo "<td class='asktd'>&nbsp;</td>";







                                        }if ($trackdata[$i+2]['id']) {







                                            echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i+2]['id']}'>".date("d M",strtotime($trackdata[$i+2]['trackwork_date']))."</a></td>";







                                        } else {







                                            echo "<td class='asktd'>&nbsp;</td>";







                                        }







                                        echo "</tr>";







                                    }







                                ?>



                            </tr>



                            <tr>



                                <td class="asktd" colspan="3" style="text-align: right;font-style: italic;"><a style='display: inline-block;text-decoration: underline;' href="archives.php">View Archives</a></td>



                            </tr>



                        </table>



                </div>



            </div>



        </div>



    </div>


    <div class="container">
        <div class="owl-carousel owl-theme">
                <div class="item"><a href="#"><img src="img/racing_patrons.jpeg" class="img-responsive jack_img"></a></div>
                <div class="item"><a href="#"><img src="img/entry6.jpeg" class="img-responsive jack_img"></a></div>
                <div class="item"><a href="#"><img src="img/entry5.jpeg" class="img-responsive jack_img"></a></div>
                <div class="item"><a href="#"><img src="img/entry4.jpeg" class="img-responsive jack_img"></a></div>
                <div class="item"><a href="#"><img src="img/entry3.jpg" class="img-responsive jack_img"></a></div>
                <div class="item"><a href="#"><img src="img/entry.jpeg" class="img-responsive jack_img"></a></div>
        
        </div>
    </div>


    <div class="container" >



        <hr>



        <div class="row" id="top_stories">



            <div class="col-sm-6">



                <p class="prace text-uppercase" style="text-align: center;width: unset !important;">Top Stories</p>



                <div id="carouselExampleControls" class="carousel slide other_carousel"  style="position: relative;">



                    <div class="carousel-inner"  data-interval="false" style="text-align: center;">



                        <?php foreach($tricker_data as $bkey => $bvalue){ ?>



                            <?php if($bkey == '0'){ ?>



                                <div class="item unset active">



                                    <div class="p1">



                                        <p > <?php echo nl2br($bvalue['body']) ?></p>



                                    </div>



                                </div>



                            <?php } else { ?>



                                <div class="item unset p1">



                                    <div class="p1">



                                        <p class="p1"> <?php echo nl2br($bvalue['body']) ?></p>



                                    </div>



                                </div>



                            <?php  } ?>



                        <?php } ?>



                    </div>



                </div>



                <div style="text-align: center;margin-bottom: 15px;">



                    <a href="#carouselExampleControls" class="previousa round" data-slide="prev" style="padding: 10px 18px 13px 17px;">&#8249;</a>



                    <a href="#carouselExampleControls" class="nexta round" data-slide="next" style="padding: 10px 18px 13px 17px;">&#8250;</a>



                </div>



            </div>



           <div class="col-sm-6">



                    <div class="" style="text-align: center;">



                        <p class="prace text-uppercase" style="width: unset !important;">News Room</p>



                    </div>



                    <div style="max-width: 500px;margin: auto;padding: 0px;">



                        <?php foreach($articles_data as $skey => $avalue){  //echo "<pre>";print_r($avalue); ?>



                            <?php if($skey <= 5){ ?>



                                <div class="item unset">



                                    <div style="margin-left:5px;border-bottom: 2px dotted #80808029; font-weight: 500;">



                                        <a href="viewArticles.php?id=<?php echo $avalue['id'] ?>" style="font-size: 13px;">



                                          &nbsp;



                                          <p><?php echo stripslashes($avalue['title']); ?>



                                            <?php if($avalue['new'] == 'Y'){ ?>



                                                <b style="color: #11a14e;"> New</b>



                                            <?php }?>



                                           </p>







                                        </a>



                                    </div>



                                    <?php if($skey == 4){ ?>



                                        <a href="viewArticles_new.php" style="float: right;margin-right: 5px;text-decoration: underline;"><b>View More</b></a>



                                    <?php }?>



                                </div>



                            <?php } ?>



                        <?php } ?>



                    </div>



                </div>



        </div>



    </div>







    <hr>



    <section class="container" style="display:none;">



        <br>



        <div class="row"  style="margin-top: 27px;">



            <div class="col-sm-3">



            </div>



            <div class="col-sm-6" style="text-align: -webkit-center;">



                <p class="praceup"> UPCOMING RACE DAYS</p>



            </div>



            <div class="col-sm-3">



            </div>



        </div>



    </section>







    <section class="container" style="display:none;">



        <div class="col-md-6">



             <div class="row"  style="margin-top: 15px;">



                <div class="col-sm-12" style="text-align: -webkit-center;margin-bottom: 15px;">



                    <p class="prace mb_10 text-uppercase">sponsor Of the day </p>



                </div>     



            </div>



            <div class="carousel slide" data-ride="carousel" >



                <div class="carousel-inner">



                    <?php foreach($sponser as $skey => $svalue){ 



                        $link = $svalue['link'];



                        $sponsorofthday = '<a href="'.$link.'"><img style="margin:auto;" src="../images/sponsors/'.$svalue['source'].'" alt="'.$svalue['title'].'" title="'.$svalue['title'].'" /></a>';?>



                        <?php if($skey == '0'){ ?>



                            <div class="item active">



                                <?php echo $sponsorofthday ?>



                            </div>



                        <?php } else { ?>



                            <div class="item ">



                                <?php echo $sponsorofthday ?>



                            </div>



                        <?php  } ?>



                    <?php } ?>



                </div>



            </div>  



        </div> 



        <div class="col-md-6">



            <div class="row"  style="margin-top: 15px;">



               <div class="col-sm-12" style="text-align: -webkit-center;margin-bottom: 15px;">



                    <p class="prace mb_10 text-uppercase">hospitality partners </p>



                </div>   



            </div>



            <div class="carousel slide" data-ride="carousel" style="margin-bottom: 31px;">



                <div class="carousel-inner">



                    <div class="item active" style="text-align: -webkit-center;">



                        <img class="d-block w-100 " style="border-radius: 10px !important;" src="https://www.rwitc.com/images/conrad1.jpg">



                    </div>



                    <div class="item" style="text-align: -webkit-center;">



                        <img class="d-block w-100 " style="border-radius: 10px !important;" src="https://www.rwitc.com/images/westin1.jpg">



                    </div>



                    <div class="item" style="text-align: -webkit-center;">



                        <img class="d-block w-100 " style="border-radius: 10px !important;" src="https://www.rwitc.com/images/hotel1.jpg">



                    </div>



                </div>



            </div>



        </div>



    </section>







    <section class="container" style="display: none">



        <hr>



        <div class="row"  style="margin-top: 15px;">



            <div class="col-sm-3">



            </div>



            <div class="col-sm-6" style="text-align: -webkit-center;margin-bottom: 15px;">



                <p class="prace mb_10">OTHER FACILITIES</p>



            </div>



            <div class="col-sm-3">



            </div>



        </div>



        



    </section>



    </div>



    </div>



    <!-- /////////////////////////////////code by pankaj//////////////////////////////////////// --> 



    <div class="container">



        <div class="row ">



            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >



                <a  href="performanceProfile.php" >



                    <img src="img/body_image/body_img1.jpeg"  class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Perfomance Profile of Horses</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>



            </div>



            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >



                <a  href="horsesInTraining.php" >



                    <img src="img/body_image/body_img2.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Trainerwise Horses In Training</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>



            </div>







            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">



                <a  href="horseRatings.php" >



                    <img src="img/body_image/body_img3.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Rating of all Horses</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>



            </div>



            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">



                <a  href="http://tinyurl.com/rwitcportal" >



                    <img src="img/body_image/body_img4.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Webportal For Owners / Trainers</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>



            </div>







            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >



                <a  href="dividends.php">



                    <img src="img/body_image/body_img5.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Tote Dividends</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>    



            </div>



            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >



                <a  href="https://www.rwitcraces.com/RaceArchives.aspx">



                    <img src="img/body_image/body_img6.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Video Archives</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>    



            </div>







            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >



                <a  href="moneyLeaders.php">



                    <img src="img/body_image/body_img7.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Money Leaders</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>    



            </div>



            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >



                <a  href="calendar.php">



                    <img src="img/body_image/body_img8.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Racing Fixtures</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>    



            </div>







            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >



                <a  href="sweepstakes.php">



                    <img src="img/body_image/body_img9.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Entries For Sweepstake Races</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>    



            </div>



            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >



                <a  href="http://www.indianstudbook.com" >



                    <img src="img/body_image/body_img10.jpeg" class="imagecard">



                    <div class="racecard-body">



                        <img src="img/rwitc_logo_white.png" class="img_icon">



                        <p class="racecard">Indian Stud Book</p>



                        <div class="racecard2">



                                <p style="text-decoration-line: underline;"> View Details</p>



                        </div>



                    </div>



                </a>    



            </div>



            



           



        </div>



    </div>



    <hr>



        <div style="margin-top: 27px;">



            <div class="col-sm-3"> </div>



            <div class="col-sm-6" style="text-align: -webkit-center;" >



                <p class="prace">SPONSORS</p>



            </div>



            <div class="col-sm-3"></div>



        </div>



        



        <div class="marquee" onmouseover="this.stop();" onmouseout="this.start();">



          <div class="track">



                <?php foreach ($sponsor as $key => $spvalue) { ?>



                    <img src="https://rwitc.com/images/sponsors/<?php echo $spvalue['source'] ?>" alt="<?php echo $spvalue['title'] ?>" title="<?php echo $spvalue['title'] ?>"   class="img3" />



                <?php } ?>



                   



          </div>



        </div>



    <?php include"footer.php"; ?>   







<script src="assets/js/jquery.min.js"></script>  



<script src="assets/js/bootstrap.js"></script>



<script type="text/javascript" src="assets/js/slick.js"></script>



<script type="text/javascript" src="assets/js/waypoints.js"></script>



<script type="text/javascript" src="assets/js/jquery.counterup.js"></script>  



<script type="text/javascript" src="assets/js/jquery.mixitup.js"></script>



<script type="text/javascript" src="assets/js/jquery.fancybox.pack.js"></script>



<script src="assets/js/custom.js"></script> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" ></script>

<script type="text/javascript">
   $('.owl-carousel').owlCarousel({
    items:3,
    loop:true,
    margin:10,
    autoplay:true,
    responsiveClass:true,
    responsive:{
        0:{
            items:1,
            nav:false
        },
        600:{
            items:3,
            nav:false
        },
        1000:{
            items:3,
            nav:false,
            loop:true
        }
    }
})
</script>