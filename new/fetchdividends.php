<?php
	include 'config.php';

	$dividendsList_sql = mysqli_query($conn,"SELECT id,div_date,centreid,filename FROM `dividends` ORDER BY centreid ASC,div_date DESC");
    $dividendsList = array();
    if ($dividendsList_sql->num_rows > 0) {
        while ($row = mysqli_fetch_assoc($dividendsList_sql)) {
            $dividendsList[] = $row; 
        }
    }


    $allCentres_sql = mysqli_query($conn,"SELECT id,centre FROM centres ORDER BY id ASC");
    $allCentres = array();
    if ($allCentres_sql->num_rows > 0) {
        while ($row = mysqli_fetch_assoc($allCentres_sql)) {
            $allCentres[$row['id']] = $row; 
        }
    }

    $centresList = array();
	    foreach($allCentres as $centre) {
	    $centresList[$centre['id']] = $centre['centre'];
	}


    $jsonArray = array();

    foreach ($dividendsList as $dividend){
    	$jsonArray[]=array(                       
	       "className" => "{$centresList[$dividend['centreid']]}",
	       "title" => "{$centresList[$dividend['centreid']]}",
	       "start" => "{$dividend['div_date']}",
	       "url"   => "../staticpages/dividends/".$dividend['filename']
	     );
    }

    echo json_encode($jsonArray);

?>