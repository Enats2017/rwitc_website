<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
    $race_types = array(
        'Handicaps'        => 'Handicaps',
        'Acceptance'        => 'Acceptance',
        'Declarations'      => 'Declaration',
        'Race_card'         => 'Race Card',
        'Race_results'      => 'Race Results',
        'Rating_change'     => 'Rating Change',
        'Raceday_report'    => 'Raceday Report',
        'AllhorseRating'    => 'All Horse Rating',
    );
    if (isset($_GET['type'])) {
        $type = $_GET['type'];
    } else {
        $type = '';
    }
    if (isset($_GET['race_date'])) {
        $race_date = $_GET['race_date'];
    } else {
        $race_date = date("d-m-Y");
    }echo "<pre>";print_r($race_date);exit;
?>
<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
        <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
        <title>Race Day Pull Website</title>
    </head>
  <body>
        <div class="container">
            <h2 class="text-center mt-3">Race Day Activity Pull On Website</h2>
            <form action="pull_website_content.php" method="post" id="form_sub">
                <div class="row">
                    <div class="mt-3 mb-3"></div>
                    <div class="col-sm-2">
                        <label><b style="font-weight:bold">Race Report</b></label>
                    </div>
                    <div class="col-sm-2">
                        <select class="form-select" name="report_type" aria-label="Default select example">
                            <?php foreach ($race_types as $rkey => $rvalue) { ?>
                                <?php if ($rkey == $type) { ?>
                                    <option selected="selected" value="<?php echo $rkey ?>"><?php echo $rvalue ?></option>
                                <?php } else { ?>
                                    <option value="<?php echo $rkey ?>"><?php echo $rvalue ?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="col-sm-2">
                        <label><b style="font-weight:bold">Race Date</b></label>
                    </div>
                    <div class="col-sm-2">
                        <!--<input class="form-control" name="race_date" type="text" value="01-01-1970">-->
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar-date-fill"></i></span>
                            <input id="datepicker" value="<?php echo $race_date; ?>" name="race_date" class="form-control" id="race_date" type="text" placeholder="dd/mm/yyyy" required>                                               
                        </div>
                    </div>
                    
                    <div class="col-sm-2">
                        <button type="submit" name="submit" class="btn btn-primary">Pull Content</button>
                    </div>
                    
                    <div class="col-sm-2">
                        <button id="remove" type="submit" name="remove" class="btn btn-danger">Remove Content</button>
                    </div>
                </div>
            </form>
        </div>
         
    
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js" integrity="sha384-SR1sx49pcuLnqZUnnPwx6FCym0wLsk5JZuNx2bPPENzswTNFaQU1RDvt3wT4gWFG" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.min.js" integrity="sha384-j0CNLUeiqtyaRmlzUHCPZ+Gy5fQu0dQ6eZ/xAww941Ai1SxSY+0EQqNXNE6DZiVc" crossorigin="anonymous"></script>
    -->
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
    
//     $('#remove').click(function() {
//         var conn = confirm('Do You want to Save');				
// 		if(conn != false){
		
//             console.log('yes');
//           $('#form_sub').submit();
//         }
//     });
    
  $( function() {
    $( "#datepicker" ).datepicker(
        {
        dateFormat: "dd-mm-yy"
        }
    );
  } );
  </script>
  </body>
</html>