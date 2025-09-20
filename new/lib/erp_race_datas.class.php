<?php
   
    class Erpracedatas{
        var $db;
        function __construct($dbobj) {
            $this->website_url = "http://erp-1.rwitc.com:81/rwitc_erp/service/rwitc_apis/";
            $this->db = $dbobj;    
        }
        
        function getPreRaceDates() {
            $result = array();
            $url = $this->website_url."getPreRaceDates.php";
            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $url);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            $output = curl_exec($handle);
            
            $result = json_decode($output, true);
            return $result;
            
            curl_close($handle);
        }
        
        
        function getAccptDeclRcardDates($table_name, $racedates) {
            $datestr = implode('_', $racedates);
            $result = array();
            $url = $this->website_url."getAccptDeclrRcard.php?table_name=".$table_name."&dates=".$datestr;
            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $url);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            $output = curl_exec($handle);
            $result = json_decode($output, true);
            curl_close($handle);
            
            return $result;
        }
        
        
        function getPostRaceDates() {
            $result = array();
            $url = $this->website_url."getPostRaceDates.php";
            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $url);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            $output = curl_exec($handle);
            
            $result = json_decode($output, true);
            return $result;
            
            curl_close($handle);
        }
        function getPreRace4() {
            return $this->db->getSingleValueArray(self::sqlGetPreRace4());
        }
        
        private static function sqlGetPreRace4(){
            return "SELECT racedate 
                    FROM erp_pre_race GROUP BY racedate  ORDER BY racedate DESC LIMIT 4
                    ";
        }
         function getPreRace() {
            return $this->db->getMultiDimensionalArray(self::sqlGetPreRace());
        }
        
        private static function sqlGetPreRace(){
            return "SELECT id,racedate 
                    FROM erp_pre_race GROUP BY racedate  ORDER BY id DESC 
                    ";
        }

        function deletepreraceByID($id) {
            return $this->db->query(self::sqlDeletepreraceByID($id));
        }
        private static function sqlDeletepreraceByID($id) {
            return "DELETE FROM erp_pre_race 
                    WHERE id=$id
                   ";
        }
        function insertPreRaceDate($date) {
            $this->db->insert(self::sqlInsertPreRaceDate($date));
        }
    
        private static function sqlInsertPreRaceDate($date) {
            return "INSERT INTO erp_pre_race(racedate) VALUES
                   ('$date');
                   ";
        }
        function getPostrace4() {
            return $this->db->getSingleValueArray(self::sqlGetPostrace4());
        }
        
        private static function sqlGetPostrace4(){
            return "SELECT racedate 
                    FROM erp_post_race GROUP BY racedate  ORDER BY racedate DESC LIMIT 4
                    ";
        }
         function getPostrace() {
            return $this->db->getMultiDimensionalArray(self::sqlGetPostrace());
        }
        
        private static function sqlGetPostrace(){
            return "SELECT id,racedate 
                    FROM erp_post_race GROUP BY racedate  ORDER BY id DESC 
                    ";
        }

        function deletePostraceByID($id) {
            return $this->db->query(self::sqlDeletePostraceByID($id));
        }
        private static function sqlDeletePostraceByID($id) {
            return "DELETE FROM erp_post_race 
                    WHERE id=$id
                   ";
        }
        function insertPostraceDate($date) {
            $this->db->insert(self::sqlInsertPostraceDate($date));
        }

        private static function sqlInsertPostraceDate($date) {
            return "INSERT INTO erp_post_race(racedate) VALUES
                   ('$date');
                   ";
        }

        function getHorseseqFromName_enats($horseName) {
            return $this->db->getSingleValue(self::sqlGetHorseseqFromName_enats($horseName));
        }
        
        private static function sqlGetHorseseqFromName_enats($horseName) {       
            return "SELECT horseseq 
                    FROM hmaster_enats WHERE HORSENM='$horseName' ORDER BY horseseq DESC LIMIT 1";                
        }

        function getHorseDetailsByHorseseq_enats($horseseq) {
            return $this->db->getMultiDimensionalArray(self::sqlGetHorseDetailsByHorseseq_enats($horseseq));
        }
    
        private static function sqlGetHorseDetailsByHorseseq_enats($horseseq) {        
            return "SELECT h.HORSENM, h.TRAINERNME,h.SIRE,h.DAM,h.DAMNAT,j.JOCKEYNM,f.*,t.TRAINERNM,t.LISCENCE,d.RACENO as DAYRACENO
                    FROM  fhorse5_erp f
                    LEFT JOIN hmaster_enats h ON f.HORSESEQ=h.HORSESEQ
                    LEFT JOIN jockeys_enats  j ON f.JOCKEY=j.JOCKEY
                    LEFT JOIN trainers_enats t ON h.TRAINER=t.TRAINER
            LEFT JOIN decl_erp d ON f.RACEDATE = d.RACEDATE AND d.HORSESEQ = $horseseq
                    WHERE f.HORSESEQ=$horseseq AND d.`RACENO_SEA` <> '0'
                    ORDER BY f.RACEDATE DESC;
                   ";
                 //  echo "<pre>";print_r("SELECT h.HORSENM, h.TRAINERNME,h.SIRE,h.DAM,h.DAMNAT,j.JOCKEYNM,f.*,t.TRAINERNM,t.LISCENCE,d.RACENO as DAYRACENO FROM  fhorse5_erp f LEFT JOIN hmaster_enats h ON f.HORSESEQ=h.HORSESEQ  LEFT JOIN jockeys_enats  j ON f.JOCKEY=j.JOCKEY LEFT JOIN trainers_enats t ON h.TRAINER=t.TRAINER LEFT JOIN decl_erp d ON f.RACEDATE = d.RACEDATE AND d.HORSESEQ = $horseseq WHERE f.HORSESEQ=$horseseq AND d.`RACENO_SEA` <> '0' ORDER BY f.RACEDATE DESC");exit;
        }
        function getOldHorseDetailsByHorseseq_enats($horseseq) {
            return $this->db->getMultiDimensionalArray(self::sqlGetOldHorseDetailsByHorseseq_enats($horseseq));
        }
        
        private static function sqlGetOldHorseDetailsByHorseseq_enats($horseseq) {
            return "SELECT h.HORSENM, h.TRAINERNME,h.SIRE,h.DAM,h.DAMNAT,j.JOCKEYNM,f.*,t.TRAINERNM,t.LISCENCE,d.RACENO as DAYRACENO
                    FROM ofhorse5 f
                    LEFT JOIN hmaster_enats h ON f.HORSESEQ=h.HORSESEQ
                    LEFT JOIN jockeys_enats j ON f.JOCKEY=j.JOCKEY
                    LEFT JOIN trainers_enats t ON h.TRAINER=t.TRAINER
            LEFT JOIN decl d ON f.RACEDATE = d.RACEDATE AND d.HORSESEQ = $horseseq
                    WHERE f.HORSESEQ=$horseseq
                    ORDER BY f.RACEDATE DESC;
                   ";
        }
        function getAllActiveHorsesByLetter_enats($letter,$limit) { 
            return $this->db->getMultiDimensionalArray(self::sqlGetAllActiveHorsesByLetter_enats($letter,$limit));
        }
        private static function sqlGetAllActiveHorsesByLetter_enats($letter,$limit) {      
            return "SELECT h.HORSESEQ,h.HORSENM
                   FROM hmaster_enats h 
                    WHERE h.HORSENM LIKE '$letter%'
                    ORDER BY h.HORSENM ASC
                    LIMIT 0,$limit                
                    ";    
        }

        function getAllActiveTrainerNames_enats() {
            return $this->db->getSingleValueArray(self::sqlGetAllActiveTrainerNames_enats());
        }
        
        private static function sqlGetAllActiveTrainerNames_enats() {   
            /*return "SELECT DISTINCT(TRAINERNME) 
                    FROM hmaster h ORDER BY TRAINERNME";*/
            return "SELECT DISTINCT(t.TRAINERNM) 
                    FROM trainers t 
                    INNER JOIN hmaster h ON h.`TRAINER` = t.`TRAINER`
                    WHERE ((t.LISCENCE='A' OR t.LISCENCE='B') AND (t.TRAINER != 'CLENT') AND HORSET > 0)
                    ORDER BY t.TRAINERNM";
            
        }

         function getHorseDetailsByDateAndRaceNoenats($date,$raceno) {
            return $this->db->getMultiDimensionalArray(self::sqlGetHorseDetailsByDateAndRaceNoenats($date,$raceno));
        }
        
        private static function sqlGetHorseDetailsByDateAndRaceNoenats($date,$raceno) {
            
            return "SELECT h.HORSENM,h.SIRE,h.DAM,h.OWNERSHIP,t.TRAINERNME,j.JOCKEYNM,f.*
                    FROM fhorse5_erp f
                    INNER JOIN hmaster_enats h ON f.HORSESEQ=h.HORSESEQ
                    INNER JOIN trainers_enats t ON f.TRAINER=t.TRAINER
                    INNER JOIN jockeys_enats j ON f.JOCKEY=j.JOCKEY
                    WHERE f.RACEDATE='$date' AND f.RACENO=$raceno
                    ORDER BY f.PLACING ASC;
                   ";
        }

         function getOldHorseDetailsByDateAndRaceNoenats($date,$raceno) {
            return $this->db->getMultiDimensionalArray(self::sqlGetOldHorseDetailsByDateAndRaceNoenats($date,$raceno));
        }
        
        private static function sqlGetOldHorseDetailsByDateAndRaceNoenats($date,$raceno) {
            return "SELECT h.HORSENM, h.SIRE,h.DAM,h.OWNERSHIP,t.TRAINERNME,j.JOCKEYNM,f.*
                    FROM ofhorse5 f
                    INNER JOIN hmaster_enats h ON f.HORSESEQ=h.HORSESEQ 
                    INNER JOIN trainers_enats t ON f.TRAINER=t.TRAINER
                    INNER JOIN jockeys_enats j ON f.JOCKEY=j.JOCKEY
                    WHERE f.RACEDATE='$date' AND f.RACENO=$raceno
                    ORDER BY f.PLACING ASC;
                   ";
        }

         function getRaceName($racedate,$searaceno) {
           return $this->db->getSingleRowAssoc(self::sqlGetRaceName($racedate,$searaceno));
         }
             
         private static function sqlGetRaceName($racedate,$searaceno) {
           
            return "SELECT RACENAME,RACETERM,DISTANCE
                    FROM racenm_erp r
                    WHERE r.RACEDATE='$racedate' AND r.RACENO=$searaceno
                   ";
         }  
    }
    
    ?>