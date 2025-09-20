<?php 
 	// header("Content-Type: text/html; charset=ISO-8859-1");
	include 'header.php'; 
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
        margin: 25px 0px -12px;
    }

</style> 
    <div class="container">
        <div class="text-center" style="margin-bottom: 21px;">
            <div class="hclass">
                <h1><b>Saddle Cloth </b></h1>
            </div>
        </div>
    </div>
<!-- <?php  //include_once('../rwitc_upload/static/SADDLECLOTH.HTM'); ?> -->
   <?php
      // File paths
      $file1 = '../run_races/saddleCloth_green.html';
      $file2 = '../run_races/saddleCloth_red.html';
      $file3 = '../run_races/saddleCloth_blue.html';

      // Include HTML files if they exist
      if (file_exists($file1)) { ?>
          <div class="container" style="text-align: -webkit-center;overflow-x:auto">
              <?php include_once($file1); ?>
          </div>
      <?php } if (file_exists($file2)) { ?>
          <div class="container" style="text-align: -webkit-center;overflow-x:auto">
              <?php include_once($file2); ?>
          </div>
      <?php } if (file_exists($file3)) { ?>
          <div class="container" style="text-align: -webkit-center;overflow-x:auto">
              <?php include_once($file3); ?>
          </div>
      <?php } ?>
<?php include 'footer.php'; ?>
