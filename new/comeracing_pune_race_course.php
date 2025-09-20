<?php 
     include"header.php";
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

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
     /*heading*/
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

    .mar123 li span{
        text-align: justify;
        font-size: 20px;
        font-weight: 600;
    }

    .contain{
        margin-bottom: 3% !important;
    }

   
</style> 
<body>
     <div class="container-fluid">
        <div class="row">
            <div class="text-center" >
                <div class="hclass">
                    <h1><b>The Pune Race Course</b></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container contain">
        <div class="mar123">
            <li><span >Built in 1830.</span></li><br>
            <li><span >Total area: 118.5 acres.</span></li><br>
            <li><span >Additional stabling at Empress Gardens (one km from the Race Course)</span></li><br>
            <li><span >Racing from July to October.</span></li><br>
            <li><span >Highlights: The Pune Derby, The RWITC Gold Cup, Independence Cup, Southern Command Cup and many more.</span></li><br>
            <li><span >Venue for the annual sales of 2-year olds in February.</span></li>
        </div>
    </div>
    <?php 
        include"footer.php";
    ?>         
</body>
</html>
