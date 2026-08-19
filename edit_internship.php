<?php
include 'config.php';

if(!isset($_GET['id'])){
	header("Location: view_internship.php");
	exit;
}

$id = (int)$_GET['id'];
$message = "";
$msgType = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	$internship_name = trim($_POST['internship_name']);
	$location         = trim($_POST['location']);
	$duration         = trim($_POST['duration']);
	$stipend          = trim($_POST['stipend']);
	$last_date        = trim($_POST['last_date']);

	$sql = "UPDATE add_internship SET
				internship_name = '".mysqli_real_escape_string($conn,$internship_name)."',
				location = '".mysqli_real_escape_string($conn,$location)."',
				duration = '".mysqli_real_escape_string($conn,$duration)."',
				stipend = '".mysqli_real_escape_string($conn,$stipend)."',
				last_date = '".mysqli_real_escape_string($conn,$last_date)."'
			WHERE id = $id";

	if(mysqli_query($conn, $sql)){
		$message = "Internship updated successfully.";
		$msgType = "success";
	} else {
		$message = "Something went wrong: " . mysqli_error($conn);
		$msgType = "error";
	}
}

$res = mysqli_query($conn, "SELECT * FROM add_internship WHERE id = $id");
$data = mysqli_fetch_assoc($res);

if(!$data){
	echo "Internship not found.";
	exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Modify Internship</title>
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
	<h2>Modify Internship</h2>

	<?php if($message != ""): ?>
		<div class="msg <?php echo $msgType; ?>"><?php echo $message; ?></div>
	<?php endif; ?>

	<form method="POST" action="edit_internship.php?id=<?php echo $id; ?>">

		<label>Internship Name</label>
		<input type="text" name="internship_name" value="<?php echo htmlspecialchars($data['internship_name']); ?>" required>

		<label>Location</label>
		<input type="text" name="location" value="<?php echo htmlspecialchars($data['location']); ?>" required>

		<label>Duration</label>
		<input type="text" name="duration" value="<?php echo htmlspecialchars($data['duration']); ?>" required>

		<label>Stipend</label>
		<input type="text" name="stipend" value="<?php echo htmlspecialchars($data['stipend']); ?>" required>

		<label>Last Date for Application</label>
		<input type="date" name="last_date" value="<?php echo htmlspecialchars($data['last_date']); ?>" required>

		<div class="btn-row">
			<input type="submit" value="Update">
		</div>

	</form>

	<a class="back-link" href="view_internship.php">&laquo; Back to list</a>
</div>

</body>
</html>
