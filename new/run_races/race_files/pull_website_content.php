<?php
$race_date = date('Y-m-d');
$pagename = '#';
$remove = 0;

$website_url = 'http://erp-1.rwitc.com:81/rwitc_erp/system/storage/download/';
if(isset($_POST['submit'])) {
    if($_POST['report_type'] != '' && $_POST['race_date'] != '') {
        $race_date = date('Y-m-d', strtotime($_POST['race_date']));
        $report_string = $_POST['report_type'].'_'.$race_date.'.html';
        if($_POST['report_type'] == 'Handicaps') {
            $pagename = 'erp_handcaps';
            $url = $website_url."handicaps_website/".$report_string;
        } elseif($_POST['report_type'] == 'Acceptance') {
            $pagename = 'erp_acceptances';
            $url = $website_url."acceptance_website/".$report_string;
        } elseif($_POST['report_type'] == 'Declarations') {
            $pagename = 'erp_declarations';
            $url = $website_url."declaration_website/".$report_string;
        }elseif($_POST['report_type'] == 'Race_card') {
            $pagename = 'erp_racecard';
            $url = $website_url."racecard_website/".$report_string;
        }elseif($_POST['report_type'] == 'Race_results') {
            $pagename = 'erp_raceresult';
            $url = $website_url."race_result_website/".$report_string;
        }elseif($_POST['report_type'] == 'Rating_change') {
            $pagename = 'erp_ratingchange';
            $url = $website_url."rating_change_website/".$report_string;
        }elseif($_POST['report_type'] == 'AllhorseRating') {
            $report_string = $_POST['report_type'].'.html';
            $pagename = 'erp_allratingchange';
            $url = $website_url."allhorserating_website/".$report_string;
        }
             
        $handle = curl_init();
        curl_setopt($handle, CURLOPT_URL, $url);
        curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($handle);
        
        $file = fopen('../'.$report_string,"w");
        fwrite($file,$output);
        fclose($file);
        curl_close($handle);
    }
} else {
    $report = '';
    if(isset($_POST['remove'])) {
        if($_POST['report_type'] != '' && $_POST['race_date'] != '') {
            $remove = 1;
            $race_date = date('Y-m-d', strtotime($_POST['race_date']));
            $report_string = $_POST['report_type'].'_'.$race_date.'.html';
            if($_POST['report_type'] == 'Handicaps') {
                $report = "Handicaps";
                $pagename = 'erp_handcaps';
                $url = $website_url."handicaps_website/".$report_string;
            } elseif($_POST['report_type'] == 'Acceptance') {
                $report = "Acceptance";
                $pagename = 'erp_acceptances';
                $url = $website_url."acceptance_website/".$report_string;
            } elseif($_POST['report_type'] == 'Declarations') {
                $report = "Declarations";
                $pagename = 'erp_declarations';
                $url = $website_url."declaration_website/".$report_string;
            }elseif($_POST['report_type'] == 'Race_card') {
                $report = "Race Card";
                $pagename = 'erp_racecard';
                $url = $website_url."/racecard_website/".$report_string;
            }elseif($_POST['report_type'] == 'Race_results') {
                $report = "Race Result";
                $pagename = 'erp_raceresult';
                $url = $website_url."/race_result_website/".$report_string;
            }elseif($_POST['report_type'] == 'Rating_change') {
                $report = "Rating Change";
                $pagename = 'erp_ratingchange';
                $url = $website_url."rating_change_website/".$report_string;
            }elseif($_POST['report_type'] == 'AllhorseRating') {
                $report = "All Horse Rating";
                $pagename = 'erp_allratingchange';
                $url = $website_url."allhorserating_website/".$report_string;
            }
            
           $html = "<div id='leftArea' class='col-lg-9'>";
                $html .= "<div class='pageHeader'>";
                    $html .= "<div class='pageHeading'>";
                        $html .= "<div class='subHeading'>Download ".$report."</div>";
                        $html .= "<div class='subHeading'>ROYAL WESTERN INDIA TURF CLUB.</div>";
                        $html .= "<div class='subHeading'>";
                           $html .= " MUMBAI MEETING 2020-2021, EIGHTEENTH DAY, ".$race_date;
                        $html .= "</div>";
                        $html .= "<h3 class='clearfix'>".$report."</h3>";
                        $html .= "<div class='subHeading'>Click on a horse to know its Performance Profile @ RWITC</div>";
                    $html .= "</div>";
                $html .= "</div>";
                $html .= "<br>";
                $html .= "<table class='table'>";
                    $html .= "<tbody>";
                        $html .= "<tr>";
                            $html .="Report Updating Soon";
                        $html .= "</tr>";
                    $html .= "</tbody>";
                $html .= "</table>";
            $html .= "</div>";
            
            $file = fopen('../'.$report_string,"w");
            fwrite($file,$html);
            fclose($file);
            // echo '<pre>';
            // print_r($_POST);
            // exit;
        }
    }
}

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
    <title>Pull</title>
  </head>
  <body>
        <div class="container">
            <div class="mt-3 mb-3"></div>
            <div class="row">
                <div class="pull-right mt-3 mb-3">
                    <a href="https://www.rwitc.com/<?php echo $pagename ?>.php?date=<?php echo $race_date; ?>" class="btn btn-primary">Back</a>
                </div>
            </div>
            <?php if($remove == 0) { ?>
                <div class="alert alert-success col-sm-10">
                    <h3>Pull Success !</h3>
                </div>
            </div>
            
            <?php } else { ?>
            
                <div class="alert alert-success col-sm-10">
                    <h3>Content Remove Success !</h3>
                </div>
            <?php }  ?>
        </div>
         
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>

    
   
  </body>
</html>