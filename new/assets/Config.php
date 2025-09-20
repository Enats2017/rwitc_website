<?php

$SiteTitle="Comfort Inn Nashville Downtown";

$SiteName="Comfort Inn Nashville Downtown";

$SiteDescription="Comfort Inn Nashville Downtown";

$SiteKeyword="Comfort Inn Nashville Downtown";

$SiteDefaultEmail="info@ultratechcenter.com";

$SiteURL="http://comfortinnnashvilledowntown.com/";

$PageTitle=$SiteTitle;


// Image Source


/*foreach (array('_GET', '_POST', '_COOKIE', '_SERVER') as $_SG) {

    foreach ($$_SG as $_SGK => $_SGV) {

        $$_SGK = $_SGV;

    }

}*/


$servername = "localhost";
$username = "root";
$password = "";
$db="university";

// Create connection
$conn = mysqli_connect($servername, $username, $password,$db );

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully";

$id = 'id';
$img_src = "http://localhost//university/admin/";


?>