<?php 
include"config.php";
include"header.php";
if (isset($_GET['q'])) {
    $q = $_GET['q'];
    $padding_style = '';
} else {
    $q = '';
    $padding_style = 'margin-bottom: 10%;';
}

function convertDecimalToFractionString($decNo) { 
    $explodes = explode('.', $decNo);
    if(isset($explodes[1])){
        preg_match('/(\d*)\.(\d*)/',$decNo,$matchedNos);
        $fraction = '';
        if ($matchedNos[1]) {
            $fraction = $matchedNos[1] ." ";
        }
        if ($matchedNos[2]==25) {
            $fraction .= "1/4";
        }
        if ($matchedNos[2]==50) {
            $fraction .= "1/2";
        }
        if ($matchedNos[2]==75) {
            $fraction .= "3/4";
        }
        return $fraction;
    } else {
        return $decNo;
    }
}

function float2rat($n, $tolerance = 1.e-6) {
    $h1=1; $h2=0;
    $k1=0; $k2=1;
    $b = 1/$n;
    do {
        $b = 1/$b;
        $a = floor($b);
        $aux = $h1; $h1 = $a*$h1+$h2; $h2 = $aux;
        $aux = $k1; $k1 = $a*$k1+$k2; $k2 = $aux;
        $b = $b-$a;
    } while (abs($n-$h1/$k1) > $n*$tolerance);
    
    if ($k1 != 1) {
        return "$h1/$k1";
    } else {
        return "$h1";
    }
}
if ($q == 'get-profile') {
    try { 
        if (!empty($_GET['horsename']) && $_GET['horsename'] != '') {
            $hname = $_GET['horsename'];
        } elseif(!empty($_GET['as_values']) && $_GET['as_values'] != ''){
            $hname = $_GET['as_values'];
        } else {
            $hname = '';
        }

        $horseName =  addslashes(preg_replace("/\+/"," ",$hname)); 
        $horseseq = mysqli_fetch_assoc(mysqli_query($conn,"SELECT horseseq, HORSENM FROM horse_erp WHERE HORSENM = '".$horseName."' ORDER BY horseseq DESC LIMIT 1"));
        $horse_id = '';
        $horse_name = '';
        if (isset($horseseq) && $horseseq != '') {
            $horse_id = $horseseq['horseseq'];
            $horse_name = $conn->real_escape_string($horseseq['HORSENM']);
        }

        $horse_namess = $horse_name;

        $jky_name_sql = mysqli_query($conn,"SELECT JOCKEYNM, JOCKEY FROM jockeys WHERE 1=1 ");
        $jockey_datas = array();
        if ($jky_name_sql->num_rows > 0) {
            while ($jvalue = mysqli_fetch_assoc($jky_name_sql)){
                $jockey_datas[$jvalue['JOCKEY']] = $jvalue['JOCKEYNM'];
            }
        }

        $trn_name_sql = mysqli_query($conn,"SELECT TRAINERNM, TRAINER FROM trainers WHERE 1=1 ");
        $trainer_datas = array();
        if ($trn_name_sql->num_rows > 0) {
            while ($jvalue = mysqli_fetch_assoc($trn_name_sql)){
                $trainer_datas[$jvalue['TRAINER']] = $jvalue['TRAINERNM'];
            }       
        }

        $day_race_no_sql = mysqli_query($conn,"SELECT RACENO,HORSESEQ,RACEDATE FROM `decl` WHERE 1=1 ");
        $dec_datas = array();
        if ($day_race_no_sql->num_rows > 0) {
            while ($jvalue = mysqli_fetch_assoc($day_race_no_sql)){
                $dec_datas[$jvalue['HORSESEQ'].'_'.$jvalue['RACEDATE']] = $jvalue['RACENO'];
            }       
        }

        $old_hrs_sql =  mysqli_query($conn,"SELECT * FROM ofhorse5 fh LEFT JOIN hmaster hm ON(fh.HORSESEQ=hm.HORSESEQ) WHERE (hm.HORSENM = '".$horse_name."' OR hm.HORSENMOLD = '".$horse_name."') AND RACEDATE <= '2022-07-31'");
        $old_horse_data = array();
        if ($old_hrs_sql->num_rows > 0) {
            while ($odvalue = mysqli_fetch_assoc($old_hrs_sql)){
                if($odvalue['RACEDATE'] != '' && $odvalue['RACEDATE'] != '1970-01-01' && $odvalue['RACEDATE'] != '0000-00-00'){
                    $horse_name = $odvalue['HORSENM'];
                    $jky_name = '';
                    if(isset($jockey_datas[$odvalue['JOCKEY']])){
                        $jky_name = $jockey_datas[$odvalue['JOCKEY']];
                    }
                    $trn_name = '';
                    if(isset($trainer_datas[$odvalue['TRAINER']])){
                        $trn_name = $trainer_datas[$odvalue['TRAINER']];
                    }
                    $day_race_no = '';
                    if(isset($dec_datas[$odvalue['HORSESEQ'].'_'.$odvalue['RACEDATE']])){
                        $day_race_no = $dec_datas[$odvalue['HORSESEQ'].'_'.$odvalue['RACEDATE']];
                    }
                    $old_horse_data[] = array(
                        'HORSENM'   => $horse_name,
                        'VENUE'     => $odvalue['VENUE'],
                        'RACENO'    => $odvalue['RACENO'],
                        'JOCKEYNM'  => $jky_name,
                        'DISTANCE'  => $odvalue['DISTANCE'],
                        'WEIGHTCD'  => $odvalue['WEIGHTCD'],
                        'PLACING'   => $odvalue['PLACING'],
                        'WINTIME'   => $odvalue['TIMINGMTS'].':'.$odvalue['TIMINGSEC'].':'.$odvalue['TIMINGSECD'],
                        'STAKES'    => $odvalue['STAKES'],
                        'racecat'   => $odvalue['RACECAT'],
                        'PLASTAKES' => $odvalue['PLASTAKES'],
                        'TRAINERNM' => $trn_name,
                        'RACEDATE'  => date('d-M-Y', strtotime($odvalue['RACEDATE'])),
                        'cracedate' => date('Y-m-d', strtotime($odvalue['RACEDATE'])),
                        'wingross'  => $odvalue['WINGROSS'],
                        'day_race_no'   => $day_race_no,
                        'cracedate_new' => date('d-m-Y', strtotime($odvalue['RACEDATE'])),
                        'PLASTAKES_1'   => $odvalue['PLASTAKES'],
                        'STAKES_1'  => $odvalue['STAKES'],
                    );
                }
            }
        }

        $old_hrs_sql =  mysqli_query($conn,"SELECT * FROM fhorse5 fh LEFT JOIN hmaster hm ON(fh.HORSESEQ=hm.HORSESEQ) WHERE (hm.HORSENM = '".mysqli_real_escape_string($conn,$horse_name)."' OR hm.HORSENMOLD = '".mysqli_real_escape_string($conn,$horse_name)."') AND RACEDATE <= '2022-07-31'");
        if ($old_hrs_sql->num_rows > 0) {
            while ($odvalue = mysqli_fetch_assoc($old_hrs_sql)){
                if($odvalue['RACEDATE'] != '' && $odvalue['RACEDATE'] != '1970-01-01' && $odvalue['RACEDATE'] != '0000-00-00'){
                    $horse_name = $odvalue['HORSENM'];
                    $jky_name = '';
                    if(isset($jockey_datas[$odvalue['JOCKEY']])){
                        $jky_name = $jockey_datas[$odvalue['JOCKEY']];
                    }
                    $trn_name = '';
                    if(isset($trainer_datas[$odvalue['TRAINER']])){
                        $trn_name = $trainer_datas[$odvalue['TRAINER']];
                    }
                    $day_race_no = '';
                    if(isset($dec_datas[$odvalue['HORSESEQ'].'_'.$odvalue['RACEDATE']])){
                        $day_race_no = $dec_datas[$odvalue['HORSESEQ'].'_'.$odvalue['RACEDATE']];
                    }
                    $old_horse_data[] = array(
                        'HORSENM'   => $horse_name,
                        'VENUE'     => $odvalue['VENUE'],
                        'RACENO'    => $odvalue['RACENO'],
                        'JOCKEYNM'  => $jky_name,
                        'DISTANCE'  => $odvalue['DISTANCE'],
                        'WEIGHTCD'  => $odvalue['WEIGHTCD'],
                        'PLACING'   => $odvalue['PLACING'],
                        'WINTIME'   => $odvalue['TIMINGMTS'].':'.$odvalue['TIMINGSEC'].':'.$odvalue['TIMINGSECD'],
                        'STAKES'    => $odvalue['STAKES'],
                        'racecat'   => $odvalue['RACECAT'],
                        'PLASTAKES' => $odvalue['PLASTAKES'],
                        'TRAINERNM' => $trn_name,
                        'RACEDATE'  => date('d-M-Y', strtotime($odvalue['RACEDATE'])),
                        'cracedate' => date('Y-m-d', strtotime($odvalue['RACEDATE'])),
                        'wingross'  => $odvalue['WINGROSS'],
                        'day_race_no'   => $day_race_no,
                        'cracedate_new' => date('d-m-Y', strtotime($odvalue['RACEDATE'])),
                        'PLASTAKES_1'   => $odvalue['PLASTAKES'],
                        'STAKES_1'  => $odvalue['STAKES'],
                    );
                }
            }
        }

        $newHorseDetails = mysqli_query($conn,"SELECT rd.HORSESEQ,rd.HORSENM,rd.VENUE,rd.RACENO,rd.JOCKEYNM,rd.DISTANCE,rd.WEIGHTCD,rd.PLACING,rd.WINTIME,rd.STAKES,rd.racecat,rd.PLASTAKES,rd.TRAINERNM,rd.RACEDATE,rd.cracedate,rd.wingross,rd.day_race_no,hm.HORSENM FROM runs_data rd LEFT JOIN horse_erp hm ON(rd.HORSESEQ=hm.HORSESEQ) WHERE (hm.HORSENM = '".$horse_namess."' OR hm.HORSENMOLD = '".$horse_namess."') AND RACENO > '0' AND rd.cracedate >= '2022-07-31'  ORDER BY rd.cracedate DESC");
        $new_horse = array();
        if ($newHorseDetails->num_rows > 0) {
            while ($nvalue = mysqli_fetch_assoc($newHorseDetails)){
                $nvalue['HORSENM'] = $nvalue['HORSENM'];
                $nvalue['cracedate_new'] = '';
                if($nvalue['cracedate'] != '' && $nvalue['cracedate'] != '1970-01-01'){
                    $nvalue['cracedate_new'] = date('d-m-Y', strtotime($nvalue['cracedate']));
                }
                $nvalue['PLASTAKES_1'] = $nvalue['PLASTAKES'];
                if($nvalue['PLASTAKES'] != ''){
                    $total_placestck = $nvalue['PLASTAKES'];
                    $explode_place_stake = explode('.',$nvalue['PLASTAKES']);
                    if(isset($explode_place_stake[0]) && isset($explode_place_stake[1])){
                        if($explode_place_stake[0] == 0 && $explode_place_stake[1] == 0) {  
                            $total_placestck = 0;
                        } elseif($explode_place_stake[0] != 0 && ($explode_place_stake[1] == '0' || $explode_place_stake[1] == '')){
                            $total_placestck = $explode_place_stake[0];
                        }
                        $nvalue['PLASTAKES_1'] =  $total_placestck;
                    }
                }
                $nvalue['STAKES_1'] = $nvalue['STAKES'];
                if($nvalue['STAKES'] != ''){
                    $total_stacke = $nvalue['STAKES'];
                    $explode_stacke = explode('.',$nvalue['STAKES']);
                    if(isset($explode_stacke[0]) && isset($explode_stacke[1])){
                        if($explode_stacke[0] == 0 && $explode_stacke[1] == 0) {  
                            $total_stacke = 0;
                        } elseif($explode_stacke[0] != 0 && ($explode_stacke[1] == '0' || $explode_stacke[1] == '')){
                            $total_stacke = $explode_stacke[0];
                        }
                        $nvalue['STAKES_1'] =  $total_stacke;
                    }
                }
                $new_horse[] = $nvalue;
            }
        }
        $horseDetails = array_merge($new_horse, $old_horse_data);
        if (!empty($horseDetails)) {
            $sort_order = array();
            foreach ($horseDetails as $key => $value) {
                $sort_order['cracedate'][$key] = date('Y-m-d', strtotime($value['cracedate']));
            }   
            array_multisort($sort_order['cracedate'], SORT_DESC, $horseDetails);
        }
    } catch (Exception $err) {
        // handle catch
    }
}
?>
<div class="container" style="<?php echo $padding_style; ?>;padding-top: 5%;">
    <h2>Performance Profile @ RWITC</h2>
    <form name='horseSearch' method="GET" autocomplete="off" action="performanceProfile.php">
        <div class="row">
            <label class="col-sm-2 text-center form-label">Search Horse</label>
            <div class="col-sm-4">
                <input type="hidden" name="q" value="get-profile" >
                <input id="horsename" placeholder="Enter Horsename Here" class="form-control" onkeyup="horsedata(this.value)" value="" name="horsename">
            </div>
            <div class="col-sm-2 search">
                <input type="submit" class="form-control btn btn-primary"  />
            </div>
        </div>
    </form>
</div>
<br />
<br />
<style type="text/css">
    .contentTable{
        font-weight: bold;
    }
    tr:first-child td:first-child {
        border-top-left-radius: 0px !important;
    }
    tr:first-child td:last-child {
        border-top-right-radius: 0px !important;
    }
    tr:last-child td:first-child {
        border-bottom-left-radius: 0px !important;
    }
    tr:last-child td:last-child {
         border-bottom-right-radius: 0px !important; 
    }

    @media (min-width: 500px) and (max-width: 2560px){
        .show2{
            display: none;
        }
    }

    @media (min-width: 320px) and (max-width: 500px){
        .show1{
            display: none;
        }
        .search{
            margin-top: 5%;
        }
        .show2{
/*            display: block;*/
        }
        td{
            padding:4px !important;
        }

        td, th {
            padding: 3px !important;
            font-size: 11px !important;
            border: unset;
        }
        .no-border{
            border: unset;
        }

        .perform_data{
            display: contents;
            border-radius: 12px;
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
            font-size: 11px !important;
            position: relative;
            border: unset!important;
        }
        .table-bordered > thead > tr > th, .table-bordered > thead > tr > td {
            border-bottom-width: 0px; 
            border: 0px solid #ddd;
        }
        .tabhead {
            border: 1px solid #cdced3!important;
            background: #cdced3!important;
            text-align: center !important;
        }
        .tabpads {
            text-align: center !important;
        }
    }
</style>
<?php if (isset($horseseq['horseseq']) && count($horseDetails)>0){ ?>
    <div class="container">
        <table class="contentTable table table-bordered">
            <tr>
                <thead> 
                    <th class='thwhite text-center' colspan="11"><h3><u><?php echo $horseDetails[0]['HORSENM']; ?></u> </h3></th>
                </thead>
            </tr>
            <tr>
                <thead>    
                    <th class='thwhite text-center' colspan="12">Trainer: <?php echo $horseDetails[0]['TRAINERNM']; ?></th>
                </thead>    
            </tr>
            <?php   $runs = $wins = $seconds = $thirds = $stakes =  $dq =  0; ?>
            <?php if (isset($horseDetails[0]['VENUE']) && $horseDetails[0]['VENUE'] != ''){ ?>
                <thead style="color: black !important;">
                    <tr>
                        <th class="text-center tabhead tabpads">VENUE</th>            
                        <th class="text-center tabhead tabpads">DATE</th>
                        <th class="text-center tabhead tabpads">RACENO</th>
                        <th class="text-center tabhead tabpads">JOCKEY</th>
                        <th class="text-center tabhead tabpads">CLASS</th>
                        <th class="text-center show1">DISTANCE</th>
                        <th class="text-center show1">WEIGHT</th>
                        <th class="text-center show1">PLACING</th>
                        <th class="text-center show1">TIME</th>
                        <th class="text-center show1">STAKES</th>
                        <th class="text-center show1">VIDEO</th> 
                    </tr>
                     <!-- Mobile View -->
                    <tr class="show2">
                        <th class="text-center tabhead tabpads">(DISTANCE)</th>
                        <th class="text-center tabhead tabpads">(WEIGHT)</th>
                        <th class="text-center tabhead tabpads">(PLACING)</th>
                        <th class="text-center tabhead tabpads">(TIME)</th>
                        <th colspan="5" class="text-center tabhead tabpads">(STAKES)</th>
                    </tr>
                    <!-- *** -->
                </thead>
            <tbody>
                <?php 
                    $runs = $wins = $seconds = $thirds = $stakes =  $dq =  0;
                    foreach ($horseDetails as $horse) { 
                        $weight = '';
                        if($horse['WEIGHTCD'] != ''){
                            $weight = $horse['WEIGHTCD'] + 0;
                        }    
                        echo "<tr class='perform_data'>";
                            echo "<td class='text-center'>{$horse['VENUE']}</td>";                    
                            echo "<td class='text-center'>{$horse['cracedate_new']}</td>";                    
                            echo "<td class='text-center'><a target='_blank' href='performanceProfile.php?q=result&horseseq={$horseseq['horseseq']}&raceno={$horse['RACENO']}&racedate={$horse['cracedate']}'><p>{$horse['RACENO']}<p></a></td>";                    
                            echo "<td class='text-center'>{$horse['JOCKEYNM']}</td>"; 
                            echo "<td class='text-center'>{$horse['racecat']}</td>"; 
                            echo "<td class='text-center show1'>{$horse['DISTANCE']} Mtrs</td>";
                            echo "<td class='text-center show1'>{$weight}</td>";
                            switch ($horse['PLACING']) {
                                case 0:
                                    $horse['PLACING'] ='-';
                                    $horse['WINTIME'] = '';
                                    break;                                        
                                case ($horse['PLACING']> 0 && $horse['PLACING'] <= 24):
                                    break;
                                case 55:
                                    $horse['PLACING'] = 'NDS';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 56:
                                    $horse['PLACING'] = 'NS';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 57:
                                    $horse['PLACING'] = 'NPR';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 58:
                                    $horse['PLACING'] = 'WD';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 59:
                                    $horse['PLACING'] = 'BO';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 60:
                                    $horse['PLACING'] = 'DQ';
                                    $horse['WINTIME'] = '';
                                    break; 
                                case 61:
                                    $horse['PLACING'] = 'DNC';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 62:
                                    $horse['PLACING'] = 'NPR';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 63:
                                    $horse['PLACING'] = 'WDRN';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 64:
                                    $horse['PLACING'] = 'DNF';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 91:
                                    $horse['PLACING'] = '-';
                                    $horse['WINTIME'] = '';
                                    break; 
                            }
                            if (($horse['PLACING'] > 0 && $horse['PLACING'] <= 24) || $horse['PLACING'] == 60) {
                                $runs++;
                            }          
                            if ($horse['PLACING'] == 1) {
                                $wins++;
                            }
                            if ($horse['PLACING'] == 2) {
                                $seconds++;
                            }
                            if ($horse['PLACING'] == 3) {
                                 $thirds++;
                            }         
                            echo "<td class='text-center show1'>{$horse['PLACING']}</td>";                    
                            echo "<td class='text-center show1'>{$horse['WINTIME']}</td>";
                            if ($horse['STAKES_1'] == 0)  {
                                echo "<td class='text-center show1'>{$horse['PLASTAKES_1']}</td>";                    
                                $stakes += $horse['PLASTAKES_1'];
                            } else { 
                                echo "<td class='text-center show1'>{$horse['STAKES_1']}</td>";                    
                                $stakes += $horse['STAKES_1'];
                            }
                            echo "<td class='text-center show1'>";
                                try {
                                    if (strtotime($horse['RACEDATE']) < strtotime('2015-07-23')) {
                                        $datas = mysqli_query($conn,"SELECT chan,cat FROM videos WHERE racedate='".$horse['RACEDATE']."'");
                                        if($datas->num_rows > 0){
                                            $data = mysqli_fetch_assoc($datas);
                                        }
                                        if (isset($data['chan']) && $data['chan'] != '') {
                                            // $videoLink =  "<a href=\"http://rwitc.ext.switchmedia.asia/index.php?raceno={$horse['RACENO']}&chan={$data['chan']}&cat={$data['cat']}\"><i class='fas fa-video' style='color:green'></i></a>";
                                            //  echo $videoLink;
                                        }
                                    } else {
                                        $videoLink =  "<a href=\"https://www.rwitcraces.com/RaceArchives.aspx?d=".date('dmY',strtotime($horse['RACEDATE']))."&rno=".$horse['day_race_no']."\"><i class='fas fa-video' style='color:green'></i></a>";
                                        echo $videoLink;
                                    }
                                } catch (Exception $err) {
                                    echo "-";
                                }  
                            echo "</td>";
                        echo "</tr>";    

                        // Mobile View
                        echo "<tr class='show2' style='background: #cdced3!important; text-align: center !important; padding: 9px !important;'>";
                            echo "<td class='text-center no-border'>({$horse['DISTANCE']} Mtrs)</td>";
                            echo "<td class='text-center no-border'>({$weight})</td>";
                            switch ($horse['PLACING']) {
                                case 0:
                                    $horse['PLACING'] ='-';
                                    $horse['WINTIME'] = '';
                                    break;                                        
                                case ($horse['PLACING']> 0 && $horse['PLACING'] <= 24):
                                    break;
                                case 55:
                                    $horse['PLACING'] = '(NDS)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 56:
                                    $horse['PLACING'] = '(NS)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 57:
                                    $horse['PLACING'] = '(NPR)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 58:
                                    $horse['PLACING'] = '(WD)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 59:
                                    $horse['PLACING'] = '(BO)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 60:
                                    $horse['PLACING'] = '(DQ)';
                                    $horse['WINTIME'] = '';
                                    break; 
                                case 61:
                                    $horse['PLACING'] = '(DNC)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 62:
                                    $horse['PLACING'] = '(NPR)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 63:
                                    $horse['PLACING'] = '(WDRN)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 64:
                                    $horse['PLACING'] = '(DNF)';
                                    $horse['WINTIME'] = '';
                                    break;
                                case 91:
                                    $horse['PLACING'] = '-';
                                    $horse['WINTIME'] = '';
                                    break; 
                            }
                            // if (($horse['PLACING'] > 0 && $horse['PLACING'] <= 24) || $horse['PLACING'] == 60) {
                            //     $runs++;
                            // }          
                            // if ($horse['PLACING'] == 1) {
                            //     $wins++;
                            // }
                            // if ($horse['PLACING'] == 2) {
                            //     $seconds++;
                            // }
                            // if ($horse['PLACING'] == 3) {
                            //      $thirds++;
                            // }         
                            echo "<td class='text-center no-border'>({$horse['PLACING']})</td>";  
                            if (isset($horse['WINTIME']) && $horse['WINTIME']!='') {
                                echo "<td class='text-center no-border'>({$horse['WINTIME']})</td>";
                            }else{
                                echo "<td class='text-center no-border'>{$horse['WINTIME']}</td>";
                            }                  
                            // if ($horse['STAKES_1'] == 0)  {
                            //     echo "<td class='text-center no-border'>({$horse['PLASTAKES_1']})</td>";                    
                            //     $stakes += $horse['PLASTAKES_1'];
                            // } else { 
                            //     echo "<td class='text-center no-border'>({$horse['STAKES_1']})</td>";                    
                            //     $stakes += $horse['STAKES_1'];
                            // }
                        echo "</tr>";
                        // *******
                    }    
                ?>
            </tbody>
            <?php } ?>
        </table>
    </div>
    <br />
    <div class="container">
        <table class="contentTable table table-bordered">
            <tr>
                <th colspan="5" class="thwhite text-center">Runs Data for <?php echo $horseDetails[0]['HORSENM']; ?></th>
            </tr>
            <tr>
                <th class="text-center">Runs</th>
                <th class="text-center">Wins</th>
                <th class="text-center">Second</th>
                <th class="text-center">Third</th>
                <th class="text-center">Total Stakes</th>
            </tr>
            <tr>
                <td class="text-center"><?php echo $runs; ?></td>
                <td class="text-center"><?php echo $wins; ?></td>
                <td class="text-center"><?php echo $seconds; ?></td>
                <td class="text-center"><?php echo $thirds; ?></td>
                <td class="text-center"><?php echo $stakes; ?></td>
            </tr>
        </table>
    </div>
<?php } else {
    if ($q == "get-profile") {
        echo "<table class='contentTable table table-bordered'>";
            echo "<tr>";
                echo "<th class='thwhite'><h3>No Records found for '".$hname."'</h3></th>";
            echo "</tr>";
        echo "</table>";
    }
} ?>

<?php if ($q == "result") {
    $raceno = $_GET['raceno'];
    $racedate = $_GET['racedate'];
    $raceDetails = array();
    if(strtotime($racedate) <= strtotime('2022-07-31')){
        if(strtotime($racedate) < strtotime('2010-07-15')){
            $raceDetailss = mysqli_query($conn,"SELECT h.HORSENM,h.SIRE,h.DAM,h.OWNERSHIP,t.TRAINERNME AS TRAINERNM,j.JOCKEYNM,f.* FROM ofhorse5 f INNER JOIN hmaster h ON f.HORSESEQ=h.HORSESEQ INNER JOIN trainers t ON f.TRAINER=t.TRAINER INNER JOIN jockeys j ON f.JOCKEY=j.JOCKEY WHERE f.RACEDATE='".$racedate."' AND f.RACENO='".$raceno."' ORDER BY f.PLACING ASC");
            $raceDetails = array();
            while ($odvalue = mysqli_fetch_assoc($raceDetailss)){
                $raceDetails[] = $odvalue;
            }
        } else {
            $raceDetailss = mysqli_query($conn,"SELECT h.HORSENM,h.SIRE,h.DAM,h.OWNERSHIP,t.TRAINERNME AS TRAINERNM,j.JOCKEYNM,f.* FROM fhorse5 f INNER JOIN hmaster h ON f.HORSESEQ=h.HORSESEQ INNER JOIN trainers t ON f.TRAINER=t.TRAINER INNER JOIN jockeys j ON f.JOCKEY=j.JOCKEY WHERE f.RACEDATE='".$racedate."' AND f.RACENO='".$raceno."' ORDER BY f.PLACING ASC");
            while ($odvalue = mysqli_fetch_assoc($raceDetailss)){
                $raceDetails[] = $odvalue;
            }
        }
    } else {
        $raceDetailss = mysqli_query($conn,"SELECT het.HORSESEQ,het.HORSENM,het.SIRE,het.DAM,het.OWNERSHIP,rd.TRAINERNM,rd.JOCKEYNM,rd.PLACING,rd.WEIGHTCD,rd.BKM1ODDS,rd.BKM2ODDS,rd.TIMINGMTS,rd.TIMINGSEC,rd.TIMINGSECD,rd.HORSEWT,rd.LENGTH,rd.VERDICT,rd.CRACEDATE, rd.racename, rd.raceterm, rd.distance  FROM horse_erp het INNER JOIN runs_data rd ON het.HORSESEQ=rd.HORSESEQ WHERE rd.cracedate='".$racedate."' AND rd.RACENO='".$raceno."'  ORDER BY rd.Placing ASC");   
        $raceDetails = array();
        while ($odvalue = mysqli_fetch_assoc($raceDetailss)){
            $raceDetails[] = $odvalue;
        }
    }
    $displayDate = date("d-m-Y",strtotime($racedate));     
    echo <<< TABLE
        <br />
        <div class = 'container'>
            <table class="contentTable table table-bordered">
                <tr>
                    <th colspan="9" class="thwhite text-center">Race Results for Race No. $raceno run on $displayDate </th>
                </tr>
    TABLE;
    try {
        $raceNameDetails = mysqli_fetch_assoc(mysqli_query($conn,"SELECT RACENAME,RACETERM,DISTANCE FROM racenm r WHERE r.RACEDATE='".$racedate."' AND r.RACENO='".$raceno."' "));
        if(!empty($raceNameDetails)){
            echo "
                <tr>
                    <th colspan=\"9\" class=\"darkGrey text-center\">
                        {$raceNameDetails['RACENAME']}<br />
                        {$raceNameDetails['RACETERM']}<br />
                        Distance{$raceNameDetails['DISTANCE']}
                    </th>
                </tr>
            ";
        } else {
            foreach ($raceDetails as $key => $raceResult) {
                if($key == 0 && isset($raceResult['racename'])){
                    echo "
                    <tr>
                        <th colspan=\"9\" class=\"darkGrey text-center\">
                            {$raceResult['racename']}<br />
                            {$raceResult['raceterm']}<br />
                            Distance{$raceResult['distance']}
                        </th>
                    </tr>
                    ";
                    break;
                }   
            }
        }
    } catch (Exception $err) {

    }
echo <<< TABLE
        <tr>
            <th class='text-center'>Placing</th>
            <th class='text-center'>Horse</th>
            <th class='text-center'>Wt</th>
            <th class='text-center'>Length</th>
            <th class='text-center'>Trainer</th>
            <th class='text-center'>Jockey</th>
            <th class='text-center'>Odds</th>
            <th class='text-center'>Time</th>
            <th class='text-center'>Horse Wt</th>                
        </tr>                  
TABLE;
        $voidrace=false;
        $i = 0;
        foreach ($raceDetails as $key => $raceResult) {
            // echo "<pre>";print_r($raceResult['LENGTH']);
            $i++;
            echo "<tr>";
                switch ($raceResult['PLACING']) {
                    case 0:
                        $raceResult['PLACING'] ='-';
                        break;
                    case ($raceResult['PLACING']> 0 && $raceResult['PLACING'] <= 24):
                        break;
                    case 55:
                        $raceResult['PLACING'] = 'NDS';
                        break;
                    case 56:
                        $raceResult['PLACING'] = 'NS';
                        break;
                    case 57:
                        $raceResult['PLACING'] = 'NPR';
                        break;
                    case 58:
                        $raceResult['PLACING'] = 'WD';
                        break;
                    case 59:
                        $raceResult['PLACING'] = 'BO';
                        break;
                    case 60:
                        $raceResult['PLACING'] = 'DQ';
                        break;
                    case 61:
                        $raceResult['PLACING'] = 'DNC';
                        break;
                    case 62:
                        $raceResult['PLACING'] = 'NPR';
                        break;
                    case 63:
                        $raceResult['PLACING'] = 'WDRN';
                        break;
                    case 64:
                        $raceResult['PLACING'] = 'DNF';
                        break; 
                    case 91:
                        $raceResult['PLACING'] = '-';
                        $voidrace = true;
                        break;
                }
                echo "<td class='text-center'>{$raceResult['PLACING']}</td>";                                                           
                echo "<td class='text-center'>
                    <a href='performanceProfile.php?q=get-profile&as_values=".urlencode($raceResult['HORSENM'])."&horseseq={$raceResult['HORSESEQ']}'><p>{$raceResult['HORSENM']}</p></a><br />
                    <span style='font-size:10px;'>({$raceResult['SIRE']}-{$raceResult['DAM']})</span>
                </td>"; 
                if ($raceResult['WEIGHTCD'] == 0) {
                     echo "<td class='text-center'>-</td>";
                } else {                                                                                            
                    echo "<td class='text-center'>{$raceResult['WEIGHTCD']}</td>";
                }
                $length = $raceResult['LENGTH'];
                if($length != ''){
                    if(is_numeric($length)){
                        switch ($length) {
                            case 0: 
                                break;             
                            case 20: 
                                $length = "DH";
                                break;
                            case 30: 
                                $length = "Shd";
                                break;    
                            case 40: 
                                $length = "Hd";
                                break;
                            case 50: 
                                $length = "nk";
                                break;
                            case 60.00:
                                $length = "NO";
                                break;
                            case 60:
                                $length .= "NO" . ", ";
                                break;
                            case 70:
                                $length .= "SN" . ", ";
                                break;
                            case 80.00:
                                $length = "LN";
                                break;
                            case 80:
                                $length .= "LN" . ", ";
                                break;   
                            case 90: 
                                $length = "Dist";
                                break;
                            default:
                                $length = convertDecimalToFractionString($raceResult['LENGTH']);
                                break;    
                        }
                    } 
                    echo "<td class='text-center'>{$length}</td>";
                } else {
                    echo "<td class='text-center'></td>";
                }
                // $new = explode(',',$length);
                // // echo"<pre>";print_r($new);
                // // $len = $new[$key];
                // if (isset($new[$key]) && $i != $raceDetails->num_rows) {
                //  echo "<td class='text-center'>{$new[$key]}</td>";
                // } else {
                //  echo "<td class='text-center'></td>";
                // }
                echo "<td class='text-center'>{$raceResult['TRAINERNM']}</td>";
                echo "<td class='text-center'>{$raceResult['JOCKEYNM']}</td>";
                if ($raceResult['BKM1ODDS'] == 0 && $raceResult['BKM2ODDS'] == 0) {
                    echo "<td class='text-center'>--</td>"; 
                }  else {
                    $raceResult['BKM1ODDS_1'] = $raceResult['BKM1ODDS'];
                    if($raceResult['BKM1ODDS'] != ''){
                        $total_BKM1ODDS = $raceResult['BKM1ODDS'];
                        $explode_BKM1ODDS = explode('.',$raceResult['BKM1ODDS']);
                        if(isset($explode_BKM1ODDS[0]) && isset($explode_BKM1ODDS[1])){
                            if($explode_BKM1ODDS[0] == 0 && $explode_BKM1ODDS[1] == 0) {  
                                $total_BKM1ODDS = 0;
                            } elseif($explode_BKM1ODDS[0] != 0 && ($explode_BKM1ODDS[1] == '0' || $explode_BKM1ODDS[1] == '')){
                                $total_BKM1ODDS = $explode_BKM1ODDS[0];
                            }
                            $raceResult['BKM1ODDS_1'] =  $total_BKM1ODDS;
                        }
                    }
                    $raceResult['BKM2ODDS_1'] = $raceResult['BKM2ODDS'];
                    if($raceResult['BKM2ODDS'] != ''){
                        $total_BKM2ODDS = $raceResult['BKM2ODDS'];
                        $explode_BKM2ODDS = explode('.',$raceResult['BKM2ODDS']);
                        if(isset($explode_BKM2ODDS[0]) && isset($explode_BKM2ODDS[1])){
                            if($explode_BKM2ODDS[0] == 0 && $explode_BKM2ODDS[1] == 0) {  
                                $total_BKM2ODDS = 0;
                            } elseif($explode_BKM2ODDS[0] != 0 && ($explode_BKM2ODDS[1] == '0' || $explode_BKM2ODDS[1] == '')){
                                $total_BKM2ODDS = $explode_BKM2ODDS[0];
                            }
                            $raceResult['BKM2ODDS_1'] =  $total_BKM2ODDS;
                        }
                    }
                    if($raceResult['BKM2ODDS_1'] != '0' && $raceResult['BKM2ODDS_1'] != ''){
                        echo "<td class='text-center'>{$raceResult['BKM1ODDS_1']}/{$raceResult['BKM2ODDS_1']}</td>";    
                    } else {
                        echo "<td class='text-center'>{$raceResult['BKM1ODDS_1']}</td>";
                    }
                }                                                        
                if ($raceResult['TIMINGMTS']== 0 && $raceResult['TIMINGSEC']==0 && $raceResult['TIMINGSECD']==0) {
                        echo "<td class='text-center'>-</td>"; 
                } else {
                    if ($raceResult['TIMINGSEC'] < 10 )
                        $raceResult['TIMINGSEC'] = "0".$raceResult['TIMINGSEC'];
                    if ($raceResult['TIMINGSECD'] < 10 )
                        $raceResult['TIMINGSECD'] = "0".$raceResult['TIMINGSECD'];                                        
                    echo "<td class='text-center'>{$raceResult['TIMINGMTS']}:{$raceResult['TIMINGSEC']}:{$raceResult['TIMINGSECD']}</td>";                                             
                }
                if ($raceResult['HORSEWT'] <100)
                    $raceResult['HORSEWT'] = "NR";
                    $raceResult['HORSEWT_1'] = $raceResult['HORSEWT'];
                    if($raceResult['HORSEWT'] != '' && $raceResult['HORSEWT'] != 'NR'){
                        $total_HORSEWT = $raceResult['HORSEWT'];
                        $explode_HORSEWT = explode('.',$raceResult['HORSEWT']);
                        if(isset($explode_HORSEWT[0]) && isset($explode_HORSEWT[1])){
                            if($explode_HORSEWT[0] == 0 && $explode_HORSEWT[1] == 0) {  
                                $total_HORSEWT = 0;
                            } elseif($explode_HORSEWT[0] != 0 && ($explode_HORSEWT[1] == '0' || $explode_HORSEWT[1] == '')){
                                $total_HORSEWT = $explode_HORSEWT[0];
                            }
                            $raceResult['HORSEWT_1'] =  $total_HORSEWT;
                        }
                    }
                    echo "<td class='text-center'>{$raceResult['HORSEWT_1']}</td>";             
            echo "</tr>"; 
        }   
        if ($voidrace) {
            echo '<tr>';
                echo '<td colspan="9"><b>This race has been declared Null & Void</b></td>';
            echo '</tr>';
        }
    echo "</table>";
echo "</div>";
} ?>
<?php include 'footer.php'; ?>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
    function horsedata(value){
        var race_date = '<?php echo isset($_GET['racedate']) ? $_GET['racedate'] : ''; ?>';
        $.ajax({
            url: 'getdata.php?route=performanceProfile1&letter='+value+'&race_date'+race_date,
            success: function(json) {
                var obj = JSON.parse(json)
                const arr = [];
                $.each(obj, function(index1,value1) {
                    arr.push(value1['hname']);
                });
                $( "#horsename" ).autocomplete({
                    source: arr
                });
            }
        });
    }
    $( "#horsename" ).autocomplete({
        select: function( event, ui ) {
            var hname = ui.item['label'];
            console.log(hname);
            $("#horsename").val(hname);
        }
    });
</script>