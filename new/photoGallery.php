<?php 
	include"config.php";
	include"header.php";

	if(isset($_GET['date'])){
		$date = $_GET['date'];
	}else{
		$race_date_qyery_image = mysqli_query($conn,"SELECT MAX(racedate) as race_date FROM gallery");
		$date = '';
	    while ($postvalue = mysqli_fetch_assoc($race_date_qyery_image)){
	        $date = $postvalue['race_date'];
	    }
	}


	$datpick = date("m/d/Y",strtotime($date));
	$pageTitle ='Photo Gallery';  
	$imagesList = mysqli_query($conn,"SELECT id,racedate,caption,filename,sponsor_id FROM gallery WHERE racedate = '".$date."' AND sponsor_id = 1 ORDER BY racedate DESC");
?>
<style type="text/css">

	  .hclass {
        text-align: center;
        display: inline-block;
        background-color: #11a14e;
        border-radius: 33px;
        padding: 11px;
        vertical-align: middle !important;
        color: white;
        margin:25px;
    }
    #photoGallery{
    	width:700px;
    	height:550px;
    }
    .galleria-container {
    	background: #cccccc !important; 
    }
    .slideshow-container {
	  max-width: 1000px;
	  position: relative;
	  margin: auto;
	  /*height: 70%;*/
		/*width: 70%;*/
	}
	h1, .h1 {
    font-size: 20px;
   }

	/* Next & previous buttons */
	.prev, .next {
	  cursor: pointer;
	  position: absolute;
	  top: 50%;
	  width: auto;
	  padding: 16px;
	  margin-top: -22px;
	  color: white;
	  font-weight: bold;
	  font-size: 18px;
	  transition: 0.6s ease;
	  border-radius: 0 3px 3px 0;
	  user-select: none;
	}
   
 
	/* Position the "next button" to the right */
	.next {
	  right: 0;
	  border-radius: 3px 0 0 3px;
	}

	/* On hover, add a black background color with a little bit see-through */
	.prev:hover, .next:hover {
	  background-color: rgba(0,0,0,0.8);
	}

	/* Caption text */
	.text {
	  color: #f2f2f2;
	  font-size: 15px;
	  padding: 8px 12px;
	  position: absolute;
	  bottom: 8px;
	  width: 100%;
	  text-align: center;
	}

	/* Number text (1/3 etc) */
	.numbertext {
	  color: #f2f2f2;
	  font-size: 12px;
	  padding: 8px 12px;
	  position: absolute;
	  top: 0;
	}

	/* The dots/bullets/indicators */
	.dot {
	  cursor: pointer;
	  height: 15px;
	  width: 15px;
	  margin: 0 2px;
	  background-color: #bbb;
	  border-radius: 50%;
	  display: inline-block;
	  transition: background-color 0.6s ease;
	}

	.active, .dot:hover {
	  background-color: #717171;
	}

	/* Fading animation */
	.fade {
	  animation-name: fade;
	  animation-duration: 1.5s;
	  opacity: 1 !important;
	}

	@keyframes fade {
	  from {opacity: .4} 
	  to {opacity: 1}
	}

	img{
		
	}
	/* On smaller screens, decrease text size */
	@media only screen and (max-width: 300px) {
	  .prev, .next,.text {font-size: 11px}
	}
	@media (min-width: 320px) {
    .carousel-bg .item {
    background-size: 564px;
    min-height: 276px;
    }  
    .carousel-indicators {
    margin-bottom: 27px;
    }
    }
    @media (min-width: 768px) {
    .carousel-bg .item {
    background-size: cover !important;
    /*background-repeat: no-repeat;*/
    background-position: center;
    padding-top: 29%;
    /*min-height: 750px  !important;*/
    }
    
    .form-label {
		text-align: right;
	    margin-top: 7px;
	    font-size: 15px;
		
    }
 
		h1{
        margin: unset !important;
        font-size: 26px!important;
    }

    @media (max-width: 481px){

    		.hclass {
            display: inline-block !important;
            font-size: 20px !important;
            padding: 2px !important;
        }
        .hclass p{
            font-size: 36px;
        }
        h1{
            margin: unset !important;
            font-size: 18px!important;
        }
       
    }
  
   
</style>
<div class="container-fluid">
        <div class="row">
            <div class="text-center">
              <div class="hclass">
                <h1 class="h1class " ><b><?php echo  "Photos for Race Day ". date("d-M-Y",strtotime($date)); ?></b></h1>
            	</div>
            </div>
        </div>
    </div>
<div class="container">
	<!-- <h2><?php echo  "Photos for Race Day ". date("d-M-Y",strtotime($date)); ?></h2> -->
	<div>
		<form method="get" action="photoGallery.php">
			<div class="row">
				<div class="col-sm-2 col-md-2 ">
				</div>
				<label class="form-label col-sm-2">View Photos:</label>
				<div class="col-sm-3">
					<input type="date" name="date" class="form-control" id="gallery_date" value="<?php echo $date ?>" style="margin-bottom: 10px;" />
				</div>
				<div class="col-sm-2 col-md-2">
					<button type="submit" class="form-control btn btn-success col-sm-3"  name="submit" value="Search" />Search</button>
				</div>
			</div>
		</form>
	</div>
</div>
<br />
<div class="slideshow-container" style="width:60%;margin:auto;padding:10px">
	<?php if (mysqli_num_rows($imagesList)>0 || $date !== "" ) { ?>
		<?php  while($image = mysqli_fetch_assoc($imagesList)) {       
			$dirname = date("d-M-Y",strtotime($image['racedate'])); 
			echo '<div class="mySlides fade">';
			echo '<img src="../rwitc_upload/gallery/'.$dirname.'/'.$image['filename'].'" style="width:100%;">';
			echo '</div>';
		} ?>
	<?php 
		echo '<a class="prev" onclick="plusSlides(-1)">❮</a>';
		echo '<a class="next" onclick="plusSlides(1)">❯</a>';
		} 
	?>
</div>
	<br/>      
</div>
<?php 
    include"footer.php";
?>
<script>
let slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
}
</script>
<?php  //include 'footer.php'; ?>