<?php

class dbconection{

var $dbLink=0;

var $img_src=0;
var $URl='';

/*var $Host="localhost";//-- database host name

var $User_r="root";//-- database user name

var $Pass_r="";//-- database password

var $DB="comfortinn";//-- database name*/







var $Host="localhost";//-- database host name - 

var $User_r="root";//-- database user name -- 

var $Pass_r="";//-- database password --

var $DB="rwitc_web";//-- database name 

// $this->img_src = "http://localhost/university/";

function dbRead(){

	if (!mysqli_connect($this->Host,$this->User_r,$this->Pass_r, $this->DB)):

		die("Unable to connect to SQL server");

	endif;



	$this->dbLink=mysqli_connect($this->Host,$this->User_r,$this->Pass_r, $this->DB);
	$this->img_src = "https://alpesaeducationservices.com/rwitc_web/admin/";
	$this->URL = "https://alpesaeducationservices.com/rwitc_web/";

	}

}

?>