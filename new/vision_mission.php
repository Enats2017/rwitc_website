<?php 
    include"header.php";
    // include".htaccess";
    // include"dbconnection.php";
 
    ?>
<!DOCTYPE html>
<html>
<body>

<style type="text/css">

    .textp{
    line-height: 30px;
    font-size: 16px;
    color: #5b5b5b;
    }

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

        .hclass {
            display: inline-block !important;
            font-size: 20px !important;
            padding: 8px !important;
        }
         h1{
            margin: unset !important;
            font-size: 18px !important;
        }
    }

    /*heading css */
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
   
    /*contentWrapper #leftArea p {font-size: 14px;}
    #leftArea .poolsTable { border-collapse: collapse; }
    #leftArea .poolsTable td { border: 1px solid #BCBEC0; }*/
</style>
<body>
   <div class="container-fluid">
        <div class="row">
            <div class="text-center">
                <div class="hclass">
                    <h1><b>The RWITC Vision & Mission Statement</b></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container">  
         <p class="textp" align="justify">
            RWITC is renowned as the premier racing club in India offering facilities matching the best in the world. It is also the home of the Indian Classics introduced first in 1943 and modelled on the British originals – Classics that are truly national in character.
         </p> 
         <p class="textp" align="justify">
            <b>The following in brief is the Club’s vision and mission statement:</b>
         </p> 
         <ul style="margin-left: 60px">
            <li>
                <p class="textp" align="justify">To ensure quality in its race programmes, racing surfaces, racing environment and conduct as behoves one of Asia's most famous race courses and home to the five Indian Classics.</p>
            </li>
            <li>
                <p class="textp" align="justify">To ensure that race courses at Mumbai and Pune continue to be maintained as world-class racing venues so as to measure up to RWITC's reputation as one of the leading race Clubs in Asia.
            </p>
            </li>
            <li>
                <p class="textp" align="justify">To set the highest standards in the organization and administration of the sport. 
            </p>
            </li>
            <li>
                <p class="textp" align="justify">To provide superior amenities and up-to-date facilities to its racing patrons and members by way of the quality of entertainment, infrastructure and betting facilities.</p>
            </li>
            <li>
                <p class="textp" align="justify">To be totally transparent in every aspect of its working and to be always owner- as well as punter-friendly.</p>
            </li>
            <li>
                <p class="textp" align="justify">To maximize returns from its racing and non-racing activities.</p>
            </li>
            <li>
                <p class="textp" align="justify">To ensure for its sponsors optimum returns on investment.</p>
            </li>
            <li>
                <p class="textp" align="justify">To make horse racing a clean and family-oriented sport.</p>
            </li>
            <li>
                <p class="textp">To provide the best working environment to its staff.</p>
            </li>
            <li>
                <p class="textp" align="justify">To contribute its bit toward social causes and be responsive to the needs of the society in to the best of its abilities. 
                </p>
            </li>
         </ul>
     </div>
  <?php 
        include"footer.php";
    ?>         
</body>
</html>
