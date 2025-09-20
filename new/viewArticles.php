<?php
    header("Content-Type: text/html; charset=ISO-8859-1");
	include 'header.php';
	include 'config.php';


	if (isset($_GET['id'])) {
		$articleID = $_GET['id'];
	}else{
		$articleID = '';
	}

	$articles_datass = mysqli_query($conn,"SELECT title,created,body,published,new FROM articles WHERE id=$articleID");
    $articleDetails = array();
    while($articlesvalue = mysqli_fetch_assoc($articles_datass)){
        $articleDetails = $articlesvalue;
    }
    $articles_datass = mysqli_query($conn," SELECT COUNT(*) FROM articles  WHERE published='Y' ORDER BY created DESC");
    $totalArticles = 0;
    while($articlesvalue = mysqli_fetch_assoc($articles_datass)){
        $totalArticles = $articlesvalue;
    }
   //exit;
   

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
        margin: 25px;
    }

    .imgp p img{
        width: 100% !important;
        height: 100% !important;
    }

    .headingBand { float: left; width: 100%; position:relative; margin-top: 20px; } 
    .headstripGrey { background: #E0E0DE; width: 100%; height: 40px; }
    .greenPatch { position: absolute; top: -4px; left: 210px;}
    .greenPatch .greenLeft { float: left; background: url(images/newdesign/headLeft.png) 0 0; width: 8px; height: 38px; }
    .greenHead { float: left; background: #0E663E; text-transform: uppercase; font-size: 16px; color: #FFFFFF; padding: 9px;}
    .greenPatch .greenRight { float: left; background: url(images/newdesign/headRight.png) 0 0; width: 8px; height: 38px; }
    .trainerList td { background: none; border-bottom: 1px dotted #000000;   }
    .srNumber { width: 16px; height: 15px; float: left; font-size: 12px; margin-right: 5px; text-align: center; }
</style> 
<div class="container-fluid">
    <div class="row">
        <div class="text-center" >
            <div class="hclass">
                <h1><b>Articles</b></h1>
            </div>
        </div>
    </div>
</div>
<span style="position:absolute;left:-3233px">
<a href="https://www.rwitc.com/phone/js/index.html">https://www.rwitc.com</a>
</span>
<div class="container ">
    <div class="row">
        <div class="col-sm-12 col-xm-12 col-lg-12">
    		<?php 
    		      echo "<h3>". stripslashes($articleDetails['title'])."</h3>";                        
    		      echo "<div class='date'>Posted on - ".date("d M Y",strtotime($articleDetails['created']))."</div>";
    		      //- Posted On : ". date("d M Y",$articleDetails['created'])
    		      echo "<div class='thickLineBlack'></div>";
    		      echo "<div class='thinLineBlack'></div>";
    		    ?>
    		    <br/>
               
        	    <style type="text/css">
        	      p { margin: 15px 0; }
        	    </style>
             <div class="imgp">   
    	       <?php echo stripcslashes($articleDetails['body']);  ?>
            </div>
        </div>  
    </div>      
</div>

<?php 	include 'footer.php'; ?>
