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
                    <h1><b>Categories of Members</b></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container" align="justify" > 
            <ul>
                <p class="textp"> Club Membership (the only category with voting rights) </p>
                <br \="">
                <p class="textp"> Life Membership </p>
                <br \="">
                <p class="textp"> Stand Membership (presently discontinued) </p>
                <br \="">
                <p class="textp"> Lady Stand Membership </p>
                <br \="">
                <p class="textp"> Invitee </p>
                <br \="">
                <p class="textp">Service Membership</p>
                <br \="">
                <p class="textp">Temporary Membership</p>
                <br \="">
                <p class="textp">Local Membership of the Turf Club House at Pune</p>
                <br \="">
                <p class="textp">Local Corporate Membership of the Turf Club House at Pune</p>
                <br \="">
                <p class="textp">Short Term Associates</p>
                <br \="">
            </ul>
    </div>
  
    <?php 
        include"footer.php";
    ?>         
</body>
</html>
