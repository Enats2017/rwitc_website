 <?php
    include"header.php";

	 $url = $_SERVER['HTTP_HOST'];
?>
<script type="text/javascript" src="//code.jquery.com/jquery-1.10.2.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<link href="assets/css/jquery.countdown.css" rel="stylesheet" type="text/css">
<script type='text/javascript' src='assets/js/jquery-ui-custom.js'></script>
<script type='text/javascript' src= 'assets/js/moment.min.js'></script>
<script type='text/javascript' src='assets/js/fullcalendar.min.js'></script>
<link rel='stylesheet' type='text/css' href='assets/css/fullcalendar.css' />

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
    .hclass {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: grid;
    justify-items:center;
   /* margin-left: 31%;*/
    color: #ffffff;
    position: absolute;
    bottom: 40%;
    text-align: center;
    /*width: 120rem;*/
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

    </style>     
    <input type="hidden" value="<?php echo $url ?>" id="url" > 
    <br>
    <div class="container" style="margin-top: 10%;">
        <div style="overflow-x:auto;">
            <?php
                $pageTitle ='Archives';        
                echo "<div id='infoWrapper' class='col-lg-12'>";

            ?>

            <div id='loading' style='display:none'>loading...</div>
            <div id='calendar'></div>
            <?php                   
               echo "</div>";
                $design = NULL;
            ?>
         </div>
    </div> 
<?php 
    include"footer.php";
?>  
<script type="text/javascript">
  	var url = $('#url').val();
    console.log(url);
  	if (url == 'www.rwitc.com') {
    	$('#calendar').fullCalendar({
        editable: false,
        disableDragging : true,
        //height: 300,
        aspectRatio : 1.2,
        events:'https://www.rwitc.com/new/fetchdividends.php', 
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
       	events:'fetchdividends.php', 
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