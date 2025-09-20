<?php
    include"header.php";
    $date = '';
     if(isset($_GET['date'])){
        $date = $_GET['date'];
    }

?>
<!DOCTYPE html>
<html>
<body>
    <link rel="stylesheet" href="assets/css/main.css?version=1602139413">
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
    /*padding: 21px;*/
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
    
    .pageHeader .pageHeading .subHeading .download {
    float: right;
    color: #000000;
    text-align: center;
    font-size: 12px;
    background: #C8C8BC;
    border: 1px solid #C8C8BC;
    border-radius: 5px;
    padding: 1px 3px;
    }

    .contentTable{
    width: 100%;
    margin-top: 20px;
    font-family: "Times New Roman",serif;
    clear: both;
    border-collapse: collapse;
        }
    .raceHeading{
        border-right: 1px solid #bcbec0;
    }

    .raceNo{
        border-right: 1px solid #bcbec0;
    }
    .darkGrey{
    font-size: 14px;
    color: black;
    text-align: center;
    font-weight: bold;
    }

    .tr{
        margin-bottom: 10px;
    }
    .download{
         float: right;
        color: #000000;
        text-align: center;
        font-size: 12px;
        background: #C8C8BC;
        border: 1px solid #C8C8BC;
        border-radius: 5px;
        padding: 1px 3px;
    }
    #leftArea .raceHeading { border: 0; margin:0; }
    #leftArea .raceHeading th { border: 0; }
    #leftArea .raceHeading th.raceNo { border-right: 1px solid #bcbec0; }
    tr:last-child td:first-child {
         border-radius: unset !important;
    }
    tr:last-child td:last-child {
        border-radius: unset !important;
    }
   
    tbody>tr>th{
        text-align: left !important;
   }
   td{
        text-align: left !important;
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
        margin-top: 25px;
    }
   

    </style>     
    <div class="container-fluid">
        <div class="row">
            <div class="text-center">
                <div class="hclass">
                    <h1><b>Acceptance</b></h1>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="container">
        <div style="overflow-x:auto;">
            <?php
                                        $date = date('Y-m-d');
                                        if(isset($_GET['date'])) {
                                            $date = date('Y-m-d', strtotime($_GET['date']));
                                        }
                                            
                                        include "../run_races/Acceptance_".$date.".html" ?>
        </div>
</div>
<?php 
    include"footer.php";
?>  
</body>
</html>