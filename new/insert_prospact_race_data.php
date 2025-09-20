<?php 
header('Access-Control-Allow-Origin: *');
error_reporting(E_ALL);
ini_set("display_errors", 1);
require_once('config.php');
$file = 'C:\xampp\htdocs\rwitc_erp\service\service.txt';

$handle = fopen($file, 'a+'); 
$data = file_get_contents('php://input');
$datas = json_decode($data,true);
$Itemapi = new Itemapi();
$value = $Itemapi->getitem($datas, $handle);
// $value = $Itemapi->UpdatePurchasePrize($datas, $handle);
// $value = $Itemapi->UpdateVolumeHSN($datas, $handle);
// $value = $Itemapi->UpdateUnitPrize($datas, $handle);
echo 'done';exit;
exit(json_encode($value));

class Itemapi {
	public $conn;
	public function __construct() {
		// Create connection
		// $this->conn = new mysqli(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
		$this->conn = new mysqli("localhost", "rwitc", "S4Y@3tAZ@GvLJ1", "rwitc_erp");
		// Check connection
		if ($this->conn->connect_error) {
			die("Connection failed: " . $this->conn->connect_error);
		}
	}
	public function escape($value, $conn) {
		return $conn->real_escape_string($value);
	}
	public function getLastId($conn){
		return $conn->insert_id;
	}
	public function query($sql, $conn) {
		$query = $conn->query($sql);
		if (!$conn->errno){
			if (isset($query->num_rows)) {
				$data = array();
				while ($row = $query->fetch_assoc()) {
					$data[] = $row;
				}
				$result = new stdClass();
				$result->num_rows = $query->num_rows;
				$result->row = isset($data[0]) ? $data[0] : array();
				$result->rows = $data;
				unset($data);
				$query->close();
				return $result;
			} else{
				return true;
			}
		} else {
			throw new ErrorException('Error: ' . $conn->error . '<br />Error No: ' . $conn->errno . '<br />' . $sql);
			exit();
		}
	}

	public function getitem($data = array(), $handle){ 
		
		$filename = 'prospect.csv';
       	$row = 1;
       	$data_count = 1;
       	$med_data = array();
       	$final_datas = array();
       	if (($handle = fopen($filename, "r")) !== FALSE) {
       		// $this->query("TRUNCATE medicine", $this->conn);
		    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		    	$final_horse_ownerid = 0;
		        if($row == 1){ 
		        	$row++; 
		        	continue;
		        }
				// echo'<pre>';
				// print_r($data);
				// exit;

		        $race_date       = $data[0];				   
		        $race_num       = $data[1];				   
		        $race_name       = $data[2];				   
		        $day_narr       = $data[3];				   
				$narr   = $data[4];
		        $distance      = $data[5];
        		
        		$medicine = $this->query("SELECT * FROM `racenm` where `RACEDATE` = '".date('Y-m-d', strtotime($race_date))."' AND RACENO = '".$race_num."'",$this->conn);
        		if($medicine->num_rows == 0 ){
        			$this->query("INSERT INTO `racenm` SET RACEDATE = '".date('Y-m-d', strtotime($race_date))."', RACENO = '".$race_num."', RACENAME ='".$this->escape($race_name,$this->conn)."', DISTANCE = '".$distance."' ",$this->conn);
        			$data_count++;
        		} else {
				    // echo'<pre>';
					// print_r($medicine);
					// exit;
        		}
		    }//exit;
	    	$valid = 1;	
		}
    	// echo "<pre>";print_r($med_data);exit;
		fclose($handle);
		if($valid == 1){
			echo "Data Updated Done";
			// $string_version = json_encode($med_data);
			echo $data_count;
			exit;
		} else {
			echo "Update Fail ";
			exit;
		}
	}


	

}

?>
