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
   
</style>  
    <div class="container-fluid">
        <div class="row">
            <div class="text-center">
                <div class="hclass">
                    <h1><b>Board of Appeal</b></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container" align="justify"> 
        <p class="textp">
            The Board of Appeal deals with the appeals preferred against the decision of the Stewards of the Club.
          <br>
          
            Its six members are elected by the Club members in accordance with the Articles of Association of the Club. 1/3rd of the members, i.e. two members, retire in rotation at each Annual General Meeting and in their place two new members are elected by Club members at the Annual General Meeting.
          <br>
          
            In addition, there is a Government nominee on the Board of Appeal, usually the Additional Chief Secretary, Government of Maharashtra, Home Department.
        </p>
                         
        <p class="textp"><b>The following are members of the Board of Appeal at present: </b></p>
            <ul style="margin-left: 60px">
                  <li class="textp"> Mr. Shivlal R. Daga, Chairman</li> 
                  <li class="textp"> Dr. Iqbal Singh Chahal, I. A. S. (Govt. Nominee) </li>                        
                  <li class="textp"> Mr. Dilip P. Goculdas</li>
                  <li class="textp"> Mr. Asif Lampwala</li>
		  <li class="textp"> Ms. Zinia Lawyer</li>		  
                  <li class="textp"> Mr. Hoshang J. Nazir</li>
                  <li class="textp"> Mr. Gulamhusein A. Vahanvaty</li>
            </ul>
    </div>
  
    <?php 
        include"footer.php";
    ?>         
</body>
</html>
