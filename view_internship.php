<?php
include 'config.php';

if(isset($_GET['delete'])){
	$id = (int)$_GET['delete'];
	mysqli_query($conn, "DELETE FROM add_internship WHERE id = $id");
	header("Location: view_internship.php");
	exit;
}

$result = mysqli_query($conn, "SELECT * FROM add_internship ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Internships List</title>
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
	<h2>Posted Internships</h2>

	<table>
		<tr>
			<th>#</th>
			<th>Posted By</th>
			<th>Internship Name</th>
			<th>Location</th>
			<th>Duration</th>
			<th>Stipend</th>
			<th>Last Date</th>
			<th>Action</th>
		</tr>

		<?php if(mysqli_num_rows($result) > 0): ?>
			<?php $i = 1; while($row = mysqli_fetch_assoc($result)): ?>
			<tr>
				<td><?php echo $i++; ?></td>
				<td><?php echo htmlspecialchars($row['posted_by']); ?></td>
				<td><?php echo htmlspecialchars($row['internship_name']); ?></td>
				<td><?php echo htmlspecialchars($row['location']); ?></td>
				<td><?php echo htmlspecialchars($row['duration']); ?></td>
				<td><?php echo htmlspecialchars($row['stipend']); ?></td>
				<td><?php echo htmlspecialchars($row['last_date']); ?></td>
				<td>
					<a class="action-link" href="edit_internship.php?id=<?php echo $row['id']; ?>">Edit</a>
					<a class="action-link" href="view_internship.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this internship?');">Delete</a>
				</td>
			</tr>
			<?php endwhile; ?>
		<?php else: ?>
			<tr><td colspan="8">No internships posted yet.</td></tr>
		<?php endif; ?>
	</table>

	<a class="back-link" href="index.php">&laquo; Back to dashboard</a>
</div>

</body>
</html>
