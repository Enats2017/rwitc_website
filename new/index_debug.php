<?php

    include"config.php";
    include"header.php";
    $erp_pre_race_data = mysqli_query($conn,"SELECT racedate FROM `erp_pre_race` GROUP BY racedate  ORDER BY racedate DESC LIMIT 4");
    $erp_pre_race = array();
    while ($prevalue = mysqli_fetch_assoc($erp_pre_race_data)){
        $erp_pre_race[] = $prevalue;
    }
    $erp_post_race_data = mysqli_query($conn,"SELECT racedate FROM erp_post_race GROUP BY racedate  ORDER BY racedate DESC LIMIT 4");
    $erp_post_race = array();
    while ($postvalue = mysqli_fetch_assoc($erp_post_race_data)){
        $erp_post_race[] = $postvalue;
    }
    $tricker_datass = mysqli_query($conn,"SELECT * FROM tickers WHERE `published` = 'Y' ORDER BY `sort_order` ");
    $tricker_data = array();
    while($trickvalue = mysqli_fetch_assoc($tricker_datass)){
        $tricker_data[] = $trickvalue;
    }
    $articles_datass = mysqli_query($conn,"SELECT id,title,UNIX_TIMESTAMP(created) as created,body,published,new  FROM articles WHERE published='Y' ORDER BY created DESC LIMIT 4");
    $articles_data = array();
    while($articlesvalue = mysqli_fetch_assoc($articles_datass)){
        $articles_data[] = $articlesvalue;
    }
    $trackworkList = mysqli_query($conn,"SELECT id,trackwork_date,trackwork,published FROM trackwork WHERE published='Y' ORDER BY trackwork_date DESC"); 
    $trackdata = array();
    while ($trackvalue = mysqli_fetch_assoc($trackworkList)){
        $trackdata[] = $trackvalue;
    }
    $linkbox1 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `value` FROM `config` WHERE `id` = '2' "));

    $sponserList = mysqli_query($conn,"SELECT * FROM sponsoroftheday WHERE 1=1 ORDER BY `sort_order`"); 
    $sponser = array();
    while ($sponservalue = mysqli_fetch_assoc($sponserList)){
        $sponser[] = $sponservalue;
    }

    $myDate = date("Y-m-d");

    $bannerList = mysqli_query($conn,"SELECT * FROM banner WHERE 1=1 ORDER BY `sort_order`"); 
    $banner = array();
    // if ($bannerList->num_rows > 0) {
      // output data of each row
      while($row = $bannerList->fetch_assoc()) {
        // echo "<pre>";print_r($row);
        if ($row['title'] == 1) {
            $active = 'active';
        } else {
            $active = '';
        }

        $banner[] = array(
            'id' => $row['id'],
            'banner_id' => $row['banner_id'],
            'active' => $active,
            'title' => $row['title'],
            'source' => $row['source'],
        );
      }//exit;
    // }
      
    $sponsorList = mysqli_query($conn,"SELECT * FROM sponsor ORDER BY `sort_order` ASC"); 
    $sponsor = array();
    if ($sponsorList->num_rows > 0) {
      // output data of each row
      while($row = $sponsorList->fetch_assoc()) {
        $sponsor[] = array(
            'id' => $row['id'],
            'link' => $row['link'],
            'title' => $row['title'],
            'source' => $row['source'],
        );
      }
    }
     echo"<pre>";print_r($banner);exit();

    $sql = "SELECT `value` from `config` where `id` = '2' ";
    $res = mysqli_query($conn,$sql);
    $data = mysqli_fetch_assoc($res);

?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<style type="text/css">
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
   
    span, a, a:hover {
    text-decoration: none;
    color: inherit;
    }
   
    .item {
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
    height: auto;
    }
    .itemflex {
    background: #388e3c;
    text-align: center;
    padding: 0px 0px; 
    border-radius: 30px;
    -webkit-box-shadow: 0 0px 0px rgb(0 0 0 / 0%);
    box-shadow: 0 0px 0px rgb(0 0 0 / 0%);
    border: 0px solid rgba(0, 0, 0, 0.07);
    /* margin-bottom: 31px; */
    -webkit-transition: all .5s ease 0;
    transition: all .5s ease 0;
    transition: all 0.5s ease 0s;
    width: 100%;
    height: auto;
    }
    
    /*///////////slider///////////////////////////*/
    .carousel-bg .carousel-inner .item {
        background-size: 1544px;
        background-position: center;
        min-height: 508px;
    } 
    .carousel-bg .carousel-inner .itemflex {
        background-size: 1544px;
        background-position: center;
        min-height: 508px;
    }
    .carousel-control.left {
    background-image: -webkit-linear-gradient(left, rgb(0 0 0 / 0%) 0%, rgba(0, 0, 0, .0001) 100%)!important;
    }

    .carousel-control.right {
    background-image: -webkit-linear-gradient(left, rgb(0 0 0 / 0%) 0%, rgba(0, 0, 0, .0001) 100%) !important;
    }

    .imgradius{
    border-radius: 0px;
    } 
    .btnopacity{
    /*opacity: -19.5 !important;*/
    margin-top: 11%;
    height: 42%;
    /*margin-top: 10%;*/
    }  
    
    @media (min-width: 320px) {
    .carousel-bg .carousel-inner .item {
    background-size: cover;
    min-height: 276px;
    } 
    .carousel-bg .carousel-inner .itemflex {
    background-size: 564px;
    min-height: auto !important;
    }  
    .carousel-indicators {
    margin-bottom: 27px;
    }
    }
    @media (min-width: 768px) {
    .carousel-bg .carousel-inner .item {
        /*margin-top: 30px;*/
    background-size: cover !important;
    /*background-size: 1544px;*/
    background-position: top;
        min-height: 460px  !important;
    }

   
    .carousel-bg .carousel-inner .itemflex {
    background-size: cover !important;
    background-position: center;
    min-height: auto !important;
    }
    }
    @media (min-width: 2560px) {
    .carousel-bg .carousel-inner .item {
    background-size: cover !important;
    background-position: center;
    min-height: 738px !important;
    } 
    .carousel-bg .carousel-inner .itemflex {
    background-size: cover !important;
    background-position: center;
    height:auto !important;
    }
    }
    /*////////////////////////////////////////////////*/
    .h1class {
    font-size: 41px;
    text-shadow: 0px 11px 4px #08080830;
    }
    /*=================================RWITC RESPONSIVE===================================*/
    @media (min-width: 320px) and (max-width: 778px){
         .jack_img {
    cursor: pointer;
    width: 100% !important;
    border-radius: 30px;
    /* filter: invert(2%) brightness(60%); */
}
    .h1class{
    font-size: 16px;
    padding: 16px;
    }
    .aside1 {
    text-align: center;
    color: #3c763d;
    font-weight: 500;
    font-size: 16px;
    }
    .aside2 {
    text-align: center;
    color: #3c763d;
    font-weight: bold;
    font-size: 19px;
    }
    .aside3 {
    box-shadow: rgb(0 0 0 / 40%) 0px 2px 4px, rgb(0 0 0 / 30%) 0px 7px 13px -3px, rgb(0 0 0 / 20%) 0px -3px 0px inset;
    color: #ffffff;
    font-weight: 400;
    font-size: 13px;
    background-color: #3c763d;
    padding: 8px;
    width: auto;
    border-radius: 26px;
    text-align: center; 
    }
    .racecard-body {
    color: #fff;
    position: absolute;
    bottom: -43px;
    padding: 13px;
    }   
    .racecard {
    font-weight: bolder;
    font-size: 18px;
    color: white;
    }
    .racecard1 {
    font-size: 11px;
    }
    .racecard2 {
    display: flex;
    flex-direction: column-reverse;
    align-items: center;
    }
    .img2 {
        position: relative;
        bottom: 176px;
        width: 33px;
        border-radius: 19px;
    }
    .circleimg {
    margin-bottom: 30px;
    margin-top: 7%;
    width: 76%;
    height: 231px !important;
    border-radius: 50%;
    box-shadow: 8px 2px #003003;
    }
    .p1 {
    line-height: 30px;
    font-size: 20px !important;
    font-weight: bold;
    margin-top: 11px;
    }
    .p2 {
    line-height: 30px;
    font-size: 14px !important;
    color: #8a8a8a;
    }
    .sm6{
    text-align: center;
    }
    .deask {
        text-decoration-line: underline;
    width: 100% !important;
    color: #ffffff;
    font-weight: 400;
    font-size: 11px;
    background-color: #3c763d;
    padding: 11px;
    border-radius: 25px;
    text-align: center;
    }
    .btnopacity {
        margin-top: 41%;
        height: 35%;
    }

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
    padding: 17px;
    }
    .logot{
    display: none;
    }
    .prace{
    font-size: 18px;
    font-weight: 700;
    color: #ffffff;
    text-align: center;
    background-color: #11a14e;
    padding: 12px;
    border-radius: 36px;
    width: 100%;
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
    }
    
    .holder::-webkit-scrollbar {
    display: none;
    }
    /* Hide the images by default */
    .slides {
    display: none;
    }
    .slides img {
    width: 100%;
    }
    /* Hide the images by default */
    .slidesflex {
    display: none;
    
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


    .unset {
        text-align: unset !important;
        padding: unset !important;
        box-shadow: unset !important;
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
   
    /*////////////////////css by ashik////////////////////////*/
    a {
    text-decoration: none;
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
    .circleimg{ 
    width: 63%;
    height: 353px;
    border-radius: 50%; 
    box-shadow: 12px 2px #003003; 
    }
    .p2{
    line-height: 30px;
    font-size: 16px;
    color: #8a8a8a;
    }
    .p1{
    margin-top: 10px;
    line-height: 30px;
    font-size: 25px;
    font-weight: bold;
    }

    .p99{
    line-height: 30px;
    font-size: 25px;
    font-weight: bold;
    }
    .rows {
    
    margin-bottom: 40px; 
    margin-top: 40px; 
    }
    .wrappera {
    text-align: center;
    background-color: #008A4F;
    margin-bottom: 30px; 
    border-radius: 25px;
    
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
    color: #ffffff;
    border: 1px solid;
    text-align: center;
    }
    tr:first-child td:first-child{
    border-top-left-radius: 20px;
    }
    tr:last-child td:first-child{
    border-bottom-left-radius: 20px;
    }
    tr:first-child td:last-child{
    border-top-right-radius: 20px;
    }
    tr:last-child td:last-child{
    border-bottom-right-radius: 20px;
    }
  
    .col-sm-6,.col-sm-10,.col-sm-9,{
    margin-bottom: 30px
    }
    .deask{
    text-decoration-line: underline;
    width: 25%;
    color: #ffffff;
    font-weight: 400;
    font-size: 15px;
    background-color: #3c763d;
    padding: 11px;
    border-radius: 25px;
    text-align: center;
    }
   
    .wrap{
    float: left !important; 
    white-space: nowrap !important;
    width:100% !important;
    margin: auto;
    }
    .img3{
    width: 60px;
    margin-right: 14px;
    margin-right: 14px;
    }
    .heitt{
    display: block-inline !important; 
    width: 100%; height: 124px !important; 
    overflow: hidden;
    }
    .asktd {
    padding: 6px;
    }
     .displayclass{
       display: flex;align-items: center;flex-wrap: wrap;
        }
    /*///////////////////////////*/
    /*media query*/
    @media only screen and (max-width: 425px){
    .play {
    padding: 8px;
    font-size: 10px;
    }
    .displayclass{
        display: block;align-items: center;flex-wrap: wrap;
        }
    }
    @media only screen and (min-width: 760px) and (max-width:768px ){
    .mar{
    width: 190px;
    }
    }
    @media only screen and (max-width: 320px){
    .img2 {
    bottom: 194px;
    width: 33px;
    left: 101px;
    }
    .heit {
    height: 439px;
    }
    .asktd {
    padding: 10px;
    }
    .circleimg{
    margin-bottom: 30px;
    width: 76%;
    height: 229px;
    border-radius: 50%;
    box-shadow: 8px 2px #003003;
    }
    .headpkg {
    margin-left: 10px;
    font-size: 20px;
    }
    .imgbanner {
    bottom: 357px;
    left: 234px;
    width: 37px;
    }
    .card-body p{
    padding-right: 10px;
    padding-left: 10px;
    }
    .imgpkj {
    width: 13%;
    }
    .wrap{
    float: left; 
    width:100%;
    }
    .wrap {
    white-space:normal !important;
    }
    .img3 {
    width: 38px;
    margin-bottom: 10px;
    margin-right: 14px;
    margin-right: 14px;
    }
    .heitt {
    display: block-inline !important;
    width: 100%;
    height: 200px !important;
    overflow: hidden;
    }
    }
    @media only screen and (min-width: 340px) and (max-width: 375px){
    .img2 {
    bottom: 208px;
    width: 33px;
    left: 112px;
    }
   
    .circleimg{
    margin-bottom: 30px;
    }  
    .headpkg {
    margin-left: 10px;
    font-size: 20px;
    } 
    .imgbanner {
    bottom: 171px;
    left: 279px;
    width: 37px;
    }
    .card-body p{
    padding-right: 10px;
    padding-left: 10px;
    }
    .imgpkj {
    width: 13%;
    }
    .wrap{
    float: left; 
    width:100%;
    }
    .wrap {
    white-space:normal !important;
    }
    .img3 {
    width: 38px;
    margin-bottom: 10px;
    margin-right: 14px;
    margin-right: 14px;
    }
    .heitt {
    display: block-inline !important;
    width: 100%;
    height: 200px !important;
    overflow: hidden;
    } 
    .font11 {
    font-weight: 500 !important;
    font-size: 19px !important;
    line-height: 31px !important;
    }
    .fon {
    text-align: center !important;
    font-size: 13px !important;
    }
    .btn1 {
    width: 140px !important;
    margin: auto !important;
    background-color: #008000 !important;
    height: 41px !important;
    border-radius: 40px !important;
    font-size: 12px !important;
    vertical-align: middle !important;
    }
    }
    @media only screen and (min-width: 390px) and (max-width: 425px){
    .img2 {
    bottom: 248px;
    width: 33px;
    left: 133px;
    }
    
    .circleimg{
    margin-bottom: 30px;
    width: 76%;
    height: 231px;
    border-radius: 50%;
    box-shadow: 8px 2px #003003;
    } 
    .headpkg {
    margin-left: 10px;
    font-size: 20px;
    } 
    .imgbanner {
    bottom: 204px;
    left: 320px;
    width: 37px;
    }
    .card-body p{
    padding-right: 10px;
    padding-left: 10px;
    }
    .imgpkj {
    width: 13%;
    }
    .wrap{
    float: left; 
    width:100%;
    }
    .wrap {
    white-space:normal !important;
    }
    .img3 {
    width: 46px;
    margin-bottom: 10px;
    margin-right: 14px;
    margin-right: 14px;
    }
    .heitt {
    display: block-inline !important;
    width: 100%;
    height: 200px !important;
    overflow: hidden;
    } 
    }
    @media only screen and (min-width: 440px) and (max-width: 768px){
    .aside3 {
    box-shadow: rgb(0 0 0 / 40%) 0px 2px 4px, rgb(0 0 0 / 30%) 0px 7px 13px -3px, rgb(0 0 0 / 20%) 0px -3px 0px inset;
    color: #ffffff;
    font-weight: 400;
    font-size: 23px;
    background-color: #3c763d;
    padding: 18px;
    width: auto;
    border-radius: 26px;
    text-align: center;
    }
    .aside2 {
    text-align: center;
    color: #3c763d;
    font-weight: bold;
    font-size: 35px;
    }
    .aside1 {
    text-align: center;
    color: #3c763d;
    font-weight: 500;
    font-size: 25px;
    }
    .img2 {
    bottom: 211px;
    width: 33px;
    left: 115px;
    }
    .heit {
    height: auto;
    }
    .asktd{
    padding: 10px;
    }
    .wrappera {
    margin: auto;
    }
    .circleimg {
    margin-bottom: 50px;
    margin-top: 25px;
    }
    .headpkg {
    margin-left: 10px;
    font-size: 20px;
    } 
    .imgbanner {
    bottom: 177px;
    left: 287px;
    width: 37px;
    }
    .card-body p{
    padding-right: 10px;
    padding-left: 10px;
    }
    .imgpkj {
    width: 13%;
    }
    .wrap{
    float: left; 
    width:100%;
    }
    .wrap {
    white-space:normal !important;
    }
    .img3 {
    width: 82px;
    margin-bottom: 10px;
    margin-right: 14px;
    margin-right: 14px;
    }
    .heitt {
    display: block-inline !important;
    width: 100%;
    height: 200px !important;
    overflow: hidden;
    } 
    }
    @media only screen and (min-width: 790px) and (max-width: 1024px){
    .racecard {
    font-weight: bolder;
    font-size: 13px;
    color: white;
    }
   
    .headpkg {
    margin-left: 10px;
    font-size: 30px;
    } 
    .img2{
    bottom: 238px;
    left: 373px;
    width: 43px;
    }
    .imgbanner {
    bottom: 238px;
    left: 373px;
    width: 43px;
    }
    .card-body p{
    padding-right: 10px;
    padding-left: 10px;
    }
    .imgpkj {
    width: 13%;
    }
    .wrap{
    float: left; 
    width:100%;
    }
    .wrap {
    white-space:normal !important;
    }
    .img3 {
    width: 100px;
    margin-bottom: 10px;
    margin-right: 14px;
    margin-right: 14px;
    }
    .heitt {
    display: block-inline !important;
    width: 100%;
    height: 200px !important;
    overflow: hidden;
    }
    .heitt {
    width: 100%;
    height: 268px !important;
    }
    }
    @media only screen and (min-width: 1069px) and (max-width: 1440px){
    .img2 {
    bottom: 316px;
    width: 49px;
    border-radius: 19px;
    }
    }
    @media only screen and (min-width: 420px) and (max-width: 776px){
    .img2 {
    bottom: 222px;
    width: 27px;
    }
    }
    @media only screen and (min-width: 779px) and (max-width: 1024px){
    .img2 {
    bottom: 377px;
    width: 27px;
    }
    .racecard2 {
    display: none;
    flex-direction: column-reverse;
    align-items: flex-end;
    }
    }

    .rel{
        position: absolute ;
        bottom: 25%;
        color:white;
    }
    .font11{
        font-weight: 500;
        font-size: 38px;
        line-height: 49px;
    }
    .btn1{
    width: 215px;
    margin: auto;
    background-color: #008000;
    height: 58px;
    border-radius: 40px;
    font-size: 20px;
    vertical-align: middle !important;
    }
    .btn1:hover{
        color:white;
    }

    .fon{
        text-align: center; 
        font-size: 32px;
    }
    
    .img_icon{
        width: 60px;
    }
   
    /*///////////////////////////*/
     @media (min-width : 250px) and (max-width : 320px) {
        .font11 {
            font-weight: 500 !important;
            font-size: 16px !important;
            line-height: 31px !important;
        }
        .fon {
            text-align: center !important;
            font-size: 13px !important;
        }
        .btn1 {
            padding: 7px;
            width: 50% !important;
            margin: auto !important;
            background-color: #008000 !important;
            height: 41px !important;
            border-radius: 40px !important;
            font-size: 12px !important;
            vertical-align: middle !important;
        }
       
           
    }
    @media (min-width : 325px) and (max-width : 430px){
        .font11 {
            font-weight: 500 !important;
            font-size: 19px !important;
            line-height: 31px !important;
        }
        .fon {
            text-align: center !important;
            font-size: 13px !important;
        }
        .btn1 {
            width: 140px !important;
            margin: auto !important;
            background-color: #008000 !important;
            height: 41px !important;
            border-radius: 40px !important;
            font-size: 12px !important;
            vertical-align: middle !important;
        }
        
            
    }

    .spimg {
        width: auto !important;
        height: unset !important;
        margin-left:unset !important;
        margin-bottom: -6%;
        border-radius: 10px;
    }

    .marquee {
  position: relative;
  width: 100vw;
  max-width: 100%;
  height: 200px;
  /*overflow-x: hidden;*/
  padding: 30px
}
.marquee img{
    height: 110px;
    width: 130px;
}
.track {
  position: absolute;
  white-space: nowrap;
  will-change: transform;
  animation: marquee 15s linear infinite;
}

@keyframes marquee {
  from { transform: translateX(0); }
  to { transform: translateX(-100%); }
}

@media (min-width: 320px) and (max-width: 480px) {
    @keyframes marquee {
        from { transform: translateX(0); }
        to { transform: translateX(-100%); }
    }
}

@media (min-width: 481px) and (max-width: 2560px) {
    @keyframes marquee {
        from { transform: translateX(0); }
        to { transform: translateX(-52%); }
    }
}

   
.jack_img {
    cursor: pointer;
    width: 35%;
    border-radius: 30px;
    /* filter: invert(2%) brightness(60%); */
}

</style>
    <div class="container-fluid" style="">
        <div class="row">
            <div id="carousel-example-generic" class="carousel-bg carousel slide" data-ride="carousel" style="position: relative;">
                <div class="carousel-inner" role="listbox"  data-interval="false" >
                    <?php foreach ($banner as $key => $bvalue) { ?>
                        <div class="item imgradius <?php echo $bvalue['active'] ?>" style="background-image: url(https://rwitc.com/images/<?php echo $bvalue['source'] ?>);filter: brightness(90%);">
                        </div>
                    <?php } ?>
                   
                    <div class="col- col-xm-12 col-sm-12 col-lg-12 col-lg-12 mx-auto rel" style="display:none">
                        <h1 class="font11">WATCH AND BET ON LIVE RACING <br>ACTION FROM YOUR HOME</h1>
                        <h4 class="fon">ONLY ON</h4>
                       <span data-tooltip-content="play.rwitc.com" class=" btn1 btn livebtn with-tooltip " style="text-transform: lowercase;height:auto !important;padding: 15px; color: white!important; "> <a class="text-center" style="text-decoration: none !important;display:inline-flex; !important;"  href="https://play.rwitc.com/">play.rwitc.com</a> </span>
                    </div>
                </div>
            </div>
            <!-- Controls -->
            <a class="left carousel-control btnopacity" href="#carousel-example-generic" role="button" data-slide="prev">
            <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
            </a>
            <a class="right carousel-control btnopacity" href="#carousel-example-generic" role="button" data-slide="next">
            <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
    <!-- </section> -->
    <div class="container-fluid">
        <div class="row">
            <?php if(isset($data['value']) && $data['value'] == 'Y'){ ?>
                <div class="col-sm-2" style="display:none"></div>
            <?php }else{?>
                <div class="col-sm-2">&nbsp;</div>
            <?php }?>

            <div class="col-sm-4">
                <a href="https://rwitc.com/news.php">
                    <img class="pimg" src="img/107th.png">
                </a>
            </div>
            <div class="col-sm-4">
                <a href="https://play.rwitc.com/">
                    <img class="pimg" src="img/playrwitc4.png">
                </a>
            </div>

            <?php if(isset($data['value']) && $data['value'] == 'Y'){ ?>
             <div class="col-sm-4">
                <a href="erp_raceresult.php?date=<?php echo date('Y-m-d', strtotime($myDate)); ?>">
                    <img class="pimg" src="/new/img/2banner.jpeg">
                </a>
            </div>
            <?php }else{?>
               <div class="col-sm-4" style="display:none">
                     <a href="erp_raceresult.php?date=<?php echo date('Y-m-d', strtotime($myDate)); ?>">
                        <img class="pimg" src="/new/img/2banner.jpeg">
                    </a>
                </div>
            <?php }?>

            <?php if(isset($data['value']) && $data['value'] == 'Y'){ ?>
                <div class="col-sm-2" style="display:none"></div>
            <?php }else{?>
                <div class="col-sm-2">&nbsp;</div>
            <?php }?>
        </div>
    </div>

    <div class="col-md-12" style="background-color: #217A47; margin-bottom: 30px;margin-top: 40px;">
        <div class="container" style="margin-bottom: 30px;margin-top: 40px;">
            <div class="row">
                <div class="col-sm-4">
                    <div class='wrappera' >
                        <table>
                            <tr>
                                <td class="asktd" colspan="5" style="font-weight: bold;font-size: 17px;">Pre-Race</td>
                            </tr>
                            <tr>
                                <th class="" ></th>
                                <?php foreach ($erp_pre_race as $evalue){ ?>
                                    <th class="asktd" ><?php echo date("d/m",strtotime($evalue['racedate'])); ?></th>
                                <?php } ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Handicaps</td>
                                <?php 
                                    foreach ($erp_pre_race as $evalue)   {
                                      $racedate_pass = $evalue['racedate'];
                                       if(strtotime($evalue['racedate']) <= 1664064000){
                                             echo "<td class='asktd'><a href='erp_handcaps.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } else if(file_exists("../run_races/Handicaps_".$evalue['racedate'].".html")) {
                                            echo "<td class='asktd'><a href='erp_handcaps.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } else {
                                            echo "<td class='asktd'>&nbsp;</td>";
                                        } 
                                    } 
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Acceptances</td>
                                <?php
                                    foreach($erp_pre_race as $evalue) {
                                      $racedate_pass = $evalue['racedate'];
                                        if(strtotime($evalue['racedate']) <= 1664064000){
                                             echo "<td class='asktd'><a  href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } elseif(file_exists("../run_races/Acceptance_".$evalue['racedate'].".html")) {
                                                echo "<td class='asktd'><a  href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } else {
                                            echo "<td class='asktd'>&nbsp;</td>";
                                        }
                                    }
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Declarations</td>
                                <?php
                                    foreach($erp_pre_race as $evalue) {
                                        if(strtotime($evalue['racedate']) <= 1664064000){
                                              echo "<td class='asktd'><a  href='erp_declarations.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } elseif(file_exists("../run_races/Declarations_".$evalue['racedate'].".html")) {
                                            echo "<td class='asktd'><a  href='erp_declarations.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } else {
                                            echo "<td class='asktd'>&nbsp;</td>";
                                        }
                                    }
                                ?>
                            </tr>
                            <tr id="top_stories_custome">
                                <td class="asktd" >Race Card</td>
                                <?php
                                    foreach($erp_pre_race as $evalue) {
                                        if(strtotime($evalue['racedate']) <= 1664064000){
                                              echo "<td class='asktd'><a  href='erp_racecard.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } elseif(file_exists("../run_races/Race_Card_".$evalue['racedate'].".html")) {
                                            echo "<td class='asktd'><a  href='erp_racecard.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } else {
                                            echo "<td class='asktd'>&nbsp;</td>";
                                        }
                                    }
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" colspan="5" style="">&nbsp;</td>
                            </tr>
                            <tr>
                                <td class="asktd" colspan="5" style="text-align: right;font-style: italic;"><a style='display: inline-block;text-decoration: underline;' href="archives.php">View Archives</a></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-sm-4" >
                    <div class='wrappera'>
                        <table>
                            <tr>
                                <td class="asktd" colspan="5" style="font-weight: bold;font-size: 17px;">Post-Race</td>
                            </tr>
                            <tr>
                                <th></th>
                                <?php foreach ($erp_post_race as $ekey => $evalue) { ?>
                                    <th class="asktd" ><?php echo date("d/m",strtotime($evalue['racedate'])); ?></th>
                                <?php } ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Race Results</td>
                                <?php 
                                    foreach ($erp_post_race as $evalue)   {
                                        if (strtotime($evalue['racedate']) >= 1411344000) {
                                            //if(date('Y-m-d') == $evalue['racedate'] && $linkbox1['value'] == 'Y'){
                                                //echo "<td class='asktd'><a href='liveresults.php'><i class='fas fa-circle'></i></a></td>";

                                            //} else {
                                               if(file_exists("../run_races/Race_results_".$evalue['racedate'].".html")) {
                                                    echo "<td class='asktd'><a href='erp_raceresult.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                                } else {
                                                    echo "<td class='asktd'>&nbsp;</td>";
                                                }

                                            //}
                                        }
                                    } 
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Rating Change</td>
                                <?php 
                                    foreach ($erp_post_race as $evalue)   {
                                        if(file_exists("../run_races/Rating_change_".$evalue['racedate'].".html")) {
                                            echo "<td class='asktd'><a  href='erp_ratingchange.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } else {
                                            echo "<td class='asktd'>&nbsp;</td>";
                                        }
                                    } 
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Raceday Report</td>
                                <?php 
                                    foreach ($erp_post_race as $evalue)   {
                                        $race_day_report = mysqli_fetch_assoc(mysqli_query($conn,"SELECT DISTINCT racedate FROM raceday_report WHERE racedate='".$evalue['racedate']."' "));
                                       //if(file_exists("run_races/raceDayReport_".$evalue['racedate'].".html")) {
                                        if (strtotime($evalue['racedate']) >= 1411344000) {
                                            if(empty($race_day_report)){
                                               echo "<td class='asktd'>&nbsp;</td>";
                                            }elseif ($evalue['racedate'] == $race_day_report['racedate']) {
                                                echo "<td class='asktd'><a  href='raceDayReport.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }
                                        }
                                    } 
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Photos</td>
                                <?php 
                                    foreach ($erp_post_race as $evalue)   {
                                        $image = mysqli_fetch_assoc(mysqli_query($conn,"SELECT DISTINCT d.RACEDATE FROM gallery d WHERE d.RACEDATE='".$evalue['racedate']."' AND sponsor_id='1'"));
                                        if(empty($image)){
                                            $image['RACEDATE'] = '';
                                        }
                                        if ($evalue['racedate'] == $image['RACEDATE']) {
                                            echo "<td class='asktd'><a  href='photoGallery.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                        } else {
                                            echo "<td class='asktd'>&nbsp;</td>";
                                        }
                                    }
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Videos</td>
                                <?php 
                                    foreach ($erp_post_race as $evalue)   {
                                        $video = mysqli_fetch_assoc(mysqli_query($conn,"SELECT chan,cat FROM videos WHERE racedate='".$evalue['racedate']."'"));
                                        if (strtotime($evalue['racedate']) < strtotime('2015-07-23')) {
                                            echo "<td class='asktd'><a href='http://mumbairaces.com/index.php?chan=".$video['chan']."&cat=".$video['cat']."'><i class='fas fa-circle'></i></a></td>";
                                        } else {
                                            echo "<td><a href=\"http://rwitcraces.com/RaceArchives.aspx?d=".date("dmY",strtotime($evalue['racedate']))."\"><i class='fas fa-circle'></i></a></td>";
                                        }
                                    }
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" colspan="5" style="text-align: right;font-style: italic;"><a style='display: inline-block;text-decoration: underline;' href="archives.php">View Archives</a></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class='wrappera'>
                        <table>
                            <tr>
                                <td class="asktd" colspan="3" style="font-weight: bold;font-size: 17px;">Track Work</td>
                            </tr>
                            <tr>
                                <?php
                                    for ($i=0;$i<18;$i+=3) {

                                        echo "<tr>";

                                        if ($trackdata[$i]['id']) {

                                            echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i]['id']}'>".date("d M",strtotime($trackdata[$i]['trackwork_date']))."</a></td>";

                                        } else {

                                            echo "<td class='asktd'>&nbsp;</td>";

                                        }if ($trackdata[$i+1]['id']) {

                                            echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i+1]['id']}'>".date("d M",strtotime($trackdata[$i+1]['trackwork_date']))."</a></td>";

                                        } else {

                                            echo "<td class='asktd'>&nbsp;</td>";

                                        }if ($trackdata[$i+2]['id']) {

                                            echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i+2]['id']}'>".date("d M",strtotime($trackdata[$i+2]['trackwork_date']))."</a></td>";

                                        } else {

                                            echo "<td class='asktd'>&nbsp;</td>";

                                        }

                                        echo "</tr>";

                                    }

                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" colspan="3" style="text-align: right;font-style: italic;"><a style='display: inline-block;text-decoration: underline;' href="archives.php">View Archives</a></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


     <div class="container" style="display: none;">
        <div class="row">
            <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12 cardrc" style="text-align: center;">
                    <img src="img/jack1.jpeg"  class="jack_img">
            </div>
            
        </div>
    </div>
    <div class="container" >
        <hr>
        <div class="row" id="top_stories">
            <div class="col-sm-6">
                <p class="prace text-uppercase" style="text-align: center;width: unset !important;">Top Stories</p>
                <!-- <div class="p1">
                    <p>RWITC Ratings of 3 Year Old Horses As Of 25/4/2022</p>
                </div> -->
                <div id="carouselExampleControls" class="carousel slide"  style="position: relative;">
                    <div class="carousel-inner"  data-interval="false" style="text-align: center;">
                        <?php foreach($tricker_data as $bkey => $bvalue){ ?>
                            <?php if($bkey == '0'){ ?>
                                <div class="item unset active">
                                    <div class="p1">
                                        <p > <?php echo nl2br($bvalue['body']) ?></p>
                                    </div>
                                    <!-- <?php //echo ($bvalue['body']) ?> -->
                                </div>
                            <?php } else { ?>
                                <div class="item unset p1">
                                    <div class="p1">
                                        <p class="p1"> <?php echo nl2br($bvalue['body']) ?></p>
                                    </div>
                                    <!-- <?php //echo ($bvalue['body']) ?> -->
                                </div>
                            <?php  } ?>
                        <?php } ?>
                    </div>
                </div>
                <div style="text-align: center;">
                    <a href="#carouselExampleControls" class="previousa round" data-slide="prev" style="padding: 10px 18px 13px 17px;">&#8249;</a>
                    <a href="#carouselExampleControls" class="nexta round" data-slide="next" style="padding: 10px 18px 13px 17px;">&#8250;</a>
                </div>
            </div>
            <div class="col-sm-6" style="text-align: center;">
                <img class="circleimg" src="img/horse_race2.jpg" alt="">
            </div>
        </div>
        <hr>
       <div class="row" style="margin-top: 15px;">
            <div class="container">
                <div class="col-sm-6" style="text-align: center;">
                    <img class="circleimg" src="img/horse_race2.jpg" alt="">          
                </div>
                <div class="col-sm-6">
                    <div class="" style="text-align: center;">
                        <p class="prace text-uppercase" style="width: unset !important;">News Room</p>
                    </div>
                    <div style="max-width: 500px;margin: auto;border: 1px solid #80808029;">
                            <?php $name ='';$name1 =''; ?>
                            <?php foreach($articles_data as $skey => $avalue){  //echo "<pre>";print_r($avalue); ?>
                                <?php if($skey <= 3){ ?>
                                    <div class="item unset" style="text-align: center;">
                                        <div class="p99" style="text-align: center;">
                                            <?php $name = explode("By ", $avalue['title']);
                                             $name1 = trim($name[0],'-');
                                             ?>
                                            <a href="viewArticles.php?id=<?php echo $avalue['id'] ?>" style="font-size: 13px;">
                                                <?php echo $name1; ?>
                                                <?php if($skey == 0){ ?>
                                                    <span style="color: #11a14e;">- New</span>
                                                <?php }?>
                                                <?php if(isset($name[1])){ ?>    
                                                    <p style="font-size: 12px;"> <?php echo (' '."-By ".$name[1]) ?></p>
                                                <?php }?>
                                            </a>
                                        </div>
                                        <?php if($skey == 3){ ?>
                                            <a href="viewArticles_new.php" style="float: right;margin-right: 5px;text-decoration: underline;"><b>View More</b></a>
                                        <?php }?>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="container">
        <hr>
        <br>
        <div class="row"  style="margin-top: 27px;display:none;">
            <div class="col-sm-3">
            </div>
            <div class="col-sm-6" style="text-align: -webkit-center;">
                <p class="praceup"> UPCOMING RACE DAYS</p>
            </div>
            <div class="col-sm-3">
            </div>
        </div>
    </section>
     <section class="container">
                    <!-- slidesflex --> 
        <div class="col-md-6">
             <div class="row"  style="margin-top: 15px;">
                <div class="col-sm-12" style="text-align: -webkit-center;margin-bottom: 15px;">
                    <p class="prace mb_10 text-uppercase">sponsor Of the day </p>
                </div>     
            </div>
            <div class="carousel-inner " style="background-color: white;" >
                <div class="itemflex item active " >
                    <div id="carouselExampleControls" class="carousel slide"  style="position: relative;">
                        <div class="carousel-inner" id="carousel-slider"  data-interval="false" style="text-align: center;background-color: white;">
                            <?php foreach($sponser as $skey => $svalue){ 
                                $link = $svalue['link'];
                                $sponsorofthday = '<a href="'.$link.'"><img style="width: 70%;height:60%;margin-left:18%;" src="../images/sponsors/'.$svalue['source'].'" alt="'.$svalue['title'].'" title="'.$svalue['title'].'" /></a>';?>
                                <?php if($skey == '0'){ ?>
                                    <div class="item unset active">
                                       <div class="p1">
                                            <?php echo $sponsorofthday ?>
                                        </div>
                                    </div>
                                <?php } else { ?>
                                    <div class="item unset p1">
                                        <div class="p1">
                                            <?php echo $sponsorofthday ?>
                                        </div>
                                    </div>
                                <?php  } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
             </div>       
        </div> 
        <div class="col-md-6">
            <div class="row"  style="margin-top: 15px;">
               <div class="col-sm-12" style="text-align: -webkit-center;margin-bottom: 15px;">
                    <p class="prace mb_10 text-uppercase">hospitality partners </p>
                </div>   
            </div>
            <div class="carousel-inner"  style="background-color: white;">
                    <div class="itemflex item active " >
                        <div id="carouselExampleControls2" class="carousel slide"  style="position: relative;">
                            <div class="carousel-inner" id="carousel-slider2"  data-interval="false" style="text-align: center;background-color: white;">
                                <div class="item unset active">
                                    <div class="p1 " style="text-align: -webkit-center;">
                                            <img class="spimg" src="https://www.rwitc.com/images/conrad1.jpg" alt="" title="" />
                                    </div>
                                </div>
                                <div class="item unset p1">
                                    <div class="p1" style="text-align: -webkit-center;">
                                            <img class="spimg" src="https://www.rwitc.com/images/westin1.jpg" alt="" title="" />
                                    </div>
                                </div>
                                <div class="item unset p1">
                                    <div class="p1" style="text-align: -webkit-center;">
                                            <img class="spimg" src="https://www.rwitc.com/images/hotel1.jpg" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container" style="display: none">
        <hr>
        <div class="row"  style="margin-top: 15px;">
            <div class="col-sm-3">
            </div>
            <div class="col-sm-6" style="text-align: -webkit-center;margin-bottom: 15px;">
                <p class="prace mb_10">OTHER FACILITIES</p>
            </div>
            <div class="col-sm-3">
            </div>
        </div>
        
    </section>
    </div>
    </div>
    <!-- /////////////////////////////////code by pankaj//////////////////////////////////////// --> 
    <div class="container">
        <div class="row ">
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <a  href="performanceProfile.php" >
                    <img src="img/body_image/image_card_1.jpg"  class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Perfomance Profile of Horses</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <a  href="horsesInTraining.php" >
                    <img src="img/body_image/image_card_2.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Trainerwise Horses In Training</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">
                <a  href="horseRatings.php" >
                    <img src="img/body_image/image_card_3.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Rating of all Horses</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">
                <a  href="http://tinyurl.com/rwitcportal" >
                    <img src="img/body_image/image_card_4.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Webportal For Owners / Trainers</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <a  href="dividends.php">
                    <img src="img/body_image/image_card_5.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Tote Dividends</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>    
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <a  href="https://www.rwitcraces.com/RaceArchives.aspx">
                    <img src="img/body_image/image_card_6.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Video Archives</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>    
            </div>

            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <a  href="moneyLeaders.php">
                    <img src="img/body_image/image_card_7.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Money Leaders</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>    
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <a  href="calendar.php">
                    <img src="img/body_image/image_card_8.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Racing Fixtures</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>    
            </div>

            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <a  href="sweepstakes.php">
                    <img src="img/body_image/image_card_9.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Entries For Sweepstake Races</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>    
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <a  href="http://www.indianstudbook.com" >
                    <img src="img/body_image/image_card_10.jpg" class="imagecard">
                    <div class="racecard-body">
                        <img src="img/rwitc_logo_white.png" class="img_icon">
                        <p class="racecard">Indian Stud Book</p>
                        <div class="racecard2">
                                <p style="text-decoration-line: underline;"> View Details</p>
                        </div>
                    </div>
                </a>    
            </div>
            
           
        </div>
        <hr>
        <div class="row" style="margin-top: 27px;">
            <div class="col-sm-3"> </div>
            <div class="col-sm-6" style="text-align: -webkit-center;" >
                <p class="prace">SPONSORS</p>
            </div>
            <div class="col-sm-3"></div>
        </div>
        
        <div class="marquee" onmouseover="this.stop();" onmouseout="this.start();">
          <div class="track">
                <?php foreach ($sponsor as $key => $spvalue) { ?>
                    <img src="https://rwitc.com/images/sponsors/<?php echo $spvalue['source'] ?>" alt="<?php echo $spvalue['title'] ?>" title="<?php echo $spvalue['title'] ?>"   class="img3" />
                <?php } ?>
                   
          </div>
        </div>
    </div>
    <?php include"footer.php"; ?>   
    <script src="assets/js/jquery.min.js"></script>  
    <script src="assets/js/bootstrap.js"></script>
    <script type="text/javascript" src="assets/js/slick.js"></script>
    <script type="text/javascript" src="assets/js/waypoints.js"></script>
    <script type="text/javascript" src="assets/js/jquery.counterup.js"></script>  
    <script type="text/javascript" src="assets/js/jquery.mixitup.js"></script>
    <script type="text/javascript" src="assets/js/jquery.fancybox.pack.js"></script>
    <script src="assets/js/custom.js"></script> 
<script type="text/javascript">
    $( document ).ready(function() {
        $('#myModal').modal('show');

        $("#carousel-slider").slick({
            arrows: false,
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            mobileFirst: true
        });
    });
    
    </script>

<script type="text/javascript">
    $( document ).ready(function() {
        $('#myModal').modal('show');

        $("#carousel-slider2").slick({
            arrows: false,
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            mobileFirst: true
        });
    });
    
    
</script>
<script type="text/javascript">
    const delay = 3000; //ms
    const slides = document.querySelector(".slides");
    const slidesCount = slides.childElementCount;
    const maxLeft = (slidesCount - 1) * 100 * -1;
    let current = 0;
    function changeSlide(next = true) {
    if (next) {
      current += current > maxLeft ? -100 : current * -1;
    } else {
      current = current < 0 ? current + 100 : maxLeft;
    }
    slides.style.left = current + "%";
    }
    let autoChange = setInterval(changeSlide, delay);
    const restart = function() {
    clearInterval(autoChange);
    autoChange = setInterval(changeSlide, delay);
    };
    // Controls
    document.querySelector(".next-slide").addEventListener("click", function() {
    changeSlide();
    restart();
    });
    document.querySelector(".prev-slide").addEventListener("click", function() {
    changeSlide(false);
    restart();
    });
</script>
<script type="text/javascript">
    const delay1 = 3000; //ms
    const slides1 = document.querySelector(".slidesflex");
    const slidesCountflex1 = slides1.childElementCount;
    const maxLeft1 = (slidesCountflex1 - 1) * 100 * -1;
    let current1 = 0;
    function changeSlidec(next1 = true) {
    if (next1) {
      current1 += current1 > maxLeft1 ? -100 : current1 * -1;
    } else {
      current1 = current1 < 0 ? current1 + 100 : maxLeft1;
    }
    slides1.style.left = current1 + "%";
    }
    let autoChange1 = setInterval(changeSlidec, delay1);
    const restart1 = function() {
    clearInterval1(autoChange);
    autoChange = setInterval(changeSlidec, delay1);
    };
    // Controls
    document.querySelector(".next-slide").addEventListener("click", function() {
    changeSlidec();
    restart1();
    });
    document.querySelector(".prev-slide").addEventListener("click", function() {
    changeSlidec(false);
    restart1();
    });
</script>