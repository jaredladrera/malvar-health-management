<?php

class Connect{

	public $conn;

	public function __construct(){
		$this->conn = mysqli_connect("localhost", "root", "", "malvar_health");
		if (!$this->conn) {
			echo "Not Connected";
		}
	}


}


// $obj = new Connection();
// $obj->conn();

?>