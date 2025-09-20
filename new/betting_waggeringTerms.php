<?php 
     include"header.php";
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

</style>   
     <div class="container-fluid">
        <div class="row">
            <div class="text-center">
                <div class="hclass">
                    <h1><b>Terms About Wagering</b></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container" align="justify"> 
        <p class="textp">
            <b>Evens or Even Money </b><br>
            When your stake equals your winnings, e.g., an investment of Rs 10 fetching a return of another Rs 10, totaling to Rs 20 including the investment. 
        </p> 
        <br>
        <p class="textp">
            <b>Odds-on </b><br>
            When the returns are less than your investment. For example, if a horse you back is at 80/100, a bet of Rs 100 will return Rs 180 which includes your investment. 
        </p> 
        <br>
        <p class="textp">
               <b>Starting Price </b><br>
              The odds offered on a horse at the time of the start of the race and at which bets are settled by the official bookmakers. 
        </p> 
        <br>
        <p class="textp">
            <b>Place</b><br>
              First, second or third position at the finish. 
        </p> 
        <br>
        <p class="textp">
            <b>Place Bet</b><br>
            Wager on a horse to finish first, second or third. Place bets are given upto two places if there are 4 or more runners; upto three places if there are 8 or more runners.
        </p> 
    </div>
  
    <?php 
        include"footer.php";
    ?>         
</body>
</html>
