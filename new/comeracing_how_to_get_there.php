<?php 
     include"header.php";
?>
<!DOCTYPE html>
<html>
<body>

<style type="text/css">
    
    .textp{
        line-height: 30px;
        font-size: 20px;
        color: #000000;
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
   


 
</style>    
    <div class="container-fluid">
        <div class="row">
            <div class="text-center" style="position: relative;">
                <div class="hclass">
                    <h1><b>How To Get There</b></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <p class="textp">Mumbai Race Course</p>
            <p class="textp">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d60378.851459649566!2d72.74879291787695!3d18.945632096977132!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb6ce08c6304dcc32!2sMahalakshmi%20Race%20Course!5e0!3m2!1sen!2sin!4v1664623453048!5m2!1sen!2sin"  style="border:0;width: 100%;height: 339px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <br>
            <small>
                <a href="https://goo.gl/maps/UQ8HyecL3DhwVnbC7" target="_blank" style="color:#0000FF;text-align:left">
                View Larger Map
                </a>
            </small> 
            </p>
            <hr>
            <p class="textp">Pune Race Course</p>
            <p class="textp">  

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d60535.06790450531!2d73.82671053124999!3d18.508929500000008!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c0354aa4bebd%3A0xe172c323435d288a!2sRoyal%20Western%20India%20Turf%20Club%20Limited!5e0!3m2!1sen!2sin!4v1664623938652!5m2!1sen!2sin" style="border:0;width: 100%;height: 339px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
               <br>
               <small>
                    <a href="https://goo.gl/maps/ZgiCx2Tozavyrqih7" style="color:#0000FF;text-align:left" target="_blank">
                        View Larger Map
                    </a>
               </small>
            </p>
    </div>
  
    <?php 
        include"footer.php";
    ?>         
</body>
</html>
