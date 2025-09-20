<?php

include "header.php";

include "config.php";

require_once "bootstrap.php";

$date = "";

if (isset($_GET["date"])) {
    $date = $_GET["date"];
}

if ($date != "" && $date <= "2022-09-25") {
    $prospectData = [];

    $sql = "SELECT UNIX_TIMESTAMP(p.`DATE`) as DATE, p.`SRNO`, p.`NAME` as RACENAME, p.`DAYNARR`, p.`NARRENT`, p.`DISTANCE`, p.`FJOCK`, p.`HTERMS`, p.`RACECAT`, p.`GRADE`, p.`RAISELOWER`, p.`RAISEACP1`, p.`RAISEACP2`, p.`RAISEACP3`, p.`RACETIME1`, p.`RACETIME2`, p.`VOID_HACP`, p.`VOID_ACCP` FROM prospect p   WHERE p.`DATE`='$date' ORDER BY p.`SRNO` ASC ";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($reportDet = mysqli_fetch_assoc($result)) {
            $prospectData[] = $reportDet;
        }
    }

    $weightsSRNOList = [];

    $sql = "SELECT DISTINCT(w.`SRNO`) FROM weights w  WHERE w.`RACEDATE`='$date' AND w.`SRNO`>0 ORDER BY w.`SRNO` ASC ";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($reportDet1 = mysqli_fetch_assoc($result)) {
            $weightsSRNOList[] = $reportDet1["SRNO"];
        }
    }

    preg_match("/\d\d\d(\d)-(\d\d)-(\d\d)/", $date, $matchDate);

    $fileDate = $matchDate[3] . $matchDate[2] . $matchDate[1];

    $file = "https://rwitc.com/" . DOWNLOADFILE_BASE . "/HAN$fileDate.HTM";
}
?>



 <style type="text/css">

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

    .nm{
        text-align:center; !important;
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

    @media (min-width: 320px) and (max-width: 767px){

    .table-bordered{
        border: unset;
    }

    .text_size{
        border: unset!important;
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

    text-shadow: 0px 11px 4px #08080830;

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

    h3 {

    font-family: 'Roboto Condensed', Arial,sans-serif;

    font-size: 32px;

    color: #c1c1c1;

    margin: 10px 0;

    }

    

   .download {

        color: #000000;

        float: right;

        font-size: 12px;

        background: #C8C8BC;

        border: 1px solid #C8C8BC;

        border-radius: 5px;

        padding: 1px 3px;

    }

        body {

        font-family: Arial;

        margin: 0;

        }

    tr:last-child td:first-child {

         border-radius: unset !important;

    }

    tr:last-child td:last-child {

        border-radius: unset !important;

    }

   

    tbody>tr>th{

        text-align: left !important;

   }

   td{

        text-align: left !important;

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

    th {

        color: #ffffff!important;

        font-size: 14px;

        text-align: center;

        padding: 1px;

        border: 1px solid #BCBEC0;

        background: #11a14e;

    }

    .white{
        background-color: #ffffff;
        color: black !important;
    }

    #leftArea .pageHeader .pageHeading .subHeading {
        clear: both;
        float: left;
        width: 100%;
        color: #000;
        text-align: center;
        font-size: 12px;
        margin: 5px 0;
        padding: 5px 0;
        text-align: center;
    }

    .block{
        display: none;
    }

    .hide{
        display: block !important;
    }

    @media (min-width: 500px) and (max-width: 2560px){
        .show1{
            display: none;
        }

        .left{
            text-align: left !important;
        }
        
        .left1{
            text-align: left !important;
        }

          .white{
            text-align: left !important;
        }

    }

    @media (min-width: 320px) and (max-width: 500px){

        .text_size {

            font-size: 8px;

        }

        .font12{
            font-size: 8px;
        }


        #leftArea{

            padding: 0px !important;

        }

      

        .download{

            float: unset !important;

            margin-bottom: 10px;



        }

        .hide{
            display: none  !important;
        }

        .myhead{
            display: none;
        }

        .block{
            display: block;
        }

        .nm{
            text-align:left !important;
        }

        .perform_data{
/*            display: block;*/
             display: contents;
            border: 1px solid #cdced3!important;
            border-radius: 12px;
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
/*            display: block;*/
/*            text-align:left !important;*/
            font-size: 11px !important;
            position: relative;
/*            padding-left: 5%!important;*/
            border: unset!important;
        }

        .download {

            color: #000000;

            text-align: center;

            font-size: 12px;

            background: #C8C8BC;

            border: 1px solid #C8C8BC;

            border-radius: 5px;

            padding: 1px 3px;

        }

        .racehead{
            padding: 5px !important;
            font-size: 12px !important;
        }

        td{

            padding:4px !important;

        }

        td, th {
/*          padding: 0px !important;*/
            font-size: 10px !important;
            border: unset;
        }

        .delete{
            display: none;
        }


        .tabhead{
            border: 1px solid #cdced3!important;
            background: #cdced3!important;
            text-align: center !important;
        }

        .tabpads{
/*          padding: 3% !important;*/
            text-align: center !important;
            font-size: 12px !important;
        }

        

        .left{
            text-align: left !important;
        }

        .left1{
            text-align: left !important;
        }

        .left2{
            text-align: center !important;
        }

    }

   

    @media (min-width: 320px) and (max-width: 375px){

      

        td{

            padding:2px !important;

        }

      

    }

    .table-bordered{
        font-weight: bold;
    }

    .headname{
        display: block;
    }

    tbody tr td:nth-child(2) {
        text-align: center !important;
    }

    tbody tr td:nth-child(3) {
        text-align: center !important;
    }


    </style>     

     <div class="container-fluid">

        <div class="row">

            <div class="text-center">

                <div class="hclass">

                    <h1><b>Handicaps</b></h1>

                </div>

            </div>

        </div>

    </div>

    <br>

    <div class="container" id="contain">

        <!-- <div style="overflow-x:auto;"> -->

            <?php if ($date <= "2022-09-25" && $date != "") { ?>

                 <div class="pageHeader">

                        <div class="pageHeading">

                            <div class="subHeading"><a class="download" href='<?php echo $file; ?>'>Download Handicaps</a></div>

                            <div class="subHeading"><?php echo "ROYAL WESTERN INDIA TURF CLUB."; ?></div>

                            <div class="subHeading"><?php echo $prospectData[0][
                                "DAYNARR"
                            ] .
                                ", " .
                                date(
                                    "l jS F Y",
                                    $prospectData[0]["DATE"]
                                ); ?></div>

                            <h3 class="clearfix">HANDICAPS</h3>

                            <div class="subHeading">Click on a horse to know its Performance Profile @ RWITC</div>

                        </div>

                    </div>

                    <br />
                    <div style="overflow-x:auto;">

                        <?php
                        $i = 0;

                        foreach ($prospectData as $prospect) {
                            $sr_noss = $weightsSRNOList[$i];

                            //$weightsData = $raceObj->getWeightsByDate($date,$weightsSRNOList[$i]);

                            $weightsData = [];

                            $sql = "SELECT w.`SRNOCTRL`, UNIX_TIMESTAMP(w.`RACEDATE`) as RACEDATE, w.`WEIGHT`,w.`NAME`,w.`SRNO`,w.`HORSESEQ`,w.`ACCPFLAG`,w.`HRATING`,w.`RAISELOWER`,w.`FRT`, w.`SSBAN`, w.`VOBAN`, w.`MKBAN`, w.`SSREQD`, w.`SHOE`, w.`SHOEDET`, w.`BITSDET`,w.`SORDER`,w.`TRAINERNME`,h.SIRE,h.DAM,h.DAMNAT FROM weights w INNER JOIN hmaster h ON w.`HORSESEQ`=h.`HORSESEQ` WHERE w.`RACEDATE`='$date' AND w.`SRNO`=$sr_noss GROUP BY w.`HORSESEQ` ORDER BY w.`SORDER` ASC ";

                            $result = mysqli_query($conn, $sql);

                            if (mysqli_num_rows($result) > 0) {
                                while (
                                    $reportDet1 = mysqli_fetch_assoc($result)
                                ) {
                                    $weightsData[] = $reportDet1;
                                }
                            }

                            echo "<table class='table table-bordered' class='containttable'>";

                            if (count($weightsData) > 0) {
                                echo "<tr style='text-align:center'>";

                                echo "<th colspan='5'>";

                                echo "

                                            <span style='text-align:center;'>({$prospect["RACENAME"]} {$prospect["NARRENT"]})<br />(About) {$prospect["DISTANCE"]} Metres </span>

                                            ";

                                if ($prospect["FJOCK"] == 1) {
                                    echo "<br /><span style='padding-left:21px;'>Foreign Jockeys Eligible </span>";
                                }

                                echo "</th>";

                                echo "</tr>";

                                echo '<tr class="myhead">';

                                echo "<th>Horse Name</th>";

                                echo "<th>Weight</th>";

                                echo "<th>Rating</th>";

                                echo "<th>Breeding</th>";

                                echo "<th>Trainer</th>";

                                echo "</tr>";

                                $ssBan = $voBan = $mkBan = "";

                                foreach ($weightsData as $weight) {
                                    echo "<tr>";

                                    echo '<td class="alignLeft">' .
                                        $weight["SORDER"] .
                                        ' <a href="/new/performanceProfile.php?horseseq=' .
                                        $weight["HORSESEQ"] .
                                        "&as_values=" .
                                        $weight["NAME"] .
                                        '&q=get-profile">' .
                                        $weight["NAME"] .
                                        "</a></td>";

                                    if (
                                        $weight["WEIGHT"] != "" &&
                                        (int) $weight["WEIGHT"] != 0
                                    ) {
                                        echo "<td>" .
                                            $weight["WEIGHT"] .
                                            "</td>";
                                    } else {
                                        echo "<td>-</td>";
                                    }

                                    if ($weight["HRATING"] == -99) {
                                        $rating = "-";
                                    } else {
                                        $rating = $weight["HRATING"];
                                    }

                                    echo "<td>" . $rating . "</td>";

                                    $breeding =
                                        $weight["SIRE"] .
                                        '-<a href="/new/foalRecords.php?mareName=' .
                                        urlencode($weight["DAM"]) .
                                        "&damnat=" .
                                        $weight["DAMNAT"] .
                                        '">' .
                                        $weight["DAM"] .
                                        "</a>";

                                    if ($weight["DAMNAT"] != "") {
                                        $breeding .=
                                            "(" . $weight["DAMNAT"] . ")";
                                    }

                                    echo '<td class="alignLeft">' .
                                        $breeding .
                                        "</td>";

                                    echo '<td class="alignLeft">' .
                                        $weight["TRAINERNME"] .
                                        "</td>";

                                    echo "</tr>";

                                    if ($weight["SSBAN"] == "Y") {
                                        $ssBan .= $weight["NAME"] . ", ";
                                    }

                                    if ($weight["VOBAN"] == "Y") {
                                        $voBan .= $weight["NAME"] . ", ";
                                    }

                                    if ($weight["MKBAN"] == "Y") {
                                        $mkBan .= $weight["NAME"] . ", ";
                                    }
                                }

                                if ($prospect["RAISELOWER"] != 0.0) {
                                    echo "<tr>";

                                    echo "<td colspan='5'>";

                                    if ($prospect["RAISELOWER"] > 0) {
                                        echo "Weights raised by " .
                                            abs($prospect["RAISELOWER"]) .
                                            " kgs.";
                                    } elseif ($prospect["RAISELOWER"] < 0) {
                                        echo "Weights lowered by " .
                                            abs($prospect["RAISELOWER"]) .
                                            " kgs.";
                                    } elseif ($prospect["RAISELOWER"] == 0.0) {
                                        echo "&nbsp;";
                                    }

                                    echo "</td>";

                                    echo "</tr>";
                                }

                                if (trim($prospect["VOID_HACP"]) == "Y") {
                                    echo "<tr>";

                                    echo "<td colspan='5'><b>THE ABOVE RACE HAS BEEN DECLARED VOID AT ENTRY STAGE</b></td>";

                                    echo "<tr>";
                                }

                                if (trim($ssBan) !== "") {
                                    echo "<tr>";

                                    echo "<td colspan='5' class='alignLeft' style='padding-left:5px;'><b>SS Ban:</b> $ssBan</td>";

                                    echo "<tr>";
                                }

                                if (trim($voBan) !== "") {
                                    echo "<tr>";

                                    echo "<td colspan='5' class='alignLeft' style='padding-left:5px;'><b>Vet Ban:</b> $voBan</td>";

                                    echo "<tr>";
                                }
                                if (trim($mkBan) !== "") {
                                    echo "<tr>";

                                    echo "<td colspan='5' class='alignLeft' style='padding-left:5px;'><b>MK Ban:</b> $mkBan</td>";

                                    echo "<tr>";
                                }
                            }

                            echo "</table><br />";

                            $i++;
                        }

                        if ($_GET["date"] == "2021-12-05") {
                            echo "<b>The Star Admiral Plate, The Welcome Trophy, The Welcome Cup have been declared void at entry stage.</b>";
                        }
                        ?>
                    </div>

            <?php } else { ?>

                <table class="table table-bordered">

                   <thead>

                        <tr>

                            <td class="text_size">

                                    <?php
                        $date = date("Y-m-d");

                        if (isset($_GET["date"])) {
                            $date = date("Y-m-d", strtotime($_GET["date"]));
                        }

                        include "../run_races/Handicaps_Test_".$date.".html";
                        ?>

                            </td>

                        </tr>

                    </thead>

                </table> 

            <?php } ?>

         <!-- </div> -->

    </div>   

<?php include "footer.php"; ?>  

 ?>