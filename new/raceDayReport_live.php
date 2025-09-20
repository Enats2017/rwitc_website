<?php 

include_once('bootstrap.php');

include_once('lib/racedayreports.class.php');
header("Content-Type: text/html; charset=ISO-8859-1");
include 'header.php';
include 'config.php';



 // $date = getParameterString('date','',$db);

  $pageTitle ='Race Day Reports';        

  if(isset($_GET['date'])){
    $date = $_GET['date'];
  }else{
    $date = '';
  }

  //$sweeptstakeID = getParameterNumber('id',0);

  preg_match('/\d\d\d(\d)-(\d\d)-(\d\d)/',$date,$matchDate);

  $fileDate = $matchDate[3].$matchDate[2].$matchDate[1];

      $reportDetails = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id,racedate,filename FROM raceday_report WHERE racedate='".$date."'"));

$file = RACEREPORTS_BASE."/".$reportDetails['filename'];

      

       //$sweepstakeDetails = $sweepstakeObj->getSweepstakeById($sweeptstakeID);

       try{ 

           
           	echo "<div class='container' style='margin-top: 10%;' >";
            echo "<a href='/index.php'>Back</a><a href='$file' style='float: right;'>Download Race Day Report</a><br />";    

	           include_once($base.RACEREPORTS_BASE."/".$reportDetails['filename']);  
			echo "</div>";
       } catch (Exception $err) {

           echo "<a href='/archives.php'>Back</a><br />";

           echo "No Race Day Report Found";

       }

?>
<?php include 'footer.php'; ?>


