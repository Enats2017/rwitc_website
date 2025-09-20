<?php
session_start();

include 'config.php';
   
	  $sqlconnection="select * from college where 1=1 ORDER BY name ASC ";
	  $sqlSectionResult=mysqli_query($conn, $sqlconnection);

	  $college_array = array();

	  while($mySection=mysqli_fetch_array($sqlSectionResult)):
		$college_array[] = array(
		  'name' => $mySection['name'],
		  'id' => $mySection['id'],
		  'gallery' => $mySection['gallery'],
		  'banner' => $mySection['banner'],
		  'about' => $mySection['about'],
		  'address' => $mySection['address'],
		  'city' => $mySection['city'],
		  'state' => $mySection['state']
		   );
	  endwhile;

  //echo"<pre>";print_r($college_array);exit;

?>
<?php 
include"header.php";
?>


  <div id="mu-search">
	<div class="mu-search-area">      
	  <button class="mu-search-close"><span class="fa fa-close"></span></button>
	  <div class="container">
		<div class="row">
		  <div class="col-md-12">            
			<form class="mu-search-form">
			  <input type="search" placeholder="Type Your Keyword(s) & Hit Enter">              
			</form>
		  </div>
		</div>
	  </div>
	</div>
  </div>
  

  <tbody>
   
	 <div><p>.</p></div>
	 <div style="text-align: center;" ><h1><b>Our Collaboration</b></h1></div>
	<div>
		
	<div class="card_2" style="border-radius: 21px; margin: 50px;">
		<div class="row">
		  <h1 style="text-align: -webkit-center; margin-top: 53px;">Comming Soon...</h1>
		  </div>
		</div>
	  </div>




	</tbody>  


  
<?php
include"footer.php";
?>