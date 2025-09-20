<?php 
    include"header.php";
     include_once('bootstrap.php');
     include_once('lib/race.class.php');
    
     
     $pageTitle ='Jockey Statistics';        
     $design = new Design();
     $raceObj = new Racedata($db); 
    
     
     $lastUpdateDate = $raceObj->getMaxDate("RACEDATE","fhorse5");
     $jockeyData = $raceObj->getJockeyStats();
     ?>
<style type="text/css">

    .hclass p{
        font-size: 60px;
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
            font-size: 18px !important;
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
        margin: 25px;
    }
   
</style>
<div class="container">
        <div class="text-center">
            <div class="hclass">
                <h1><b>JOCKEY'S STATISTICS</b></h1>
            </div>
        </div>
</div>
 <div style="overflow-x:auto">
        <div class="container" style="text-align: -webkit-center;">
        <?php    if(file_exists("../run_races/jockey_statistics.html")) { 
            include "../run_races/jockey_statistics.html" ; ?>
        <?php } else {  ?>
            <p style="font-size: 20px;text-align: center;"><b>Jockey's Statistics as on <?php echo date("d-M-Y",strtotime($lastUpdateDate)); ?></b></p>
            <table class="contentTable table">
                    <col width="150" />
                    <col width="93" />
                    <col width="93" />
                    <col width="93" />
                    <col width="93" />
                    <col width="93" />
                    <col width="93" />
                    <tr>
                        <th>JOCKEY</th>
                        <th>WINS</th>
                        <th>SECOND</th>
                        <th>THIRD</th>
                        <th>FOURTH</th>
                        <th>TOTAL MOUNTS</th>
                        <th>WIN %</th>
                    </tr>
                    <?php foreach ($jockeyData as $jockey) { ?>
                    <tr>
                        <th class="alignLeft darkGrey" style="padding-left: 5px;"><?php echo $jockey['NAME']; ?></th>
                        <td><?php echo $jockey['LWIN']; ?></td>
                        <td><?php echo $jockey['LSEC']; ?></td>
                        <td><?php echo $jockey['LTHI']; ?></td>
                        <td><?php echo $jockey['LFOU']; ?></td>
                        <td><?php echo $jockey['LMOUNTS']; ?></td>
                        <td><?php echo round((($jockey['LWIN']*100) / $jockey['LMOUNTS']),2); ?></td>
                    </tr>
                    <?php } ?>
            </table>
        <?php } ?>
    </div>   
    </div>
 <?php
  include_once('footer.php');
?>

