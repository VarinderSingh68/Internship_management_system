<?php
include 'config.php';

$message = "";
$msgType = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	$company_id       = (int)$_POST['company_id'];
	$internship_name = trim($_POST['internship_name']);
	$location         = trim($_POST['location']);
	$duration         = trim($_POST['duration']);
	$stipend          = trim($_POST['stipend']);
	$last_date        = trim($_POST['last_date']);

	if($company_id <= 0 || $internship_name == "" || $location == "" || $duration == "" || $stipend == "" || $last_date == ""){
		$message = "Please fill all the fields.";
		$msgType = "error";
	} else {

		$companyRes = mysqli_query($conn, "SELECT org_name FROM register WHERE id = $company_id");
		$company = mysqli_fetch_assoc($companyRes);

		$sql = "INSERT INTO add_internship (company_id, internship_name, location, duration, stipend, last_date, posted_by)
				VALUES ($company_id,
						'".mysqli_real_escape_string($conn,$internship_name)."',
						'".mysqli_real_escape_string($conn,$location)."',
						'".mysqli_real_escape_string($conn,$duration)."',
						'".mysqli_real_escape_string($conn,$stipend)."',
						'".mysqli_real_escape_string($conn,$last_date)."',
						'".mysqli_real_escape_string($conn,$company['org_name'])."')";

		if(mysqli_query($conn, $sql)){
			$message = "Internship added successfully.";
			$msgType = "success";
		} else {
			$message = "Something went wrong: " . mysqli_error($conn);
			$msgType = "error";
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Internship</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="topbar">
	<h1>Internship Management System</h1>
	<div>
		<a href="index.php">Dashboard</a>
		<a href="view_internship.php">View Internships</a>
	</div>
</div>

<div class="container">
	<h2>New Internship</h2>

	<?php if($message != ""): ?>
		<div class="msg <?php echo $msgType; ?>"><?php echo $message; ?></div>
	<?php endif; ?>

	<form method="POST" action="add_internship.php">

		<label>Posting Company</label>
		<select name="company_id" required>
			<option value="">-- Select registered company --</option>
			<?php
			$companies = mysqli_query($conn, "SELECT id, org_name FROM register ORDER BY org_name");
			while($c = mysqli_fetch_assoc($companies)):
			?>
			<option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['org_name']); ?></option>
			<?php endwhile; ?>
		</select>

		<label>Internship Name</label>
		<input type="text" name="internship_name" required>

		<label>Location</label>
		<input type="text" name="location" required>

		<label>Duration</label>
		<input type="text" name="duration" placeholder="e.g. 3 Months" required>

		<label>Stipend</label>
		<input type="text" name="stipend" placeholder="e.g. 8000/month" required>

		<label>Last Date for Application</label>
		<input type="date" name="last_date" required>

		<div class="btn-row">
			<input type="submit" value="Submit">
			<input type="reset" value="Reset">
		</div>

	</form>

	<a class="back-link" href="index.php">&laquo; Back to dashboard</a>
</div>

</body>
</html>
