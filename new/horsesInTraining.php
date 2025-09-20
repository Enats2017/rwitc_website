<?php

	include 'header.php';

	include 'config.php';





	$list = mysqli_query($conn,"SELECT DISTINCT(t.TRAINERNM) FROM erp_trainers t INNER JOIN horse_erp h ON h.`TRAINER` = t.`TRAINER` WHERE ((t.LISCENCE='A' OR t.LISCENCE='B') AND (t.TRAINER != 'CLENT') AND HORSET > 0) ORDER BY t.TRAINERNM");

	//$list = mysqli_query($conn,"SELECT DISTINCT(t.TRAINERNM) FROM erp_trainers t INNER JOIN horse_erp h ON h.`TRAINER` = t.`TRAINER` WHERE ((t.LISCENCE='A' OR t.LISCENCE='B') AND (t.TRAINER != 'CLENT') ) ORDER BY t.TRAINERNM");

	$trainersList = array();

	while($lval = mysqli_fetch_assoc($list)){

		$trainersList[] = $lval;

	}





	if (isset($_GET['trainer'])) {

		$trainer = $_GET['trainer'];

	}else{

		$trainer = '';

	}



	$trainerName = urldecode(mysqli_real_escape_string($conn,$trainer));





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

<div class="container " style="padding-top:14%;">

   <div class='headingBand'>

			<div class='headstripGrey' >              

			 <div class='greenHead' align="center">TRAINER WISE HORSES IN TRAINING</div>

			</div>

			<div class='greenPatch'>

			</div>            

   </div>

   <table class="contentTable trainerList table table-bordered" style="margin-top: 15px;" cellspacing="5">

		

		<tr>

		<?php 

			$noofItemsPerRow = 4;          

			for ($i=0;$i<count($trainersList);$i++) {

				if ($i % $noofItemsPerRow==0 && $i!=count($trainersList)) {

					echo "</tr>";

					echo "<tr>";

				}

				if ($i==count($trainersList)) {

					echo "</tr>";                    

				}else { 

					if ($trainerName == $trainersList[$i]['TRAINERNM']) {

					 echo "<th class='darkGrey alignLeft text-left'><span class='srNumber'>".($i+1).".</span><a href='horsesInTraining.php?trainer=".urlencode($trainersList[$i]['TRAINERNM'])."'><p>{$trainersList[$i]['TRAINERNM']}</p></a></th>";

					}

					else { 

					 echo "<td class='alignLeft text-left'><span class='srNumber'>".($i+1).".</span><a href='horsesInTraining.php?trainer=".urlencode($trainersList[$i]['TRAINERNM'])."'><p>{$trainersList[$i]['TRAINERNM']}</p></a></td>";  

					}

				 }           

			}

		?>

   </table>

</div>

   <?php 

	

	if ($trainerName !== "") {

		

		$trainerdata = mysqli_fetch_assoc(mysqli_query($conn,"SELECT TRAINER FROM erp_trainers t WHERE TRAINERNM='$trainerName' "));

		$trainerCode = $trainerdata['TRAINER'];



		$trainerhorsedata = mysqli_query($conn,"SELECT HORSESEQ,HORSENM,AGE,SEX,COLOR,SIRE,DAM,OWNERSHIP,OWNERSHIP1,OWNERSHIP2,OWNERSHIP3,DAMNAT,RATING FROM horse_erp h WHERE TRAINER='$trainerCode' ORDER BY HORSENM");

		$tvalue = array();

		while ($tvalue = mysqli_fetch_assoc($trainerhorsedata)) {

			$trainerHorseList[] = $tvalue;


		}



		echo '<br /><br />';

		echo "<div class='container'>";

		echo '<div class="pageHeader text-center">

					<div class="pageHeading">'.$trainerName.'

						<div class="subHeading">Click on a horse to know its Performance Profile @ RWITC</div>

						<div class="subHeading">Click on the Dam to get her progeny details</div>

					</div>

			   </div>';

		echo "<table class='contentTable table table-bordered'>";

			

			echo "<tr>"; 

			echo "<th>Sr. No.</th>";

			echo "<th>Horse</th>";

			echo "<th>Rating</th>";

			echo "<th>Description</th>";

			echo "<th>Sire-Dam</th>";

			echo "<th>Ownership</th>";

		echo "</tr>";    

		$i=1;                                     

		foreach ($trainerHorseList as $horse) {

          if ($horse['RATING'] == 0 || $horse['RATING'] == '') {

			$horse['RATING']= "NR";

			}

			$damNatDisp ='';

			if ($horse['DAMNAT'] != '') {

			  $damNatDisp = "[" . $horse['DAMNAT'] . "]";  

			}

		$ownership = $horse['OWNERSHIP'];

		if (trim($horse['OWNERSHIP1']) != '') {

		$ownership .= $horse['OWNERSHIP1'];

		} 	

		if (trim($horse['OWNERSHIP2']) != '') {

		$ownership .= $horse['OWNERSHIP2'];

		}

		if (trim($horse['OWNERSHIP3']) != '') {

		$ownership .= $horse['OWNERSHIP3'];

		}

			echo "<tr>";

				echo "<td width='7%'>$i</td>";

          		$url_performance = "performanceProfile.php?q=get-profile&as_values=".urlencode($horse['HORSENM'])."&horseseq=".$horse['HORSESEQ'];

          		

          

				echo "<td class='text-left'><a href='".$url_performance."'><p>{$horse['HORSENM']}</p></a></td>";

				echo "<td>".$horse['RATING']."</td>";

				echo "<td>{$horse['COLOR']} {$horse['SEX']} {$horse['AGE']}</td>";

				echo "<td class='text-left'><p>{$horse['SIRE']}-</p><a href='foalRecords.php?mareName=".urlencode($horse['DAM'])."&damnat={$horse['DAMNAT']}'><p>".htmlentities($horse['DAM'])." {$damNatDisp}</p></a></td>";

				echo "<td class='text-left'>{$ownership}</td>";

			echo "</tr>";

			$i++;

		}

		echo "</table>";

		echo "</div>";

	}





	include 'footer.php';

	?>

	

