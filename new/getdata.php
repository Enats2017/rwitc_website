<?php 
	include 'config.php';
	if (isset($_GET['route'])) {
		$path = $_GET['route']; 
	} else {
		$path = '';
	}
	if ($path == 'performanceProfile') {
		if (isset($_GET['letter'])) {
			$letter = $_GET['letter'];
		} else {
			$letter = '';
		}
		$horselist = mysqli_query($conn,"SELECT HORSESEQ,HORSENM FROM hmaster h WHERE HORSENM LIKE '$letter%' ORDER BY HORSENM ASC LIMIT 0,5");
		$data =array();
		while ($hvalue = mysqli_fetch_assoc($horselist)) {
			$data[] = array(
				'id' => $hvalue['HORSESEQ'],
				'hname' => $hvalue['HORSENM']
			);
		}
		echo json_encode($data);
	}

	if ($path == 'performanceProfile1' || $path == 'trackwork1') {
		if (isset($_GET['letter'])) {
			$letter = $_GET['letter'];
		} else {
			$letter = '';
		}
		if (isset($_GET['race_date'])) {
			$race_date = $_GET['race_date'];
		} else {
			$race_date = '';
		}

		/*
		if($race_date <= '2022-07-31'){
			$horselist = mysqli_query($conn,"SELECT HORSESEQ,HORSENM FROM hmaster h WHERE HORSENM LIKE '$letter%' ORDER BY HORSENM ASC LIMIT 0,5");
			$data =array();
			while ($hvalue = mysqli_fetch_assoc($horselist)) {
				$data[] = array(
					'id' => $hvalue['HORSESEQ'],
					'hname' => $hvalue['HORSENM']
				);
			}
		} else {
		*/
			$horselist = mysqli_query($conn,"SELECT HORSESEQ,HORSENM,SIRE,DAM FROM horse_erp h WHERE (HORSENM LIKE '".mysqli_real_escape_string($conn, $letter)."%' OR HORSENMOLD LIKE '".mysqli_real_escape_string($conn, $letter)."%') ORDER BY HORSENM ASC LIMIT 0,5");
			$data = array();
			while ($hvalue = mysqli_fetch_assoc($horselist)) {
				$valid = 1;
				if(stripos($hvalue['HORSENM'], 'rwitc') !== false){
					$valid = 0;
				}
				if(stripos($hvalue['HORSENM'], 'sujjat') !== false){
					$valid = 0;
				}
				if(stripos($hvalue['HORSENM'], '(arc)') !== false || strtolower($hvalue['HORSENM']) == 'lazaroo (n. dave arc) ' || strtolower($hvalue['HORSENM']) == 'classica (rahul dwarkadas arc)' || strtolower($hvalue['HORSENM']) == 'ranjeet (r.hooda) arc' || strtolower($hvalue['HORSENM']) == 'venus (inga) arc' || strtolower($hvalue['HORSENM']) == 'crystal arc' || strtolower($hvalue['HORSENM']) == 'golden arc'){
					$valid = 0;
				}
				if(stripos($hvalue['HORSENM'], 'p.shroff') !== false){
					$valid = 0;
				}
				if(stripos(strtolower($hvalue['HORSENM']), 'equine') !== false && strtolower($hvalue['HORSENM']) != 'equine lover' && strtolower($hvalue['HORSENM']) != 'equine lover/2021' && strtolower($hvalue['HORSENM']) != 'equine thunder' && strtolower($hvalue['HORSENM']) != 'equine dancer' && strtolower($hvalue['HORSENM']) != 'equine splendour'){
					$valid = 0;
				}
				if(stripos($hvalue['SIRE'], 'equine') !== false && strtolower($hvalue['HORSENM']) != 'mozelle' && strtolower($hvalue['HORSENM']) != 'ahead of his time' && strtolower($hvalue['HORSENM']) != 'sufiyah' && strtolower($hvalue['HORSENM']) != 'pure' && strtolower($hvalue['HORSENM']) != 'star romance'){
					$valid = 0;
				}
				if(stripos($hvalue['DAM'], 'equine') !== false && strtolower($hvalue['HORSENM']) != 'mozelle' && strtolower($hvalue['HORSENM']) != 'ahead of his time' && strtolower($hvalue['HORSENM']) != 'sufiyah' && strtolower($hvalue['HORSENM']) != 'pure' && strtolower($hvalue['HORSENM']) != 'star romance' && strtolower($hvalue['HORSENM']) != 'equine lover/2021' && strtolower($hvalue['HORSENM']) != 'equine lover'){
					$valid = 0;
				}
				//echo $valid;exit;
				if($valid == 1){
					$data[] = array(
						'id' => $hvalue['HORSESEQ'],
						'hname' => $hvalue['HORSENM']
					);
				}
			}
		//}
		echo json_encode($data);
	}

	if ($path == 'trackwork') {
		if (isset($_GET['letter'])) {
			$letter = $_GET['letter'];
		} else {
			$letter = '';
		}
      //echo "SELECT HORSESEQ,HORSENM FROM hmaster h WHERE HORSENM LIKE '".mysqli_real_escape_string($conn, $letter)."%' ORDER BY HORSENM ASC LIMIT 0,30"; 
		$horselist = mysqli_query($conn,"SELECT HORSESEQ,HORSENM FROM hmaster h WHERE HORSENM LIKE '".mysqli_real_escape_string($conn, $letter)."%' ORDER BY HORSENM ASC LIMIT 0,30");
		$data = array();
		while ($hvalue = mysqli_fetch_assoc($horselist)) {
			$data[] = array(
				'id' => $hvalue['HORSESEQ'],
				'hname' => $hvalue['HORSENM']
			);
		}
		echo json_encode($data);
	}

	if ($path == 'horseweight') {
		if (isset($_GET['letter'])) {
			$letter = $_GET['letter'];
		} else {
			$letter = '';
		}
		$horselist = mysqli_query($conn,"SELECT HORSESEQ,HORSENAME FROM horsewt WHERE HORSENAME LIKE '$letter%' ORDER BY HORSENAME ASC LIMIT 0,5");
		$data = array();
		while ($hvalue = mysqli_fetch_assoc($horselist)) {
			$data[] = array(
				'id' => $hvalue['HORSESEQ'],
				'hname' => $hvalue['HORSENAME']
			);
		}
		echo json_encode($data);
	}

	if ($path == 'horseweight_erp') {
		$season_close = mysqli_query($conn,"SELECT *  FROM  season_close_erp  WHERE season_close_status = 0 ORDER BY id DESC LIMIT 1");
		$season_info= array();
		$season_start_date = date('Y-m-d');
		$season_end_date = $season_start_date;
		if($season_close->num_rows > 0){
			while ($hvalue = mysqli_fetch_assoc($season_close)){
				$season_start_date = $hvalue['season_date'];
				$season_name = $hvalue['season'];
			}
		}
		if (isset($_GET['letter'])) {
			$letter = $_GET['letter'];
		} else {
			$letter = '';
		}
		$horselist = mysqli_query($conn,"SELECT horseseq,horsenm  FROM horse_weight_data WHERE  horsenm LIKE '$letter%' and cracedate >= '".$season_start_date."' AND cracedate <= '".$season_end_date."' GROUP BY horsenm ORDER BY horsenm ASC");
		$data = array();
		while ($hvalue = mysqli_fetch_assoc($horselist)) {
			$data[] = array(
				'id' => $hvalue['horseseq'],
				'hname' => $hvalue['horsenm']
			);
		}
		echo json_encode($data);
	}
?>