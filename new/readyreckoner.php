<?php include 'header.php'; ?>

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
    <div class="container" >
        <div class="text-center" style="overflow-x:auto">
            <div class="hclass">
                <h1><b>READY RECKONER</b></h1>
            </div>
        </div>
    </div>
    <div class="container" style="overflow-x:auto">
    	<?php  include_once('../horseracing/readyreckoner.htm'); ?>
    </div>
<?php include 'footer.php'; ?>
