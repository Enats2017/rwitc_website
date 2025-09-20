<?php
    header("Content-Type: text/html; charset=ISO-8859-1");
    include"header.php";
    include"bootstrap.php";
    include "config.php";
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
        margin: 25px 0px 6px;
    }
    </style>
        <div class="container">
          <div class="text-center">
              <div class="hclass">
                  <h1><b>Stewards Notices</b></h1>
              </div>
          </div>
        </div>
        <br>
        <div class="container">
            <?php 
                if(isset($_GET['id'])){
                    $id = $_GET['id'];
                }

                if ($id > 0) {
                   try{ 
                       $sql = "SELECT id,title,racedate,filename FROM stewards_report WHERE id=$id ";
                       $result = mysqli_query($conn,$sql);
                       if(mysqli_num_rows($result) > 0 ){
                            while($reportDet = mysqli_fetch_assoc($result)){
                               echo "<a href='/new/stewardsReport.php'>Back</a><br />";
                               include_once('../staticpages/stewards_report/'.$reportDet['filename']); 
                            }
                       } 
                   } catch (Exception $err) {
                       echo "<a href='/new/stewardsReport.php'>Back</a><br />";
                       echo "No Stewards Report Found";
                   }
                } else {
                   $allReports = array();
                    $sql11 = "SELECT id,title,racedate,filename FROM stewards_report ORDER BY racedate DESC ";
                    $result11 = mysqli_query($conn,$sql11);
                    if(mysqli_num_rows($result11) > 0 ){
                        while($allReports1 = mysqli_fetch_assoc($result11)){
                            $allReports[] = $allReports1 ;
                        }    
                    }  
                }    

            ?>
        </div>
        <?php if(!empty($allReports)){  ?>  
            <div class="container">
                <div class="row">
                    <table class="table table-bordered">
                        <tr>
                            <th>DATE</th>
                            <th>TITLE</th>
                        </tr>
                        <?php foreach ($allReports as $report) { ?>
                        <tr>                        
                            <td><?php echo date("d-m-y",strtotime($report['racedate'])); ?></td>
                            <td><a href='/new/stewardsReport.php?id=<?php echo $report['id']; ?>'><?php echo $report['title']; ?></a></td>                       
                        </tr>
                        <?php } ?>     
                    </table>    
                </div>        
            </div>
        <?php } ?>
    </div> 
<?php 
    include"footer.php";
?>  
<script>
    function download_fun(){
      var monthNames = [
        "January", "February", "March",
        "April", "May", "June", "July",
        "August", "September", "October",
        "November", "December"
      ];
      var date = new Date();
      var day = date.getDate();
      var monthIndex = date.getMonth();
      var year = date.getFullYear();
      start_date = year + '-' + monthIndex + '-01'
      //start_date = '2016-4-01';
      
      var CurrentDate = new Date();
      CurrentDate.setMonth(CurrentDate.getMonth() + 6);
      var day = CurrentDate.getDate();
      var monthIndex = CurrentDate.getMonth();
      var year = CurrentDate.getFullYear();
      end_date = year + '-' + monthIndex + '-' + day
      
      $.ajax({
         url: 'lib/fetchCalendar.php?start='+start_date+'&end='+end_date,
         dataType: 'json',
         success: function(data) {
            var cal = ics();
            for(i=0; i<data.length; i++){
              cal.addEvent(data[i]['title'], data[i]['title'], data[i]['title'], data[i]['start']+' 0:00 pm', data[i]['start']+' 0:00 pm');
            }
            cal.download();
            //window.location.reload();
         }
      });
      /*
      var cal = ics();
      cal.addEvent('Data Event', 'This is an all day event', 'Nome, AK', '8/7/2016', '8/7/2016');
      cal.download();
      window.location.reload();
      */
    }
</script>
<script type="text/javascript">
    $('#calendar').fullCalendar({
        editable: false,
        disableDragging : true,
        //height: 300,
        aspectRatio : 1.2,
        
        events:'/rwitc_web/lib/fetchCalendar.php',           
        loading:function(bool) {
            if(bool)$('#loading').show();
            else $('#loading').hide();
        },
        eventClick: function(event) {
            if (event.url) {
                window.open(event.url);
                return false;
            }           
        }    
    });
</script>