<?php 
	include 'header.php';
	include 'config.php';

	$horsename = '';
	if (isset($_POST['submit']) && isset($_POST['horsename']) && $_POST['horsename'] != '') {
		$horsename = $_POST['horsename'];
		$sql = "SELECT * FROM horsewt WHERE HORSENAME LIKE '%".$horsename."%' ORDER BY HORSENAME";
	}else{
		$sql = "SELECT * FROM horsewt ORDER BY HORSENAME";
	}
	$results = mysqli_query($conn,$sql);

	$horseBodyWeights = array();
	if ($results->num_rows > 0) {
		while ($hvalue = mysqli_fetch_assoc($results)){
			$horseBodyWeights[] = $hvalue;
		}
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
	        <th class="thwhite alignLeft" colspan="16">Body Weight of Horses are shown in (<span style='color:red;'>RED</span>)</th>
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
	    </tr>
	    <?php foreach ($horseBodyWeights as $weight) { ?> 
	        <tr>
	            <td class="alignLeft"><?php echo $weight['HORSENAME']; ?></td>
	            <?php 
	                for ($i=1;$i<=15;$i++) { 
	                    if ($weight["R$i"] == 0 && $weight["W$i"] == 0)    {
	                        echo "<td>&nbsp;</td>";
	                    } else{
	                        if ($weight["W$i"] == 0) {
	                            $weight["W$i"] = "NR";
	                        }
	                        echo "<td>{$weight["R$i"]}(<span class='weight'>{$weight["W$i"]}</span>)</td>";     
	                    }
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
			url: 'getdata.php?route=horseweight&letter='+value,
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