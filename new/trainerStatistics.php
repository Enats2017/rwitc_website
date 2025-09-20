<?php

    header("Content-Type: text/html; charset=ISO-8859-1");

    include"bootstrap.php";

    include "config.php";

    include"header.php";

        $lastUpdateDate ='';

        $sql12 ="SELECT MAX(RACEDATE) as RACEDATE FROM `fhorse5`";

        $res= mysqli_query($conn,$sql12);

        // echo "<pre>";

        // print_r("SELECT MAX(RACEDATE) as RACEDATE FROM `fhorse5`");

        // exit;

        if(mysqli_num_rows($res) > 0 ){

            while($lastUpdateDate = mysqli_fetch_assoc($res)){

                $date1 = $lastUpdateDate['RACEDATE'];

            }

         }



        $trainerData = array();

        $sql11 ="SELECT NAME,LMOUNTS,LWIN,LSEC,LTHI,LFOU FROM statt ORDER BY LWIN DESC,LSEC DESC,LTHI DESC, LFOU DESC";

        $res11 = mysqli_query($conn,$sql11);

        if(mysqli_num_rows($res11) > 0 ){

            while($result12 = mysqli_fetch_assoc($res11)){

                $trainerData[] = $result12;

            }

        }
// echo'<pre>';print_r($trainerData);exit;
?>



<style type="text/css">

    /*.hclass p{

        font-size: 60px;

    }

    h1{

        margin: unset !important;

        font-size: 26px!important;

    }*/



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

        margin: 25px 0px 6px;

    }

  

    </style>

		<div class="container">

        <div class="text-center">

            <div class="hclass">

                <h1><b>Trainer's Statistics</b></h1>

            </div>

        </div>

		</div>

       <div class="container" style="text-align: -webkit-center;overflow-x:auto;">

            <?php    if(file_exists("../run_races/Trainer_statistics.html")) { 

                include "../run_races/Trainer_statistics.html" ; ?>

            <?php } else {  ?>

                <p style="font-size: 20px;text-align: center;"><b>Trainer's Statistics as on <?php echo date("d-M-Y",strtotime($date1)); ?></b></p>

                <table class="table table-bordered">

                    <tr>

                        <th>TRAINER</th>

                        <th>WINS</th>

                        <th>SECOND</th>

                        <th>THIRD</th>

                        <th>FOURTH</th>

                        <th>TOTAL RUNNERS</th>

                        <th>WIN %</th>

                    </tr>

                     <?php foreach ($trainerData as $trainer) { ?>

                    <tr>

                        <th class="alignLeft darkGrey" style="padding-left: 5px;"><?php echo $trainer['NAME']; ?></th> 

                        <td><?php echo $trainer['LWIN']; ?></td>

                        <td><?php echo $trainer['LSEC']; ?></td>

                        <td><?php echo $trainer['LTHI']; ?></td>

                        <td><?php echo $trainer['LFOU']; ?></td>

                        <td><?php echo $trainer['LMOUNTS']; ?></td>

                        <td><?php echo round((($trainer['LWIN']*100) / $trainer['LMOUNTS']),2); ?></td>

                    </tr>

                  <?php } ?>

                </table>   

            <?php } ?>

        </div>       

    </div>

 </div>   

<?php 

    include"footer.php";

?>  

<script>

    //var cal = ics();

    //cal.addEvent('Data Event', 'This is an all day event', 'Nome, AK', '8/7/2013', '8/7/2013');

    //cal.addEvent('Data Event', 'This is an all day event', 'Nome, AK', '8/7/2016', '8/7/2016');

    //cal.addEvent('Data Event', 'This is an all day event', 'Nome, AK', '8/7/2016', '8/7/2016');

    //cal.addEvent('Data Event', 'This is an all day event', 'Nome, AK', '8/7/2016', '8/7/2016');

    //alert('aaaaa');

    function download_fun(){





      var monthNames = [

        "January", "February", "March",

        "April", "May", "June", "July",

        "August", "September", "October",

        "November", "December"

      ];



      var date = new Date();

      var day = date.getDate();

      var monthIndex = date.getMonth();

      var year = date.getFullYear();

      start_date = year + '-' + monthIndex + '-01'

      //start_date = '2016-4-01';

      

      var CurrentDate = new Date();

      CurrentDate.setMonth(CurrentDate.getMonth() + 6);

      var day = CurrentDate.getDate();

      var monthIndex = CurrentDate.getMonth();

      var year = CurrentDate.getFullYear();

      end_date = year + '-' + monthIndex + '-' + day

      

      $.ajax({

         url: 'lib/fetchCalendar.php?start='+start_date+'&end='+end_date,

         dataType: 'json',

         success: function(data) {

            var cal = ics();

            for(i=0; i<data.length; i++){

              cal.addEvent(data[i]['title'], data[i]['title'], data[i]['title'], data[i]['start']+' 0:00 pm', data[i]['start']+' 0:00 pm');

            }

            cal.download();

            //window.location.reload();

         }

      });

      /*

      var cal = ics();

      cal.addEvent('Data Event', 'This is an all day event', 'Nome, AK', '8/7/2016', '8/7/2016');

      cal.download();

      window.location.reload();

      */

    }

</script>







<script type="text/javascript">

    $('#calendar').fullCalendar({

        editable: false,

        disableDragging : true,

        //height: 300,

        aspectRatio : 1.2,

        

        events:'/rwitc_web/lib/fetchCalendar.php',           

        loading:function(bool) {

            if(bool)$('#loading').show();

            else $('#loading').hide();

        },

        eventClick: function(event) {

            if (event.url) {

                window.open(event.url);

                return false;

            }           

        }    



    });

</script>