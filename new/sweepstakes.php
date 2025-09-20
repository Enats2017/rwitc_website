<?php 



    header("Content-Type: text/html; charset=ISO-8859-1");

    include "config.php";

    include "header.php";



    if(isset($_GET['id']) && $_GET['id'] != 0){

        $sweeptstakeID = $_GET['id'];

    }else{

        $sweeptstakeID = 0;

    }



    // fetch all articles

    if ($sweeptstakeID == 0) {

        $allSweepstake = mysqli_query($conn,"SELECT id,sweepstake_date,title,comments,filename FROM sweepstakes ORDER BY sweepstake_date ASC");

    }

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

<body>

     <div class="container">

        <div class="text-center">

            <div class="hclass">

                <h1><b>Sweep Stakes</b></h1>

            </div>

        </div>

    </div>

    <div class="container" style="" >

        <?php if($sweeptstakeID == 0) { ?>

            <table class="table table-bordered">

                    <tr>

                        <th style="text-align:left;">DATE</th>

                        <th style="text-align:left;">RACE</th>                    

                    </tr>

                    <?php foreach ($allSweepstake as $sweepstakeInfo) { ?>

                        <tr>                        

                            <td style="text-align:left;"><?php echo date("d M Y",strtotime($sweepstakeInfo['sweepstake_date'])); ?></td>

                            <td class="alignLeft" style="padding-left: 5px;text-align:left;">

                              <a style="display: inline-block;" href="../staticpages/sweepstakes/<?php echo $sweepstakeInfo['filename'] ?>"><b><?php echo $sweepstakeInfo['title']; ?></b></a><br />

                              <?php /*<a style="display: inline-block;" href='/new/sweepstakes.php?id=<?php echo $sweepstakeInfo['id']; ?>'><b><?php echo $sweepstakeInfo['title']; ?></b></a><br />*/ ?>

                                (<?php echo $sweepstakeInfo['comments']; ?>)

                            </td>                           

                        </tr>

                    <?php } ?>

            </table>

        <?php }elseif($sweeptstakeID > 0) { ?>

            <?php $sweepstakeDetails = mysqli_query($conn,"SELECT id,sweepstake_date,title,comments,filename FROM sweepstakes WHERE id='".$sweeptstakeID."'");

            $value = mysqli_fetch_assoc($sweepstakeDetails); ?>

            <iframe style="width:100%; height:100%;" frameBorder="0" src="../staticpages/sweepstakes/<?php echo $value['filename'] ?>" title="description"></iframe>

            <!-- include_once('../staticpages/sweepstakes/'.$value['filename']); -->





      <?php   } ?> 

    </div>

<?php 

    include"footer.php";

?>   