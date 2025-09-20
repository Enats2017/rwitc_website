 <?php

    include"header.php";

    include"bootstrap.php";



     $url = $_SERVER['HTTP_HOST'];

?>



 <style type="text/css">





    span, a{

    display: inline-block;

    text-decoration: none;

    color: inherit;

    }

    .section-head {

    margin-bottom: 60px;

    }

    .section-head h4 {

    position: relative;

    padding:0;

    color:#f91942;

    line-height: 1;

    letter-spacing:0.3px;

    font-size: 34px;

    font-weight: 700;  

    text-align:center;

    text-transform:none;

    margin-bottom:30px;

    }

    .section-head h4:before {

    content: '';

    width: 60px;

    height: 3px;

    background: #f91942;

    position: absolute;

    left: 0px;

    bottom: -10px;

    right:0;  

    margin:0 auto;

    }

    .section-head h4 span {

    font-weight: 700;

    padding-bottom: 5px;

    color:#2f2f2f

    }

    p.service_text{

    color:#cccccc !important;

    font-size:16px;

    line-height:28px;

    text-align:center;    

    }

    .section-head p, p.awesome_line{

    color:#818181;

    font-size:16px;

    line-height:28px;

    text-align:center;  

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

    

    #loading {

        position: absolute;

        top: 5px;

        right: 5px;

        }



    #calendar {

        width: 100%;

        margin: 20px auto;

        }





    .rel{

        text-align: center;

        position: absolute !important;

        bottom: 35%;

        color:white;

    }

    .font11{

        font-weight: 500;

        font-size: 50px;

        line-height: 49px;

    }

    .btn1{

    width: 215px;

    margin: auto;

    background-color: #008000;

    height: 58px;

    border-radius: 40px;

    font-size: 20px;

    }

    .btn1:hover{

        color:white;

    }



    .fon{

        text-align: center; 

        font-size: 32px;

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

            bottom: 17%;

            display: inline-block !important;

            font-size: 20px !important;

            margin-top: 24px !important;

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

        margin: auto;

        margin-top: 24px;

        background-color: #11a14e;

        border-radius: 33px;

        padding: 11px;

        vertical-align: middle !important;

        color: white;

    }



    .fc-day-grid-event .fc-content {

        color: white !important;

        font-weight: bold;

    }

   



    </style>     

    <!-- <input type="hidden" value="<?php echo $url ?>" id="url" > 

      <div class="container-fluid">

        <div class="row">

            <div class="text-center" style="position: relative;">

                <div class="hclass">

                    <h1><b>RACING FIXTURES</b></h1>

                </div>

            </div>

        </div>

    </div>

    <br> -->



    <div class="container-fluid">

            <div class="text-center">

                <div class="hclass">

                    <h1><b>RACING FIXTURES</b></h1>

                </div>

            </div>

    </div>

    <div class="container">

        <div style="overflow-x:auto;">

            <?php

                $pageTitle ='Racing Calendar';        

                $design = new Design();

                $design->js ="

                <script type='text/javascript' src='/js/ics.js'></script>

                  <script type='text/javascript' src='/js/ics.deps.min.js'></script>

                  <script type='text/javascript' src='/js/jquery-ui-custom.js'></script>

                  <script type='text/javascript' src='/js/lib/moment.min.js'></script>

                  <script type='text/javascript' src='/js/fullcalendar.min.js'></script>";

                  $design->css = "

                    <link rel='stylesheet' type='text/css' href='assets/css/fullcalendar.css' />

                  "; 

                  

                $design->startPage("$pageTitle");

                $design->writeLogoTickerMenu();

                $design->openDiv("infoWrapper","col-lg-12");

                $design->openDiv("leftArea",'col-lg-9');

            ?>



            <div id='loading' style='display:none'>loading...</div>

            <div id='calendar'></div>

            <?php                   

                $design->closeDiv();

                $design->rightArea();

                $design->closeDiv();

                $design->closeDiv();

                $design->endPage();

                $design = NULL; // release object

            ?>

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

         url: './lib/fetchCalendar.php?start='+start_date+'&end='+end_date,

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

    var url = $('#url').val();

        console.log(url);

        if (url == 'www.rwitc.com') {

           $('#calendar').fullCalendar({

                editable: false,

                disableDragging : true,

                //height: 300,

                aspectRatio : 1.2,

                events:'https://www.rwitc.com/new/lib/fetchCalendar.php', 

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

        }else{

            $('#calendar').fullCalendar({

                editable: false,

                disableDragging : true,

                //height: 300,

                aspectRatio : 1.2,

                events:'lib/fetchCalendar.php', 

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

        }

</script>