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

    $trackworkList = mysqli_query($conn,"SELECT id,trackwork_date,trackwork,published FROM trackwork WHERE published='Y' ORDER BY trackwork_date DESC"); 
    $trackdata = array();
    while ($trackvalue = mysqli_fetch_assoc($trackworkList)){
        $trackdata[] = $trackvalue;
    }
    $linkbox1 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT `value` FROM `config` WHERE `id` = '2' "));
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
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
    /*.simg{
    max-width: 78%;
    }*/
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
    height: auto;
    /*background: linear-gradient(188deg, #cff0ff 0%,#ffffff 100%);*/
    }
    .itemflex {
    background: #c6ffda;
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
    /*.item p{
    font-size:15px;
    line-height:26px;
    }*/
    /*  .item h6 {
    margin-bottom:20px;
    color:#2f2f2f;
    font-size: 16px;
    font-weight: 700;
    }
    */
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
    .carousel-bg .carousel-inner .item {
    /*background-size: cover;*/
    background-size: 1544px;
    background-position: center;
    min-height: 508px;
    } 
    .carousel-bg .carousel-inner .itemflex {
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
    .carousel-bg .carousel-inner .item {
    background-size: 564px;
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
    background-size: cover !important;
    /*background-size: 1544px;*/
    background-position: center;
    min-height: 750px  !important;
    }
    .carousel-bg .carousel-inner .itemflex {
    background-size: cover !important;
    /*background-size: 1544px;*/
    background-position: center;
    min-height: auto !important;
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
    .carousel-bg .carousel-inner .item {
    background-size: cover !important;
    /*background-size: 1544px;*/
    background-position: center;
    min-height: 738px !important;
    } 
    .carousel-bg .carousel-inner .itemflex {
    background-size: cover !important;
    /*background-size: 1544px;*/
    background-position: center;
    height:auto !important;
    }
    }
    /*////////////////////////////////////////////////*/
    .hclass {
    display: grid;
    justify-items:center;
    margin-left: 5%;
    color: #ffffff;
    position: absolute;
    bottom: 16%;
    text-align: center;
    /* width: 132rem;*/
    }
    .h1class {
    font-size: 41px;
    text-shadow: 0px 11px 4px #08080830;
    }
    /*=================================RWITC RESPONSIVE===================================*/
    @media (min-width: 320px) and (max-width: 778px){
    .img5 {
    width: 100%;
    border-radius: 25px 25px 25px 25px ! important;
    }
    .hclass{
    color: #ffffff;
    text-align: center;
    bottom: 55%;
    display: grid;
    justify-items:center;
    margin-left: 5%;
    color: #ffffff;
    position: absolute;
    bottom: 55%;
    text-align: center;
    /* width: 132rem;*/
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
    width: 76%;
    height: 231px !important;
    border-radius: 50%;
    box-shadow: 8px 2px #b50d17;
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
    width: 100% !important;
    color: #ffffff;
    font-weight: 400;
    font-size: 11px;
    background-color: #3c763d;
    padding: 11px;
    border-radius: 25px;
    text-align: center;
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
    .circleimg{ 
    width: 63%;
    height: 353px;
    border-radius: 50%; 
    box-shadow: 12px 2px #b50d17; 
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
    .rows {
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
    /*margin-left:8px;*/
    /*margin-right:8px;*/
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
    /* .col-md-4{
    padding-right:20px;
    }*/
    .col-sm-6,.col-sm-10,.col-sm-9,{
    margin-bottom: 30px
    }
    .deask{
    width: 25%;
    color: #ffffff;
    font-weight: 400;
    font-size: 15px;
    background-color: #3c763d;
    padding: 11px;
    border-radius: 25px;
    text-align: center;
    }
    .img5{
    width: 100%;
    border-radius: 25px 0px 0px 25px;
    }
    /* .heit{
    height: 424px;
    }*/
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
    padding: 10px;
    }
    /*///////////////////////////*/
    /*media query*/
    @media only screen and (max-width: 425px){
    .play {
    padding: 8px;
    font-size: 10px;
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
    box-shadow: 8px 2px #b50d17;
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
    /*.heit {
    height: 487px;
    }*/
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
    }
    @media only screen and (min-width: 390px) and (max-width: 425px){
    .img2 {
    bottom: 248px;
    width: 33px;
    left: 133px;
    }
    /*.heit {
    height: 480px;
    }*/
    .circleimg{
    margin-bottom: 30px;
    width: 76%;
    height: 231px;
    border-radius: 50%;
    box-shadow: 8px 2px #b50d17;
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
    /* .heit {
    height: 465px;
    }*/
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
    /*///////////////////////////*/
</style>

    <!-- <section class="container"> -->
    <div class="container-fluid">
        <div class="row">
            <div id="carousel-example-generic" class="carousel-bg carousel slide" data-ride="carousel" style="position: relative;">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                    <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
                    <li data-target="#carousel-example-generic" data-slide-to="1"></li>
                </ol>
                <!-- Wrapper for slides -->
                <div class="carousel-inner" role="listbox"   >
                    <div class="item active imgradius" style="background-image: url(img/horce_race.jpg);filter: invert(2%) brightness(60%);">
                    </div>
                    <div class="item imgradius" style="background-image: url(img/horse_race2.jpg);filter: invert(2%) brightness(60%);">                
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
            <div class="row" >
                <div class="hclass">
                    <div class="col-sm-7" >
                        <h1 class="h1class"><b>WATCH AND BET ON LIVE RACING ACTION FROM YOUR HOME</b></h1>
                    </div>
                    <div class="col-sm-3" >
                        <p class="mar">ONLY ON</p>
                    </div>
                    <div class="col-sm-2" >
                        <a href="#">
                            <p class="play">Play.Rwitc.Com</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- </section> -->
    <section class="container">
        <div class="row"  style="margin-top: 27px;">
            <div class="col-sm-3">
            </div>
            <div class="col-sm-6">
                <p class="prace"> UPCOMING RACE DAYS</p>
            </div>
            <div class="col-sm-3">
            </div>
        </div>
        <div class="row"  style="margin-bottom: 21px;">
            <div class="col-sm-2">
            </div>
            <div class="col-sm-8">
                <p style="text-align: center; line-height: 30px; font-size: 16px; color: #8a8a8a;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation</p>
            </div>
            <div class="col-sm-2">
            </div>
        </div>
    </section>
    <section class="container">
        <div class="container-fluid">
            <div class="row">
                <div id="carousel-example-generic-flex" class="carousel-bg carousel slide" data-ride="carousel" style="position: relative;">
                    <!-- slidesflex -->
                    <div class="carousel-inner heit" role="listbox"   >
                        <div class="itemflex item active " >
                            <div class="row" style="display: flex;align-items: center;flex-wrap: wrap;">
                                <div class="col-md-6">
                                    <img src="img/raceday.jpeg" alt="" class="img5">
                                </div>
                                <div class="col-md-6">
                                    <div style="padding: 15px;">
                                        <p class="aside1"> 26 Jul 2022</p>
                                        <p class="aside2">The Zavaray S. Poonawalla Indian Turf Invitation Cup Race day</p>
                                        <p  class="aside3" >View Details</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="itemflex item " >
                            <div class="row" style="display: flex;align-items: center;flex-wrap: wrap;">
                                <div class="col-md-6 ">
                                    <img src="img/raceday.jpeg" alt="" class="img5">
                                </div>
                                <div class="col-md-6">
                                    <div style="padding: 15px;">
                                        <p class="aside1"> 26 Jul 2022</p>
                                        <p class="aside2">The Zavaray S. Poonawalla Indian Turf Invitation Cup Race day</p>
                                        <p  class="aside3" >View Details</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="left carousel-control btnopacityh" style="background-image: -webkit-gradient(linear,left top,right top,from(rgb(0 0 0 / 0%)),to(rgba(0,0,0,.0001)));" href="#carousel-example-generic-flex" role="button" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left" class="leftgly"  aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                    </a>
                    <a class="right carousel-control btnopacityh" style="background-image: -webkit-gradient(linear,left top,right top,from(rgb(0 0 0 / 0%)),to(rgba(0,0,0,.0001)));" href="#carousel-example-generic-flex" role="button" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right" class="rightgly" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">
                <img class="imagecard" src="img/horcerace.jpg"  >
                <div class="racecard-body">
                    <div>
                        <h3 class="racecard">The Gates Of The Conrad Hotel Have Also Opened </h3>
                        <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                        <div class="racecard2">
                            <img src="img/rwitc_logo_white.png" class="img2">
                            <a href="" class="right-text">
                                <p> View Details</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">
                <img class="imagecard" src="img/horcerace.jpg" >
                <div class="racecard-body">
                    <h3 class="racecard">Watch Live Racing Only On RWITC.COM</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">
                <img class="imagecard" src="img/horcerace.jpg" >
                <div class="racecard-body">
                    <h3 class="racecard">We Are Free! Are You?</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">
                <img class="imagecard" src="img/horcerace.jpg" >
                <div class="racecard-body">
                    <h3 class="racecard">Mysore Races Summer Season</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- //////////////////////code by ashik///////////////////////////// -->
    <div class="container">
        <hr>
        <div class="row">
            <div class="col-sm-6">
                <p class="prace">Top Stories</p>
                <div class="p1">
                    <p>RWITC Ratings of 3 Year Old Horses As Of 25/4/2022</p>
                </div>
                <div class="p2">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ut enim ad minim</p>
                </div>
                <div>
                    <a href="#" class="previousa round" style="padding: 8px 16px;">&#8249;</a>
                    <a href="#" class="nexta round" style="padding: 8px 16px;">&#8250;</a>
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
                    <div class="">
                        <p class="prace">News Room</p>
                    </div>
                    <div class="p1">
                        <p>Horse racing set to get bigger, better": zavaray poonawalla - by prakash gosavi</p>
                    </div>
                    <div class="p2">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ut enim ad minim </p>
                    </div>
                    <div>
                        <a href="#" class="previousa round" style="padding: 8px 16px;">&#8249;</a>
                        <a href="#" class="nexta round" style="padding: 8px 16px;">&#8250;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12" style="background-color: #217A47; margin-bottom: 30px;margin-top: 40px;">
        <div class="container" style="margin-bottom: 30px;margin-top: 40px;">
            <div class="row">
                <div class="col-sm-4">
                    <div class='wrappera' >
                        <table>
                            <tr>
                                <td class="asktd" colspan="5" style="">Pre-Race</td>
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
                                        if (strtotime($evalue['racedate']) >= 1411344000) {
                                            if(file_exists("run_races/Handicaps_".$evalue['racedate'].".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='erp_handcaps.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }
                                        } else {
                                            if(file_exists("run_races/Handicaps_".$evalue['racedate'].".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='handicaps_1.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }

                                        }
                                    } 
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Acceptances</td>
                                <?php
                                    foreach($erp_pre_race as $evalue) {
                                        if (strtotime($evalue['racedate']) >= 1411344000) {
                                            if(file_exists("run_races/Acceptance_".$evalue['racedate'].".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }
                                        } else {
                                            if(file_exists("run_races/Acceptance_".$evalue.".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }

                                        }
                                    }
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Declarations</td>
                                <?php
                                    foreach($erp_pre_race as $evalue) {
                                        if (strtotime($evalue['racedate']) >= 1411344000) {
                                            if(file_exists("run_races/Declarations_".$evalue['racedate'].".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }
                                        } else {
                                            if(file_exists("run_races/Declarations_".$evalue.".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }

                                        }
                                    }
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Race Card</td>
                                <?php
                                    foreach($erp_pre_race as $evalue) {
                                        if (strtotime($evalue['racedate']) >= 1411344000) {
                                            if(file_exists("run_races/Race_card_".$evalue['racedate'].".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='erp_acceptances.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }
                                        } else {
                                            if(file_exists("run_races/Race_card_".$evalue.".html")) {
                                                echo "<td class='asktd'><a href='erp_racecard.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }

                                        }
                                    }
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" colspan="5" style="">&nbsp;</td>
                            </tr>
                            <tr>
                                <td class="asktd" colspan="5" style="text-align: right;"><a href="archives.php">View Archives</a></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-sm-4" >
                    <div class='wrappera'>
                        <table>
                            <tr>
                                <td class="asktd" colspan="5" style="">Post-Race</td>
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
                                        if(date('Y-m-d') == $evalue['racedate'] && $linkbox1['value'] == 'Y'){
                                            echo "<td class='asktd'><a href='liveresults.php'><i class='fas fa-circle'></i></a></td>";

                                        } else {

                                           if(file_exists("run_races/Race_results_".$evalue['racedate'].".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='erp_raceresult.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }

                                        }
                                    } 
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Rating Change</td>
                                <?php 
                                    foreach ($erp_post_race as $evalue)   {
                                        if(date('Y-m-d') == $evalue['racedate'] && $linkbox1['value'] == 'Y'){
                                            echo "<td class='asktd'><a href='liveresults.php'><i class='fas fa-circle'></i></a></td>";

                                        } else {

                                           if(file_exists("run_races/Rating_change_".$evalue['racedate'].".html")) {
                                                echo "<td class='asktd'><a target='_blank' href='erp_ratingchange.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
                                            } else {
                                                echo "<td class='asktd'>&nbsp;</td>";
                                            }

                                        }
                                    } 
                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" >Raceday Report</td>
                                <?php 
                                    foreach ($erp_post_race as $evalue)   {
                                        if(date('Y-m-d') == $evalue['racedate'] && $linkbox1['value'] == 'Y'){
                                            echo "<td class='asktd'><a href='liveresults.php'><i class='fas fa-circle'></i></a></td>";

                                        } else {

                                             $race_day_report = mysqli_fetch_assoc(mysqli_query($conn,"SELECT DISTINCT racedate FROM raceday_report WHERE racedate='".$evalue['racedate']."' "));
                                            //if(file_exists("run_races/raceDayReport_".$evalue['racedate'].".html")) {
                                            if ($evalue['racedate'] == $race_day_report['racedate']) {
                                                /*echo "<td class='asktd'><a target='_blank' href='erp_raceDayReport.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";*/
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
                                        if ($evalue['racedate'] == $image['RACEDATE']) {
                                            echo "<td class='asktd'><a target='_blank' href='photoGallery.php?date=".$evalue['racedate']."'><i class='fas fa-circle'></i></a></td>";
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
                                <td class="asktd" colspan="5" style="text-align: right;"><a href="archives.php">View Archives</a></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class='wrappera'>
                        <table>
                            <tr>
                                <td class="asktd" colspan="3" style="">Track Work</td>
                            </tr>
                            <tr>
                                <?php
                                    for ($i=0;$i<18;$i+=3) {

                                        echo "<tr>";

                                        if ($trackdata[$i]['id']) {

                                            echo "<td class='asktd'><a href='trackwork.php?id={$trackdata[$i]['id']}'>".date("d M",strtotime($trackdata[$i]['trackwork_date']))."</a></td>";

                                        } else {

                                            echo "<td class='asktd'>&nbsp;</td>";

                                        }if ($trackdata[$i+1]['id']) {

                                            echo "<td class='asktd'><a href='trackwork.php?id={$trackdata[$i+1]['id']}'>".date("d M",strtotime($trackdata[$i+1]['trackwork_date']))."</a></td>";

                                        } else {

                                            echo "<td class='asktd'>&nbsp;</td>";

                                        }if ($trackdata[$i+2]['id']) {

                                            echo "<td class='asktd'><a href='trackwork.php?id={$trackdata[$i+2]['id']}'>".date("d M",strtotime($trackdata[$i+2]['trackwork_date']))."</a></td>";

                                        } else {

                                            echo "<td class='asktd'>&nbsp;</td>";

                                        }

                                        echo "</tr>";

                                    }

                                ?>
                            </tr>
                            <tr>
                                <td class="asktd" colspan="3" style="text-align: right;"><a href="archives.php">View Archives</a></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="container">
                <div class="col-sm-6">
                    <div>
                        <p class="prace">Membership</p>
                    </div>
                    <div class="p1">
                        <p>Importance Of Being A Member</p>
                    </div>
                    <div class="p2">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ut enim ad minim</p>
                    </div>
                    <div class="">
                        <p class="deask">View Details </p>
                    </div>
                </div>
                <div class="col-sm-6" style="text-align: center;">
                    <img class="circleimg" src="img/horse_race2.jpg" alt="">   
                </div>
            </div>
        </div>
        <hr>
        <div class="row" style="margin-top: 15px;">
            <div class="container">
                <div class="col-sm-6" style="text-align: center;">
                    <img class="circleimg" src="img/horse_race2.jpg" alt="">              
                </div>
                <div class="col-sm-6">
                    <div class="">
                        <p class="prace">Our Community</p>
                    </div>
                    <div class="p1">
                        <p class="">Contributing To The Community</p>
                    </div>
                    <div class="p2">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ut enim ad minim</p>
                    </div>
                    <div>
                        <p class="deask"> View Details</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="container">
        <hr>
        <div class="row"  style="margin-top: 15px;">
            <div class="col-sm-3">
            </div>
            <div class="col-sm-6">
                <p class="prace">OTHER FACILITIES</p>
            </div>
            <div class="col-sm-3">
            </div>
        </div>
        <div class="row"  style="margin-bottom: 21px;">
            <div class="col-sm-2">
            </div>
            <div class="col-sm-8">
                <p style="text-align: center; line-height: 30px; font-size: 16px; color: #8a8a8a;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation</p>
            </div>
            <div class="col-sm-2">
            </div>
        </div>
    </section>
    </div>
    </div>
    <!-- /////////////////////////////////code by pankaj//////////////////////////////////////// --> 
    <div class="container">
        <div class="row ">
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" onclick="window.location.href = 'performanceProfile.php';" >
                <img src="img/body_image/racing_horse1.jpg"  class="imagecard">
                <div class="racecard-body">
                    <h3 class="racecard">Perfomance Profile of The horse</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" >
                <img src="img/body_image/racing_horse5.jpg" class="imagecard">
                <div class="racecard-body">
                    <h3 class="racecard">India Stud  Book</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" onclick="window.location.href = 'horseRatings.php';">
                <img src="img/body_image/racing_horce6.jpg" class="imagecard">
                <div class="racecard-body">
                    <h3 class="racecard">Rating of All The  Horses</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc" onclick="window.location.href = 'horsesInTraining.php';">
                <img src="img/body_image/racing_horse1.jpg" class="imagecard">
                <div class="racecard-body">
                    <h3 class="racecard">Trainer Wise Horses In Training</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">
                <img src="img/body_image/racing_horse5.jpg" class="imagecard">
                <div class="racecard-body">
                    <h3 class="racecard">Entries For Sweepstake Races</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-md-6 col-lg-6 cardrc">
                <img src="img/body_image/racing_horce6.jpg" class="imagecard">
                <div class="racecard-body">
                    <h3 class="racecard">Webportal For Oweners And Trainers</h3>
                    <p class="racecard1">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sid do euismod</p>
                    <div class="racecard2">
                        <img src="img/rwitc_logo_white.png" class="img2">
                        <a href="" class="right-text">
                            <p> View Details</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row" style="margin-top: 27px;">
            <div class="col-sm-3"> </div>
            <div class="col-sm-6">
                <p class="pracepkg">OUR SPONSORS</p>
            </div>
            <div class="col-sm-3"></div>
        </div>
        <div class="row">
            <div class="col-xs-12 col-lg-12 col-md-12" id="sponsorBlockWrapper">
                <h3 id="sponsorsTitle" style="display: none">SPONSORS</h3>
                <div id="sponsorBlock" style="background: #FFFFFF;">
                    <div class="pointer heitt" >
                        <div class="wrap">
                            <div style="border: none; margin: 0; top: 0;" id="sponsorBlock" behavior="scroll" direction="left" scrollamount="2"  width="100%">
                                <img src="img/sponsors/DRC.jpg" alt="DRC" title="DRC"   class="img3" />
                                <img src="img/sponsors/club.jpg" alt="MYSORE-NEW" title="MYSORE-NEW"  class="img3" />
                                <img src="img/sponsors/noshir.jpg" alt="NOSHIR" title="NOSHIR" class="img3"  />
                                <img src="img/sponsors/RAPTKOS.jpg" alt="RAPTKOS" title="RAPTKOS"  class="img3" />
                                <img src="img/sponsors/SOUTHERN COMMAND.jpg" alt="SOUTHERN COMMAND" title="SOUTHERN COMMAND" class="img3"  />
                                <img src="img/sponsors/SRS-Logo.jpg" alt="SRS-Logo" title="SRS-Logo" class="img3"   />
                                <img src="img/sponsors/SAPOONAWALLA.jpg" alt="SAPOONAWALLA" title="SAPOONAWALLA" class="img3"  />
                                <img src="img/sponsors/truefitt.jpg" alt="TRUFFIT" title="TRUFFIT"  class="img3" />
                                <img src="img/sponsors/vaisalli.jpg" alt="vaishali" title="vaishali"  class="img3" />
                                <img src="img/sponsors/villo.jpg" alt="VILLOO" title="VILLOO"  class="img3" />
                                <img src="img/sponsors/Yerawada.jpg" alt="Yerawada-Stud-&-Agri-Farm" title="Yerawada-Stud-&-Agri-Farm"  class="img3" />
                                <img src="img/sponsors/yohan.jpg" alt="yohan" title="yohan"  class="img3" />
                                <img src="img/sponsors/zavaray.jpg" alt="zavaray" title="zavaray"  class="img3" />
                                <img src="img/sponsors/HOTEL.jpg" alt="O-HOTEL" title="O-HOTEL" class="img3"  />
                            </div>
                        </div>
                    </div>
                </div>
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
    });
    
    $_SESSION['1']= 0;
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
    const delay = 3000; //ms
    const slides = document.querySelector(".slidesflex");
    const slidesCountflex = slides.childElementCount;
    const maxLeft = (slidesCountflex - 1) * 100 * -1;
    let current = 0;
    function changeSlidec(next = true) {
    if (next) {
      current += current > maxLeft ? -100 : current * -1;
    } else {
      current = current < 0 ? current + 100 : maxLeft;
    }
    slides.style.left = current + "%";
    }
    let autoChange = setInterval(changeSlidec, delay);
    const restart = function() {
    clearInterval(autoChange);
    autoChange = setInterval(changeSlidec, delay);
    };
    // Controls
    document.querySelector(".next-slide").addEventListener("click", function() {
    changeSlidec();
    restart();
    });
    document.querySelector(".prev-slide").addEventListener("click", function() {
    changeSlidec(false);
    restart();
    });
</script>