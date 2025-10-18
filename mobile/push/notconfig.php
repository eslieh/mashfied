<?php
class Notification {     
    private $conn;
    private $notificationTable = "notifications";     	
    public $not_id;
    public $unique_id;
    public $to_id;
    public $not_text;
    public $date;
    public $community_id;
    public $feed_id; 
	public $squad_id; 
    
    public function __construct($db){
        $this->conn = $db;
    }	
	
	function listNotification(){
		$q = mysqli_query($conn, "SELECT* FROM users WHERE unique_id = '{$_SESSION['unique_id']}'");
    	$user = mysqli_fetch_assoc($q);	
		$last = $user['lastnotid'];
		$stmt = mysqli_query($conn, "SELECT * FROM notifications WHERE to_id = '{$_SESSION['unique_id']}' AND not_id > '{$last}'  ORDER BY date Desc LIMIT 9 ");	
		$result = $stmt->get_result();
			
		return $result;	
	}	
		
}
?>