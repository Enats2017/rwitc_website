<?php
  include 'header.php';
  include 'config.php';
	include "bootstrap.php";
	include_once('../lib/race.class.php');

?>
<style type="text/css">
.headingBand { float: left; width: 100%; position:relative; margin-top: 20px; } 
.headstripGrey { background: #E0E0DE; width: 100%; height: 40px; }
.greenPatch { position: absolute; top: -4px; left: 210px;}
.greenPatch .greenLeft { float: left; background: url(images/newdesign/headLeft.png) 0 0; width: 8px; height: 38px; }
.greenHead { float: left; background: #0E663E; text-transform: uppercase; font-family: 'Arial'; font-size: 16px; color: #FFFFFF; padding: 9px;}
.greenPatch .greenRight { float: left; background: url(images/newdesign/headRight.png) 0 0; width: 8px; height: 38px; }
.trainerList td { background: none; border-bottom: 1px dotted #000000;   }
.srNumber { width: 16px; height: 15px; float: left; font-size: 12px; margin-right: 5px; text-align: center; }
</style>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<div class="container tabMenu" style="padding-top:2%;">
<?php
$raceObj = new Racedata($db);
  
    $moneyLeaders = $raceObj->getWebstatsData();
    $sortedML = array();
    foreach ($moneyLeaders as $money) {
        if ($money["CATEGORY"] == "Owners") {
            $sortedML["Owners"][]=$money;
        }      
        if ($money["CATEGORY"] == "Trainers") {
            $sortedML["Trainers"][]=$money;
        }
        if ($money["CATEGORY"] == "Jockeys") {
            $sortedML["Jockeys"][]=$money;
        }
        if ($money["CATEGORY"] == "Horses") {
            $sortedML["Horses"][]=$money;
        }
    }
    /*echo "<pre>";
    print_r($sortedML);
    echo "</pre>";*/

  
?>
  
<div class="tabMenu">
      <ul class="nav nav-tabs">
      <li class="active"><a class="btn btn-success" data-toggle="tab" href="#home">OWNERS</a></li>
      <li><a class="btn btn-success" data-toggle="tab" href="#menu1">JOCKEYS</a></li>
      <li><a class="btn btn-success" data-toggle="tab" href="#menu2">HORSES</a></li>
      <li><a class="btn btn-success" data-toggle="tab" href="#menu3">TRAINERS</a></li>
    </ul>
</div>

<div class="tab-content">
    <div id="home" class="tab-pane fade in active">
        <div id="owners">
            <table class="leadersTable table">
                <tr class="success">
                    <th>Name</th>
                    <th>Starts</th>
                    <th>Wins</th>
                    <th>Second</th>
                    <th>Third</th>
                    <th>Winnings</th>
                </tr>
                <?php 
                    for ($i=0;$i<10;$i++) {
                        echo "<tr>";
                            echo "<td style='text-align:left;font-weight:bold;'>{$sortedML['Owners'][$i]['NAME']}</td>";
                            echo "<td>{$sortedML['Owners'][$i]['STARTS']}</td>";
                            echo "<td>{$sortedML['Owners'][$i]['WINS']}</td>";
                            echo "<td>{$sortedML['Owners'][$i]['SECOND']}</td>";
                            echo "<td>{$sortedML['Owners'][$i]['THIRD']}</td>";
                            echo "<td>{$sortedML['Owners'][$i]['WINNINGS']}</td>";
                        echo "</tr>";                
                    }
                    echo "<tr>";
                       echo "<td colspan='6'>{$sortedML['Owners'][10]['NAME']}</td>";
                    echo "</tr>";
                ?>
            </table>
        </div>
    </div>

    <div id="menu1" class="tab-pane fade">
        <div id="jockeys">
            <table class="leadersTable table">
                <tr class="success">
                    <th>Name</th>
                    <th>Starts</th>
                    <th>Wins</th>
                    <th>Second</th>
                    <th>Third</th>
                    <th>Winnings</th>
                </tr>
                <?php 
                    for ($i=0;$i<10;$i++) {
                        echo "<tr>";
                            echo "<td style='text-align:left;font-weight:bold;'>{$sortedML['Jockeys'][$i]['NAME']}</td>";
                            echo "<td>{$sortedML['Jockeys'][$i]['STARTS']}</td>";
                            echo "<td>{$sortedML['Jockeys'][$i]['WINS']}</td>";
                            echo "<td>{$sortedML['Jockeys'][$i]['SECOND']}</td>";
                            echo "<td>{$sortedML['Jockeys'][$i]['THIRD']}</td>";
                            echo "<td>{$sortedML['Jockeys'][$i]['WINNINGS']}</td>";
                        echo "</tr>";                
                    }
                    echo "<tr>";
                       echo "<td colspan='6'>{$sortedML['Jockeys'][10]['NAME']}</td>";
                    echo "</tr>";
                ?>
            </table>
        </div>
    </div>

    <div id="menu2" class="tab-pane fade">
        <div id="horses">
            <table class="leadersTable table">
                <tr class="success">
                    <th>Name</th>
                    <th>Starts</th>
                    <th>Wins</th>
                    <th>Second</th>
                    <th>Third</th>
                    <th>Winnings</th>
                </tr>
                <?php 
                    for ($i=0;$i<10;$i++) {
                        echo "<tr>";
                            echo "<td style='text-align:left;font-weight:bold;'>{$sortedML['Horses'][$i]['NAME']}</td>";
                            echo "<td>{$sortedML['Horses'][$i]['STARTS']}</td>";
                            echo "<td>{$sortedML['Horses'][$i]['WINS']}</td>";
                            echo "<td>{$sortedML['Horses'][$i]['SECOND']}</td>";
                            echo "<td>{$sortedML['Horses'][$i]['THIRD']}</td>";
                            echo "<td>{$sortedML['Horses'][$i]['WINNINGS']}</td>";
                        echo "</tr>";                
                    }
                    echo "<tr>";
                       echo "<td colspan='6'>{$sortedML['Horses'][10]['NAME']}</td>";
                    echo "</tr>";
                ?>
            </table>
      </div>
    </div> 


    <div id="menu3" class="tab-pane fade">
        <div id="trainers" class="show">
            <table class="leadersTable table">
                <tr class="success">
                    <th>Name</th>
                    <th>Starts</th>
                    <th>Wins</th>
                    <th>Second</th>
                    <th>Third</th>
                    <th>Winnings</th>
                </tr>
                <?php 
                    for ($i=0;$i<10;$i++) {
                        echo "<tr>";
                            echo "<td style='text-align:left;font-weight:bold;'>{$sortedML['Trainers'][$i]['NAME']}</td>";
                            echo "<td>{$sortedML['Trainers'][$i]['STARTS']}</td>";
                            echo "<td>{$sortedML['Trainers'][$i]['WINS']}</td>";
                            echo "<td>{$sortedML['Trainers'][$i]['SECOND']}</td>";
                            echo "<td>{$sortedML['Trainers'][$i]['THIRD']}</td>";
                            echo "<td>{$sortedML['Trainers'][$i]['WINNINGS']}</td>";
                        echo "</tr>";                
                    }
                    echo "<tr>";
                       echo "<td colspan='6'>{$sortedML['Trainers'][10]['NAME']}</td>";
                    echo "</tr>";
                ?>
            </table>
        </div>  
    </div>
  

</div>
  <?php include 'footer.php'; ?>
