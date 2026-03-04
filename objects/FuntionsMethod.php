<?php

include 'database.php';
session_start();

class DataOperation extends Connect{

	public $error;

	public function register($tbl_name, $data, $status){
		$sql = '';
		$sql .= "INSERT INTO ".$tbl_name;
		$sql .= "(".implode(",", array_keys($data)).") VALUES ";
		$sql .= "('".implode("','", array_values($data))."')";

		$query = mysqli_query($this->conn, $sql);

		if ($query) {
			exit($status);
		}else{
			exit('Failed to save the data!');
		}

	}

	public function required_validation($fields){
			$count = 0;

			foreach ($fields as $key => $value) {
				if (empty($value)) {
					$count = $count + 1;
				 return	$this->error = '<p class="text-danger">'.$key.' is required!</p>';				
			}
		}
	}


	function getUser($userid){

		$query = "SELECT * FROM user_information where id = ".$userid;
		$result = $this->conn->query($query);

		$userdata = $result->fetch_array();
		$username = $userdata['username'];
		return $username;

		return $userid;

	}

	function updatingg($tbl_name, $data, $id){

			 $sql = '';
			 $sql2 = '';
			$sql1 ="UPDATE ".$tbl_name." SET ";

			foreach ($data as $key => $value) {
			$sql2 .= $key." = '".$value."' , ";
			}
			
			$sql3=rtrim($sql2,", ");
			$sql .=$sql1.$sql3." WHERE id = ".$id;
			$query = mysqli_query($this->conn, $sql);

		if ($query) {
			exit("Successfully updated!!!");
		}else{
			exit($sql);
		}

	}



}



?>