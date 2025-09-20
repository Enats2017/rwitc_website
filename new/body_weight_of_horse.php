<?php 
include 'header.php';
include 'config.php';
$season_close = mysqli_query($conn,"SELECT *  FROM  season_close_erp  WHERE season_close_status = 0 ORDER BY id DESC LIMIT 1");
$season_info = array();
$season_start_date = date('Y-m-d');
$season_end_date = $season_start_date;
if($season_close->num_rows > 0){
	while ($hvalue = mysqli_fetch_assoc($season_close)){
		$season_start_date = $hvalue['season_date'];
		$season_name = $hvalue['season'];
	}
}
$runs_data_sql = mysqli_query($conn,"SELECT horsenm,raceno,HORSEWT  FROM horse_weight_data WHERE cracedate >= '".$season_start_date."' AND cracedate <= '".$season_end_date."' ORDER BY cracedate ASC");
$runs_data_horse_wise = array();
while ($hvalue = mysqli_fetch_assoc($runs_data_sql)){
  	if($hvalue['HORSEWT'] != '' && $hvalue['HORSEWT'] != 'NR'){
        $total_HORSEWT = $hvalue['HORSEWT'];
        $explode_HORSEWT = explode('.',$hvalue['HORSEWT']);
        if(isset($explode_HORSEWT[0]) && isset($explode_HORSEWT[1])){
            if($explode_HORSEWT[0] == 0 && $explode_HORSEWT[1] == 0) {  
              	$total_HORSEWT = 0;
            } elseif($explode_HORSEWT[0] != 0 && ($explode_HORSEWT[1] == '0' || $explode_HORSEWT[1] == '')){
                $total_HORSEWT = $explode_HORSEWT[0];
            }
            $hvalue['HORSEWT'] =  $total_HORSEWT;
        }
    }
	$runs_data_horse_wise[$hvalue['horsenm']][] = $hvalue;
}
$horsename = '';
if (isset($_POST['submit']) && isset($_POST['horsename']) && $_POST['horsename'] != '') {
	$horsename = $_POST['horsename'];
	$sql = "SELECT *  FROM horse_weight_data WHERE  horsenm LIKE '%".$horsename."%' and cracedate >= '".$season_start_date."' AND cracedate <= '".$season_end_date."' GROUP BY horsenm ORDER BY horsenm ASC";
} else {
	$sql = "SELECT *  FROM horse_weight_data WHERE  cracedate >= '".$season_start_date."' AND cracedate <= '".$season_end_date."' GROUP BY horsenm ORDER BY horsenm ASC";
}
$results = mysqli_query($conn,$sql);
$horseBodyWeights = array();
while ($hvalue = mysqli_fetch_assoc($results)){
	$horse_wise_runs = array();
	if(isset($runs_data_horse_wise[$hvalue['horsenm']])){
		$horse_wise_runs = $runs_data_horse_wise[$hvalue['horsenm']];
	}
  	$horseBodyWeights[$hvalue['horsenm']] = $horse_wise_runs ;
}
?>
<style type="text/css">
	.weight{
		color: red;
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

        h1{
            margin: unset !important;
            font-size: 18px!important;
        }

        .mar123{
        	margin-bottom: 10px;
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
            <h1><b>Body Weight of Horses</b></h1>
        </div>
    </div>
</div>
<br>
<div class="container">
	<form name='horseSearch' method="POST" autocomplete="off" action="">
		<div class="row">
			<label class="col-sm-2 text-center form-label">Search By Horse Name</label>
			<div class="col-sm-4 mar123" >
				<input id="horsename" placeholder="Enter Horsename Here" class="form-control" onkeyup="horsedata(this.value)" value="<?php echo $horsename; ?>" name="horsename">
			</div>
			<div class="col-sm-2">
				<input type="submit" name="submit" class="form-control btn btn-primary" value="submit" />
			</div>
		</div>
	</form>
</div>
<br>
<div class="container" style="overflow-x: auto;">
	<table class="table table-bordered">
	    <tr>
	        <th class="thwhite alignLeft" colspan="21">Body Weight of Horses are shown in (<span style='color:red;'>RED</span>)</th>
	    </tr>
	    <tr>
	        <th>HORSE</th>
	        <th>R1</th>
	        <th>R2</th>
	        <th>R3</th>
	        <th>R4</th>
	        <th>R5</th>
	        <th>R6</th>
	        <th>R7</th>
	        <th>R8</th>
	        <th>R9</th>
	        <th>R10</th>
	        <th>R11</th>
	        <th>R12</th>
	        <th>R13</th>
	        <th>R14</th>
	        <th>R15</th>
	        <th>R16</th>
	        <th>R17</th>
	        <th>R18</th>
	        <th>R19</th>
	        <th>R20</th>
	    </tr>
	    <?php foreach ($horseBodyWeights as $wei => $weight) { ?> 
	        <tr>
	            <td class="alignLeft"><?php echo $wei; ?></td>
	            <?php 
	                if(!empty($weight)){
                       	for ($i=0;$i<=19;$i++) { 
                         	if(isset($weight[$i]['raceno'])){
                              	if ($weight[$i]['HORSEWT'] == 0) {
                               		$weight[$i]['HORSEWT']= "NR";
                              	}	
                               	echo "<td>{$weight[$i]["raceno"]}(<span class='weight'>{$weight[$i]["HORSEWT"]}</span>)</td>"; 
                            } else {
                              	echo "<td>&nbsp;</td>";
                            }
                      	}
	                } else {
	                	echo "<td>&nbsp;</td>";
	               	}
	            ?>
	        </tr> 
	    <?php } ?>
	</table>
</div>
<?php include 'footer.php'; ?>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
	function horsedata(value){
		$.ajax({
			url: 'getdata.php?route=horseweight_erp&letter='+value,
			success: function(json) {
				var obj = JSON.parse(json)
				const arr = [];
				$.each(obj, function(index1,value1) {
					arr.push(value1['hname']);

				});
				console.log(arr);
				$( "#horsename" ).autocomplete({
					source: arr
				});
			}
		});
	}
	$( "#horsename" ).autocomplete({
		select: function( event, ui ) {
			var hname = ui.item['label'];
			console.log(hname);
			$("#horsename").val(hname);
		}
	});
</script>