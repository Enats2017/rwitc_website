<?php 

  include"config.php";

  //include_once('bootstrap.php');

  //require_once('lib/trackwork.class.php');

  //require_once('lib/race.class.php');

  // $trackworkID = getParameterNumber('id',0);

  // $date = getParameterString('date','',$db); 

  // $q = getParameterString('q','',$db);

  // $raceObj = new Racedata($db);

  // $horseName = getParameterString('as_values','',$db);  

  // if ($q == "byhorse") {

  //   $searchName = "+".preg_replace("/\s/i"," +",$horseName);

  // }

  // $trackworkObj = new Trackwork($db);

  // $pageTitle ='Trackwork';        

  // $design = new Design();



  include"header.php";


 

  if(isset($_GET['horsename'])){

    $horseName    = $_GET['horsename'];

  }else{

    $horseName   = '';

  }



  if(isset($_GET['id'])){

    $trackworkID    = $_GET['id'];

  }else{

    $trackworkID   = '';

  }



  if(isset($_GET['date'])){

    $date    = $_GET['date'];

  }else{

    $date   = '';

  }



  if(isset($_GET['q'])){

    $q    = $_GET['q'];

  }else{

    $q   = '';

  }





?>



 <style type="text/css">

          body {
-webkit-user-select: none;  /* Chrome all / Safari all */
-moz-user-select: none;     /* Firefox all */
-ms-user-select: none;      /* IE 10+ */
-o-user-select: none;
user-select: none;
}



    

    

    .textp{

        line-height: 30px;

        font-size: 16px;

        color: #5b5b5b;

    }

    .hclass p{

        font-size: 60px;

    }



    @media (max-width: 481px){

        .hclass p{

            font-size: 36px;

        }



        .hclass {

            bottom: 17%;

        }

    }



    .searchIcon{

    background: url(img/searchIcon.png) 0 0;

    width: 45px;

    height: 35px;

    float: left;

    margin-right: 10px;

    }

    .greenBtn { background: #0E663E;

    text-transform: uppercase;

    font-size: 16px;

    color: #FFFFFF;

    padding: 5px; 

    }

    .orchidBtn { background: #987D2E; 

    text-transform: uppercase; 

    font-size: 16px;

    color: #FFFFFF;

    padding: 5px; 

    }

    #trackwork_date { float: left;

    float: left;

/*    width: 329px;*/
    width: 100%;

    border: 1px solid #cccccc;

    margin-right: 34px;

    padding: 9px;

/*    margin-left: 16px;*/

    border-radius: 5px;

    }

    .headingBand { float: left;

    width: 100%; 

    position:relative;

    margin-top: 20px;

    }

    .headstrip { 

    background: #987D2E;

    width: 100%; 

    height: 30px;

    }

    .horseLeft { 

    background: url(img/Horse1.png) 0 0; 

    width: 63px; 

    height: 47px;

    left: 0; 

    position:absolute; 

    top: -22px; }

    .horseRight {

    background: url(img/horse2.png) 0 0; 

    width: 63px;

    height: 47px;

    right: 0;

    position:absolute;

    top: -22px; }



    .greenHead {

    float: left;

    background: #0E663E;

    text-transform: uppercase;

    font-size: 16px;

    color: #FFFFFF;

    padding: 9px;

    margin-top: -4px;

    }



    .greenLeft {

    float: left;

    background: url(img/headLeft.png) 0 0;

    width: 8px;

    height: 38px;

    margin-top: -4px;

    }

    .greenRight {

    float: left;

    background: url(img/headRight.png) 0 0;

    width: 8px;

    height: 38px;

    margin-top: -4px;

    }

   

   .greenPatch {

    position: absolute;

    top: -4px;

    left: 420px;

}



.float_left{

    float: left;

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

        .greenPatch{

            left: 66px;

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

        margin-bottom:6px;

    }

    @media (min-width: 481px) and (max-width: 780px){

        .greenPatch{

            left: 216px;

        }

    }

    @media (min-width: 320px) and (max-width: 500px){
        .block{
            display: none;
        }

        .greenHead {

            float: none;

            background: #0E663E;

            text-transform: none;

            font-size: 16px;

            color: #FFFFFF;

            padding: 9px;

            margin-top: -4px;

        }

        #trackwork_date { float: left;

            float: left;

        /*    width: 329px;*/
            width: 58%;

            border: 1px solid #cccccc;

            margin-right: 34px;

            padding: 9px;

        /*    margin-left: 16px;*/

            border-radius: 5px;

        }

        .btnwidth{
            width: 58% !important;
        }

        .btnupper{
            margin-top: -10%;
            margin-left: 63%;
        }

    }

    </style>     

     <div class="container-fluid">

        <div class="row">

            <div class="text-center">

                <div class="hclass">

                    <h1><b>Track Work</b></h1>

                </div>

            </div>

        </div>

    </div>

    <br>

    <div class="container">

        <div style="overflow-x:auto;">

            <table class="table table-bordered" style="border-radius: 21px;">

               <thead>

                    <tr>

                        <td>

                            <!-- <div class="col-sm-12">    -->

                                <div style="margin-top:20px">

                                    <!-- <div class="col-sm-12">    -->
                                        <form method="get" action="trackwork.php">
                                            <div class="wrapper" >

                                                    <div class="searchIcon block"></div>

                                                    <div class="col-sm-4" style="z-index: 10;">

                                                        <input type="date" name="date" id="trackwork_date" value="<?php echo $date ?>" placeholder="Search Trackwork By Date"/>

                                                    </div>

                                                    <div class="col-sm-2">

                                                        <input type="submit" name="submit" value="Search" class="greenBtn" />

                                                    </div>

                                            </div>
                                        </form>
                                    <!-- </div>  -->
                                    <br>


                                    <!-- <div class="col-sm-12">    -->
                                        <form method="get" action="trackwork.php">
                                            <div class="wrapper " style="margin-top: 30px;">

                                                    <div class="searchIcon block"></div>

                                                    <div class="col-sm-4">

                                                        <input id="horsename" placeholder="Search Trackwork By Horsename" class="form-control btnwidth" onkeyup="horsedata(this.value)" value="<?php echo $horseName; ?>" name="horsename">

                                                    </div>

                                                    <div class="col-sm-2 btnupper">

                                                            <input type="hidden" name="q" value="byhorse" />

                                                            <input type="submit" name="submit" value="Search" id="orch2" class="orchidBtn " />

                                                    </div>

                                            </div>
                                        </form>
                                    <!-- </div> -->

                                </div>

                            <!-- </div> -->

                        <br />



                         <?php

                        if ($q == "byhorse") {

                            //$horseName = mysqli_real_escape_string($conn, $horseName);

                            $trackworkDet = mysqli_query($conn,"SELECT id,trackwork_date FROM trackwork WHERE LOWER(trackwork) LIKE '%".mysqli_real_escape_string($conn, strtolower($horseName))." %' ORDER BY trackwork_date DESC");

                          ?>

                        <table class="contentTable table table-bordered">        

                            <tr>

                                <th colspan="6">Matched Trackworks for Horse <?php echo $horseName; ?></th>

                            </tr>

                            <?php 

                                $i=0;

                                if(mysqli_num_rows($trackworkDet) > 0 ){

                                    while($row_track = mysqli_fetch_assoc($trackworkDet)){

                                        if ($i %6 == 0) {

                                            if($i!=0){

                            ?>

                                                </tr>

                                            <?php } ?>

                                                <tr>

                                        <?php }  ?>

                                  
                                
                                        <td><a href="trackwork.php?horsename=<?php echo $horseName; ?>&date=<?php echo date("Y-m-d",strtotime($row_track['trackwork_date'])); ?>"><?php echo date("d-M-Y",strtotime($row_track['trackwork_date'])); ?></a></td>                 

                                <?php 

                                        $i++;              

                                    } 

                                ?>

                          <?php } ?>

                            </tr>

                        </table>

                        <?php } else { ?>

  

                            <?php 



                                if ($trackworkID || $date !== "" || $horseName !== "") {

                                    if ($trackworkID){

                                        $trackworkDetail = mysqli_query($conn,"SELECT trackwork_date,trackwork,published FROM trackwork WHERE id=$trackworkID");

                                        $trackworkDetails = mysqli_fetch_assoc($trackworkDetail);

                                        echo "<div class='headingBand'>

                                            <div class='headstrip'></div>

                                            <div class='greenPatch'>

                                            <div class='greenLeft'></div>

                                             <div class='greenHead'>Trackwork for ".date("d M Y",strtotime($trackworkDetails['trackwork_date']))."</div>

                                            <div class='greenRight'></div>

                                            </div>

                                            <div class='horseLeft'></div>

                                            <div class='horseRight'></div>

                                            </div>

                                        ";

                                    }else{ 


                                        if($horseName == ''){

                                            $trackworkDetail = mysqli_query($conn,"SELECT trackwork_date,trackwork,published FROM trackwork WHERE trackwork_date='$date'");

                                        } else {

                                            $trackworkDetail = mysqli_query($conn,"SELECT trackwork_date,trackwork,published FROM trackwork WHERE LOWER(trackwork) LIKE '%".mysqli_real_escape_string($conn, strtolower($horseName))."%' AND trackwork_date='$date' ");

                                        }

                                        $trackworkDetails = mysqli_fetch_assoc($trackworkDetail);

                                        echo "<div class='headingBand'>

                                             <div class='headstrip'></div>

                                            <div class='greenPatch'>

                                            <div class='greenLeft'></div>

                                            <div class='greenHead'>Trackwork for ".date("d M Y",strtotime($trackworkDetails['trackwork_date']))."</div>

                                             <div class='greenRight'></div>

                                            </div>

                                            <div class='horseLeft'></div>

                                            <div class='horseRight'></div>

                                            </div>

                                         ";

                                      

                                        }

                                        if ($horseName == "") {

                                            

                                            echo '*******';

                                            echo '<br/>';

                                            echo "<div style = 'text-align:left !important'class='float_left'> ".$trackworkDetails['trackwork']."</div>";                                

                                        }else {

                                            

                                           

                                           $trackDet =  preg_replace("/$horseName/i","<span style='background:red;' class='highlightHorse'>$horseName</span>",$trackworkDetails['trackwork']);

                                           echo "<div style = 'text-align:left !important' class='float_left'> ".$trackDet."</div>";

                                        }

                                    } /*else {

                                        echo "<p>Please access this page via the <a href='/archives.php'>Archives</a> page or the <a href='/index.php'>Home</a> page</p>";

                                    } */

                                ?>

                                <?php } ?>

                            </div>

                        </td>

                    </tr>   

                </thead>        

            </table>

        </div>             

    </div>   

<?php 

    include"footer.php";

?>



<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

<script>

    function horsedata(value){

        $.ajax({

            url: 'getdata.php?route=trackwork1&letter='+value,

            success: function(json) {

                var obj = JSON.parse(json)

                const arr = [];

                $.each(obj, function(index1,value1) {

                    arr.push(value1['hname']);

                });



                $( "#horsename" ).autocomplete({

                    source: arr

                });

            }

        });

    }

    $( "#horsename" ).autocomplete({

        select: function( event, ui ) {

            var hname = ui.item['label'];

            console.log(hname);

            $("#horsename").val(hname);

        }

    });
document.addEventListener('contextmenu', event => event.preventDefault());  
$.ctrl = function(key, callback, args) {
  
	var isCtrl = false;
	$(document).keydown(function(e) {
		if(!args) args=[]; // IE barks when args is null
		if(e.ctrlKey) isCtrl = true;
		if(e.keyCode == key.charCodeAt(0) && isCtrl) {
			callback.apply(this, args);
			return false;
		}
	}).keyup(function(e) {
		if(e.ctrlKey) isCtrl = false;
	});
};
        
$.ctrl('C', function() {
            alert('copy function is disabled');
            return false;
        });
        
  $.ctrl('X', function() {
            alert('cut function is disabled');
            return false;
        });
  
  $.ctrl('V', function() {
            alert('paste function is disabled');
            return false;
        });
  
  $.ctrl('U', function() {
            alert('view source function is disabled');
            return false;
        });

</script>



