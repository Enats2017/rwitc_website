<?php

    include"header.php";



    require_once("bootstrap.php");



    require_once("lib/race.class.php");



    require_once('lib/videos.class.php');



    $raceObj = new Racedata($db);



    $date = getParameterString('date','',$db);



    $dayNarr = $raceObj->getDaynarrFromProspectByDate($date);







    if(!isset($prospectFDeclJoinData[0]['DATE'])){



    }



    $newArr = $raceObj->getProspectFDeclDataJoinOnSrnoLinkGroupedRaceno($date);



    $prospectFDeclJoinData = array();



    foreach ($newArr as $kkey => $kvalue) {



        $prospectFDeclJoinData[$kvalue['RACENO']] = $kvalue;   







    }



    $pageTitle ='RWITC - Race Card';        







    preg_match('/\d\d\d(\d)-(\d\d)-(\d\d)/',$date,$matchDate);



    $fileDate = $matchDate[3].$matchDate[2].$matchDate[1];











        $file = "../".DOWNLOADFILE_BASE."/RC$fileDate.HTM";







?>



<!DOCTYPE html>



<html>

<head>

    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="stylesheet" href="assets/css/main.css?version=1602139413">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css"  />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" />

  <style type="text/css">



   td{



     border-radius: 0px !important;



     text-align:left !important;



   }







    span, a{



    display: inline-block;



    text-decoration: none;



    color: inherit;



    }



    .section-head {



    margin-bottom: 60px;



    }



    .section-head h4 {



    position: relative;



    padding:0;



    color:#f91942;



    line-height: 1;



    letter-spacing:0.3px;



    font-size: 34px;



    font-weight: 700;  



    text-align:center;



    text-transform:none;



    margin-bottom:30px;



    }



    .section-head h4:before {



    content: '';



    width: 60px;



    height: 3px;



    background: #f91942;



    position: absolute;



    left: 0px;



    bottom: -10px;



    right:0;  



    margin:0 auto;



    }



    .section-head h4 span {



    font-weight: 700;



    padding-bottom: 5px;



    color:#2f2f2f



    }



    p.service_text{



    color:#cccccc !important;



    font-size:16px;



    line-height:28px;



    text-align:center;    



    }



    .section-head p, p.awesome_line{



    color:#818181;



    font-size:16px;



    line-height:28px;



    text-align:center;  



    }



    



    @media (max-width: 500px){



    .slide{ 



    /*margin-top: 30px;*/



    }



    }



    @media (min-width: 320px) {



    .carousel-bg .item {



    background-size: 564px;



    min-height: 276px;



    }  



    .carousel-indicators {



    margin-bottom: 27px;



    }



    }



    @media (min-width: 768px) {



    .carousel-bg .item {



    background-size: cover !important;



    /*background-repeat: no-repeat;*/



    background-position: center;



    padding-top: 29%;



    /*min-height: 750px  !important;*/



    }



    }



    @media (min-width: 320px) and (max-width: 767px){



    #mu-about-us {



    margin-top: -26px !important;



    display: inline;



    float: left;



    width: 100%;



    padding: 16px;



    }



    }



    }



    @media (min-width: 2560px) {



    .carousel-bg .item {



    background-size: cover !important;



    min-height: 447px !important;



    padding-top: 29%;



    }



    }



    .h1class {



    font-size: 41px;



    /*padding: 21px;*/



    text-shadow: 0px 11px 4px #08080830;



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



    



    .pageHeading{



        text-align: center;



    }



    #leftArea{



    width: 100%



    }







    .download {



    float: right;



    color: #000000;



    text-align: center;



    font-size: 12px;



    background: #C8C8BC;



    border: 1px solid #C8C8BC;



    border-radius: 5px;



    padding: 1px 3px;



    }



    .view_runs{

        float: right;



        color: #ffffff!important;



        text-align: center;



        font-size: 12px;



        background: #11a14e;



        border: 1px solid #11a14e;



        border-radius: 5px;



        padding: 1px 3px;



    }



    h3 {



    font-family: 'Roboto Condensed', Arial,sans-serif;



    font-size: 32px;



    color: #c1c1c1;



    margin: 10px 0;



    }



    .infoTable {



    width: 100%;



    }







    .raceHeading{



        border-right: 1px solid #bcbec0;



    }







    .raceNo{



        border-right: 1px solid #bcbec0;



    }



    .darkGrey{



    font-size: 14px;



    color: black;



    text-align: center;



    font-weight: bold;



    }



    th {



    color: #ffffff!important;



    font-size: 14px;



    text-align: center;



    font-weight: bold!important;



    padding: 1px;



    border: 1px solid #11a14e!important;



    background: #11a14e;



    }



    td  {

    font-weight: bold!important;



    text-align: center;



    padding: 1px;



    font-size: 14px;



    border: 1px solid #BCBEC0;



    }



    }



    .tr{



        margin-bottom: 10px;



    }



    



    .infoTable td {padding: 0px;  }



    .performance td { border: 1px solid #BCBEC0;text-align: center !important; }



   



   



   .alignRight{



     float: right;



   }







    h1{



        margin: unset !important;



        font-size: 26px!important;



    }







    @media (max-width: 481px){



        .hclass p{



            font-size: 36px;



        }







        .hclass {



            display: inline-block !important;



            font-size: 20px !important;



            padding: 8px !important;



        }



        h1{



            margin: unset !important;



            font-size: 18px!important;



        }



    }



    .hclass {



        text-align: center;



        display: inline-block;



        background-color: #11a14e;



        border-radius: 33px;



        padding: 11px;



        vertical-align: middle !important;



        color: white;



        margin-top:25px;



    }



   



   @media (min-width: 320px) and (max-width: 500px){



        .text_size {



            font-size: 4px;



        }







        #leftArea{



            padding: 0px !important;



        }



      



        .download{



            float: unset !important;



            margin-bottom: 10px;







        }



        



        /*td, th{



          padding: 0px !important;



          font-size: 10px !important;



        }*/



     



        .horse_number_class{



          font-size: 10px !important;



        }



     



        .container {



          padding-left: 5px;



          padding-right: 5px



        }






    }



   



   @media (min-width: 280px) and (max-width: 500px){



        td, th{



              padding: 0px !important;



              font-size: 10px !important;



              border: unset;



         }      



        .section-1 .container .row{

            margin: 0px!important;

        }

        .table-bordered{

            border: unset;

        }



        .text_size{

            border: unset!important;

        }



        .infoTable{

            border-radius: 25px;

        }

        

        .infoTable tbody tr td{



        }



        .perform_head{

            display: none;

        }





        .perform_data{

            display: block;

            border: 1px solid #cdced3!important;

            border-radius: 25px;

            background: #cdced3!important;

            margin-bottom: 5%;

            padding: 10px!important;

        }

        .perform_data td:first-child{

            padding-left:10px;

        }

        .perform_data td:before{

            content: attr(data-label);

            float: left;

            font-size:11px;

            text-transform: uppercase;

            font-weight: bold;

            width: 45%; 

        }

        .perform_data td{

            display: block;

            text-align:left !important;

            font-size: 11px !important;

            position: relative;

            padding-left: 5%!important;

            border: unset!important;

        }







        .pageHeading .subHeading:nth-child(3){

            margin-bottom: 3%;

        }





        #race_name_data tr:nth-child(1) th:nth-child(1){

            border-top-left-radius: 10px;

        }

        #race_name_data tr:nth-child(1) th:nth-child(2){

            border-top-right-radius: 10px;

        }
        
        #race_name_data tr:nth-child(3) th:nth-child(2){

            border-bottom-right-radius: 10px;

        }

        #race_name_data tr:nth-child(3) th:nth-child(1){

            border-bottom-left-radius: 10px;

        }



        #race_name_data tr:nth-child(1) th{

            padding-top: 5px!important;

        }

        #race_name_data tr:nth-child(1) th span{

            font-size: 13px;

        }



        #foreign_eligible th{

            padding-bottom: 5px!important;

            font-size: 13px;

        }

        #foreign_eligible th span{

            font-size: 13px;

        }



        #race_name_data tr:nth-child(1) th:nth-child(1) span{

            padding-left: 20px!important;

            font-size: 13px;

        }



        #race_name_data tr:nth-child(1) th:nth-child(3) span{

            padding-right: 15px!important;

            font-size: 13px;

        }



        #race_name_data tr:nth-child(2) th:nth-child(1) span{

            padding-left: 15px!important;

            font-size: 13px;

        }



        #race_name_data tr:nth-child(2) th:nth-child(3) span{

            padding-right: 15px!important;

            font-size: 13px;

        }



        #race_name_data tr:nth-child(3) th span{

            padding-left: 15px!important;

            padding-right: 15px!important;

            font-size: 13px;

        }





        #race_name_data tr:nth-child(1) th:nth-child(3){

            border-top-right-radius: 25px;

        }

        #race_name_data tr:nth-last-child(1) th{

            border-bottom-left-radius: 25px;

            border-bottom-right-radius: 25px;

        }

        #foreign_eligible th{

            border-bottom-left-radius: 25px;

            border-bottom-right-radius: 25px;

        }



        

        .poolsTable tr:nth-child(1) th{

            border: unset !important;

            border-top-left-radius: 25px;

            border-top-right-radius: 25px;

        }

        .poolsTable tr th span{

            margin-left: 6%;

        }

        .poolsTable tr td{

            border: unset!important;

            padding-left: 30px !important;

        }

        .poolsTable{

            background-color: #cdced3 !important;

            border-radius: 25px!important;

        }


        .slider{
            padding: 4px;
            width: 371px;
            overflow: auto;
            white-space: nowrap;
        }


    }

    .slider{

        text-align: center;

/*        overflow-x: scroll;*/

/*        width: 100%;*/

    }

    .slider > a {

      display: inline-flex;

      width: 44px;

      height: 44px;

      background: #11a14e;

      color: #ffffff!important;

      font-size: 20px;

      align-items: center;

      justify-content: center;

      border-radius: 50%;

      margin: 0 0 11px 17px;

      position: relative;

    }
  

    #shoe{

        width: 100px!important;

    }







   .table-bordered{

        font-weight: bold;

    }



    .stretch-card>.card {

     width: 100%;

     min-width: 100%

 }



 body {

     background-color: #f9f9fa

 }



 .flex {

     -webkit-box-flex: 1;

     -ms-flex: 1 1 auto;

     flex: 1 1 auto

 }



 @media (max-width:991.98px) {

     .padding {

         padding: 1.5rem

     }

 }



 @media (max-width:767.98px) {

     .padding {

         padding: 1rem

     }

 }



 .padding {

     padding: 3rem

 }





 



</style>



</head>

<body>

    

  <?php



ob_start();



?>



    <div class="container-fluid">



        <div class="row">



            <div class="text-center">



                <div class="hclass">



                    <h1><b>Race card</b></h1>



                </div>



            </div>



        </div>



    </div>



    <br>



    <?php



    //if(strtotime($date) <= 1663977600){



    //echo $date;exit;



    if($date <= '2022-11-08'){  



    ?>



    <div class="container">



         <?php if(isset($newArr[0]['DATE'])){ ?>



                        <div class="pageHeader">



                            <div class="pageHeading">



                                <div class="subHeading"><a class="download" href='<?php echo $file; ?>'>Download Race Card</a></div>



                                <div class="subHeading" style="margin-left:13%;"><?php echo CLUB_NAME; ?></div>



                                <div class="subHeading" style="margin-left:13%;"><?php echo $dayNarr . ", " . date("l jS F Y",$newArr[0]['DATE']); ?></div>



                                <h3 class="clearfix">RACE CARD</h3>



                                <div class="subHeading">Click on a horse to know its Performance Profile @ RWITC</div>



                                <div class="subHeading">Click on the Dam to get her progeny details</div>



                            </div>



                        </div>



                        <br />



                        <div style="overflow-x: auto">



                            <?php



                            $i=0;



                            foreach ($prospectFDeclJoinData as $prospect) {



                                $division = '';



                                switch ($prospect['DIV']) {



                                    case 0:



                                        $division = '';



                                        break;



                                    case 1:



                                        $division = '- Division I';



                                        break;



                                    case 2;



                                        $division = '- Division II';



                                        break;



                                    case 3:



                                        $division = "- Division III";



                                        break;



                                }



                                echo "<table class='table table-bordered'>";



                                echo "<tr>";



                                    echo "<th width='8%'>";



                                        echo "



                                            No.: {$prospect['RACENO_SEA']}</span>";



                                    echo "</th>";



                                    echo "<th class='darkGrey' colspan='7' rowspan='2'>";



                                        echo "



                                            <span style='text-align:center;'>{$prospect['RACENAME']} {$division}</span>



                                            <span style='text-align:center;'>{$prospect['NARRENT']}</span><br />



                                            <span style='text-align:center;'>Time: {$prospect['RTIME']}</span><br />



                                            



                                            ";



                                        echo "(About)  " . "{$prospect['DISTANCE']} Metres. ";



                                         if ($prospect['FJOCK']==1)



                                                    echo "<br />Foreign Jockeys Eligible"; 



                                    echo "</th>";



                                    echo "<tr>";



                                        echo "<th width='8%'>{$prospect['RACENO']}</th>";



                                    echo "</tr>";



                                    



                                echo "</tr>"; 



                                $fcardData = $raceObj->getFcardDataByLinkAndDate($date,$prospect['RACENO_SEA']);



                                foreach ($fcardData as $fcard) {



                                    echo "<tr>";



                                        echo "<td colspan='8'>";



                                            echo "<table style='margin: 0px;width:100%'>";



                                                echo "<col width='20' />";



                                                echo "<tr>";



                                                    echo "<td valign='top'> <span style='font-size: 16px; font-weight: bold;color: black;'>";



                                                        echo $fcard['CARDNO'];



                                                    echo "</span></td>";



                                                    echo "<td>";



                                                        echo "<table class='infoTable' border='0' align='left'  cellspacing='0' cellpadding='0'>";



                                                            echo "<col width='50%' /><col width='20%' /><col width='25%' />";



                                                            echo "<tr>";



                                                                $horseNameForPerformance = preg_replace("/\s/","+",trim($fcard['HORSENAME']));



                                                                echo "<td class='alignLeft'><b><a href=\"/performanceProfile.php?horseseq={$fcard['HORSESEQ']}&as_values=".$horseNameForPerformance."&q=get-profile\">{$fcard['HORSENAME']}</a></b></td>";       



                                                                echo "<td class='alignLeft'>{$fcard['WEIGHT']} kg</td>";                                                                                 



                                                                echo "<td class='alignRight'>{$fcard['JOCKEYNM']}</td>";                                                                                 



                                                            echo "</tr>";



                                                            echo "<tr>";



                                                                //echo "<td class='alignLeft' colspan='2'>{$fcard['SIREDAM']}</td>";



                                                                $sireDam = explode("-",$fcard['SIREDAM'],2);



                                                                $mareLink = preg_replace("/\(.*\)/","",$sireDam[1]);



                                                                echo "<td class='alignLeft' colspan='2'>{$sireDam[0]}-<a href='/foalRecords.php?mareName=".urlencode($mareLink)."&damnat={$fcard['DAMNAT']}'>{$sireDam[1]}</a></td>";



                                                                echo "<td class='alignRight'>[{$fcard['DRAWNO']}]{$fcard['EQPT']} ({$fcard['SHOE']}){$fcard['SHOEDET']}-{$fcard['BITSDET']}</td>";



                                                            echo "</tr>";



                                                            echo "<tr>";                                                        



                                                                echo "<td class='alignLeft' colspan='2'>Stud: {$fcard['STUD']}</td>";               



                                                                $colorFilename = "/colours/".$fcard['ACCOWN1'];



                                                                $colorCode = $fcard['COLNO']-1;



                                                                if ($colorCode == 0) {



                                                                    $colorFilename .= ".jpg";



                                                                } else {



                                                                    $colorFilename .= "-$colorCode.jpg";



                                                                }



                                                                echo "<td rowspan='7'><img style='border:none;' width='100' height='100' src='$colorFilename' /></td>";



                                                            echo "</tr>";



                                                            echo "<tr>";                                                        



                                                                echo "<td class='alignLeft' colspan='2'>Breeder: {$fcard['PBREEDER']}</td>";



                                                            echo "</tr>";



                                                            echo "<tr>";                                                        



                                                                echo "<td class='alignLeft' colspan='2'>Foaled: {$fcard['DATEFOAL']}</td>";



                                                            echo "</tr>";



                                                            echo "<tr>"; 



                                                            if ($fcard['RATING'] == -99){



                                                                $fcard['RATING'] = "NR";



                                                            }



                                                                                                                   



                                                                echo "<td class='alignLeft' colspan='2'>Rating: {$fcard['RATING']} (HRA ".trim($fcard['HRATACH']).")</td>";



                                                            echo "</tr>";



                                                            if ($fcard['DISTWON'] !== "") {



                                                                 echo "<tr>";                                                        



                                                                    echo "<td class='alignLeft' colspan='2'>{$fcard['DISTWON']}</div></td>";



                                                                    //echo "<td></td>";



                                                            echo "</tr>";                                                        



                                                            }



                                $ownership = $fcard['FINALNAME'];



                                    if (trim($fcard['FINALNAME1']) != '') {



                                    $ownership .= $fcard['FINALNAME1'];



                                }   



                                    if (trim($fcard['FINALNAME2']) != '') {



                                    $ownership .= $fcard['FINALNAME2'];



                                    }



                                if (trim($fcard['FINALNAME3']) != '') {



                                    $ownership .= $fcard['FINALNAME3'];



                                    }   



                                                            echo "<tr>";                                                        



                                                                echo "<td class='alignLeft' colspan='2'>{$ownership}</td>";



                                                                //echo "<td></td>";



                                                            echo "</tr>";



                                                            echo "<tr>";                                                        



                                                                echo "<td class='alignLeft' colspan='1'>{$fcard['SEXETC']}</td>";



                                                                echo "<td style='text-align: right !important;'>({$fcard['TRAINERNM']})</td>";



                                                                //echo "<td></td>";



                                                            echo "</tr>";



                                                            echo "<tr>";                                                        



                                                                echo "<td class='alignLeft' colspan='3'>{$fcard['RUNSDATA']}</td>";



                                                            echo "</tr>";



                                                            echo "<tr>";                                                        



                                                                echo "<td class='alignLeft' colspan='3'>{$fcard['COLOURS1']}</td>";



                                                            echo "</tr>";                                                        



                                                        echo "</table>";



                                                    echo "</td>";



                                                echo "</tr>";



                                                try{



                                                    $newHorseDetails = $raceObj->getHorseDetailsByHorseseq($fcard['HORSESEQ'], $date);



                                                    $oldHorseDetails = $raceObj->getOldHorseDetailsByHorseseq($fcard['HORSESEQ'], $date);



                                                    $horseDetailsPer = array_merge($newHorseDetails,$oldHorseDetails);    



                                                    if (count($horseDetailsPer) > 0) {



                                                        echo '<tr>';



                                                            echo '<td colspan="4">';



                                                            //echo "<pre>";



                                                            //print_r($horseDetails);



                                                            //echo "</pre>";



                                                            echo "<table class='table table-bordered performance' style='margin: 0px;'  cellpadding='0' cellspacing='0'>";



                                                                echo '<tr>



                                                                        <th>DATE</th>



                                                                        <th>RACENO</th>



                                                                        <th>JOCKEY</th>



                                                                        <th>CLASS</th>



                                                                        <th>DISTANCE</th>



                                                                        <th>WEIGHT</th>



                                                                        <th>PLACING</th>



                                                                        <th>TIME</th>



                                                                        <th>VIDEO</th>



                                                                    </tr>';



                                                                $per = 0;    



                                                                foreach ($horseDetailsPer as $horsePer) {



                                    //print_r($horsePer);   



                                                                   if ($per == 5) {



                                                                       break;



                                                                   } 



                                                                   echo "<tr>";                                                                



                                                                        echo "<td>".date("d-m-Y",strtotime($horsePer['RACEDATE']))."</td>";                    



                                                                        echo "<td><a target='_blank' href='performanceProfile.php?q=result&horseseq={$horsePer['HORSESEQ']}&raceno={$horsePer['RACENO']}&racedate=".date("Y-m-d",strtotime($horsePer['RACEDATE']))."'>{$horsePer['RACENO']}</a></td>";                    



                                                                        echo "<td>{$horsePer['JOCKEYNM']}</td>"; 



                                                                        echo "<td>{$horsePer['RACECAT']}</td>"; 



                                                                        echo "<td>{$horsePer['DISTANCE']} Mtrs</td>";



                                                                        echo "<td>{$horsePer['WEIGHTCD']}</td>";



                                                                        switch ($horsePer['PLACING']) {



                                                                                            case 0:



                                                                                                $horsePer['PLACING'] ='-';



                                                                                                break;                                        



                                                                                            case ($horsePer['PLACING']> 0 && $horsePer['PLACING'] <= 24):



                                                                                                break;



                                                                                            case 55:



                                                                                                $horsePer['PLACING'] = 'NDS';



                                                                                                break;



                                                                                            case 56:



                                                                                                $horsePer['PLACING'] = 'NS';



                                                                                                break;



                                                                                            case 57:



                                                                                                $horsePer['PLACING'] = 'NPR';



                                                                                                break;



                                                                                            case 58:



                                                                                                $horsePer['PLACING'] = 'WD';



                                                                                                break;



                                                                                            case 59:



                                                                                                $horsePer['PLACING'] = 'BO';



                                                                                                break;



                                                                                            case 60:



                                                                                                $horsePer['PLACING'] = 'DQ';



                                                                                                break; 



                                                                                            case 61:



                                                                                                $horsePer['PLACING'] = '-';



                                                                                                break; 



                                                                                        }                                                                         



                                                                        echo "<td>{$horsePer['PLACING']}</td>";                    



                                                                        echo "<td>{$horsePer['TIMINGMTS']}:{$horsePer['TIMINGSEC']}:{$horsePer['TIMINGSECD']}</td>";                                                                



                                                                        echo "<td>";



                                                                            try {



                                                                                if (strtotime($horsePer['RACEDATE']) < strtotime('2015-07-23')) {



                                                                                    $videos = new Videos($db);



                                                                                    $data = $videos->getVideoDataByDate($horsePer['RACEDATE']);



                                                                                    $videos = null;



                                                                                    $videoLink =  "<a href=\"http://www.mumbairaces.com/index.php?raceno={$horsePer['RACENO']}&chan={$data['chan']}&cat={$data['cat']}\"><img src='/images/videoPlay.png' alt='Video' /></a>";



                                                                                } else {



                                                                                    $videoLink =  "<a href=\"https://www.rwitcraces.com/RaceArchives.aspx?d=".date('dmY',strtotime($horsePer['RACEDATE']))."&rno=".$horsePer['DAYRACENO']."\"><img src='/images/videoPlay.png' alt='Video' /></a>";



                                                                                }



                                                                                echo $videoLink;







                                                                            }catch (Exception $err) {



                                                                                echo "-";



                                                                            }



                                                                            



                                                                        echo "</td>";



                                                                    echo "</tr>";           



                                                                    $per++;                                            



                                                                }



                                                                echo '</table>';



                                                            echo '</td>';



                                                        echo '</tr>';



                                                    }



                                                } catch (Exception $err) {



                                                    



                                                } 



                                            echo "</table>";



                                        echo "</td>";                                                           



                                    echo "</tr>";                                                                                                                      



                                }



                                echo "</table>";                            



                                



                                $i++;



                            }



                            ?>



                        </div>







                                <br />



                        <table class="table table-bordered poolsTable">



                            <tr>



                                <th colspan="2">POOLS</th>



                            </tr>



                            <?php 



                                $poolsData = $raceObj->getPoolsByDate($date);



                                //print_r($poolsData);



                                foreach ($poolsData as $poolName=>$members) {                                



                                    if (trim($members) !== "") {



                                        echo "<tr>";      



                                            echo "<td class='alignLeft'>";                                  



                                                switch($poolName) {



                                                    case "FLDSTR1":



                                                        echo "JACKPOT POOL RACES";



                                                        break;



                                                    case "FLDSTR2":



                                                        echo "FIRST JACKPOT POOL RACES";



                                                        break;



                                                    case "FLDSTR3":



                                                        echo "SECOND JACKPOT POOL RACES";



                                                        break;



                                                    case "FLDSTR4":



                                                        echo "TREBLE POOL RACES";



                                                        break;



                                                    case "FLDSTR5":                                     



                                                        echo "FIRST TREBLE POOL RACES";



                                                        break;



                                                    case "FLDSTR6":



                                                        echo "SECOND TREBLE POOL RACES";



                                                        break;



                                                    case "FLDSTR7":



                                                        echo "THIRD TREBLE POOL RACES";



                                                        break;



                                                    case "FLDSTR8":



                                                        echo "FOURTH TREBLE POOL RACES";



                                                        break;



                                                    case "FLDSTR9":



                                                        echo "TANALA POOL RACES";



                                                        break;



                                                    case "FLDSTR10":



                                                        echo "QUARTET POOL RACES";



                                                        break;



                                                    case "FLDSTR11":



                                                        echo "SUPER JACKPOT POOL RACES";



                                                        break;



                                                    case "FLDSTR12":



                                                        echo "FIRST SUPER JACKPOT POOL RACES";



                                                        break;



                                                    case "FLDSTR13":



                                                        echo "SECOND SUPER JACKPOT POOL RACES";



                                                        break;



                                                    case "FLDSTR14":



                                                        echo "DOUBLE FORECAST POOL RACES";



                                                        break;



                                                    case "FLDSTR15":



                                                        echo "DOUBLE FORECAST POOL RACES";



                                                        break;



                                                }           



                                            echo "</td>";                             



                                            echo "<td class='alignLeft'>$members</td>";



                                        echo "</tr>";



                                    }



                                }



                            ?>



                        </table>



                    <?php } else { ?>



                        <?php echo 'No RaceCard Found'; ?>



                    <?php } ?>



                        



    </div>



  <br>



    <?php }else{ ?>



        <div class="container">



            <div style="overflow-x:auto;">



                <table class="table table-bordered">



                    <thead>



                        <tr>



                            <td class="text_size">



                                    <?php



                                        $date = date('Y-m-d');



                                        if(isset($_GET['date'])) {



                                          $date = date('Y-m-d', strtotime($_GET['date']));



                                        }



                                        include "../run_races/test.html";



                                    ?>



                            </td>



                        </tr>



                    </thead>



                </table> 



            </div>



        </div> 

 



    <?php } ?>



<?php 



    include"footer.php";



?>  



</body>



</html>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

<script>

    $( ".race_call" ).click(function() {
        var race_no = this.id;
        var q = $('.race_no_data').css('display','none');
        $('.race_no_'+race_no).css('display','block');
    });


    $( ".view_perform" ).click(function() {

        var id = this.id;



        var x = document.getElementById("performance_"+id);

        if (window.getComputedStyle(x).display === "none") {

            document.getElementById("performance_"+id).style.display = "table-row";

        }else{

            document.getElementById("performance_"+id).style.display = "none";

        }

    });







</script>

