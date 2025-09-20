<?php
	include 'config.php';
	include 'header.php';
	if (isset($_GET['mareName'])) {
		$mareName = mysqli_real_escape_string($conn,$_GET['mareName']);
		$mareName_exp = explode("[", $mareName);
		if(isset($mareName_exp[1])){
			$mareName = $mareName_exp[0];
		}
	} else {
		$mareName = '';
	}
	if (isset($_GET['damnat'])) {
		$damNat = mysqli_real_escape_string($conn,$_GET['damnat']);
	} else {
		$damNat = '';
	}
	$year = date('Y');
	$damNatDisp = ''; 
	if ($damNat != '') {
		$damNatDisp = '['.$damNat.']';
	}
	$pageTitle ="RWITC | ".$year." - Foal Records";     
	if ($mareName !== ""){
		$foaldata = mysqli_query($conn,"SELECT * FROM niranjan WHERE MARENAME='".$mareName."' AND MARENAT='".$damNat."' ORDER BY YROFFLNG ASC");
		$foalDetails = array();
		while ($fvalue = mysqli_fetch_assoc($foaldata)) {
			$foalDetails[] = $fvalue;
		}
		$msirenat = $mdamnat = "";
		if (!empty($foalDetails[0]['MSIRENAT'])) {
			$msirenat = "[{$foalDetails[0]['MSIRENAT']}]";
		}
		if (!empty($foalDetails[0]['MDAMNAT'])) {
			$mdamnat = "[{$foalDetails[0]['MDAMNAT']}]";
		}
		if (!empty($foalDetails[0]['MARENAT'])) {
			$marenat = "({$foalDetails[0]['MARENAT']})";
		}
	}
?>
<div class="container" style="padding-top: 14%;padding-bottom: 14%;">
	<?php if ($mareName !== "" && count($foalDetails) > 0) { ?> 
		<table class='contentTable table table-bordered'>
			<tr>
				<th colspan="5" class="thwhite text-center">                
					Foals of <?php echo $foalDetails[0]['MARENAME'] . $damNatDisp ." ( ".$foalDetails[0]['MARESIRE']."  $msirenat -".$foalDetails[0]['MAREDAM']." $mdamnat)"; ?>
				</th>
			</tr>
			<tr>
				<th class="text-center">Year of Foal</th>
				<th class="text-center">Desc</th>
				<th class="text-center">Horse</th>
				<th class="text-center">Wins</th>
				<th class="text-center">Stakes Won (Rs)</th>
			</tr>
			<?php foreach ($foalDetails as $foal) {?>
				<tr>
					<td class="text-center"><?php echo $foal['YROFFLNG']; ?></td>
					<td class="text-center"><?php echo $foal['HORSECOLOR']." ".$foal['HORSESEX']; ?></td>
					<td class="text-center"> <a href="performanceProfile.php?q=get-profile&horsename=<?php echo $foal['HORSE_NAME'];?>"><b><?php echo $foal['HORSE_NAME']; ?></b></a></td>
					<td class="text-center"><?php echo $foal['WIN']; ?></td>
					<?php if ($foal['STAKES'] == 0 ) { ?>
						<?php $foal['STAKES'] = "-"; ?> 
					<?php } ?>
					<td class="text-center"><?php echo $foal['STAKES']; ?></td>
				</tr>
			<?php } ?>
			<tr>
				<th height="5" colspan="5" class="thwhite"></th>
			</tr>
			<tr>
				<th colspan="5" class="thwhite text-center">The above data has been collated from the records maintained by the Stud Book Authority of India and is as on<br />31st October 2024. It does not include details of siblings abroad or Indian horses' performances abroad.</th>
			</tr>
		</table>
	<?php } elseif ($mareName == "") { ?>
		<table class='contentTable table table-bordered'>
			<tr>
				<th class="thwhite text-center">No Mare Selected. Please select Mare from race card.</th>
			</tr>
		</table>    
	<?php } elseif (count($foalDetails) == 0) { ?>
		<table class='contentTable table table-bordered'>
			<tr>
				<th class="thwhite text-center">No Foals found for Mare <?php echo $mareName . " " . $damNatDisp; ?></th>
			</tr>
		</table>   
	<?php } ?>
</div> 
<?php include 'footer.php'; ?>