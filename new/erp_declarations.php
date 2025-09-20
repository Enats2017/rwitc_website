<?php
    include "header.php";
    
    include "config.php";
    
    require_once "bootstrap.php";
    
    $date = "";
    
    if (isset($_GET["date"])) {
        $date = $_GET["date"];
    }
    
    if ($date != "" && $date <= "2022-09-25") {
        $dayNarr = [];
    
        $sql = "SELECT DAYNARR FROM prospect  WHERE DATE='$date' AND DAYNARR <> '' LIMIT 1";
    
        $result = mysqli_query($conn, $sql);
    
        if (mysqli_num_rows($result) > 0) {
            while ($reportDet = mysqli_fetch_assoc($result)) {
                $dayNarr = $reportDet["DAYNARR"];
            }
        }
    
        $newArr = [];
    
        $sql = "SELECT UNIX_TIMESTAMP(p.`DATE`) as DATE, p.`SRNO`, p.`NAME` as RACENAME, p.`DAYNARR`, p.`NARRENT`, p.`DISTANCE`, p.`FJOCK`, p.`HTERMS`, p.`RACECAT`, p.`GRADE`, p.`RAISELOWER`, p.`RAISEACP1`, p.`RAISEACP2`, p.`RAISEACP3`, p.`RACETIME1`, p.`RACETIME2`, p.`VOID_HACP`, p.`VOID_ACCP`, f.`RACEDATE`, f.`NAME` as HORSENAME, f.`RACENO`, f.`WEIGHT`, f.`CARDNO`, f.`RTIME`, f.`DIV`, f.`LINK`, f.`TRAINER`, f.`JOCKEY`, f.`JOCKEYNM`, f.`CATEGORY`, f.`SHOE`, f.`SHOEDET`, f.`DRAWNO`, f.`HORSEWT`, f.`HORSESEQ`, f.`RATING`, f.`RACECAT`, f.`CENTRE`, f.`RACENO_SEA`, f.`DISTANCE`, f.`TRN_NM`, f.`HT`, f.`LATENAME`, f.`OWNCODE`, f.`BITSDET`, f.`SERIALNO` FROM prospect p  INNER JOIN fdecl f ON p.SRNO=f.LINK WHERE p.DATE='$date' AND f.RACEDATE='$date'  ORDER BY RACENO ASC";
    
        $result = mysqli_query($conn, $sql);
    
        if (mysqli_num_rows($result) > 0) {
            while ($reportDet1 = mysqli_fetch_assoc($result)) {
                $newArr[] = $reportDet1;
            }
        }
    
        $prospectFDeclJoinData = [];
    
        foreach ($newArr as $kkey => $kvalue) {
            $prospectFDeclJoinData[$kvalue["RACENO"]] = $kvalue;
        }
    
        preg_match("/\d\d\d(\d)-(\d\d)-(\d\d)/", $date, $matchDate);
    
        $fileDate = $matchDate[3] . $matchDate[2] . $matchDate[1];
    
        $file = "https://rwitc.com/" . DOWNLOADFILE_BASE . "/DEC$fileDate.HTM";
    }
    ?>
<!DOCTYPE html>
<html>
    <body>
        <link rel="stylesheet" href="assets/css/main.css?version=1602139413">
        <style type="text/css">
            span, a{
            display: inline-block;
            text-decoration: none;
            color: inherit;
            }
            .background{
            background: #11a14e !important;
            color: white;
            }
            .bordercol{
            border: 1px solid #11a14e;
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
            .white{
            background-color: #ffffff;
            color: black !important;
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
            h3 {
            font-family: 'Roboto Condensed', Arial,sans-serif;
            font-size: 32px;
            color: #c1c1c1;
            margin: 10px 0;
            }
            .pageHeader .pageHeading .subHeading .download {
            float: right;
            color: #000000;
            text-align: center;
            font-size: 12px;
            background: #C8C8BC;
            border: 1px solid #C8C8BC;
            border-radius: 5px;
            padding: 1px 3px;
            }
            .contentTable{
            width: 100%;
            margin-top: 20px;
            font-family: "Times New Roman",serif;
            clear: both;
            border-collapse: collapse;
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
            }
            .tr{
            margin-bottom: 10px;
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
            .download{
            float: right;
            color: #000000;
            text-align: center;
            font-size: 12px;
            background: #C8C8BC;
            border: 1px solid #C8C8BC;
            border-radius: 5px;
            padding: 1px 3px;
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
            .alignCenetr {
            text-align: center !important;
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
            font-size: 10px;
            }
            .fontfam{
            font-size: 9px !important;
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
            #leftArea{
            padding: 0px !important;
            }
            .nm{
            text-align:left !important;
            }
            .breedname{
            float: right;
            /*            margin-right: 40px;*/
            }
            .download{
            float: unset !important;
            margin-bottom: 10px;
            }
            .perform_data{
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
            .poolth{
            background: #11a14e !important; 
            color: white; 
            }
            .tops{
            margin-top: 4% !important; 
            }
            td,th{
            padding:3px !important;
            }
            .tabhead{
            border: 1px solid #cdced3!important;
            background: #cdced3!important;
            text-align: center !important;
            }
            .tabpads{
            text-align: center !important;
            font-size: 12px !important;
            }
            .racehead{
            padding: 5px !important;
            font-size: 12px !important;
            }
            .left{
            text-align: center !important;
            }
            .left1{
            text-align: left !important;
            }
            .left2{
            text-align: center !important;
            }
            .small{
            font-size: 8px !important;
            }
            .show1{
            }
            }
            .tops{
            margin-top: 0%; 
            }
            @media (min-width: 320px) and (max-width: 375px){
            td,th{
            padding:2px !important;
            }
            }
            .table-bordered{
            font-weight: bold;
            }
            .tbbg{
            background: #11a14e !important; 
            border-radius: 8px;
            }
            .tbth{
            border: 1px solid #11a14e !important; 
            color: white; 
            border-radius: 15px;
            }

            tbody tr td:nth-child(3) {
                text-align: center !important;
            }

            tbody tr td:nth-child(4) {
                text-align: center !important;
            }

        </style>
        <div class="container-fluid">
            <div class="row">
                <div class="text-center" style="position: relative;">
                    <div class="hclass">
                        <h1><b>Declarations</b></h1>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="container">
            <!-- <div style="overflow-x:auto;"> -->
            <?php if ($date <= "2022-09-25" && $date != "") { ?>
            <div class="pageHeader">
                <div class="pageHeading">
                    <div class="subHeading"><a class="download" href='<?php echo $file; ?>'>Download Declarations</a></div>
                    <div class="subHeading"><?php echo CLUB_NAME; ?></div>
                    <div class="subHeading"><?php echo $dayNarr .
                        ", " .
                        date("l jS F Y", $newArr[0]["DATE"]); ?></div>
                    <h3 class="clearfix">DECLARATIONS</h3>
                    <div class="subHeading">Click on a horse to know its Performance Profile @ RWITC</div>
                </div>
            </div>
            <style type="text/css">
                #leftArea .raceHeading { border: 0; margin:0; }
                #leftArea .raceHeading th { border: 0; }
                #leftArea .raceHeading th.raceNo { border-right: 1px solid #bcbec0; }
            </style>
            <br />
            <?php
                $i = 0;
                
                foreach ($prospectFDeclJoinData as $prospect) {
                    echo "<table class='table table-bordered' style = 'border: unset !important;' >";
                
                    echo "<col width='350' />";
                
                    echo "<tr>";
                
                    echo "<td colspan='9' >";
                
                    echo "<table class='contentTable raceHeading' style='margin-top:0px;border: unset;border: unset !important; ' bgcolor='white'>";
                
                    echo "<tr >";
                
                    echo "<th style ='border: unset !important;background-color: unset !important;' class='' width='5%'>{$prospect["RACENO"]}.</th>";
                
                    echo "<th style ='border: unset !important;background-color: unset !important;' class='darkGrey' colspan='8'>";
                
                    $division = "";
                
                    switch ($prospect["DIV"]) {
                        case 0:
                            $division = "";
                
                            $weightsACP = $prospect["RAISEACP1"];
                
                            break;
                
                        case 1:
                            $division = "- Division I";
                
                            $weightsACP = $prospect["RAISEACP1"];
                
                            break;
                
                        case 2:
                            $division = "- Division II";
                
                            $weightsACP = $prospect["RAISEACP2"];
                
                            break;
                
                        case 3:
                            $division = "- Division III";
                
                            $weightsACP = $prospect["RAISEACP3"];
                
                            break;
                    }
                
                    echo $prospect["RACENAME"] .
                        " $division ({$prospect["NARRENT"]})<br />(About)  " .
                        "{$prospect["DISTANCE"]} Metres. Time: {$prospect["RTIME"]}" .
                        " Race No.: {$prospect["RACENO_SEA"]}";
                
                    if ($prospect["FJOCK"] == 1) {
                        echo "<br />Foreign Jockeys Eligible";
                    }
                
                    echo "</th>";
                
                    echo "</tr>";
                
                    echo "</table>";
                
                    echo "</td>";
                
                    echo "</tr>";
                
                    $sr_noss = $prospect["SRNO"];
                
                    $RACENOss = $prospect["RACENO"];
                
                    $fdeclData = [];
                
                    $sql = "SELECT f.`RACEDATE`, f.`NAME`, f.`RACENO`, f.`WEIGHT`, f.`CARDNO`, f.`RTIME`, f.`DIV`, f.`LINK`, f.`TRAINER`, f.`JOCKEY`, f.`JOCKEYNM`,  f.`CATEGORY`,f.`SHOE`,f.`SHOEDET`,f.`DRAWNO`,f.`HORSEWT`,f.`HORSESEQ`,f.`RATING`,f.`RACECAT`,f.`CENTRE`,f.`RACENO_SEA`, f.`DISTANCE`,f.`TRN_NM`,f.`HT`,f.`LATENAME`,f.`OWNCODE`,f.`BITSDET`,f.`SERIALNO`,h.`SIRE`,h.`DAM`,h.`DAMNAT` FROM fdecl f INNER JOIN hmaster h ON f.HORSESEQ=h.HORSESEQ WHERE f.`RACEDATE`='$date' AND f.`LINK`=$sr_noss AND f.`RACENO`=$RACENOss ORDER BY f.`CARDNO` ASC";
                
                    $result = mysqli_query($conn, $sql);
                
                    if (mysqli_num_rows($result) > 0) {
                        while (
                            $reportDet1 = mysqli_fetch_assoc($result)
                        ) {
                            $fdeclData[] = $reportDet1;
                        }
                    }
                
                    // $fdeclData = $raceObj->getFDeclDataByLinkAndDateAndRaceNo($date,$prospect['SRNO'],$prospect['RACENO']);
                
                    /*echo '<pre>';
                
                     print_r($fdeclData);
                
                     echo '</pre>';*/
                
                    echo "<tr>";
                
                    echo "<th style ='background-color: unset !important;'>Horse</th>";
                
                    echo "<th style ='background-color: unset !important;'>Wt</th>";
                
                    echo "<th style ='background-color: unset !important;'>Rating</th>";
                
                    echo "<th style ='background-color: unset !important;'>Trainer</th>";
                
                    echo "<th style ='background-color: unset !important;'>Jockey</th>";
                
                    echo "<th style ='background-color: unset !important;'>Horse Wt</th>";
                
                    echo "<th style ='background-color: unset !important;'>Shoe</th>";
                
                    echo "<th style ='background-color: unset !important;'>Draw</th>";
                
                    //echo "<th>Shoe Desc</th>";
                
                    //echo "<th>Bit</th>";
                
                    echo "</tr>";
                
                    foreach ($fdeclData as $fdeclInfo) {
                        echo "<tr>";
                
                        $breeding =
                            $fdeclInfo["SIRE"] .
                            '-<a href="/new/foalRecords.php?mareName=' .
                            urlencode($fdeclInfo["DAM"]) .
                            "&damnat=" .
                            $fdeclInfo["DAMNAT"] .
                            '">' .
                            $fdeclInfo["DAM"] .
                            "</a>";
                
                        if ($fdeclInfo["DAMNAT"] != "") {
                            $breeding .=
                                "(" . $fdeclInfo["DAMNAT"] . ")";
                        }
                
                        echo "<td class='alignLeft'>{$fdeclInfo["CARDNO"]}. <a href=\"/new/performanceProfile.php?horseseq={$fdeclInfo["HORSESEQ"]}&as_values={$fdeclInfo["NAME"]}&q=get-profile\">{$fdeclInfo["NAME"]}</a><br />{$breeding}</td>";
                
                        echo "<td>{$fdeclInfo["WEIGHT"]}</td>";
                
                        if ($fdeclInfo["RATING"] == -99) {
                            $fdeclInfo["RATING"] = "NR";
                        }
                
                        echo "<td>({$fdeclInfo["RATING"]})</td>";
                
                        echo "<td class='alignLeft'>{$fdeclInfo["TRN_NM"]}</td>";
                
                        $jockey = $fdeclInfo["JOCKEYNM"];
                
                        switch ($fdeclInfo["CATEGORY"]) {
                            case "A":
                                $jockey .= " - 5";
                
                                break;
                
                            case "B":
                                $jockey .= " - 3.5";
                
                                break;
                
                            case "C":
                                $jockey .= " - 2.5";
                
                                break;
                
                            case "D":
                                $jockey .= " - 1.5";
                
                                break;
                        }
                
                        echo "<td class='alignLeft'>{$jockey}</td>";
                
                        if ($fdeclInfo["HORSEWT"] == 0) {
                            $fdeclInfo["HORSEWT"] = "-";
                        }
                
                        echo "<td>{$fdeclInfo["HORSEWT"]}</td>";
                
                        echo "<td>{$fdeclInfo["SHOE"]}</td>";
                
                        if ($fdeclInfo["DRAWNO"] == 0) {
                            $fdeclInfo["DRAWNO"] = "-";
                        }
                
                        echo "<td>{$fdeclInfo["DRAWNO"]}</td>";
                
                        //echo "<td>{$fdeclInfo['SHOEDET']}</td>";
                
                        //                                    echo "<td>{$fdeclInfo['BITSDET']}</td>";
                
                        echo "</tr>";
                    }
                
                    if (
                        $prospect["RAISELOWER"] != 0 ||
                        $weightsACP != 0
                    ) {
                        echo "<tr>";
                
                        echo "<td colspan='9'>";
                
                        if ($prospect["RAISELOWER"] > 0) {
                            echo "<span style='display:block;'>Weights raised by " .
                                abs($prospect["RAISELOWER"]) .
                                " kg at Handicap stage.</span>";
                        } elseif ($prospect["RAISELOWER"] < 0) {
                            echo "<span style='display:block;'>Weights lowered by " .
                                abs($prospect["RAISELOWER"]) .
                                " kg at Handicap stage.</span>";
                        } elseif ($prospect["RAISELOWER"] == 0.0) {
                            echo "";
                        }
                
                        if ($weightsACP > 0) {
                            echo "<span style='display:block;'>Weights raised by " .
                                abs($weightsACP) .
                                " kg at Acceptance stage.</span>";
                        } elseif ($weightsACP < 0) {
                            echo "<span style='display:block;'>Weights lowered by " .
                                abs($weightsACP) .
                                " kg at Acceptance stage.</span>";
                        } elseif ($weightsACP == 0.0) {
                            echo "";
                        }
                
                        echo "</td>";
                
                        echo "</tr>";
                    }
                
                    $i++;
                }
                ?>
            </table>
            <br />
            <table class="contentTable">
                <tr>
                    <th colspan="2">POOLS</th>
                </tr>
                <?php
                    $poolsData = [];
                    
                    $sql = "SELECT FLDSTR1,FLDSTR2,FLDSTR3,FLDSTR4,FLDSTR5,FLDSTR6,FLDSTR7,FLDSTR8,FLDSTR9,FLDSTR10,FLDSTR11,FLDSTR12,FLDSTR13,FLDSTR14,FLDSTR15 FROM pools  WHERE RACEDATE='$date'";
                    
                    $result = mysqli_query($conn, $sql);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($reportDet1 = mysqli_fetch_assoc($result)) {
                            $poolsData = $reportDet1;
                        }
                    }
                    
                    // $poolsData = $raceObj->getPoolsByDate($date);
                    
                    //print_r($poolsData);
                    
                    foreach ($poolsData as $poolName => $members) {
                        if (trim($members) !== "") {
                            echo "<tr>";
                    
                            echo "<td class='alignLeft'>";
                    
                            switch ($poolName) {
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
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <td class="text_size">
                            <!-- <div class="col-sm-12"> -->
                            <?php
                                $date = date("Y-m-d");
                                
                                if (isset($_GET["date"])) {
                                    $date = date(
                                        "Y-m-d",
                                        strtotime($_GET["date"])
                                    );
                                }
                                
                                include "../run_races/Declarations_".$date.".html";
                                ?>
                            <!-- </div> -->
                        </td>
                    </tr>
                </thead>
            </table>
            <?php } ?>
            <!-- </div> -->
        </div>
        <?php include "footer.php"; ?>  
    </body>
</html>