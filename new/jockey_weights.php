<?php
    header("Content-Type: text/html; charset=ISO-8859-1");
	include_once('header.php');
?>

<style type="text/css">
     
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
        <div class="text-center">
            <div class="hclass">
                <h1><b>Jockey's Riding Weight</b></h1>
            </div>
        </div>
    </div>
    <div class="container" style="text-align: -webkit-center;overflow-x:auto">
    	<?php
    	include_once('../rwitc_upload/static/RIDINGWEIGHT.HTM');
    	?>
    </div>
<?php
	include_once('footer.php');
?>
