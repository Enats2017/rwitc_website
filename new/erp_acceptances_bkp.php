<?php
    include"header.php";
    $date = '';
     if(isset($_GET['date'])){
        $date = $_GET['date'];
    }
    if(($date != '') && $date <= '2022-09-25' ){
         include"config.php";
        require_once("bootstrap.php");
         
         $dayNarr = array();
        $sql = "SELECT DAYNARR FROM prospect  WHERE DATE='$date' AND DAYNARR <> '' LIMIT 1";
       $result = mysqli_query($conn,$sql);
       if(mysqli_num_rows($result) > 0 ){
            while($reportDet = mysqli_fetch_assoc($result)){
               $dayNarr = $reportDet['DAYNARR'];
            }
       } 
           $newArr = array();
            $sql = "SELECT UNIX_TIMESTAMP(p.`DATE`) as DATE, p.`SRNO`, p.`NAME` as RACENAME, p.`DAYNARR`, p.`NARRENT`, p.`DISTANCE`, p.`FJOCK`, p.`HTERMS`, p.`RACECAT`, p.`GRADE`, p.`RAISELOWER`, p.`RAISEACP1`, p.`RAISEACP2`, p.`RAISEACP3`, p.`RACETIME1`, p.`RACETIME2`, d.`SRNOCTRL`, p.`VOID_HACP`, p.`VOID_ACCP`,  d.`RACEDATE`, d.`NAME` as HORSENAME, d.`RACENO`, d.`WEIGHT`, d.`RTIME`, d.`DIV`, d.`LINK`, d.`TRAINER`, d.`CARDNO`, d.`HORSESEQ`, d.`DATEGELD`, d.`HORSEWT`, d.`STAKES`, d.`AGECODE`, d.`SHOE`, d.`SHOEDET`, d.`BITSDET`,d.`HRATING` FROM prospect p INNER JOIN decl d ON p.SRNO=d.LINK WHERE p.DATE='$date' AND d.RACEDATE='$date' ORDER BY RACENO ASC";
           $result = mysqli_query($conn,$sql);
           if(mysqli_num_rows($result) > 0 ){
                while($reportDet1 = mysqli_fetch_assoc($result)){
                  $newArr[] = $reportDet1;
                }
           } 
           $prospectDeclJoinData = array();
            foreach ($newArr as $kkey => $kvalue) {
                $prospectDeclJoinData[$kvalue['RACENO']] = $kvalue;   
            }
        preg_match('/\d\d\d(\d)-(\d\d)-(\d\d)/',$date,$matchDate);
        $fileDate = $matchDate[3].$matchDate[2].$matchDate[1];
        $file = "https://rwitc.com/".DOWNLOADFILE_BASE."/ACP$fileDate.HTM";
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

    .tr{
        margin-bottom: 10px;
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
    #leftArea .raceHeading { border: 0; margin:0; }
    #leftArea .raceHeading th { border: 0; }
    #leftArea .raceHeading th.raceNo { border-right: 1px solid #bcbec0; }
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
    .alignCenetr {
      text-align: center !important;
    }

     @media (min-width: 320px) and (max-width: 500px){
        .text_size {
            font-size: 8px;
        }

        #leftArea{
            padding: 0px !important;
        }

        .download{
            float: unset !important;
            margin-bottom: 5px;
        }

    }
   

    </style>     
    <div class="container-fluid">
        <div class="row">
            <div class="text-center">
                <div class="hclass">
                    <h1><b>Acceptance</b></h1>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="container">
        <div style="overflow-x:auto;">
            <?php if(($date <= '2022-09-25') && $date != '') { ?>
                <div class="pageHeader">
                       <div class="pageHeading">
                            <div class="subHeading"><a class="download" href='<?php echo $file; ?>'>Download Acceptances</a></div>
                            <div class="subHeading"><?php echo CLUB_NAME; ?></div>
                            <div class="subHeading"><?php echo $dayNarr . ", " . date("l jS F Y",$newArr[0]['DATE']); ?></div>
                            <?php if($_GET['date'] == '2019-02-03') { ?>
                                <div class="subHeading">FINAL & CORRECT</div>
                            <?php } ?>
                            <h3 class="clearfix">ACCEPTANCES</h3>
                            <div class="subHeading">Click on a horse to know its Performance Profile @ RWITC</div>
                        </div>
                    </div>
                                <br />
                        <?php
                            $i=0;
                            $for_one = 0;

                        foreach ($prospectDeclJoinData as $prospect) {
                            /*if($for_one != 1){
                            $for_one = 1;*/
                            //echo '<pre>';
                            //print_r($prospect);
                           // print_r($prospect['RACENO']);
                            echo "<table class='table table-bordered'>";
                            //echo "<col width='33%' /><col width='33%' /><col width='33%' />";
                            echo "<tr>";
                                echo "<td colspan='5'>";
                                    //echo "<table class='contentTable raceHeading'>";
                                     echo "<table class='conteraceHeading'>";
                                        echo "<tr>";
                                         if ($prospect['RTIME'] == "VOID") { 
                                                $time = '';    
                                                $void=1;
                                            } else {
                                               //if ($time != "") {    
                                                $time = "Time: {$prospect['RTIME']}";
                                               //} else {
                                                // $time = "";
                                               //}            
                                               $void = 0;
                                               //echo "<th class='raceNo' width='5%'>{$prospect['RACENO']}.</th>";
                                                echo "<th class='' width='5%'>{$prospect['RACENO']}.</th>";
                                                          
                                         }  
                                          
                                        echo "<th class='darkGrey' colspan='5'>";
                                            $division = '';
                                            switch ($prospect['DIV']) {
                                                case 0:
                                                    $division = '';  
                                                    $weightsACP = $prospect['RAISEACP1'];
                                                    break;
                                                case 1:
                                                    $division = '- Division I';
                                                    $weightsACP = $prospect['RAISEACP1'];
                                                    break;
                                                case 2;
                                                    $division = '- Division II';
                                                    $weightsACP = $prospect['RAISEACP2'];                                   
                                                    break;
                                                case 3:
                                                    $division = "- Division III";
                                                    $weightsACP = $prospect['RAISEACP3'];
                                                    break;
                                            }
                                            //if($date == '2022-04-03' && $prospect['RACENO'] == '3') {
                                              //echo "Field Marshal Sam Maneckshaw Memorial Trophy (Terms, Maiden Indian Horses, 3 years old only.) <br />(About)  " . "{$prospect['DISTANCE']} Metres. {$time}";
                                            //} else {
                                                echo $prospect['RACENAME'] . " $division ({$prospect['NARRENT']})<br />(About)  " . "{$prospect['DISTANCE']} Metres. {$time}"; 
                                            //}
                                            if ($prospect['FJOCK']==1)
                                                echo "<br />Foreign Jockeys Eligible";
                                            
                                        echo "</th>";
                                        echo "</tr>";
                                    echo "</table>";
                                echo "</td>";
                            echo "</tr>";


                            $sr_noss = $prospect['SRNO'];
                            $RACENOss = $prospect['RACENO'];
                            $declData = array();
                            $sql = "SELECT d.`RACEDATE`, d.`NAME`, d.`RACENO`, d.`WEIGHT`, d.`RTIME`, d.`DIV`, d.`LINK`, d.`TRAINER`, d.`CARDNO`, d.`HORSESEQ`, d.`DATEGELD`, d.`HORSEWT`, d.`STAKES`, d.`AGECODE`, d.`SHOE`, d.`SHOEDET`, d.`BITSDET`,d.`HRATING`,t.`TRAINERNME`,h.`SIRE`,h.`DAM`,h.`DAMNAT` FROM decl d INNER JOIN hmaster h ON d.`HORSESEQ`=h.`HORSESEQ` INNER JOIN trainers t ON d.TRAINER=t.TRAINER WHERE d.`RACEDATE`='$date' AND d.`LINK`=$sr_noss AND d.`RACENO`=$RACENOss ORDER BY d.`WEIGHT` DESC, d.`NAME` ASC ";
                          
                           $result = mysqli_query($conn,$sql);
                           if(mysqli_num_rows($result) > 0 ){
                                while($reportDet1 = mysqli_fetch_assoc($result)){
                                   $declData[] = $reportDet1;
                                }
                           } 
                            
                            //$declData = $raceObj->getDeclDataByLinkAndDateAndRaceNo($date,$prospect['SRNO'],$prospect['RACENO']);    
                            $declCount = count($declData);                            
                           // echo "Count==>".$declCount;
                            $noOfRows = ceil($declCount/3); 
                            //echo "Rows==>".$noOfRows;
                            //echo "<pre>";
//                            print_r($declData);
//                            echo "</pre>";
                            echo '<tr>';
                                echo '<th>Horse Name</th>';
                                echo '<th>Weight</th>';
                                echo '<th>Rating</th>';
                                echo '<th>Breeding</th>';
                                echo '<th>Trainer</th>';
                            echo '</tr>';
                            $j=1;
                            foreach ($declData as $decl) {
                                echo '<tr>';
                                    echo '<td class="alignLeft"><a href="/new/performanceProfile.php?horseseq='.$decl['HORSESEQ'].'&as_values='.$decl['NAME'].'&q=get-profile">'.$j.'. '.$decl['NAME'].'</a></td>';
                                    echo '<td>'.$decl['WEIGHT'].'</td>';
                                    $rating = $decl['HRATING'];                                    
                                    if ($rating == -99) {
                                            $rating = " - ";
                                    }
                                    echo '<td>'.$rating.'</td>';
                                    $breeding = $decl['SIRE'] . '-<a href="/new/foalRecords.php?mareName='.urlencode($decl['DAM']).'&damnat='.$decl['DAMNAT'].'">' . $decl['DAM'] .'</a>';
                                    if ($decl['DAMNAT'] != '') {
                                        $breeding .= '('.$decl['DAMNAT'].')';
                                    }
                                    echo '<td class="alignLeft">'.$breeding.'</td>';
                                    echo '<td class="alignLeft">'.$decl['TRAINERNME'].'</td>';
                                echo '</tr>';                                
                                $j++;
                            }
                        $i++;
                        if ($prospect['RAISELOWER'] != 0  || $weightsACP != 0) {                        
                            echo "<tr>";
                                echo "<td colspan='5'>";
                                    if ($prospect['RAISELOWER']>0) {
                                        echo "<span style='display:block;'>Weights raised by " . abs($prospect['RAISELOWER'])." kg at Handicap stage.</span>";
                                    } else if ($prospect['RAISELOWER']<0) {
                                        echo "<span style='display:block;'>Weights lowered by " . abs($prospect['RAISELOWER']) ." kg at Handicap stage.</span>";
                                    } else if($prospect['RAISELOWER'] == 0.0) {
                                        echo "";
                                    }
                                    if ($weightsACP > 0) {
                                        echo "<span style='display:block;'>Weights raised by " . abs($weightsACP) ." kg at Acceptance stage.</span>";
                                    } else if ($weightsACP <0 ) {
                                        echo "<span style='display:block;'>Weights lowered by " . abs($weightsACP) ." kg at Acceptance stage.</span>";
                                    } else if($weightsACP == 0.0) {
                                        echo "";
                                    } 
                                echo "</td>";
                            echo "</tr>";   
                        }
                        try {

                            $RACENOss = $prospect['RACENO'];
                             $operDetails = array();
                            $sql = "SELECT `HORSE`,`HORSESEQ`,`DATE`,`NARR` FROM operrace WHERE `RACEDATE`='$date' AND RACENO=$RACENOss ";
                           $result = mysqli_query($conn,$sql);
                           if(mysqli_num_rows($result) > 0 ){
                                while($reportDet1 = mysqli_fetch_assoc($result)){
                                   $operDetails[] = $reportDet1;
                                }
                           } 


                            //$operDetails = $raceObj->getOperationInfoByDateAndRaceno($date,$prospect['RACENO']);
                            if (count($operDetails)) {
                                echo "<tr>"; 
                                    echo "<td colspan='5'>";
                                    foreach ($operDetails as $oper) {
                                        echo date("d/m/y",strtotime($oper['DATE'])) ." {$oper['HORSE']} {$oper['NARR']}<br />";
                                    }
                                    echo "</td>";
                                echo "<tr>"; 
                            }
                        } catch (Exception $err) {
                            
                        }
                        if ($void) {
                            echo "<tr>";
                                echo "<td colspan='5'><b>This race has been declared VOID</b></td>";
                            echo "</tr>";
                        }
                    
                    }//exit;
                    ?>
                    </table>
                    <br />
                    <table class="table table-bordered">
                        <tr>
                            <th colspan="2">POOLS</th>
                        </tr>
                        <?php 
                             $poolsData = array();
                            $sql = "SELECT FLDSTR1,FLDSTR2,FLDSTR3,FLDSTR4,FLDSTR5,FLDSTR6,FLDSTR7,FLDSTR8,FLDSTR9,FLDSTR10,FLDSTR11,FLDSTR12,FLDSTR13,FLDSTR14,FLDSTR15 FROM pools WHERE RACEDATE='$date'";
                           $result = mysqli_query($conn,$sql);
                           if(mysqli_num_rows($result) > 0 ){
                                while($reportDet1 = mysqli_fetch_assoc($result)){
                                   $poolsData = $reportDet1;
                                }
                           } 
                            //$poolsData = $raceObj->getPoolsByDate($date);
                            //echo "<pre>";
                           // print_r($poolsData);exit;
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
                <table class="table table-bordered">
                   <thead>
                        <tr>
                            <td class="text_size">
                                <!-- <div class="col-sm-12"> -->
                                    <?php
                                        $date = date('Y-m-d');
                                        if(isset($_GET['date'])) {
                                            $date = date('Y-m-d', strtotime($_GET['date']));
                                        }
                                            
                                        include "../run_races/Acceptance_".$date.".html" ?>
                                <!-- </div> -->
                            </td>
                        </tr>
                    </thead>
                </table> 
            <?php }  ?>
         </div>
    </div>   
<?php 
    include"footer.php";
?>  
</body>
</html>