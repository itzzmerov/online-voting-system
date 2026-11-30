<?php
	session_start();
	include 'includes/conn.php';

	if(isset($_POST['login'])){
		$voter = $_POST['voter'];
		$password = $_POST['password'];

		$stmt = $conn->prepare("SELECT * FROM voters WHERE voters_id = ?");
		$stmt->bind_param('s', $voter);
		$stmt->execute();
		$query = $stmt->get_result();

		if($query->num_rows < 1){
			$_SESSION['error'] = 'Cannot find user with that ID. Please try again!';
		}
		else{
			$row = $query->fetch_assoc();
			if(password_verify($password, $row['password'])){
				$_SESSION['voter'] = $row['id'];
			}
			else{
				$_SESSION['error'] = 'Incorrect password. Please try again!';
			}
		}
		
	}
	else{
		$_SESSION['error'] = 'Please provide your Voters ID and Password to continue!';
	}

	header('location: home.php');

?>