<?php
include "config.php";
include "header_nabil.php";
$erp_pre_race_data = mysqli_query($conn, "SELECT racedate FROM `erp_pre_race` GROUP BY racedate  ORDER BY racedate DESC LIMIT 4");
$erp_pre_race = array();
while ($prevalue = mysqli_fetch_assoc($erp_pre_race_data)) {
    $erp_pre_race[] = $prevalue;
}
$erp_post_race_data = mysqli_query($conn, "SELECT racedate FROM erp_post_race GROUP BY racedate  ORDER BY racedate DESC LIMIT 4");
$erp_post_race = array();
while ($postvalue = mysqli_fetch_assoc($erp_post_race_data)) {
    $erp_post_race[] = $postvalue;
}
$tricker_datass = mysqli_query($conn, "SELECT * FROM tickers WHERE `published` = 'Y' ORDER BY `sort_order` ");
$tricker_data = array();
while ($trickvalue = mysqli_fetch_assoc($tricker_datass)) {
    $tricker_data[] = $trickvalue;
}
$articles_datass = mysqli_query($conn, "SELECT id,title,UNIX_TIMESTAMP(created) as created,body,published,new  FROM articles WHERE published='Y' ORDER BY created DESC LIMIT 9");
$articles_data = array();
while ($articlesvalue = mysqli_fetch_assoc($articles_datass)) {
    $articles_data[] = $articlesvalue;
}
$trackworkList = mysqli_query($conn, "SELECT id,trackwork_date,trackwork,published FROM trackwork WHERE published='Y' ORDER BY trackwork_date DESC");
$trackdata = array();
while ($trackvalue = mysqli_fetch_assoc($trackworkList)) {
    $trackdata[] = $trackvalue;
}
$linkbox1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT `value` FROM `config` WHERE `id` = '2' "));
$sponserList = mysqli_query($conn, "SELECT * FROM sponsoroftheday WHERE 1=1 ORDER BY `sort_order`");
$sponser = array();
while ($sponservalue = mysqli_fetch_assoc($sponserList)) {
    $sponser[] = $sponservalue;
}
$myDate = date("Y-m-d");
$bannerList = mysqli_query($conn, "SELECT * FROM banner WHERE 1=1 ORDER BY `sort_order`");
$banner = array();
foreach ($bannerList as $key => $value) {
    if ($key == 0) {
        $active = 'active';
    } else {
        $active = '';
    }
    $banner[] = array('id' => $value['id'], 'banner_id' => $value['banner_id'], 'active' => $active, 'title' => $value['title'], 'source' => $value['source'],);
}
// echo '<pre>';
// print_r($banner);
$sponsorList = mysqli_query($conn, "SELECT * FROM sponsor ORDER BY `sort_order` ASC");
$sponsor = array();
if ($sponsorList->num_rows > 0) {
    while ($row = $sponsorList->fetch_assoc()) {
        $sponsor[] = array('id' => $row['id'], 'link' => $row['link'], 'title' => $row['title'], 'source' => $row['source'],);
    }
}
$sql = "SELECT `value` from `config` where `id` = '2' ";
$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($res);

$yt = "SELECT link FROM `youtube_upload` ORDER BY `id` DESC LIMIT 4";
$res_yt = mysqli_query($conn, $yt);
$youtubeUploads = array();
if ($res_yt->num_rows > 0) {
    while ($row = $res_yt->fetch_assoc()) {
        $youtubeUploads[] = array('link' => $row['link']);
    }
}
// echo '<pre>';
// print_r($youtubeUploads);
// exit;
?>
<meta charset="utf-8">
<meta content="width=device-width,initial-scale=1" name="viewport">
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
    rel="stylesheet">
<style type="text/css">
    a,
    a:hover,
    span {
        text-decoration: none;
        color: inherit
    }

    .other_carousel .item {
        text-align: center;
        padding: 22px 61px;
        -webkit-box-shadow: 0 0 25px rgb(0 0 0 / 7%);
        box-shadow: 0 0 25px rgb(0 0 0 / 7%);
        border-radius: 20px;
        border: 0 solid rgba(0, 0, 0, .07);
        margin-bottom: 31px;
        -webkit-transition: all .5s ease 0;
        transition: all .5s ease 0;
        transition: all .5s ease 0s;
        width: 100%;
        height: auto
    }

    @media (min-width:320px) and (max-width:778px) {
        .jack_img {
            cursor: pointer;
            width: 100% !important;
            border-radius: 30px;
            height: 350px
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
            color: #fff
        }

        .racecard1 {
            font-size: 11px
        }

        .racecard2 {
            display: flex;
            flex-direction: column-reverse;
            align-items: center
        }

        .circleimg {
            margin-bottom: 30px;
            margin-top: 7%;
            width: 76%;
            height: 231px !important;
            border-radius: 50%;
            box-shadow: 8px 2px #003003
        }

        .p1 {
            line-height: 30px;
            font-size: 20px !important;
            font-weight: 700;
            margin-top: 11px
        }

        .p2 {
            line-height: 30px;
            font-size: 14px !important;
            color: #8a8a8a
        }

        .sm6 {
            text-align: center
        }
    }

    label {
        font-size: 18px;
        color: #555
    }

    .btn {
        width: 100%;
        background-color: #0075ff;
        margin-top: 13px;
        height: 45px;
        border-radius: 6px;
        font-size: 25px;
        border: none;
        text-transform: uppercase;
        cursor: pointer;
        color: #fff
    }

    .close {
        position: absolute;
        right: 6px;
        top: 0;
        font-size: 30px;
        cursor: pointer
    }

    .loginerr {
        text-align: center;
        margin-top: 17px;
        padding: 9px;
        color: coral;
        padding: 17px
    }

    .logot {
        display: none
    }

    .prace {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        text-align: center;
        background-color: #11a14e;
        padding: 12px;
        border-radius: 36px;
        width: 100%
    }

    body {
        font-family: Arial;
        margin: 0
    }

    * {
        box-sizing: border-box
    }

    img {
        vertical-align: middle
    }

    .containerx {
        position: relative;
        padding: 1px
    }

    .holder::-webkit-scrollbar {
        display: none
    }

    .slides {
        display: none
    }

    .slides img {
        width: 100%
    }

    .slidesflex {
        display: none
    }

    .slidesflex img {
        width: 100%
    }

    @media only screen and (max-width:600px) {

        .nextContainer,
        .prevContainer {
            display: none;
            visibility: hidden
        }
    }

    .nextContainer,
    .prevContainer {
        background-color: rgba(0, 0, 0, .3);
        position: absolute;
        top: 50%;
        transform: translate(0, calc(-50% - 54px));
        height: 54px;
        width: 54px;
        cursor: pointer
    }

    .prevContainer {
        margin-left: 26px;
        left: 0;
        border-radius: 30px 0 0 30px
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

    .next svg,
    .prev svg {
        fill: #fff
    }

    .nextContainer {
        margin-right: 26px;
        right: 0;
        border-radius: 0 30px 30px 0
    }

    .next {
        position: relative;
        top: 50%;
        transform: translate(0, -50%);
        height: 34px;
        width: 32px;
        float: right;
        margin-right: 12px
    }

    .next {
        position: relative;
        top: 50%;
        transform: translate(0, -50%);
        height: 34px;
        width: 32px;
        float: right;
        margin-right: 12px
    }

    .caption-container {
        text-align: left;
        background-color: #222;
        padding: 2px 16px;
        color: #fff
    }

    .row:after {
        content: "";
        display: table;
        clear: both
    }

    .column {
        float: left;
        width: 16.66%
    }

    .unset {
        text-align: unset !important;
        padding: unset !important;
        box-shadow: unset !important
    }

    .slide-thumbnail {
        width: 100%;
        opacity: .6;
        cursor: pointer
    }

    .active,
    .slide-thumbnail:hover {
        opacity: 1
    }

    .main {
        max-width: 1200px;
        margin: 0 auto
    }

    h1 {
        font-size: 24px;
        font-weight: 400;
        text-align: center
    }

    .img1 {
        border-radius: 36px;
        padding: 14px;
        height: 300px;
        width: 100%;
        vertical-align: middle
    }

    .btn {
        color: #fff;
        padding: .8rem;
        font-size: 14px;
        text-transform: uppercase;
        border-radius: 4px;
        font-weight: 400;
        display: block;
        width: 100%;
        cursor: pointer;
        border: 1px solid rgba(255, 255, 255, .2);
        background: 0 0
    }

    .btn:hover {
        background-color: rgba(255, 255, 255, .12)
    }

    a {
        text-decoration: none
    }

    .previousa {
        background-color: #04aa6d;
        color: #fff;
        margin-top: 13px;
        margin-bottom: 13px
    }

    .nexta {
        background-color: #04aa6d;
        color: #fff;
        margin-top: 13px;
        margin-bottom: 13px
    }

    .round {
        border-radius: 50%
    }

    .circleimg {
        width: 63%;
        height: 353px;
        border-radius: 50%;
        box-shadow: 12px 2px #003003
    }

    .p2 {
        line-height: 30px;
        font-size: 16px;
        color: #8a8a8a
    }

    .p1 {
        margin-top: 10px;
        line-height: 30px;
        font-size: 25px;
        font-weight: 700
    }

    .p99 {
        line-height: 19px;
        font-size: 25px;
        font-weight: 500;
        padding: 7px
    }

    .rows {
        margin-bottom: 40px;
        margin-top: 40px
    }

    .wrappera {
        text-align: center;
        background-color: #008a4f;
        margin-bottom: 30px;
        border-radius: 25px
    }

    table {
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 30px;
        width: 100%
    }

    th,
    td {
        text-align: left;
        color: #fff;
        border: 1px solid;
        text-align: center
    }

    tr:first-child td:first-child {
        border-top-left-radius: 20px
    }

    tr:last-child td:first-child {
        border-bottom-left-radius: 20px
    }

    tr:first-child td:last-child {
        border-top-right-radius: 20px
    }

    tr:last-child td:last-child {
        border-bottom-right-radius: 20px
    }

    .col-sm-10,
    .col-sm-6,
    .col-sm-9 {
        margin-bottom: 30px
    }

    .img3 {
        width: 130px;
        margin-right: 14px;
        margin-right: 14px
    }

    .asktd {
        padding: 6px
    }

    .short-card {
        position: relative;
        width: 100%;
        padding-bottom: 177.78%;
        /* This creates a 9:16 aspect ratio (100 / (16/9)) */
    }

    .short-card iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    @media only screen and (max-width:425px) {
        .play {
            padding: 8px;
            font-size: 10px
        }
    }

    @media only screen and (min-width:760px) and (max-width:768px) {
        .mar {
            width: 190px
        }
    }

    @media only screen and (max-width:320px) {
        .heit {
            height: 439px
        }

        .asktd {
            padding: 10px
        }

        .circleimg {
            margin-bottom: 30px;
            width: 76%;
            height: 229px;
            border-radius: 50%;
            box-shadow: 8px 2px #003003
        }

        .headpkg {
            margin-left: 10px;
            font-size: 20px
        }

        .imgbanner {
            bottom: 357px;
            left: 234px;
            width: 37px
        }

        .card-body p {
            padding-right: 10px;
            padding-left: 10px
        }

        .imgpkj {
            width: 13%
        }

        .img3 {
            width: 38px;
            margin-bottom: 10px;
            margin-right: 14px;
            margin-right: 14px
        }
    }

    @media only screen and (min-width:340px) and (max-width:375px) {
        .circleimg {
            margin-bottom: 30px
        }

        .headpkg {
            margin-left: 10px;
            font-size: 20px
        }

        .imgbanner {
            bottom: 171px;
            left: 279px;
            width: 37px
        }

        .card-body p {
            padding-right: 10px;
            padding-left: 10px
        }

        .imgpkj {
            width: 13%
        }

        .img3 {
            width: 38px;
            margin-bottom: 10px;
            margin-right: 14px;
            margin-right: 14px
        }

        .font11 {
            font-weight: 500 !important;
            font-size: 19px !important;
            line-height: 31px !important
        }

        .fon {
            text-align: center !important;
            font-size: 13px !important
        }
    }

    @media only screen and (min-width:390px) and (max-width:425px) {
        .circleimg {
            margin-bottom: 30px;
            width: 76%;
            height: 231px;
            border-radius: 50%;
            box-shadow: 8px 2px #003003
        }

        .headpkg {
            margin-left: 10px;
            font-size: 20px
        }

        .imgbanner {
            bottom: 204px;
            left: 320px;
            width: 37px
        }

        .card-body p {
            padding-right: 10px;
            padding-left: 10px
        }

        .imgpkj {
            width: 13%
        }

        .img3 {
            width: 46px;
            margin-bottom: 10px;
            margin-right: 14px;
            margin-right: 14px
        }
    }

    @media only screen and (min-width:440px) and (max-width:768px) {
        .aside3 {
            box-shadow: rgb(0 0 0 / 40%) 0 2px 4px, rgb(0 0 0 / 30%) 0 7px 13px -3px, rgb(0 0 0 / 20%) 0 -3px 0 inset;
            color: #fff;
            font-weight: 400;
            font-size: 23px;
            background-color: #3c763d;
            padding: 18px;
            width: auto;
            border-radius: 26px;
            text-align: center
        }

        .aside2 {
            text-align: center;
            color: #3c763d;
            font-weight: 700;
            font-size: 35px
        }

        .aside1 {
            text-align: center;
            color: #3c763d;
            font-weight: 500;
            font-size: 25px
        }

        .heit {
            height: auto
        }

        .asktd {
            padding: 10px
        }

        .wrappera {
            margin: auto
        }

        .circleimg {
            margin-bottom: 50px;
            margin-top: 25px
        }

        .headpkg {
            margin-left: 10px;
            font-size: 20px
        }

        .imgbanner {
            bottom: 177px;
            left: 287px;
            width: 37px
        }

        .card-body p {
            padding-right: 10px;
            padding-left: 10px
        }

        .imgpkj {
            width: 13%
        }

        .wrap {
            float: left;
            width: 100%
        }

        .wrap {
            white-space: normal !important
        }

        .img3 {
            width: 82px;
            margin-bottom: 10px;
            margin-right: 14px;
            margin-right: 14px
        }
    }

    @media only screen and (min-width:790px) and (max-width:1024px) {
        .racecard {
            font-weight: bolder;
            font-size: 13px;
            color: #fff
        }

        .headpkg {
            margin-left: 10px;
            font-size: 30px
        }

        .imgbanner {
            bottom: 238px;
            left: 373px;
            width: 43px
        }

        .card-body p {
            padding-right: 10px;
            padding-left: 10px
        }

        .imgpkj {
            width: 13%
        }

        .wrap {
            float: left;
            width: 100%
        }

        .wrap {
            white-space: normal !important
        }

        .img3 {
            width: 100px;
            margin-bottom: 10px;
            margin-right: 14px;
            margin-right: 14px
        }
    }

    @media only screen and (min-width:779px) and (max-width:1024px) {
        .racecard2 {
            display: none;
            flex-direction: column-reverse;
            align-items: flex-end
        }
    }

    .rel {
        position: absolute;
        bottom: 25%;
        color: #fff
    }

    .font11 {
        font-weight: 500;
        font-size: 38px;
        line-height: 49px
    }

    .fon {
        text-align: center;
        font-size: 32px
    }

    .img_icon {
        width: 60px
    }

    .spimg {
        width: auto !important;
        height: unset !important;
        margin-left: unset !important;
        margin-bottom: -6%;
        border-radius: 10px
    }

    .marquee {
        position: relative;
        width: 100vw;
        max-width: 100%;
        height: 200px;
        overflow-x: hidden;
        padding: 30px
    }

    .marquee img {
        height: 110px;
        width: 130px
    }

    .track {
        position: absolute;
        white-space: nowrap;
        will-change: transform;
        animation: marquee 15s linear infinite
    }

    .equal-row {
        display: flex;
        align-items: stretch;
        margin-top: 40px;
        margin-bottom: 25px;
        gap: 20px; /* space between blocks */
    }

    .equal-col {
        flex: 1;
        display: flex;
    }

    .agm-box {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #2e9530;
        color: #fff !important;
        font-weight: bold;
        font-size: 22px;
        border-radius: 20px;
        text-decoration: none !important;
        padding: 10px;
        text-align: center;
        transition: background-color 0.3s ease;
    }

    /* 👇 Make sure hover & visited look the same */
    .agm-box:hover,
    .agm-box:visited,
    .agm-box:active,
    .agm-box:focus {
        text-decoration: none !important;
        color: #fff !important;
    }

    .agm-box:hover {
        background-color: #267a28; /* slightly darker green on hover */
    }

    .image-box {
        flex: 1;
        display: flex;
    }

    .image-box img {
        width: 100%;
        height: auto;
        border-radius: 20px;
        object-fit: cover;
    }

    /* On small screens, stack vertically with gap */
    @media (max-width: 768px) {
        .equal-row {
            flex-direction: column;
            gap: 15px;
        }
        .agm-box {
            font-size: 18px;
            min-height: 100px;
        }
    }

    @keyframes marquee {
        from {
            transform: translateX(0)
        }

        to {
            transform: translateX(-100%)
        }
    }

    @media (min-width:320px) and (max-width:480px) {
        @keyframes marquee {
            from {
                transform: translateX(0)
            }

            to {
                transform: translateX(-100%)
            }
        }
    }

    @media (min-width:481px) and (max-width:2560px) {
        @keyframes marquee {
            from {
                transform: translateX(0)
            }

            to {
                transform: translateX(-52%)
            }
        }
    }

    @media (min-width:768px) and (max-width:1024px) {
        .tb_w {
            width: 50%
        }

        .tb_w2 {
            width: 100%
        }
    }

    .jack_img {
        cursor: pointer;
        width: 100%;
        border-radius: 30px
    }

    @media (min-width:200px) and (max-width:1078px) {
        #container123 {
            display: none
        }
    }

    @media (min-width:1078px) and (max-width:2600px) {
        #container55 {
            display: none
        }
    }

    .imagecard {
        height: 350px !important
    }

    @media (min-width:300px) {
        .image_width_class {
            width: 100%
        }

        .video_width_class {
            width: 100% !important;
            height: 500px !important
        }

        .video_width_class_1 {
            width: 300px !important;
            height: 300px !important
        }
    }

    @media (min-width:400px) {
        .video_width_class {
            width: 100% !important;
            height: 500px !important
        }

        .video_width_class_1 {
            width: 350px !important;
            height: 300px !important
        }
    }

    @media (min-width:500px) {
        .video_width_class {
            width: 100% !important;
            height: 500px !important
        }

        .video_width_class_1 {
            width: 450px !important;
            height: 300px !important
        }
    }

    @media (min-width:600px) {
        .image_width_class {
            width: 100%
        }

        .video_width_class {
            width: 100% !important;
            height: 300px !important
        }

        .video_width_class_1 {
            width: 750px !important;
            height: 500px !important
        }
    }
</style>
<div class="carousel slide" data-ride="carousel" id="myCarousel">
    <div class="carousel-inner"><?php foreach ($banner as $key => $bvalue) { ?>
            <div class="item<?php echo $bvalue['active'] ?>" style="filter:brightness(90%)"><img
                    src="https://rwitc.com/images/<?php echo $bvalue['source'] ?>" style="width:100%"></div><?php } ?>
    </div>
    <a href="#myCarousel" class="carousel-control left" data-slide="prev"><span
            class="glyphicon glyphicon-chevron-left"></span> <span class="sr-only">Previous</span> </a><a
        href="#myCarousel" class="carousel-control right" data-slide="next"><span
            class="glyphicon glyphicon-chevron-right"></span> <span class="sr-only">Next</span></a>
</div>
<div style="position: relative; top: 40px; margin-bottom: 25px; background-image: url('https://rwitc.com/images/Horses_BW_1.jpg'); background-size: cover; background-position: center; padding: 20px;">
    <div class="container-fluid ">
        <div class="d-flex justify-content-center"><?php if (isset($data['value']) && $data['value'] == 'Y') { ?>
                <div class="col-sm-3" style="display: none;"><a href="https://play.rwitc.com/"><img src="img/playrwitc4.jpeg" class="pimg"></a></div>
                <div class="col-sm-4"><a href="erp_raceresult.php?date=<?php echo date('Y-m-d', strtotime($myDate)); ?>"><img
                            src="/new/img/live_result.jpeg" class="pimg"></a></div>
                <div class="col-sm-4"><a href="/rwitc_upload/static/live/MEDIATIPS.HTM"><img src="/new/img/media_tips.jpeg"
                            class="pimg"></a></div>
                <div class="col-sm-4"><a href="/rwitc_upload/static/live/UPDATES.HTM"><img src="/new/img/updates.jpeg"
                            class="pimg"></a></div><?php } else { ?>
                <!-- <div class="col-sm-4"><a href="https://rwitc.com/news/Notice_109.pdf" target="_blank"><img
                            src="https://rwitc.com/news/109NOTICE.png" class="pimg" style="margin-top:20px; opacity: 0.8;"></a></div>
                <div class="col-sm-4"><a href="https://rwitc.com/news/Annual_report_109.pdf"><img
                            src="https://rwitc.com/news/109annual.png" class="pimg" style="margin-top:20px; opacity: 0.8;"></a></div>
                <div class="col-sm-4"><a href="https://rwitc.com/videos/AGM_2024.mp4" target="_blank"><img
                            src="https://rwitc.com/news/AGM_2024.jpg" class="pimg" style="margin-top:20px; opacity: 0.8;"></a></div><?php } ?> -->
        </div>
        <!-- <div class="col-sm-4"><a href="https://play.rwitc.com/"><img src="img/playrwitcimg.jpeg" style="opacity: 0.8; border-radius: 20px;" class="pimg"></a></div> -->
        <!-- <div class="row" style="position:relative;top:40px;margin-bottom:25px;">
            <div class="col-sm-4"></div>
             <div class="col-sm-4"><a href="https://play.rwitc.com/"><img src="img/watch_live_races.jpeg" style="opacity: 0.8; border-radius: 20px;" class="pimg"></a></div>
            <div class="col-sm-4"></div>
        </div> -->
        <div class="equal-row">
            <!-- Left box -->
            <div class="equal-col">
                <a href="https://rwitc.com/news/AGM_Notice_18_09_2025.pdf" target="_blank" class="agm-box">
                    Notice for the 110th AGM
                </a>
            </div>

            <!-- Middle image -->
            <div class="image-box">
                <a href="https://play.rwitc.com/" target="_blank" style="width:100%;">
                    <img src="img/watch_live_races.jpeg" alt="Watch Live Races">
                </a>
            </div>

            <!-- Right box -->
            <div class="equal-col">
                <a href="https://rwitc.com/news/110th_Clubs_Annual_Report_March_31_2025.pdf" target="_blank" class="agm-box">
                    110th Annual Report
                </a>
            </div>
        </div>
        <div class="row" style="position:relative;top:20px;display:none">
            <div class="col-sm-4"></div>
            <div class="col-sm-4"><a href="https://rwitc.com/news/30thJanuary2023EoGMofROYALWESTERNINDIATURFCLUBLIMITED.mp4"
                    target="_blank"><img src="img/EOGMPro.png" class="pimg" style="border-radius:10px"></a></div>
            <div class="col-sm-4"></div>
        </div>
        <div class="row" style="position:relative;top:40px;margin-bottom:25px;display: none;">
            <div class="col-sm-4"></div>
            <div class="col-sm-4"><img src="https://rwitc.com/images/mum_race_2425.jpeg" class="pimg"></div>
            <div class="col-sm-4"></div>
        </div>
        <div class="row" style="position:relative;top:40px;margin-bottom:25px; text-align:center;">
            <div class="col-sm-4">
                <a href="#"><img src="https://rwitc.com/images/conrad_07_07_2025.jpeg" class="pimg img-responsive"></a>
            </div>
            <div class="col-sm-4">
                <a href="#"><img src="https://rwitc.com/images/lemon_tree.jpeg" class="pimg img-responsive"></a>
            </div>
            <div class="col-sm-4">
                <a href="#"><img src="https://rwitc.com/images/oakwood.jpg" class="pimg img-responsive"></a>
            </div>
        </div>

        <div class="row d-lg-flex d-md-flex justify-content-center" style="position: relative; top: 40px; margin-bottom: 25px;display: none;">
            <div class="col-md-4 col-sm-12 text-center">
                <img class="pimg img-fluid" style="height: 400px;" src=" https://rwitc.com/images/mum_race_2025_DRCric.jpeg" alt="Race Image 1">
            </div>
            <div class="col-md-4 col-sm-12 text-center">
                <h3 style="background-color: green; color: white; text-align: center; padding: 10px; border-radius: 5px;">The HPSL Indian Derby Promo</h3>
                <video width="100%" height="300" controls>
                    <source src="https://rwitc.com/images/mum_derby_2025.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            <div class="col-md-4 col-sm-12 text-center">
                <img class="pimg img-fluid" style="height: 400px;" src="https://rwitc.com/images/mum_race_2025_PortugalTrip.jpeg" alt="Race Image 2">
            </div>
        </div>

        <div class="row" style="position:relative;top:40px;margin-bottom:25px;display:none">
            <div class="col-sm-4"></div>
            <div class="col-sm-4"><img src="https://rwitc.com/images/conrad_2024.jpeg" class="pimg image_width_class"></div>
            <div class="col-sm-4"></div>
        </div>
    </div>
    <div style="background-color:#217a47;opacity: 0.7;margin-bottom:30px;margin-top:40px">
        <div class="container">
            <div class="row">
                <div class="col-sm-4 tb_w">
                    <table class="table">
                        <tr>
                            <td class="asktd" colspan="5" style="font-weight:700;font-size:17px">Pre-Race</td>
                        </tr>
                        <tr>
                            <th class=""></th><?php foreach ($erp_pre_race as $evalue) { ?>
                                <th class="asktd">
                                    <?php echo date("d/m", strtotime($evalue['racedate'])); ?>
                                </th><?php } ?>
                        </tr>
                        <tr>
                            <td class="asktd">Handicaps</td>
                            <?php foreach ($erp_pre_race as $evalue) {
                                $racedate_pass = $evalue['racedate'];
                                if (strtotime($evalue['racedate']) <= 1664064000) {
                                    echo "<td class='asktd'><a href='erp_handcaps.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } else if (file_exists("../run_races/Handicaps_" . $evalue['racedate'] . ".html")) {
                                    echo "<td class='asktd'><a href='erp_handcaps.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd">Acceptances</td>
                            <?php foreach ($erp_pre_race as $evalue) {
                                $racedate_pass = $evalue['racedate'];
                                if (strtotime($evalue['racedate']) <= 1664064000) {
                                    echo "<td class='asktd'><a  href='erp_acceptances.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } elseif (file_exists("../run_races/Acceptance_" . $evalue['racedate'] . ".html")) {
                                    echo "<td class='asktd'><a  href='erp_acceptances.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd">Declarations</td>
                            <?php foreach ($erp_pre_race as $evalue) {
                                if (strtotime($evalue['racedate']) <= 1664064000) {
                                    echo "<td class='asktd'><a  href='erp_declarations.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } elseif (file_exists("../run_races/Declarations_" . $evalue['racedate'] . ".html")) {
                                    echo "<td class='asktd'><a  href='erp_declarations.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                            } ?>
                        </tr>
                        <tr id="top_stories_custome">
                            <td class="asktd">Race Card</td>
                            <?php foreach ($erp_pre_race as $evalue) {
                                if (strtotime($evalue['racedate']) <= 1664064000) {
                                    echo "<td class='asktd'><a  href='erp_racecard.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } elseif (file_exists("../run_races/Race_Card_" . $evalue['racedate'] . ".html")) {
                                    echo "<td class='asktd'><a  href='erp_racecard.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd" colspan="5"></td>
                        </tr>
                        <tr>
                            <td class="asktd" colspan="5" style="text-align:right;font-style:italic"><a href="archives.php"
                                    style="display:inline-block;text-decoration:underline">View Archives</a></td>
                        </tr>
                    </table>
                </div>
                <div class="col-sm-4 tb_w">
                    <table class="table">
                        <tr>
                            <td class="asktd" colspan="5" style="font-weight:700;font-size:17px">Post-Race</td>
                        </tr>
                        <tr>
                            <th></th><?php foreach ($erp_post_race as $ekey => $evalue) { ?>
                                <th class="asktd">
                                    <?php echo date("d/m", strtotime($evalue['racedate'])); ?>
                                </th><?php } ?>
                        </tr>
                        <tr>
                            <td class="asktd">Race Results</td>
                            <?php foreach ($erp_post_race as $evalue) {
                                if (strtotime($evalue['racedate']) >= 1411344000) {
                                    if (file_exists("../run_races/Race_results_" . $evalue['racedate'] . ".html")) {
                                        echo "<td class='asktd'><a href='erp_raceresult.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                    } else {
                                        echo "<td class='asktd'>&nbsp;</td>";
                                    }
                                }
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd">Rating Change</td>
                            <?php foreach ($erp_post_race as $evalue) {
                                if (file_exists("../run_races/Rating_change_" . $evalue['racedate'] . ".html")) {
                                    echo "<td class='asktd'><a  href='erp_ratingchange.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd">Raceday Report</td>
                            <?php foreach ($erp_post_race as $evalue) {
                                $race_day_report = mysqli_fetch_assoc(mysqli_query($conn, "SELECT DISTINCT racedate FROM raceday_report WHERE racedate='" . $evalue['racedate'] . "' "));
                                if (strtotime($evalue['racedate']) >= 1411344000) {
                                    if (empty($race_day_report)) {
                                        echo "<td class='asktd'>&nbsp;</td>";
                                    } elseif ($evalue['racedate'] == $race_day_report['racedate']) {
                                        echo "<td class='asktd'><a  href='raceDayReport.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                    } else {
                                        echo "<td class='asktd'>&nbsp;</td>";
                                    }
                                }
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd">Photos</td>
                            <?php foreach ($erp_post_race as $evalue) {
                                $image = mysqli_fetch_assoc(mysqli_query($conn, "SELECT DISTINCT d.RACEDATE FROM gallery d WHERE d.RACEDATE='" . $evalue['racedate'] . "' AND sponsor_id='1'"));
                                if (empty($image)) {
                                    $image['RACEDATE'] = '';
                                }
                                if ($evalue['racedate'] == $image['RACEDATE']) {
                                    echo "<td class='asktd'><a  href='photoGallery.php?date=" . $evalue['racedate'] . "'><i class='fas fa-circle'></i></a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd">Videos</td>
                            <?php foreach ($erp_post_race as $evalue) {
                                $video = mysqli_fetch_assoc(mysqli_query($conn, "SELECT chan,cat FROM videos WHERE racedate='" . $evalue['racedate'] . "'"));
                                if (!empty($video)) {
                                    if (strtotime($evalue['racedate']) < strtotime('2015-07-23')) {
                                        echo "<td class='asktd'><a href='http://mumbairaces.com/index.php?chan=" . $video['chan'] . "&cat=" . $video['cat'] . "'><i class='fas fa-circle'></i></a></td>";
                                    } else {
                                        echo "<td><a href=\"http://rwitcraces.com/RaceArchives.aspx?d=" . date("dmY", strtotime($evalue['racedate'])) . "\"><i class='fas fa-circle'></i></a></td>";
                                    }
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd" colspan="5" style="text-align:right;font-style:italic"><a href="archives.php"
                                    style="display:inline-block;text-decoration:underline">View Archives</a></td>
                        </tr>
                    </table>
                </div>
                <div class="col-sm-4 tb_w2">
                    <table class="table">
                        <tr>
                            <td class="asktd" colspan="3" style="font-weight:700;font-size:17px">Track Work</td>
                        </tr>
                        <tr><?php for ($i = 0; $i < 18; $i += 3) {
                                echo "<tr>";
                                if ($trackdata[$i]['id']) {
                                    echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i]['id']}'>" . date("d M", strtotime($trackdata[$i]['trackwork_date'])) . "</a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                                if ($trackdata[$i + 1]['id']) {
                                    echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i + 1]['id']}'>" . date("d M", strtotime($trackdata[$i + 1]['trackwork_date'])) . "</a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                                if ($trackdata[$i + 2]['id']) {
                                    echo "<td class='asktd'><a style='display: inline-block;' href='trackwork.php?id={$trackdata[$i + 2]['id']}'>" . date("d M", strtotime($trackdata[$i + 2]['trackwork_date'])) . "</a></td>";
                                } else {
                                    echo "<td class='asktd'>&nbsp;</td>";
                                }
                                echo "</tr>";
                            } ?>
                        </tr>
                        <tr>
                            <td class="asktd" colspan="3" style="text-align:right;font-style:italic"><a href="archives.php"
                                    style="display:inline-block;text-decoration:underline">View Archives</a></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
<div class="container">
    <div class="owl-carousel owl-theme"></div>
</div>
<div class="container">
    <hr>
    <div class="row" id="top_stories">
        <div class="col-sm-6">
            <p class="prace text-uppercase" style="text-align:center;width:unset!important">Top Stories</p>
            <div class="carousel slide other_carousel" style="position:relative" id="carouselExampleControls">
                <div class="carousel-inner" style="text-align:center" data-interval="false">
                    <?php foreach ($tricker_data as $bkey => $bvalue) { ?> <?php if ($bkey == '0') { ?>
                            <div class="item active unset">
                                <div class="p1">
                                    <p><?php echo nl2br($bvalue['body']) ?></p>
                                </div>
                            </div><?php } else { ?>
                            <div class="item unset p1">
                                <div class="p1">
                                    <p class="p1"><?php echo nl2br($bvalue['body']) ?></p>
                                </div>
                            </div><?php } ?><?php } ?>
                </div>
            </div>
            <div style="text-align:center;margin-bottom:15px"><a href="#carouselExampleControls"
                    style="padding:10px 18px 13px 17px" class="round previousa" data-slide="prev">‹</a> <a
                    href="#carouselExampleControls" style="padding:10px 18px 13px 17px" class="round nexta"
                    data-slide="next">›</a></div>
        </div>
        <div class="col-sm-6">
            <div class="" style="text-align:center">
                <p class="prace text-uppercase" style="width:unset!important">News Room</p>
            </div>
            <div style="max-width:500px;margin:auto;padding:0">
                <?php foreach ($articles_data as $skey => $avalue) { ?> <?php if ($skey <= 2) { ?>
                        <div class="item unset">
                            <div style="margin-left:5px;border-bottom:2px dotted #80808029;font-weight:500"><a
                                    href="viewArticles.php?id=<?php echo $avalue['id'] ?>" style="font-size:13px">
                                    <p><?php echo stripslashes($avalue['title']); ?><?php if ($avalue['new'] == 'Y') { ?><b
                                            style="color:#11a14e">New</b><?php } ?></p>
                                </a></div><?php if ($skey == 2) { ?><a href="viewArticles_new.php"
                                    style="float:right;margin-right:5px;text-decoration:underline"><b>View More</b></a><?php } ?>
                        </div><?php } ?><?php } ?>
            </div>
        </div>
    </div>
</div>
<hr>
<section class="container" style="display:none"><br>
    <div class="row" style="margin-top:27px">
        <div class="col-sm-3"></div>
        <div class="col-sm-6" style="text-align:-webkit-center">
            <p class="praceup">UPCOMING RACE DAYS</p>
        </div>
        <div class="col-sm-3"></div>
    </div>
</section>
<section class="container" style="display:none">
    <div class="col-md-6">
        <div class="row" style="margin-top:15px">
            <div class="col-sm-12" style="text-align:-webkit-center;margin-bottom:15px">
                <p class="prace text-uppercase mb_10">sponsor Of the day</p>
            </div>
        </div>
        <div class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($sponser as $skey => $svalue) {
                    $link = $svalue['link'];
                    $sponsorofthday = '<a href="' . $link . '"><img style="margin:auto;" src="../images/sponsors/' . $svalue['source'] . '" alt="' . $svalue['title'] . '" title="' . $svalue['title'] . '" /></a>'; ?>
                    <?php if ($skey == '0') { ?>
                        <div class="item active"><?php echo $sponsorofthday ?></div><?php } else { ?>
                        <div class="item">
                            <?php echo $sponsorofthday ?>
                        </div><?php } ?><?php } ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row" style="margin-top:15px">
            <div class="col-sm-12" style="text-align:-webkit-center;margin-bottom:15px">
                <p class="prace text-uppercase mb_10">hospitality partners</p>
            </div>
        </div>
        <div class="carousel slide" style="margin-bottom:31px" data-ride="carousel">
            <div class="carousel-inner">
                <div class="item active" style="text-align:-webkit-center"><img
                        src="https://www.rwitc.com/images/conrad1.jpg" class="d-block w-100"
                        style="border-radius:10px!important"></div>
                <div class="item" style="text-align:-webkit-center"><img src="https://www.rwitc.com/images/westin1.jpg"
                        class="d-block w-100" style="border-radius:10px!important"></div>
                <div class="item" style="text-align:-webkit-center"><img src="https://www.rwitc.com/images/hotel1.jpg"
                        class="d-block w-100" style="border-radius:10px!important"></div>
            </div>
        </div>
    </div>
</section>
<section class="container" style="display:none">
    <hr>
    <div class="row" style="margin-top:15px">
        <div class="col-sm-3"></div>
        <div class="col-sm-6" style="text-align:-webkit-center;margin-bottom:15px">
            <p class="prace mb_10">OTHER FACILITIES</p>
        </div>
        <div class="col-sm-3"></div>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a href="performanceProfile.php"><img
                    src="img/body_image/body_img1.jpeg" class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Performance Profile of Horses</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a href="horsesInTraining.php"><img
                    src="img/body_image/body_img2.jpeg" class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Trainerwise Horses In Training</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a href="horseRatings.php"><img
                    src="img/body_image/body_img3.jpeg" class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Rating of all Horses</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a
                href="http://erp-1.rwitc.com:8012/rwitc_erp/admin/"><img src="img/body_image/body_img4.jpeg"
                    class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Webportal For Owners / Trainers</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a href="dividends.php"><img
                    src="img/body_image/body_img5.jpeg" class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Tote Dividends</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a
                href="https://www.rwitcraces.com/RaceArchives.aspx"><img src="img/body_image/body_img6.jpeg"
                    class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Video Archives</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a href="moneyLeaders.php"><img
                    src="img/body_image/body_img7.jpeg" class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Money Leaders</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a href="calendar.php"><img
                    src="img/body_image/body_img8.jpeg" class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Racing Fixtures</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a href="sweepstakes.php"><img
                    src="img/body_image/body_img9.jpeg" class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Entries For Sweepstake Races</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
        <div class="col-sm-6 cardrc col-lg-6 col-md-6 col-xl-6"><a href="http://www.indianstudbook.com"><img
                    src="img/body_image/body_img10.jpeg" class="imagecard">
                <div class="racecard-body"><img src="img/rwitc_logo_white.png" class="img_icon">
                    <p class="racecard">Indian Stud Book</p>
                    <div class="racecard2">
                        <p style="text-decoration-line:underline">View Details</p>
                    </div>
                </div>
            </a></div>
    </div>
</div>
<hr>
<div>
    <div style="margin-top:27px">
        <div class="col-sm-12" style="justify-content:center; display:flex;">
            <div class="col-sm-3"></div>
            <div class="col-sm-6" style="text-align:-webkit-center; padding:5px;">
                <p class="prace">Post Race Updates</p>
            </div>
            <div class="col-sm-3"></div>
        </div>
        <div class="container my-4">
            <div class="row g-4 justify-content-center" style="padding: 0px 35px 0px 0px;">
                <?php foreach ($youtubeUploads as $key => $value) { ?>
                    <div class="col-sm-12 col-lg-3 col-md-6 col-xl-3">
                        <div class="card short-card">
                            <iframe src='<?php echo htmlspecialchars($value['link']); ?>' frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                <?php } ?>

                <!-- Card 1 -->
                <!-- <div class="col-sm-12 col-lg-3 col-md-6 col-xl-3">
                    <div class="card short-card">
                        <iframe src="https://www.youtube.com/embed/zcq43kHYo6U" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div> -->

                <!-- Card 2 -->
                <!-- <div class="col-sm-12 col-lg-3 col-md-6 col-xl-3">
                    <div class="card short-card">
                        <iframe src="https://www.youtube.com/embed/s71K7Gfamow" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div> -->

                <!-- Card 3 -->
                <!-- <div class="col-sm-12 col-lg-3 col-md-6 col-xl-3">
                    <div class="card short-card">
                        <iframe src="https://www.youtube.com/embed/4_CtT3kc2oc" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div> -->

                <!-- Card 4 -->
                <!-- <div class="col-sm-12 col-lg-3 col-md-6 col-xl-3">
                    <div class="card short-card">
                        <iframe src="https://www.youtube.com/embed/vlVp2kfKauU" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div> -->
            </div>
        </div>
        <hr>
        <div>
            <!-- <div style="margin-top:27px"> -->
            <div class="col-sm-12" style="justify-content:center; display:flex;">
                <div class="col-sm-3"></div>
                <div class="col-sm-6" style="text-align:-webkit-center; padding:5px;">
                    <p class="prace">SPONSORS</p>
                </div>
                <div class="col-sm-3"></div>
            </div>
            <!-- </div> -->

            <marquee behavior="scroll" direction="left"><?php foreach ($sponsor as $key => $spvalue) { ?><img
                        src="https://rwitc.com/images/sponsors/<?php echo $spvalue['source'] ?>" class="img3"
                        alt="<?php echo $spvalue['title'] ?>" title="<?php echo $spvalue['title'] ?>"><?php } ?></marquee>
            <?php include "footer_nabil.php"; ?>
            <script src="assets/js/jquery.min.js"></script>
            <script src="assets/js/bootstrap.js"></script>
            <script src="assets/js/slick.js" type="text/javascript"></script>
            <script src="assets/js/waypoints.js" type="text/javascript"></script>
            <script src="assets/js/jquery.counterup.js" type="text/javascript"></script>
            <script src="assets/js/jquery.mixitup.js" type="text/javascript"></script>
            <script src="assets/js/jquery.fancybox.pack.js" type="text/javascript"></script>
            <script src="assets/js/custom.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
            <script type="text/javascript">
                $(".owl-carousel").owlCarousel({
                    loop: !0,
                    margin: 10,
                    autoplay: !1,
                    responsiveClass: !0,
                    responsive: {
                        0: {
                            items: 1,
                            nav: !1
                        },
                        600: {
                            items: 3,
                            nav: !1
                        },
                        1e3: {
                            items: 3,
                            nav: !1,
                            loop: !0
                        }
                    }
                })
            </script>