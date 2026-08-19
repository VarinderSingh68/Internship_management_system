<?php
include 'config.php';

$message = "";
$msgType = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	$org_name   = trim($_POST['org_name']);
	$email      = trim($_POST['email']);
	$password   = $_POST['password'];
	$first_name = trim($_POST['first_name']);
	$last_name  = trim($_POST['last_name']);
	$mobile     = trim($_POST['mobile']);

	if($org_name == "" || $email == "" || $password == "" || $first_name == "" || $last_name == "" || $mobile == ""){
		$message = "Please fill all the fields.";
		$msgType = "error";
	} else {

		$check = mysqli_query($conn, "SELECT id FROM register WHERE email = '".mysqli_real_escape_string($conn,$email)."'");

		if(mysqli_num_rows($check) > 0){
			$message = "This email is already registered.";
			$msgType = "error";
		} else {

			$hashedPass = password_hash($password, PASSWORD_DEFAULT);

			$sql = "INSERT INTO register (org_name, email, password, first_name, last_name, mobile)
					VALUES ('".mysqli_real_escape_string($conn,$org_name)."',
							'".mysqli_real_escape_string($conn,$email)."',
							'".$hashedPass."',
							'".mysqli_real_escape_string($conn,$first_name)."',
							'".mysqli_real_escape_string($conn,$last_name)."',
							'".mysqli_real_escape_string($conn,$mobile)."')";

			if(mysqli_query($conn, $sql)){
				$message = "Company registered successfully.";
				$msgType = "success";
			} else {
				$message = "Something went wrong: " . mysqli_error($conn);
				$msgType = "error";
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employer Registration</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="topbar">
	<h1>Internship Management System</h1>
	<div>
		<a href="index.php">Dashboard</a>
		<a href="add_internship.php">Add Internship</a>
	</div>
</div>

<div class="container">
	<h2>Company Registration</h2>

	<?php if($message != ""): ?>
		<div class="msg <?php echo $msgType; ?>"><?php echo $message; ?></div>
	<?php endif; ?>

	<form method="POST" action="register.php">

		<label>Organisation Name</label>
		<input type="text" name="org_name" required>

		<label>Official Email Address</label>
		<input type="email" name="email" required>

		<label>Password</label>
		<input type="password" name="password" required>

		<label>First Name</label>
		<input type="text" name="first_name" required>

		<label>Last Name</label>
		<input type="text" name="last_name" required>

		<label>Mobile Number</label>
		<input type="text" name="mobile" pattern="[0-9]{10}" title="Enter 10 digit mobile number" required>

		<div class="btn-row">
			<input type="submit" value="Register">
			<input type="reset" value="Reset">
		</div>

	</form>

	<a class="back-link" href="index.php">&laquo; Back to dashboard</a>
</div>

</body>
</html>
