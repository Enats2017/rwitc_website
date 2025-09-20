<?php

  include 'header.php';

  include 'config.php';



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

<div class="container tabMenu" style="padding-top:2%;overflow-x:auto;">

  <ul class="nav nav-pills">

    <li class="active"><a href="#menu2" class="btn btn-success" data-toggle="tab">HORSES</a></li>
    
    <li><a href="#menu3" class="btn btn-success" data-toggle="tab">TRAINERS</a></li>
    
    <li><a href="#menu1" class="btn btn-success" data-toggle="tab">JOCKEYS</a></li>

    <li><a data-target="#home" data-toggle="tab" class="btn btn-success">OWNERS</a></li>

  </ul>

	 <div class="tab-content" style="padding-top:1%;">

        <div class="tab-pane" id="home"><?php 

          if(file_exists("../run_races/owner.html")) { 

            include "../run_races/owner.html" ; filemtime("../run_races/owner.html");

          ?>

            <div class="text-center"><?php  echo "Updated upto ".date("d/m/Y", filemtime("../run_races/owner.html")) ?></div>

            <?php } else {  ?>

                <div><?php  echo "Something wrong " ?></div>

            <?php } ?>

        </div>

        <div class="tab-pane" id="menu1"><?php 

          if(file_exists("../run_races/jockey.html")) { 

            include "../run_races/jockey.html" ; filemtime("../run_races/jockey.html");

          ?>

            <div class="text-center"><?php  echo "Updated upto ".date("d/m/Y", filemtime("../run_races/jockey.html")) ?></div>

            <?php } else {  ?>

                <div><?php  echo "Something wrong " ?></div>

            <?php } ?>

        </div>

        <div class="tab-pane active" id="menu2"><?php 

          if(file_exists("../run_races/horse.html")) { 

            include "../run_races/horse.html" ; filemtime("../run_races/horse.html");

          ?>

            <div class="text-center"><?php  echo "Updated upto ".date("d/m/Y", filemtime("../run_races/horse.html")) ?></div>

            <?php } else {  ?>

                <div><?php  echo "Something wrong " ?></div>

            <?php } ?>

        </div>

        <div class="tab-pane" id="menu3"><?php 

          if(file_exists("../run_races/trainer.html")) { 

            include "../run_races/trainer.html" ; filemtime("../run_races/trainer.html");

          ?>

            <div class="text-center"><?php  echo "Updated upto ".date("d/m/Y", filemtime("../run_races/trainer.html")) ?></div>

            <?php } else {  ?>

                <div><?php  echo "Something wrong " ?></div>

            <?php } ?>

        </div>



    </div>

     

  </div>



</div>

  <?php include 'footer.php'; ?>

