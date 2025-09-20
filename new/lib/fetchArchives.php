<?php

include "../config.php";

ini_set('display_errors',1);

error_reporting(E_ALL);

$start = $_GET['start'];

$end  = $_GET['end'];





$firstDate = mktime(0,0,0,6,26,2010);   // 26 Jun 2010

if (strtotime($start) >= strtotime($firstDate)) {

$start = date("Y-m-d",strtotime($start));

$end = date("Y-m-d",strtotime($end));



$trackworklist = array();

$trackquery = "SELECT id,trackwork_date FROM trackwork t  WHERE trackwork_date>='".$start."' AND trackwork_date<='".$end."' AND published='Y'";



$trackworkresult = mysqli_query($conn,$trackquery);

if(mysqli_num_rows($trackworkresult) > 0){

    while($trackworklist11 = mysqli_fetch_assoc($trackworkresult)){
        $trackworklist[] = $trackworklist11;
    }


    $raceDates = array();

    $raceDatesquery = "SELECT DISTINCT(`DATE`) FROM prospect t WHERE `DATE`>='".$start."' AND `DATE`<='".$end."'";

    $raceDateresult = mysqli_query($conn,$raceDatesquery);

    if(mysqli_num_rows($raceDateresult) > 0){
      while($raceDates11 = mysqli_fetch_assoc($raceDateresult)){
        $raceDates[$raceDates11['DATE']] = $raceDates11;
      }
    }


    $raceDatesquerys = "SELECT DISTINCT(`racedate`) AS 'DATE' FROM erp_pre_race ep WHERE `racedate`>='".$start."' AND `racedate`<='".$end."'";
    $raceDateresults = mysqli_query($conn,$raceDatesquerys);

    if(mysqli_num_rows($raceDateresults) > 0){
      while($raceDates111 = mysqli_fetch_assoc($raceDateresults)){
        $raceDates[$raceDates111['DATE']] = $raceDates111;
      }
    }


    $jsonArray = array();

    }

    foreach ($trackworklist as $trackwork) {

        $jsonArray[]=array("id"    => "1",

                            "className" => "trackwork",

                            "title" => "TrackWork",

                            "start" => "{$trackwork['trackwork_date']}",

                            "url"   => "trackwork.php?id={$trackwork['id']}"

                          );

    }

  

    foreach ($raceDates as $raceDate) {      

        $date = $raceDate['DATE']; 

        if($date <= '2022-07-31'){

            $handicap = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT(1) FROM weights WHERE RACEDATE = '".$date."' "));

            $acceptances = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT(1) FROM decl WHERE RACEDATE = '".$date."' "));

            $declarations = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT(1) FROM fdecl WHERE RACEDATE = '".$date."' "));

            $results = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT(1) FROM fhorse5 WHERE RACEDATE = '".$date."' "));

            $raceDayCheck = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT(1) FROM raceday_report WHERE RACEDATE= '".$date."' "));

            $ratingCheck = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT(1) FROM ratings_change WHERE RACEDATE= '".$date."' "));

        }else{

            $handicap = file_exists("/home/rwitc/public_html/run_races/Handicaps_".$date.".html");

            $acceptances = file_exists("/home/rwitc/public_html/run_races/Acceptance_".$date.".html");

            $declarations = file_exists("/home/rwitc/public_html/run_races/Declarations_".$date.".html");

            $results = file_exists("/home/rwitc/public_html/run_races/Race_results_".$date.".html");

            $reportDetails = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT(1) FROM raceday_report WHERE RACEDATE= '".$date."' "));
            $filename = '';
            if(isset($reportDetails['filename'])){
              $filename = $reportDetails['filename'];
            }
            $raceDayCheck = file_exists("/home/rwitc/public_html/staticpages/racedayreports/".$filename);

            $ratingCheck = file_exists("/home/rwitc/public_html/run_races/Rating_change_".$date.".html");

        }

        if ($handicap) { 

            $jsonArray[]=array("id"    => "2",

                               "className" => "handicaps",

                               "title" => "Handicap",

                               "start" => "{$date}",

                                "url"   => "erp_handcaps.php?date={$date}",

                              );

       }

       if ($acceptances) {

        $jsonArray[]=array( "id"    => "3",

                            "className" => "acceptances",                     

                           "title" => "Acceptances",

                           "start" => "{$date}",

                           "url"   => "erp_acceptances.php?date={$date}",

                          );

       }

       if ($declarations) {

        $jsonArray[]=array("id"    => "4",

                            "className" => "declarations",

                           "title" => "Declarations",

                           "start" => "{$date}",

                           "url"   => "erp_declarations.php?date={$date}",

                          );

       }

       if ($results) {   

        $jsonArray[]=array("id"    => "5",

                            "className" => "raceresults",

                           "title" => "Race Results",

                           "start" => "{$date}",

                           "url"   => "erp_raceresult.php?date={$date}",

                          );

       }

       if ($raceDayCheck) {

            $jsonArray[]=array("id"    => "6",

                            "className" => "raceday-report",

                           "title" => "Race Report",

                           "start" => "{$date}",

                           "url"   => "raceDayReport.php?date={$date}",

                          );

       }

       if ($ratingCheck) {

            $jsonArray[]=array("id"    => "7",

                            "className" => "rating-change",

                           "title" => "Rating Change",

                           "start" => "{$date}",

                           "url"   => "erp_ratingchange.php?date={$date}",

                          );

       }

    }



    echo json_encode($jsonArray);

}

