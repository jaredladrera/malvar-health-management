<?php

include 'FuntionsMethod.php';

$obj = new DataOperation;

if (isset($_POST['key'])) {
	$key = $_POST['key'];
	$success = '';

	if ($key == 'register') {

		$success = "You are now register";

		$mydata = array(
			"full_name" => $_POST['full_name'],
			"address" => $_POST['address'],
			"contact_number" => $_POST['contact'],
			"gender" => $_POST['gender'],
			"username" => $_POST['uname'],
			"password" => $_POST['pword'],
			"status" => "user"
		);

		$obj->register('user_information', $mydata, $success);

	}

	if ($key == 'login') {
		
		$username = $obj->conn->real_escape_string($_POST['username']);
		$password = $obj->conn->real_escape_string($_POST['password']);

				$query = $obj->conn->query("SELECT * from user_information where username = '$username' and password = '$password'");

				if ($query) {
					
					if ($query->num_rows > 0) {
						
						$data = $query->fetch_array();
						$_SESSION['uid'] = $data['id'];
						$_SESSION['status'] = $data['status'];

						if ($data['status'] == 'user') {
							exit('okay');
						}elseif ($data['status'] == 'admin') {
							exit('admin');
						}
					}else{ exit("<p class='text-danger'>Username and Password not match!</p>"); }							
					
				}else{exit("error");}

	}//function

	if ($key == 'invalid') {

		$username = $obj->conn->real_escape_string($_POST['username']);
		$password = $obj->conn->real_escape_string($_POST['password']);

		$fields = array(
			'Username' => $username,
			'Password' => $password
		);

		exit($obj->required_validation($fields));
		
	}


	if ($key == 'add_patient') {

		$success = 'Patient Saved!';

		$patient = array(

			'firstname' => $obj->conn->real_escape_string($_POST['pfname']),
			'lastname' => $obj->conn->real_escape_string($_POST['plname']),
			'middle_name' => $obj->conn->real_escape_string($_POST['pmiddle']),
			'suffix' => $obj->conn->real_escape_string($_POST['psuffix']),
			'gender' => $obj->conn->real_escape_string($_POST['pgender']),
			'birthday' => $obj->conn->real_escape_string($_POST['pbday']),
			'birthplace' => $obj->conn->real_escape_string($_POST['pbirthplace']),
			'contact_number' => $obj->conn->real_escape_string($_POST['pcontact']),
			'resident_address' => $obj->conn->real_escape_string($_POST['paddress']),
			'education' => $obj->conn->real_escape_string($_POST['peducation']),
			'employment_status' => $obj->conn->real_escape_string($_POST['pemployment']),
			'family_member' => $obj->conn->real_escape_string($_POST['pfamilymember']),
			'civil_status' => $obj->conn->real_escape_string($_POST['pcivilstatus']),
			'spause_name' => $obj->conn->real_escape_string($_POST['pspause']),
			'maiden_name' => $obj->conn->real_escape_string($_POST['pmaiden']),
			'dswd' => $obj->conn->real_escape_string($_POST['pdswd']),
			'facility_household_no' => $obj->conn->real_escape_string($_POST['pfacility']),
			'fourpiece_member' => $obj->conn->real_escape_string($_POST['pmember']),
			'household_number' => $obj->conn->real_escape_string($_POST['phousehold']),
			'philhealth_member' => $obj->conn->real_escape_string($_POST['pphilhealthmember']),
			'status_type' => $obj->conn->real_escape_string($_POST['pstatus']),
			'philhealth_number' => $obj->conn->real_escape_string($_POST['pphilhealthnumber']),
			'if_member_ph' => $obj->conn->real_escape_string($_POST['pcategory']),
			'primary_care_benefits' => $obj->conn->real_escape_string($_POST['pcarebenefits']),

		);


		$obj->register('patient_information', $patient, $success);

	}//endfunction


	if ($key == 'getall_patient') {
			$start = $obj->conn->real_escape_string($_POST['start']);
			$end = $obj->conn->real_escape_string($_POST['end']);


			$sql = $obj->conn->query("SELECT * from patient_information limit $start, $end");


			if ($sql->num_rows > 0) {
				$response = "";
				while($data = $sql->fetch_array()) {
					$response .= '
						<tr>
							<td id="details_name_'.$data["id"].'">'.$data["firstname"].' '.$data['lastname'].'</td>
							<td>'.$data["resident_address"].'</td>
							<td>'.$data["gender"].'</td>
							<td>
							
								<button type="button" class="btn btn-info" onclick="details('.$data["id"].')"><i class="fa fa-eye"></i></button>
								
								<button class="btn btn-danger" onclick="delete_patient('.$data["id"].')" ><i class="fa fa-trash"></i></button>
							</td>
						</tr>
					';
				}
				exit($response);
			}else
				exit('full');
			


	}//endfunction

	if ($key == 'patient_details') {
		
		$id = $obj->conn->real_escape_string($_POST['row_id']);
		$query = $obj->conn->query("SELECT * from patient_information where id = '$id'");

		$d = $query->fetch_array();

		$det = array(
			'p_id' => $d['id'],
			'name' => $d['firstname'],
			'lname' => $d['lastname'],
			'mname' => $d['middle_name'],
			'suffix' => $d['suffix'],
			'gender' => $d['gender'],
			'bday' => $d['birthday'],
			'bplace' => $d['birthplace'],
			'contact' => $d['contact_number'],
			'resident' => $d['resident_address'],
			'education' => $d['education'],
			'emloyment' => $d['employment_status'],
			'famember' => $d['family_member'],
			'civil' => $d['civil_status'],
			'spause' => $d['spause_name'],
			'maiden' => $d['maiden_name'],
			'dswd' => $d['dswd'],
			'fhn' => $d['facility_household_no'], //facility household no
			'fpm' => $d['fourpiece_member'], //4piece
			'hn' => $d['household_number'], //household number
			'phm' => $d['philhealth_member'], //philhealth member
			'status' => $d['status_type'],
			'phn' => $d['philhealth_number'], //philhealth number
			'ifmember' => $d['if_member_ph'],
			'pcb' => $d['primary_care_benefits']
		);

		exit(json_encode($det));

	}//end


		if ($key == 'delete_patient') {
			
			$id = $obj->conn->real_escape_string($_POST['row_id']);

			$obj->conn->query("DELETE FROM patient_information WHERE id='$id'");
			exit('Successfully Deleted!');
			
		}//end function


		if ($key == 'update_data') {
		
			$id = $obj->conn->real_escape_string($_POST['d_id']);
			$patient = array(

			'firstname' => $obj->conn->real_escape_string($_POST['d_fname']),
			'lastname' => $obj->conn->real_escape_string($_POST['d_lname']),
			'middle_name' => $obj->conn->real_escape_string($_POST['d_middle']),
			'suffix' => $obj->conn->real_escape_string($_POST['d_suffix']),
			'gender' => $obj->conn->real_escape_string($_POST['d_gender']),
			'birthday' => $obj->conn->real_escape_string($_POST['d_bday']),
			'birthplace' => $obj->conn->real_escape_string($_POST['d_birthplace']),
			'contact_number' => $obj->conn->real_escape_string($_POST['d_contact']),
			'resident_address' => $obj->conn->real_escape_string($_POST['d_address']),
			'education' => $obj->conn->real_escape_string($_POST['d_education']),
			'employment_status' => $obj->conn->real_escape_string($_POST['d_employment']),
			'family_member' => $obj->conn->real_escape_string($_POST['d_famember']),
			'civil_status' => $obj->conn->real_escape_string($_POST['d_civil']),
			'spause_name' => $obj->conn->real_escape_string($_POST['d_spause']),
			'maiden_name' => $obj->conn->real_escape_string($_POST['d_maiden']),
			'dswd' => $obj->conn->real_escape_string($_POST['d_dswd']),
			'facility_household_no' => $obj->conn->real_escape_string($_POST['d_facility']),
			'fourpiece_member' => $obj->conn->real_escape_string($_POST['d_member']),
			'household_number' => $obj->conn->real_escape_string($_POST['d_household']),
			'philhealth_member' => $obj->conn->real_escape_string($_POST['d_philhealth_member']),
			'status_type' => $obj->conn->real_escape_string($_POST['d_status']),
			'philhealth_number' => $obj->conn->real_escape_string($_POST['d_philhealth_no']),
			'if_member_ph' => $obj->conn->real_escape_string($_POST['d_category']),
			'primary_care_benefits' => $obj->conn->real_escape_string($_POST['d_care_benefits']),

		);

			$obj->updatingg('patient_information', $patient, $id);

		}



}


?>