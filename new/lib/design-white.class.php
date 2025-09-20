<?php
class Design{
    var $jqueryJs,$js,$css,$bodyAttr;
    function startPage($pageTitle,$articleData=array()) {
        $url = 'https://'.$_SERVER['HTTP_HOST'].''.$_SERVER['REQUEST_URI'];
        $metaOGUrl = $url;//'https://www.rw1.space2let.com';
        $metaOGTitle = 'Royal Western India Turf Club (RWITC)';
        $metaOGDescription = 'Royal Western India Turf Club (RWITC)';
        $metaOGImage = '/rwitc_web/images/newdesign/rwitcLogo.png';
        if (count($articleData) > 0) {
            //$articleData['title'] = 'Test Title';
            $metaOGUrl = '/rwitc_web/viewArticles.php?id='.getParameterNumber('id');
            $metaOGTitle = $articleData['title'];
            $metaOGDescription = $articleData['title'];
            $metaOGImage = '/rwitc_web/images/newdesign/rwitcLogo.png';
        }
    $main_file = 'assets/css/main.css';
    //echo $_SERVER['DOCUMENT_ROOT'];exit;
    //$mtime = filemtime($_SERVER['DOCUMENT_ROOT'] .'/rwitc_website/assets/css/main.css');
    $mtime = filemtime('assets/css/main.css');
    $main_css = $main_file.'?version='.$mtime;
    $base_href = BASE_HREF;
        echo <<< PAGESTART
<!DOCTYPE html>
<html>

    <head>
    <title>Home - RWITC</title>
    <base href="{$base_href}" />
    <title>RWITC</title>
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico" />
    <meta name="google-site-verification" content="NmaRSR1lflAt0uctM01UOUmyghX9SWYL7bPsu_1b78Q" />
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta http-equiv="content-language" content="en">
    <meta name="author" content="RWITC">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Royal Western India Turf Club">
    <meta name="keywords" content="Royal Western India Turf Club, RWITC">
    <meta name="revisit-after" content="4 days">
    <meta name="google-site-verification" content="40YqU8CUU2lplCO_m0t500_1r2UDSmkQIeXtJCfQQGw" />

    <meta property="og:url" content="{$metaOGUrl}" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{$metaOGTitle}" />
    <meta property="og:description" content="{$metaOGDescription}" />
    <meta property="og:image" content="{$metaOGImage}" />
    
    <!-- <script type="text/javascript" src="assets/gz_files/rwitc.min.js"></script>
      <link rel="stylesheet" href="assets/gz_files/rwitc.min.css">
      <link href='https://fonts.googleapis.com/css?family=Roboto+Condensed' rel='stylesheet' type='text/css'>
      <link rel="stylesheet" href="assets/css/main.min.css"> -->
    <link rel="stylesheet" href="assets/css/owl.carousel.css">

      <script type="text/javascript" src="//code.jquery.com/jquery-1.10.2.js"></script>
      <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
      <link href="assets/css/jquery.countdown.css" rel="stylesheet" type="text/css">
    
    <script type="text/javascript" src="/rwitc_web/assets/js/superfish.js"></script>
    <script type="text/javascript" src="assets/js/supersubs.js"></script>
    <script type="text/javascript" src="assets/js/jquery.vticker-min.js"></script>
    <script type="text/javascript" src="assets/js/jquery.marquee.js"></script>
    <script type="text/javascript" src="assets/js/owl.carousel.min.js"></script>
    <script type="text/javascript" src="assets/js/flipclock.min.js"></script>
    <script type="text/javascript" src="assets/js/count-down.js"></script>
    <script type="text/javascript" src="assets/min_js/enhance.min.js"></script>
    <script type="text/javascript" src="assets/js/jquery.countdown.min.js?v=1.0.0.0"></script>
    <!-- Why is this jquery included, when it is not used -->
    <!-- <script language="javascript" type="text/javascript" src="/js/jquery.cycle.all.js"></script> -->
    <link rel="manifest" href="manifest.json">
    <link rel="apple-touch-icon" href="logo_rwitc.jpeg">
    <script src="index.js"></script>


    <script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/flipclock.css">


    <link rel="stylesheet" type="text/css" href="assets/css/superfish.css" media="screen">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <!-- Custom styles for our template -->
    <link rel="stylesheet" href="assets/css/bootstrap-theme.css" media="screen" >
    <link href='https://fonts.googleapis.com/css?family=Roboto+Condensed' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="{$main_css}">
      {$this->js}
      {$this->css}
   <script type="text/javascript">
     $(window).load(sidebar_sticky_update);
     $(window).resize(sidebar_sticky_update);

    function sidebar_sticky_update(){
        var viewportWidth = $(window).width();
        console.log(viewportWidth);
        if (viewportWidth < 500) {
            $('.weather_class').hide();
        } else {
            $('.weather_class').show();
        }
    }
   /*HCTObj = new jQuery.noConflict();
   HCTObj(function(){


});
    */
    $(function(){
       $(".dropdown-menu > li > a.trigger").on("click",function(e){
        var current=$(this).next();
        var grandparent=$(this).parent().parent();
        if($(this).hasClass('left-caret')||$(this).hasClass('right-caret'))
            $(this).toggleClass('right-caret left-caret');
        grandparent.find('.left-caret').not(this).toggleClass('right-caret left-caret');
        grandparent.find(".sub-menu:visible").not(current).hide();
        current.toggle();
        e.stopPropagation();
    });
    $(".dropdown-menu > li > a:not(.trigger)").on("click",function(){
        var root=$(this).closest('.dropdown');
        root.find('.left-caret').toggleClass('right-caret left-caret');
        root.find('.sub-menu:visible').hide();
    });
           /* $('#ticker').cycle({
                fx:      'scrollLeft',
                speed : 2000,
                timeout:  6000
            });*/
            /*$('#banner').cycle({
                fx:      'fade',
                speed : 1000 ,
                width: 700,
                height: 250
            });*/
       $('marquee#sponsorBlock').marquee('pointer').mouseover(function () {
            $(this).trigger('stop');
        }).mouseout(function () {
            $(this).trigger('start');
        }).mousemove(function (event) {
            if ($(this).data('drag') == true) {
                this.scrollLeft = $(this).data('scrollX') + ($(this).data('x') - event.clientX);
            }
        }).mousedown(function (event) {
           $(this).data('drag', true).data('x', event.clientX).data('scrollX', this.scrollLeft);
        }).mouseup(function () {
            $(this).data('drag', false);
        });
       /* $('.daySponsor').cycle({
                    fx: 'fade',
                    speed : 1000 ,
                    width: '125px',
                    height: '125px'
        });*/
        {$this->jqueryJs}
        $('#username').focus(function(){
            if ($(this).val() == "Email") {
                $(this).val('');
            }
        });
        $('#username').focusout(function(){
            if ($.trim($(this).val()) == '') {
                $(this).val('Email');
            }
        });

        $('#password').focus(function(){
            if ($(this).val() == "Password") {
                $(this).val('');
            }
        });
        $('#password').focusout(function(){
            if ($.trim($(this).val()) == '') {
                $(this).val('Password');
            }
        });

        });
    </script>
    <script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-28228814-1']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>
<meta name="google-site-verification" content="ENeGh2_Z_Q82czmvYSwqrfw3hrhJS1GFORSYktDgCXs" />
</head>
<body>
PAGESTART;
    }


    function liveBoxes(){
        require_once("dbTools.php");
        $db = new dbTool();
        $raceObj = new Racedata($db);
        $linkbox = $raceObj->getconfig_datas(2);
        if ($linkbox == 'Y') {
        //if (LINKSBOX) {
            echo <<< MEDIA_TIPS

<ul id="rightLinkslive" class="clearfix rightLinkslive">
    <li>
        <a href="liveresults.php" class="colour1">
            <img src="/images/newdesign/live.png" alt="">
            <span class="rightTitle">LIVE RESULTS</span>
        </a>
    </li>

    <li>
        <a href="rwitc_upload/static/live/MEDIATIPS.HTM" class="colour2">
            <img src="/images/newdesign/media.png" alt="">
            <span class="rightTitle">MEDIA TIPS</span>
        </a>
    </li>
    <li>
        <a href="rwitc_upload/static/live/UPDATES.HTM" class="colour3">
            <img src="/images/newdesign/updates.png" alt="">
            <span class="rightTitle">UPDATES</span>
        </a>
    </li>
    <li>
        <a href="rwitc_upload/static/live/ODDS.HTM" class="colour4">
            <img src="/images/newdesign/odds.png" alt="">
            <span class="rightTitle">CHANGING ODDS</span>
        </a>
    </li>
</ul>

MEDIA_TIPS;
        }
    }

    function liveBox() {
        require_once("dbTools.php");
        $db = new dbTool();
        $raceObj = new Racedata($db);
        $oddsbox = $raceObj->getconfig_datas(1);
        $finalresbox = $raceObj->getconfig_datas(3);

        if ($oddsbox == 'Y') {
        //if (ODDSBOX) {
            echo <<< ODDS_CONTENT
                <!--<div class="square">
                         <div class="squareHeader">
                            <img src='images/tv.gif' alt='Race Telecast' />
                            <span style="padding-top: 8px;font-size:12px;"><a href="http://www.mumbairaces.com/live.php">Race Telecast</a></span>
                        </div>
                 </div>-->
                 <br />

                <script type='text/javascript'>
                function updateOdds() {
                      /*$(".odds").html('Updating...');*/
                      $.ajax({
                        type: 'GET',
                        url: 'live.php?mode=odds',
                        timeout: 2000,
                        /*beforeSend: function() {
                          $(".odds").html('Updating...');
                        },*/
                        success: function(data) {
                                /*console.log(data);*/
                            /*alert(data);*/
                                if (data!=0) {
                                    /*alert(data);*/
                                    $(".odds").html(data);
                } else {
                                    /*$(".odds").html('Updating...');*/
                    /*$(".odds").html('')*/;
                                }
                            window.setTimeout(updateOdds, 10000);
                        },
                        error: function (XMLHttpRequest, textStatus, errorThrown) {
                console.log('in error odds');
                            $(".odds").html('Retrying server...');
                            window.setTimeout(updateOdds, 10000);
                        }
                      });
                }
                 updateOdds();

                 </script>
ODDS_CONTENT;
        }
        if ($finalresbox == 'Y') {
        //if (FINALRESBOX) {
            echo <<< FINAL_CONTENT

                <script type='text/javascript'>
                function updateFinal() {
                  $(".final_div").html('Updating...');
                  $.ajax({
                    type: 'GET',
                    url: 'live.php?mode=final',
                    timeout: 2000,
                    success: function(data) {
                        console.log(data);
                        /*$(".final_div").html('');*/
            
                        $(".final_div").html(data);
                        /*$(".final_div").html('');*/
                        window.setTimeout(updateFinal, 120000);
                    },
                    error: function (XMLHttpRequest, textStatus, errorThrown) {
                      $(".final_div").html('Retrying server...');
                      window.setTimeout(updateFinal, 10000);
                    }
                  })
                }
               /*$('#final_div').vTicker( {
                showItems: 1,
                height: 170,
                animation: 'fade',
                mousePause: true,
                pause: 5000
                });
*/
                 updateFinal();
                 </script>
FINAL_CONTENT;
        }


    }
    function writeLogoTickerMenuHome() {
        require_once('race.class.php');

        echo <<<TICKER
   <!-- Fixed navbar -->
    <div id="header">

            <!-- <div class="container"> -->
                <div class="navbar-header logo">

                    <a class="navbar-brand" href="https://www.rwitc.com/"><img src="assets/images/logo.png"></a>
                </div>
                <div class="navbar-header logo" style="display:none;">
                    <a class="navbar-brand"><img src="assets/images/evening_logo.png"></a>
                </div>
                <div class="navbar-header logo" style="display:none;">
                    <a class="navbar-brand" href="https://www.rwitc.com/"><img src="assets/images/derby_logo.png"></a>
                </div>
                <div class="navbar-header logo" style="display:none;">
                    <p id="title"><b>The 2018 Kingfisher Ultra Indian Derby Weekend</b></p>
                </div>
                <div class="navbar-header logo" style="margin-left: 10%;">
                    <p id="title">
                        <b>ROYAL WESTERN INDIA TURF CLUB, LTD.</b> <br />
                        <b style="font-size: 20px;"></b>
                    </p>
                </div>
                <div class="navbar-header logo" style="display:none;">
                    <a class="navbar-brand" href="https://www.rwitc.com/"><img src="assets/images/derby_logo.png"></a>
                </div>
                <div class="navbar-collapse collapse ">
                    <!--<ul class="nav navbar-nav">
                        
                        <li><p id="title">ROYAL WESTERN INDIA TURF CLUB</p></li>
                        
                    </ul>-->
                    <div class="rightlogo">
                        <a href="feedback.php">
                            <img src="assets/images/rightlogo.png">
                        </a>
                    </div>
                    <div class="socialmedia">
                        <div style="text-align:center;">
                            <a href="https://www.facebook.com/rwitcmumbai/" target="_blank"><img src="assets/images/fb.png"></a>
                            <a href="https://twitter.com/rwitcmumbai" target="_blank"><img src="assets/images/twit.png"></a>
                            <a href="https://www.instagram.com/rwitcmumbai/" target="_blank"><img src="assets/images/insta.png"></a>
                        </div>
                        <div class="timer" style="display:none;">
                            <ul id="example">
                                <div class="start" style="font-weight:bold;">Countdown to the Indian Derby</div>
                                <li><span class="days">00</span><p class="days_text">Days</p></li>
                                <li class="seperator">:</li>
                                <li><span class="hours">00</span><p class="hours_text">Hours</p></li>
                                <li class="seperator">:</li>
                                <li><span class="minutes">00</span><p class="minutes_text">Minutes</p></li>
                                <li class="seperator">:</li>
                                <li><span class="seconds">00</span><p class="seconds_text">Seconds</p></li>
                            </ul>
                            <script>
                                /*
                                $(window).load(function(){
                                  $('.hcaption').hcaptions();
                                });
                                $(selector).hcaptions({
                                    effect: "fade"
                                });
                                */
                            </script>
                        </div>
                        <script type="text/javascript" src="assets/js/set_countdown.js"></script>
                    </div>

                <!-- </div> -->

            </div>


    </div>

TICKER;
        self::siteMenu();
    }

    function writeLogoTickerMenu() {
        require_once('lib/race.class.php');
        $dbObj = new dbTool();
        $raceObj = new Racedata($dbObj);
        $galleryDate = $raceObj->getMaxDate('racedate','gallery');
        self::siteMenu();
    }

    function siteMenu() {
        $url = 'https://'.$_SERVER['HTTP_HOST'].''.$_SERVER['REQUEST_URI'];
        $metaOGUrl = $url;//'https://www.rwitc.com';
        $metaOGTitle = 'Royal Western India Turf Club (RWITC)';
        
        
    }

    function openDiv($id="",$class="") {
        echo "<div id='$id' class='$class'>";
    }

    function closeDiv() {
        echo "</div>";
    }


    function rightArea() {
        require_once("dbTools.php");
        $db = new dbTool();
        $raceObj = new Racedata($db);
        $oddsbox = $raceObj->getconfig_datas(1);
        $linkbox = $raceObj->getconfig_datas(2);
        $finalresbox = $raceObj->getconfig_datas(3);

        echo '<div id="rightArea" class="col-lg-3">';

        if ($linkbox == 'Y') {
        //if (LINKSBOX) {
            echo <<< MEDIA_TIPS

MEDIA_TIPS;
        }
        if ($oddsbox == 'Y') {
        //if (ODDSBOX) {
            echo <<< ODDS_CONTENT

ODDS_CONTENT;
        }
        if ($finalresbox == 'Y') {
        //if (FINALRESBOX) {
            echo <<< FINAL_CONTENT

FINAL_CONTENT;
        }
    }


    function rightSponsor()
    {
        require_once("dbTools.php");
        $db = new dbTool();
        $raceObj = new Racedata($db);
        $sponsoroftheday_datas = $raceObj->getsponsoroftheday_datas();
        $sponsorofthday = '';
        foreach($sponsoroftheday_datas as $skey => $svalue){
            if($skey == 0){
                $sponsorofthday .= '<div class="item active">';
                    $link = $svalue['link'];
                    if($svalue['link'] != ''){
                        $sponsorofthday .= '<a href="'.$link.'">';
                            $sponsorofthday .= '<img width="150" height="150" src="images/sponsors/'.$svalue['source'].'" alt="'.$svalue['title'].'" title="'.$svalue['title'].'" />';
                        $sponsorofthday .= '<a>';
                    } else {
                        $sponsorofthday .= '<img width="150" height="150" src="images/sponsors/'.$svalue['source'].'" alt="'.$svalue['title'].'" title="'.$svalue['title'].'" />';
                    } 
                $sponsorofthday .= '</div>';
            } else {
                $sponsorofthday .= '<div class="item">';
                    $link = $svalue['link'];
                    if($svalue['link'] != ''){
                        $sponsorofthday .= '<a href="'.$link.'">';
                            $sponsorofthday .= '<img width="150" height="150" src="images/sponsors/'.$svalue['source'].'" alt="'.$svalue['title'].'" title="'.$svalue['title'].'" />';
                        $sponsorofthday .= '</a>';
                    } else {
                        $sponsorofthday .= '<img width="150" height="150" src="images/sponsors/'.$svalue['source'].'" alt="'.$svalue['title'].'" title="'.$svalue['title'].'" />';
                    }
                $sponsorofthday .= '</div>';
            }
        }
        echo <<< RIGHT_FOOTER
            <div class="col-lg-12 col-xs-12 col-sm-6 col-md-6">
                <div class="row">
                    <div class="sponserborder" id="sponsorside" style="margin-top:0px !important;padding-left: 25px !important;padding-right: 25px !important;">
                        <div class="sponsorLabel">
                            <img src="assets/images/sponserheader.png">
                        </div>
                        <div class="daySponsor">
                            <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                                <!-- Indicators -->
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                $sponsorofthday     
                                <!--
                                    <div class="item active">
                                        <img width="150" height="150" src="rwitc_upload/sponsor/rwitc.jpg" alt='Sponsor of the day' />
                                    </div>
                                    <div class="item">
                                       <img width="150" height="150" src="rwitc_upload/sponsor/rwitc.jpg" alt='Sponsor of the day' />
                                    </div>
                                -->
                                <!-- Controls -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
RIGHT_FOOTER;
    }

    function pageClose(){
        
    }


    function endPage() {
        require_once("dbTools.php");
        $db = new dbTool();
        //$sponsorList = DIR_BASE."rwitc_upload/sponsor_scroll.inc";
        //$sponsors = file_get_contents($sponsorList);
        $raceObj = new Racedata($db);
        $sponsor_datas = $raceObj->getsponsor_datas();
        $sponsors = '';
        foreach($sponsor_datas as $skey => $svalue){
            $link = $svalue['link'];
            if($svalue['link'] != ''){
                $sponsors .= '<a href="'.$link.'">';
                    $sponsors .= '<img src="images/sponsors/'.$svalue['source'].'" alt="'.$svalue['title'].'" title="'.$svalue['title'].'"  style="margin-left: 14px; margin-right: 14px;"/>';
                $sponsors .= '<a>';
            } else {
                $sponsors .= '<img src="images/sponsors/'.$svalue['source'].'" alt="'.$svalue['title'].'" title="'.$svalue['title'].'" style="margin-left: 14px; margin-right: 14px;" />';
            }
        }
        //echo $sponsors;exit;
        echo <<< FOOTER
       
</div>
</div>
</div>
</body>
</html>
FOOTER;
    }
}// class end ?>