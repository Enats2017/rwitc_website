<?php 

  include 'config.php';
  header("Content-Type: text/html; charset=ISO-8859-1");
  include 'header.php';



  if (isset($_GET['date'])) {
	$date = $_GET['date'];
  }else{
	$date = '';
  }

  $reportDetails = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id,racedate,filename FROM raceday_report WHERE racedate='".$date."'"));

  preg_match('/\d\d\d(\d)-(\d\d)-(\d\d)/',$date,$matchDate);
  $fileDate = $matchDate[3].$matchDate[2].$matchDate[1];


  $file = '../staticpages/racedayreports/'.$reportDetails['filename'];
?>
<style type="text/css">
	.container{
		padding-top: 1%;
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
    
   .download {
    float: right;
    color: #000000;
    text-align: center;
    font-size: 12px;
    background: #C8C8BC;
    border: 1px solid #C8C8BC;
    border-radius: 5px;
    padding: 1px 3px;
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
   
</style>
<div class="container-fluid">
    <div class="row">
        <div class="text-center" style="position: relative;">
            <div class="hclass">
                <h1><b>Race Day Reports</b></h1>
            </div>
        </div>
    </div>
</div>
<div class="container">
<a href='/index.php'>Back</a><a href="<?php echo $file ?>" style='float: right;' >Download Race Day Report</a><br />
	<?php 	include_once($file); ?>  
</div>


<a href='archives.php'>Back</a><br />


<?php include 'footer.php'; ?>