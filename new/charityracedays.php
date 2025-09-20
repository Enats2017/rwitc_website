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
        display:inline-block;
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
                    <h1><b>Being Rreceptive to social causes</b></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container" align="justify"> 
        <p class="textp">
           The Royal Western India Turf Club has responded to any crisis by way of generous contributions. Apart from raising funds for extraordinary situations like the Gujarat Earthquake, the turf club has earmarked fifteen race days during the Season, the proceeds of which will go to charity. The turf club contributes in excess of Rs. 100 lakhs by way of charity.  
            <br>
        </p>
    </div>
    <?php 
        include"footer.php";
    ?>         
</body>
</html>
