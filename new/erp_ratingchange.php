<?php 
    header("Content-Type: text/html; charset=ISO-8859-1");
    header('Content-Type: text/html; charset=Windows-1252');
     include"header.php";

    include"config.php";
    require_once("bootstrap.php");
    $date = '';
    if(isset($_GET['date'])){
        $date = $_GET['date'];
    }
    // if(($date != '') && $date <= '2022-10-17' ){
         $ratingsDetails = array();
        $sql = "SELECT id,racedate,filename FROM ratings_change WHERE racedate='$date'";
       $result = mysqli_query($conn,$sql);
       if(mysqli_num_rows($result) > 0 ){
            while($reportDet = mysqli_fetch_assoc($result)){
               $ratingsDetails = $reportDet;
            }
       } 
    // }

?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<style type="text/css">
    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {}
    a,
    a:hover,
    a:focus,
    a:active {
    text-decoration: none;
    outline: none;
    }
    a,
    a:active,
    a:focus {
    color: #333;
    text-decoration: none;
    transition-timing-function: ease-in-out;
    -ms-transition-timing-function: ease-in-out;
    -moz-transition-timing-function: ease-in-out;
    -webkit-transition-timing-function: ease-in-out;
    -o-transition-timing-function: ease-in-out;
    transition-duration: .2s;
    -ms-transition-duration: .2s;
    -moz-transition-duration: .2s;
    -webkit-transition-duration: .2s;
    -o-transition-duration: .2s;
    }
    ul {
    margin: 0;
    padding: 0;
    list-style: none;
    }
    .simg    img {
    max-width: 61%;
    height: auto;
    }
    span, a, a:hover {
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
    .extra-text {
    font-size:34px;
    font-weight: 700;
    color:#2f2f2f;
    margin-bottom: 25px;
    position:relative;
    text-transform: none;
    }
    .extra-text::before {
    content: '';
    width: 60px;
    height: 3px;
    background: #f91942;
    position: absolute;
    left: 0px;
    bottom: -10px;
    right: 0;
    margin: 0 auto;
    }
    .extra-text span {
    font-weight: 700;
    color:#f91942;
    }
    .item {
    /*background: #fff;*/
    text-align: center;
    padding: 22px 61px;
    -webkit-box-shadow: 0 0px 25px rgb(0 0 0 / 7%);
    box-shadow: 0 0px 25px rgb(0 0 0 / 7%);
    border-radius: 20px;
    border: 0px solid rgba(0, 0, 0, 0.07);
    margin-bottom: 31px;
    -webkit-transition: all .5s ease 0;
    transition: all .5s ease 0;
    transition: all 0.5s ease 0s;
    width: 100%;
    height: 227px;
    }
  
    .item .feature_box_col_one{
    background:rgba(247, 198, 5, 0.20);
    color:#f91942
    }
    .item .feature_box_col_two{
    background:rgba(146, 39, 255, 0.15);
    color:#f91942
    }
    .item .feature_box_col_three{
    background:rgba(247, 198, 5, 0.20);
    color:#f91942
    }
    .item .feature_box_col_four{
    background:rgba(146, 39, 255, 0.15);
    color:#f91942
    }
    .item .feature_box_col_five{
    background:rgba(146, 39, 255, 0.15);
    color:#2f2f2f
    }
    .item .feature_box_col_six{
    background:rgba(247, 198, 5, 0.20);
    color:#f91942
    }
    .item .feature_box_col_seven{
    background:rgba(146, 39, 255, 0.15);
    color:#f91942
    }
    .item .feature_box_col_eight{
    background:rgba(247, 198, 5, 0.20);
    color:#f91942
    }
    .item .feature_box_col_nine{
    background:rgba(146, 39, 255, 0.15);
    color:#f91942
    }
    .item .feature_box_col_ten{
    background:rgba(247, 198, 5, 0.20);
    color:#f91942
    }
    .item .feature_box_col_eleven{
    background:rgba(146, 39, 255, 0.15);
    color:#f91942
    }
    .item .feature_box_col_twelve{
    background:rgba(247, 198, 5, 0.20);
    color:#f91942
    }
    .mission p {
    margin-bottom: 10px;
    font-size: 15px;
    line-height: 28px;
    font-weight: 500;
    }
    .mission i {
    display: inline-block;
    width: 50px;
    height: 50px;
    line-height: 50px;
    text-align: center;
    background: #f91942;
    border-radius: 50%;
    color: #fff;
    font-size: 25px;
    }
    .mission .small-text {
    margin-left: 10px;
    font-size: 13px;
    color: #666;
    }
    .skills {
    padding-top:0px;
    }
    .skills .prog-item {
    margin-bottom: 25px;
    }
    .skills .prog-item:last-child {
    margin-bottom: 0;
    }
    .skills .prog-item p {
    font-weight: 500;
    font-size: 15px;
    margin-bottom: 10px;
    }
    .skills .prog-item .skills-progress {
    width: 100%;
    height: 10px;
    background: #e0e0e0;
    border-radius:20px;
    position: relative;
    }
    .skills .prog-item .skills-progress span {
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    background: #f91942;
    width: 10%;
    border-radius: 10px;
    -webkit-transition: all 1s;
    transition: all 1s;
    }
    .skills .prog-item .skills-progress span:after {
    content: attr(data-value);
    position: absolute;
    top: -5px;
    right: 0;
    font-size: 10px;
    font-weight:600;    
    color: #fff;
    background:rgba(0, 0, 0, 0.9);
    padding: 3px 7px;
    border-radius: 30px;
    }
    /*///////////slider///////////////////////////*/
    .carousel-bg .item {
    /*background-size: cover;*/
    background-size: 1544px;
    background-position: center;
    min-height: 508px;
    }
    .slide{ 
    /*margin-top: 30px;*/
    }
    @media (max-width: 500px){
    .slide{ 
    /*margin-top: 30px;*/
    }
    }
    .details {
    margin: 50px 0; }
    .details h1 {
    font-size: 32px;
    text-align: center;
    margin-bottom: 3px; }
    .details .back-link {
    text-align: center; }
    .details .back-link a {
    display: inline-block;
    margin: 20px 0;
    padding: 15px 30px;
    background: #333;
    color: #fff;
    border-radius: 24px; }
    .details .back-link a svg {
    margin-right: 10px;
    vertical-align: text-top;
    display: inline-block; }
    .imgradius{
    border-radius: 0px;
    } 
    .btnopacity{
    opacity: -19.5 !important;
    }  
    .btnopacityh{
    /*opacity: -19.5 !important;*/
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
    .back_banner{
    padding-bottom: 206px;
    padding-top: 196px;
    margin-top: -2px;
    border-radius: 11px;
    width: 121%;
    content: "";
    background: rgb(0 0 0 / 45%);
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    }
    @media (min-width: 2560px) {
    .carousel-bg .item {
    background-size: cover !important;
    /*background-size: 1544px;*/
    /*background-position: center;*/
    min-height: 447px !important;
    padding-top: 29%;
    }
    }
    /*////////////////////////////////////////////////*/
    .h1class {
    font-size: 50px;
    /*padding: 21px;*/
    text-shadow: 0px 11px 4px #08080830;
    }
    /*000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000*/
    @media (min-width: 320px) and (max-width: 778px){
    .hclass{
    color: #ffffff;
    text-align: center;
    }
    .h1class{
    font-size: 16px;
    padding: 16px;
    }
    }
    /*////////////////////////////login_popup////////////////////////////**/
    .login_popup{
    width: 100%;
    height: 100%;
    /*padding: 0 10px;*/
    }
    .login_popup .box{
    background-color: #e1f6ff;
    padding: 0 10px;
    width: 366px;
    height: 233px;
    border-radius: 6px;
    position: fixed;
    /*left: 83%;*/
    top: 56%;
    transform: translate(-50%, -50%);
    opacity: 0;
    transition: all 1s ease-in-out;
    }
    .login_popup.anyname .box{
    margin-top: 126px;
    /*margin-left: 0;*/
    opacity: 1;
    box-shadow: 0 0 25px #52111d52;
    }
    .login_popup .box .form{
    padding: 56px 35px;
    }
    .login_popup .box .form h1{
    font-size: 22px;
    text-align: center;
    color: #000;
    font-weight: bold;
    }
    .popup_input{
    height: 45px;
    margin-bottom: 30px;
    width: 100%;
    border: none;
    border-bottom: 1px solid #ccc;
    font-size: 15px;
    color: #423838;
    }
    .popup_input:focus{
    outline: none;
    }
    label{
    font-size: 18px;
    color: #555;
    }
    .btn{
    width: 100%;
    background-color: #0075ff;
    margin-top: 13px;;
    height: 45px;
    border-radius: 6px;
    font-size: 25px;
    border: none;
    text-transform: uppercase;
    cursor: pointer;
    color: #fff;
    }
    .close{
    position: absolute;
    right: 6px;
    top: 0;
    font-size: 30px;
    cursor: pointer;
    }
    .loginerr {
    text-align: center;
    margin-top: 17px;
    padding: 9px;
    color: coral;
    /* background-color: #ffa587; */
    /* border-radius: 5px; */
    padding: 17px;
    }
    .logot{
    display: none;
    }
    .prace{
    font-size: 18px;
    font-weight: 700;
    color: #d1006a;
    text-align: center;
    background-color: #ffcaca;
    padding: 12px;
    border-radius: 36px;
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
    .containerx {
    position: relative;
    padding: 1px;
    // max-width: 1000px;
    // margin: 0 auto;
    }
    /* .holder {
    display: flex;
    overflow-x: auto;
    overflow-y: hidden;
    } */
    .holder::-webkit-scrollbar {
    display: none;
    }
    /* Hide the images by default */
    .slides {
    display: none;
    /* max-width: 1000px; */
    /* width: 100%;
    flex-shrink: 0;
    height: 100%; */
    }
    .slides img {
    width: 100%;
    }
    /* Hide the images by default */
    .slidesflex {
    display: none;
    /* max-width: 1000px; */
    /* width: 100%;
    flex-shrink: 0;
    height: 100%; */
    }
    .slidesflex img {
    width: 100%;
    }
    /* Smartphones (portrait and landscape) ----------- */
    @media only screen and (max-width: 600px) {
    .prevContainer,
    .nextContainer {
    display: none;
    visibility: hidden;
    }
    }
    .prevContainer,
    .nextContainer {
    background-color: rgba(0, 0, 0, 0.3);
    position: absolute;
    top: 50%;
    transform: translate(0, calc(-50% - 54px));
    height: 54px;
    width: 54px;
    cursor: pointer;
    }
    .prevContainer {
    margin-left: 26px;
    left: 0;
    border-radius: 30px 0 0 30px;
    }
    .prev {
    position: relative;
    top: 50%;
    transform: translate(0, -50%);
    height: 34px;
    width: 32px;
    float: left;
    margin-left: 12px
    }
    .prev svg,
    .next svg {
    fill: white;
    }
    .nextContainer {
    margin-right: 26px;
    right: 0;
    border-radius: 0 30px 30px 0;
    }
    .next {
    position: relative;
    top: 50%;
    transform: translate(0, -50%);
    height: 34px;
    width: 32px;
    float: right;
    margin-right: 12px;
    }
    .next {
    position: relative;
    top: 50%;
    transform: translate(0, -50%);
    height: 34px;
    width: 32px;
    float: right;
    margin-right: 12px;
    }
    /* Container for image text */
    .caption-container {
    text-align: left;
    background-color: #222;
    padding: 2px 16px;
    color: white;
    }
    .row:after {
    content: "";
    display: table;
    clear: both;
    }
    /* Six columns side by side */
    .column {
    float: left;
    width: 16.66%;
    }
    /* Add a transparency effect for thumbnail images */
    .slide-thumbnail {
    width: 100%;
    opacity: 0.6;
    cursor: pointer;
    }
    .active,
    .slide-thumbnail:hover {
    opacity: 1;
    }
    /*////////////////////////*/
    /* Font */
    .main{
    max-width: 1200px;
    margin: 0 auto;
    }
    h1 {
    font-size: 24px;
    font-weight: 400;
    text-align: center;
    }
    .img1 {
    border-radius: 36px;
    padding: 14px;
    height: 300px;
    width: 100%;
    vertical-align: middle;
    }
    .btn {
    color: #ffffff;
    padding: 0.8rem;
    font-size: 14px;
    text-transform: uppercase;
    border-radius: 4px;
    font-weight: 400;
    display: block;
    width: 100%;
    cursor: pointer;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: transparent;
    }
    .btn:hover {
    background-color: rgba(255, 255, 255, 0.12);
    }

   /*  .carousel-control .glyphicon-chevron-left, .carousel-control .icon-prev {
    margin-left: -110px;
    }
    .carousel-control .glyphicon-chevron-right, .carousel-control .icon-next {
    margin-right: -117px;
    }*/

/*////////////////////css by ashik////////////////////////*/
    a {
    text-decoration: none;
    display: inline-block;
    }
  
    .previousa {
    background-color: #04AA6D;
    color: white;
    margin-top: 13px;
    margin-bottom: 13px;
    }
    .nexta {
    background-color: #04AA6D;
    color: white;
    margin-top: 13px;
    margin-bottom: 13px;
    }
    .round {
    border-radius: 50%;
    }
    .img{ 
    width: 80%;
    height: 400px;
    border-radius: 50%; 
    box-shadow: 20px 7px #b50d17; 
    }
    .p2{
    line-height: 30px;
    font-size: 16px;
    color: #8a8a8a;
    }
    .p1{
    line-height: 30px;
    font-size: 25px;
    font-weight: bold;
    }
    .rowas {
    /*margin-left:-5px;*/
    /*margin-right:-5px;*/
    margin-bottom: 40px; 
    margin-top: 40px; 
    }
    .wrappera {
    text-align: center;
    background-color: #008A4F;
    margin-bottom: 30px; 
    border-radius: 25px;
    margin-left:8px;
    margin-right:8px;
    }
    table{
    border-collapse: separate;
    border-spacing: 0;
    margin-top: 30px;
    width: 100%;
    /background-color: #008A44;/
    }
    th, td {
    text-align: left;
    padding: 8px;
    color:black;
    border: 1px solid;
    text-align: center;
    }
    
   /* .col-md-4{
    padding-right:20px;
    }*/
    .col-sm-6,.col-sm-10,.col-sm-9,{
    margin-bottom: 30px
    }
    .deask{
    color: #ffffff;
    font-weight: 400;
    font-size: 15px;
    background-color: #3c763d;
    padding: 11px;
    /*width:  60%;*/
    border-radius: 25px;
    text-align: center;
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
                    <h1><b>RATING CHANGE</b></h1>
                </div>
            </div>
        </div>
    </div>
        <div class="container" style="">
                <?php 

                    try{ 
                   

                       echo "<a href='/new/index.php'>Back</a><br />";

                       include_once('/home/rwitc/public_html/'.RATINGSCHANGE_BASE."/".$ratingsDetails['filename']);  

               } catch (Exception $err) {

                   echo "<a href='archives.php'>Back</a><br />";

                   echo "No rating Change Found";

               }

                 ?>

               
        </div>
  
    <?php 
        include"footer.php";
    ?>         
    <script src="assets/js/jquery.min.js"></script>  
    <script src="assets/js/bootstrap.js"></script>   
    <script type="text/javascript" src="assets/js/slick.js"></script>
    <script type="text/javascript" src="assets/js/waypoints.js"></script>
    <script type="text/javascript" src="assets/js/jquery.counterup.js"></script>  
    <script type="text/javascript" src="assets/js/jquery.mixitup.js"></script>
    <script type="text/javascript" src="assets/js/jquery.fancybox.pack.js"></script>
    <script src="assets/js/custom.js"></script> 
</body>
</html>
